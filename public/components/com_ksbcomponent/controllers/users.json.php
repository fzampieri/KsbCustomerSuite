<?php 


// defined('_JEXEC') or die ('Restricted access'); 


use Joomla\CMS\Factory;
use Joomla\CMS\Mail\MailerFactoryInterface;
use Joomla\CMS\Mail\MailerInterface;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Response\JsonResponse;
use Joomla\Database\DatabaseInterface;

const KSBX_TEAM_EMAIL = 'ksbx-us@ksb.com';

class KsbComponentControllerUsers extends BaseController
{
    private $spaixTeamsToSpaixGroups = [
        "Admin Team" => "Admin full access",
        "KSBX_Internal" => "Auth0 Group 1 with prices",
        "Representatives" => "Auth0 Group 2 with prices",
        "Key Accounts" => "Auth0 Group 3 with prices",
        "Distributors" => "Auth0 Group 4 with prices",
        "Consultants" => "Auth0 Group 1 without prices",
        "End Users" => "Auth0 Group 2 without prices",
        "OEMs" => "Auth0 Group 3 without prices",
    ];
    private $validApiKey = 'hDpWIob88IeFWVnZ8u9bSEbeIkKb';
    private KsbComponentUtils $ksbUtil;

    public function __construct($config = [])
    {
        parent::__construct($config);
        $container = JFactory::getContainer();
        $this->ksbUtil = $container->get(KsbComponentUtils::class);
    }
    //add get regional manager functions

    public function getRegionalManager()
    {
        $this->authorizeAPIKey();
        $parameters = $this->parameterValidation();
        $model = $this->getModel('users');
        try
        {
            $data = $model ->getRegionalManager($parameters);
            if(empty($data))
            {
                echo new JsonResponse(["error"=>"No RM found for region"],204,true);
            }
            else
            {
                echo new JsonResponse($data);
            }

        } catch (Throwable $e)
        {
            echo new JsonResponse(['error'=> 'Unable to complete request at this time: Server error' . $e ->getMessage()],500,true);
        }

    }

    //add parameter validation
    protected function parameterValidation()
    {
        $app = Factory::getApplication();
        if(isset($_GET['application_type']) && isset($_GET['zip_code']) && isset($_GET['county_name']) && isset($_GET['state']))
        {
            $parameters = [
                'applicationType' => $_GET['application_type'],
                'zipCode' => $_GET['zip_code'],
                'countyName' => $_GET['county_name'],
                'state' => $_GET['state']
            ];

             return $parameters;
        }
        else
        {
            echo new JsonResponse(['error' => 'Missing parameter information: Please check parameters are present'], 400,true);
            $app->close();
        }
    }

    //add authorization validation  
    protected function authorizeAPIKey()
    {
        $app = Factory::getApplication();
        $input = $app->input;

        $headers = array_change_key_case(getallheaders());

        if(isset($headers['authorization']))
        {
            $apiKey = $headers['authorization'];
            $apiKey = explode(" ", $apiKey)[1];
        }
        else
        {
            $apiKey = $input->get('api_key','','STRING');
        }
        if($apiKey !== $this->validApiKey)
        {
            
            echo new JsonResponse(['error'=> 'Unauthorized: Invalid or missing API key'],401,true);
            $app->close();
        }
    }

    public function getUserData()
    {
        $app = Factory::getApplication();
        $user = $app->getIdentity();

        if (!$user->id) {
            throw new \Exception('Not logged in', 403);
        }

        $groupNames = $this->ksbUtil->getUserGroups();

        // Return as JSON
        echo new JsonResponse([
            'user_id' => $user->id,
            'username' => $user->username,
            'name' => $user->name,
            'groups' => $groupNames,
            'knock_token' => $this->ksbUtil->issueKnockToken($user->username),
        ]);
    }

    public function handleAuth0Registration()
    {
        $app = Factory::getApplication();
        $input = $app->input;
        
        // Get the raw POST data
        $rawData = file_get_contents('php://input');
        $data = json_decode($rawData, true);

        $tenant = $data['event']['tenant']['id'];

        $ip = $input->server->get('REMOTE_ADDR');
        if(!$this->isAuth0IpAddress($ip)) {
            $app->setHeader('Status', '400', true);
            echo new JsonResponse(['error' => "Invalid request origin: $ip"]);
            return;
        }

        if (!$data || !isset($data['event']['user'])) {
            $app->setHeader('Status', '400', true);
            echo new JsonResponse(['error' => 'Invalid request data']);
            return;
        }
        
        $user = $data['event']['user'];
        $userMetadata = $user['user_metadata'] ?? [];
        $appMetadata = $user['app_metadata'] ?? [];

        // Validate required fields
        $requiredUserFields = ['email', 'user_id'];
        $requiredUserMetadataFields = [
            'first_name', 'last_name', 'address', 'city', 'zip_code',
            'state', 'county', 'telephone', 'region'
        ];
        $requiredAppMetadataFields = [
            'application_type', 'company_type',
        ];

        // Check email at user level
        foreach ($requiredUserFields as $field) {
            if (!isset($user[$field]) || empty($user[$field])) {
                $app->setHeader('Status', '400', true);
                echo new JsonResponse(['error' => "Missing required field in user: $field"]);
                return;
            }
        }

        // Check user_metadata fields
        foreach ($requiredUserMetadataFields as $field) {
            if (!isset($userMetadata[$field]) || empty($userMetadata[$field])) {
                $app->setHeader('Status', '400', true);
                echo new JsonResponse(['error' => "Missing required field in user_metadata: $field"]);
                return;
            }
        }

        // Check app_metadata fields
        foreach ($requiredAppMetadataFields as $field) {
            if (!isset($appMetadata[$field]) || empty($appMetadata[$field])) {
                $app->setHeader('Status', '400', true);
                echo new JsonResponse(['error' => "Missing required field in app_metadata: $field"]);
                return;
            }
        }
        
        try {
            $db = Factory::getDbo();
            $query = $db->getQuery(true)
                ->insert($db->quoteName('#__ksb_user_access_requests'))
                ->columns([
                    'first_name', 'last_name', 'email', 'address', 'city', 'zip_code',
                    'state', 'county', 'telephone', 'region', 'application_type',
                    'company_type', 'regional_manager_email', 'national_sales_manager_email',
                    'auth0_user_id', 'auth0_tenant', 'approval_status', 'access_level'
                ])
                ->values(implode(',', [
                    $db->quote($userMetadata['first_name']),
                    $db->quote($userMetadata['last_name']),
                    $db->quote($user['email']),
                    $db->quote($userMetadata['address']),
                    $db->quote($userMetadata['city']),
                    $db->quote($userMetadata['zip_code']),
                    $db->quote($userMetadata['state']),
                    $db->quote($userMetadata['county']),
                    $db->quote($userMetadata['telephone']),
                    $db->quote($userMetadata['region']),
                    $db->quote($appMetadata['application_type']),
                    $db->quote($appMetadata['company_type']),
                    $db->quote($appMetadata['regional_manager_email'] ?? null),
                    $db->quote($appMetadata['national_sales_manager_email'] ?? null),
                    $db->quote($user['user_id']),
                    $db->quote($tenant),
                    $db->quote('pending'),
                    'NULL'
                ]));

            $db->setQuery($query);
            $result = $db->execute();
            
            if ($result) {
                // Send notification emails to Regional Manager and National Sales Manager
                $this->sendAccountRegisteredEmail([
                    'first_name' => $userMetadata['first_name'],
                    'last_name' => $userMetadata['last_name'],
                    'email' => $user['email'],
                    'address' => $userMetadata['address'],
                    'city' => $userMetadata['city'],
                    'zip_code' => $userMetadata['zip_code'],
                    'state' => $userMetadata['state'],
                    'county' => $userMetadata['county'],
                    'telephone' => $userMetadata['telephone'],
                    'region' => $userMetadata['region'],
                    'application_type' => $appMetadata['application_type'],
                    'company_type' => $appMetadata['company_type'],
                    'regional_manager_email' => $appMetadata['regional_manager_email'],
                    'national_sales_manager_email' => $appMetadata['national_sales_manager_email']
                ]);
                
                echo new JsonResponse(['success' => 'User access request created successfully']);
            } else {
                $app->setHeader('Status', '500', true);
                echo new JsonResponse(['error' => 'Failed to create user access request']);
            }
            
        } catch (Exception $e) {
            // Check if it's a duplicate email error
            if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                $app->setHeader('Status', '409', true);
                echo new JsonResponse(['error' => 'User with this email already exists']);
            } else {
                $app->setHeader('Status', '500', true);
                echo new JsonResponse(['error' => 'Database error: ' . $e->getMessage()]);
            }
        }
    }

    public function getPendingUserRegistrations()
    {
        $app = Factory::getApplication();
        $user = $app->getIdentity();

        // Check if user has admin privileges
        if (!$user->authorise('core.admin')) {
            $app->setHeader('Status', '403', true);
            echo new JsonResponse(['error' => 'Unauthorized']);
            return;
        }

        try {
            $db = Factory::getDbo();
            $query = $db->getQuery(true)
                ->select([
                    'first_name', 'last_name', 'email', 'address', 'city', 
                    'state', 'zip_code', 'telephone', 'created_at'
                ])
                ->from($db->quoteName('#__ksb_user_access_requests'))
                ->where($db->quoteName('approval_status') . ' = ' . $db->quote('pending'))
                ->order('created_at DESC');

            $db->setQuery($query);
            $results = $db->loadAssocList();

            echo new JsonResponse($results);

        } catch (Exception $e) {
            $app->setHeader('Status', '500', true);
            echo new JsonResponse(['error' => 'Database error: ' . $e->getMessage()]);
        }
    }

    public function approveUserAccess()
    {
        $app = Factory::getApplication();
        $user = $app->getIdentity();
        $input = $app->input;

        // Check if user has admin privileges
        if (!$user->authorise('core.admin')) {
            $app->setHeader('Status', '403', true);
            echo new JsonResponse(['error' => 'Unauthorized']);
            return;
        }

        $email = $input->get('email', '', 'STRING');
        $approvalStatus = $input->get('approval_status', '', 'STRING');
        $accessLevel = $input->get('access_level', '', 'STRING');

        if (empty($email) || empty($approvalStatus)) {
            $app->setHeader('Status', '400', true);
            echo new JsonResponse(['error' => 'Missing required parameters']);
            return;
        }

        if ($approvalStatus === 'approved' && empty($accessLevel)) {
            $app->setHeader('Status', '400', true);
            echo new JsonResponse(['error' => 'Access level required for approval']);
            return;
        }

        /** @var DatabaseInterface $db */
        $db = JFactory::getContainer()->get(DatabaseInterface::class);
        
        try {
            $db->transactionStart();
            
            // First, get the user data for email
            $selectQuery = $db->getQuery(true)
                ->select('*')
                ->from($db->quoteName('#__ksb_user_access_requests'))
                ->where($db->quoteName('email') . ' = ' . $db->quote($email))
                ->where($db->quoteName('approval_status') . ' = ' . $db->quote('pending'));

            $db->setQuery($selectQuery);
            $userData = $db->loadAssoc();

            if (!$userData) {
                $db->transactionRollback();
                $app->setHeader('Status', '404', true);
                echo new JsonResponse(['error' => 'User not found or already processed']);
                return;
            }

            // Update the user record
            $updateQuery = $db->getQuery(true)
                ->update($db->quoteName('#__ksb_user_access_requests'))
                ->set([
                    $db->quoteName('approval_status') . ' = ' . $db->quote($approvalStatus),
                    $db->quoteName('approval_date') . ' = NOW()',
                    $db->quoteName('access_level') . ' = ' . ($accessLevel ? $db->quote($accessLevel) : 'NULL')
                ])
                ->where($db->quoteName('email') . ' = ' . $db->quote($email));

            $db->setQuery($updateQuery);
            $result = $db->execute();

            if (!$result) {
                $db->transactionRollback();
                $app->setHeader('Status', '500', true);
                echo new JsonResponse(['error' => 'Failed to process user access request']);
                return;
            }

            // Get Auth0 model and update user metadata
            $auth0Model = $this->getModel('auth0');
            
            if ($approvalStatus === 'approved') {
                // Add application metadata to Auth0 user
                $spaixTeam = $accessLevel;
                $spaixGroup = $this->spaixTeamsToSpaixGroups[$spaixTeam] ?? '';
                $metadataArray = [
                    'spaix_group' => $spaixGroup,
                    'spaix_team' => $spaixTeam,
                ];
                $auth0Model->addApplicationMetadataToUser($userData['auth0_user_id'], $metadataArray);
                
                // Send verification email
                $auth0Model->sendVerificationEmail($userData['auth0_user_id']);
            }

            $this->sendApprovalEmail($userData, $approvalStatus, $accessLevel);;
            $db->transactionCommit();
            echo new JsonResponse(['success' => 'User access request processed successfully']);

        } catch (Exception $e) {
            $db->transactionRollback();
            $app->setHeader('Status', '500', true);
            echo new JsonResponse(['error' => 'Database error: ' . $e->getMessage()]);
        }
    }

    private function sendAccountRegisteredEmail($userData)
    {
        $app = Factory::getApplication();
        /** @var MailerInterface $mailer */
        $mailer = Factory::getContainer()->get(MailerFactoryInterface::class)->createMailer();

        $subject = 'New User Access Request for ' . $userData['first_name'] . ' ' . $userData['last_name'] .  '- KSBX';

        $approvalFormUrl = JUri::base() . "user-approvals#/requests/" . urlencode($userData['email']);
        
        // Build email body
        $body = '<p>Hello,</p>';
        $body .= '<p>Customer with the information below is requesting access to KSBX. Please go <a href="' . $approvalFormUrl.  '">here</a> to Approve/Deny access. Please make sure the accessibility of this customer is selected correctly.</p>';
        $body .= '<table border="1" cellpadding="5" cellspacing="0" style="border-collapse: collapse;">';
        $body .= '<tr><td><strong>First Name</strong></td><td>' . htmlspecialchars($userData['first_name']) . '</td></tr>';
        $body .= '<tr><td><strong>Last Name</strong></td><td>' . htmlspecialchars($userData['last_name']) . '</td></tr>';
        $body .= '<tr><td><strong>Email</strong></td><td>' . htmlspecialchars($userData['email']) . '</td></tr>';
        $body .= '<tr><td><strong>Address</strong></td><td>' . htmlspecialchars($userData['address']) . '</td></tr>';
        $body .= '<tr><td><strong>City</strong></td><td>' . htmlspecialchars($userData['city']) . '</td></tr>';
        $body .= '<tr><td><strong>ZIP Code</strong></td><td>' . htmlspecialchars($userData['zip_code']) . '</td></tr>';
        $body .= '<tr><td><strong>State</strong></td><td>' . htmlspecialchars($userData['state']) . '</td></tr>';
        $body .= '<tr><td><strong>County</strong></td><td>' . htmlspecialchars($userData['county']) . '</td></tr>';
        $body .= '<tr><td><strong>Telephone</strong></td><td>' . htmlspecialchars($userData['telephone']) . '</td></tr>';
        $body .= '<tr><td><strong>Region</strong></td><td>' . htmlspecialchars($userData['region']) . '</td></tr>';
        $body .= '<tr><td><strong>Application Type</strong></td><td>' . htmlspecialchars($userData['application_type']) . '</td></tr>';
        $body .= '<tr><td><strong>Company Type</strong></td><td>' . htmlspecialchars($userData['company_type']) . '</td></tr>';
        $body .= '<tr><td><strong>Regional Manager Email</strong></td><td>' . htmlspecialchars($userData['regional_manager_email']) . '</td></tr>';
        $body .= '<tr><td><strong>National Sales Manager Email</strong></td><td>' . htmlspecialchars($userData['national_sales_manager_email']) . '</td></tr>';
        $body .= '</table>';
        
        $mailer->setSender([$app->get('mailfrom'), $app->get('fromname')]);
        $mailer->setSubject($subject);
        $mailer->isHtml(true);
        $mailer->setBody($body);

        $mailer->addRecipient(KSBX_TEAM_EMAIL);
//        $mailer->addRecipient("grant.klich+ksbxteam@gmail.com");
        $mailer->addBcc("grant.klich+ksbxteam@gmail.com");
        if (!empty($userData['regional_manager_email'])) {
            $mailer->addRecipient($userData['regional_manager_email']);
//            $mailer->addRecipient("grant.klich+rm@gmail.com");
            $mailer->addBcc("grant.klich+rm@gmail.com");
        }
        if (!empty($userData['national_sales_manager_email'])) {
            $mailer->addRecipient($userData['national_sales_manager_email']);
//            $mailer->addRecipient("grant.klich+nsm@gmail.com");
            $mailer->addBcc("grant.klich+nsm@gmail.com");
        }
        $mailer->send();
    }

    private function sendApprovalEmail($userData, $approvalStatus, $accessLevel)
    {
        $app = Factory::getApplication();
        /** @var MailerInterface $mailer */
        $mailer = Factory::getContainer()->get(MailerFactoryInterface::class)->createMailer();;

        $recipient = KSBX_TEAM_EMAIL;
//        $recipient = "grant.klich+ksbxteam@gmail.com";
        $mailer->addBcc("grant.klich+ksbxteam@gmail.com");
        $subject = 'User Access ' . ucfirst($approvalStatus) . ' for ' . $userData['first_name'] . ' ' . $userData['last_name'] .  ' - KSBX';

        // Build email body
        $body = '<p>Hi KSBX Team,</p>';
        $encodedUserId = base64_encode(urlencode($userData['auth0_user_id']));
        $userDashboardUrl = "https://manage.auth0.com/dashboard/us/" . urlencode($userData['auth0_tenant']) . "/users/" . $encodedUserId;
        if ($approvalStatus === 'approved') {
            $body .= '<p>Customer with the information below is <b style="color: green;">' . $approvalStatus . '</b>. Accessibility level will be <b>' . $accessLevel . '</b>.</p>';
            $body .= '<p>Their Auth0 account has been configured accordingly and a verification email has been sent. Review account details <a href="' . $userDashboardUrl . '">here</a>.</p>';
        } else {
            $body .= '<p>Customer with the information below is <b style="color: red;">Denied</b></p>';
            $body .= '<p>Please review and delete this user in Auth0 <a href="' . $userDashboardUrl . '">here</a>.</p>';
        }

        $body .= '<table border="1" cellpadding="5" cellspacing="0" style="border-collapse: collapse;">';
        $body .= '<tr><td><strong>First Name</strong></td><td>' . htmlspecialchars($userData['first_name']) . '</td></tr>';
        $body .= '<tr><td><strong>Last Name</strong></td><td>' . htmlspecialchars($userData['last_name']) . '</td></tr>';
        $body .= '<tr><td><strong>Email</strong></td><td>' . htmlspecialchars($userData['email']) . '</td></tr>';
        $body .= '<tr><td><strong>Address</strong></td><td>' . htmlspecialchars($userData['address']) . '</td></tr>';
        $body .= '<tr><td><strong>City</strong></td><td>' . htmlspecialchars($userData['city']) . '</td></tr>';
        $body .= '<tr><td><strong>ZIP Code</strong></td><td>' . htmlspecialchars($userData['zip_code']) . '</td></tr>';
        $body .= '<tr><td><strong>State</strong></td><td>' . htmlspecialchars($userData['state']) . '</td></tr>';
        $body .= '<tr><td><strong>County</strong></td><td>' . htmlspecialchars($userData['county']) . '</td></tr>';
        $body .= '<tr><td><strong>Telephone</strong></td><td>' . htmlspecialchars($userData['telephone']) . '</td></tr>';
        $body .= '<tr><td><strong>Region</strong></td><td>' . htmlspecialchars($userData['region']) . '</td></tr>';
        $body .= '<tr><td><strong>Application Type</strong></td><td>' . htmlspecialchars($userData['application_type']) . '</td></tr>';
        $body .= '<tr><td><strong>Company Type</strong></td><td>' . htmlspecialchars($userData['company_type']) . '</td></tr>';
        $body .= '<tr><td><strong>Regional Manager Email</strong></td><td>' . htmlspecialchars($userData['regional_manager_email']) . '</td></tr>';
        $body .= '<tr><td><strong>National Sales Manager Email</strong></td><td>' . htmlspecialchars($userData['national_sales_manager_email']) . '</td></tr>';
        $body .= '</table>';

        $mailer->setSender([$app->get('mailfrom'), $app->get('fromname')]);
        $mailer->addRecipient($recipient);
        $mailer->setSubject($subject);
        $mailer->isHtml(true);
        $mailer->setBody($body);

        $mailer->send();
    }
    public function getApplicationEngineerUsers()
    {
        $app = Factory::getApplication();
        $user = $app->getIdentity();

        if (!$user->id) {
            $app->setHeader('Status', '403', true);
            echo new JsonResponse(['error' => 'Not logged in']);
            return;
        }

        try {
            $model = $this->getModel('users');
            $data = $model->getApplicationEngineerUsers();
            echo new JsonResponse($data);
        } catch (Throwable $e) {
            $app->setHeader('Status', '500', true);
            echo new JsonResponse(['error' => 'Unable to complete request at this time: Server error ' . $e->getMessage()]);
        }
    }

    private function isAuth0IpAddress($ipAddress) {
        $ips = ["174.129.105.183", "18.116.79.126", "18.117.64.128", "18.191.46.63", "18.218.158.118", "18.218.26.94", "18.232.225.224", "18.233.90.226", "3.131.238.180", "3.131.55.63", "3.132.201.78", "3.133.18.220", "3.134.176.17", "3.19.44.88", "3.20.16.23", "3.20.244.231", "3.21.254.195", "3.211.189.167", "34.211.191.214", "34.233.19.82", "34.233.190.223", "35.160.3.103", "35.162.47.8", "35.166.202.113", "35.167.74.121", "35.171.156.124", "35.82.131.220", "44.205.93.104", "44.218.235.21", "44.219.52.110", "44.224.190.45", "44.246.144.93", "52.12.243.90", "52.14.149.14", "52.2.61.131", "52.204.128.250", "52.206.34.127", "52.33.36.223", "52.43.255.209", "52.88.192.232", "52.89.116.72", "54.145.227.59", "54.157.101.160", "54.200.12.78", "54.209.32.202", "54.245.16.146", "54.245.93.221", "54.68.157.8", "54.69.107.228"];
        return in_array($ipAddress, $ips);
    }
}