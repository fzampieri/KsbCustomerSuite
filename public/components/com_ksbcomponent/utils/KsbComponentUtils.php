<?php

use Ahc\Jwt\JWT;
use Joomla\CMS\Factory;
use Joomla\CMS\User\UserFactoryInterface;
use Joomla\CMS\User\UserHelper;
use Joomla\Component\Fields\Administrator\Helper\FieldsHelper;
use Joomla\Database\DatabaseInterface;

const DEFAULT_CURVES_DIR = "/mnt/curves_share/Quick View Ref Curves";

class KsbComponentUtils
{
    function getUserProfileField($username, $field_name) {
        $user = JFactory::getContainer()->get(UserFactoryInterface::class)->loadUserByUsername($username);
        if ($user) {
            $db = Factory::getContainer()->get(DatabaseInterface::class);
            $query = $db->getQuery(true)
                ->select($db->quoteName(['profile_key', 'profile_value']))
                ->from($db->quoteName('#__user_profiles'))
                ->where($db->quoteName('user_id') . ' = :userId')
                ->bind(':userId', $user->id);
            $db->setQuery($query);
            $results = $db->loadAssocList();
            foreach ($results as $row) {
                if ($row['profile_key'] == $field_name) {
                    return json_decode($row['profile_value']);
                }
            }
        }
        return null;
    }


    function getCurrentFieldValueForUser($field_name) {
        $customFields = FieldsHelper::getFields('com_users.user', JFactory::getUser(), true);

        foreach ($customFields as $field) {
            if ($field->name == $field_name) {
                if (is_array($field->rawvalue)) {
                    return $field->rawvalue[0]; // For list fields, it's stored as an array even though we only store a single value
                } else {
                    return $field->rawvalue;
                }
                break;
            }
        }
    }

    function isKsbUser() {
        $username = JFactory::getUser()->username;
        $userDomain = $this->getUserDomain($username);
        return $userDomain == "ksb.com";
    }

    function getUserDomain($username) {
        if (strpos($username, "@") !== false) {
            $userDomain = preg_split("/@/", $username)[1];
            return $userDomain;
        }
        else {
            throw new Exception("Username $username has no domain");
        }
    }

    function isLocalServer() {
        // Do not use this as a security check as http host can be spoofed
        return str_contains($_SERVER['HTTP_HOST'], "localhost");
    }

    function sanitizeFilename($filename) {
        return preg_replace("([^\w\s\d\.\-_~,;:\[\]\(\)]|[\.]{2,})", '', $filename);
    }

    /**
     * @param $username
     * @return string|null encoded JWT. Null if knock signing key is not set
     */
    function issueKnockToken($username): ?string
    {
        $params = JComponentHelper::getParams('com_ksbcomponent');
        $knockSigningKey = $params->get('knock_signing_key');
        if ($knockSigningKey) {
            $jwt = new JWT(openssl_pkey_get_private(base64_decode($knockSigningKey)), 'RS256', 48 * 60 * 60); // maxAge is in seconds. 48hrs is fine
            return $jwt->encode([
                "sub" => $username,
                'exp' => time() + 48 * 60 * 60, // in seconds. 48hrs is fine
                'iat' => time(),
            ]);
        }
        return null;
    }

    function toArrayRecursive($input) {
        if (is_object($input)) {
            $input = get_object_vars($input);
        }

        if (is_array($input)) {
            return array_map([self::class, 'toArrayRecursive'], $input);
        }

        return $input;
    }

    function toStdClassRecursive($data) {
        if (is_array($data)) {
            $object = new stdClass();
            foreach ($data as $key => $value) {
                $object->{$key} = $this->toStdClassRecursive($value);
            }
            return $object;
        }

        return $data;
    }

    /**
     * Get the JWT issuer based on the site name
     * @return string The issuer for JWT tokens
     */
    function getJwtIssuer() {
        $config = JFactory::getConfig();
        $siteName = $config->get('sitename');
        
        if ($siteName === "Customer Suite" || $siteName === "KSBX") {
            return "ksbx";
        }
        
        if ($siteName === "KSB Resource Center") {
            return "rcs";
        }
        
        // Convert to snake case
        $snakeCase = strtolower(preg_replace('/\s+/', '_', $siteName));
        return $snakeCase;
    }

    public function getAmarexNsCurveFileName($identNo) {
        // example: NS050-220/042YLG_(150)_230V-DV -> AMAREX NS 050-220_042YLG-150.pdf
        //          NS050-170/012YLG_(110)_460V-DV -> AMAREX NS 050-170_012YLG-110.pdf
        $re = '/NS(?<pump>.+?)\/(?<motor>.+?)_\((?<impellerSize>\d+)\)_(?<voltage>\d+)/';
        if (preg_match($re, $identNo, $m)) {
            return "AMAREX NS {$m['pump']}_{$m['motor']}-{$m['impellerSize']}.pdf";
        }
        if (isset($_GET["debug"])) echo("Ident Numb $identNo does not match expected format\n");
        return null;
    }

    public function getAmarexCurveFileName($desc) {
        // example: ARX D080-180/023F4YSG2-149 230V -> ARX D-max 080-180_023F4YSG-149.pdf
        $re = '/ARX (?<impeller>\w)(?<pump>.+?)\/(?<motor>.+?)2?-(?<impellerSize>\d+) (?<voltage>\d+)/';
        if (preg_match($re, $desc, $m)) {
            return "ARX {$m['impeller']}-max {$m['pump']}_{$m['motor']}-{$m['impellerSize']}.pdf";
        }
        if (isset($_GET["debug"])) echo("Description $desc does not match expected format\n");
        return null;
    }

    public function getKrtCurveFileName($row) {
        $re = '/KRT_(?<impeller>\w)(?<pump>.+?)\/(?<motor>.+?)\((?<impellerSize>\d+)\)_?(?<voltage>\d+)?/';
        // example: KRTE 080-216/44XEGIE3(180)US STOCKCONFIG
        $desc_re = '/KRT ?(?<impeller>\w) ?(?<pump>\S+?)\/(?<motor>.+?)(-S)? ?\((?<impellerSize>\d+)\) ?(?<voltage>\d+)?/';
        if (preg_match($re, $row['Ident Numb'], $m) || preg_match($desc_re, $row['Description'], $m)) {
            // remove random underscores in motor
            $m['motor'] = str_replace("_", "", $m['motor']);
            // sometimes its 80-216 not 080-216
            if ($m['pump'][2] === '-') {
                $m['pump'] = '0' . $m['pump'];
            }
            // IEX is in a different spot in the filename
            // example: 'KRTE 80-216/44XEGIE3(180) SC DV' -> 'KRT E 080-216_44XEG-S IE3 (180).pdf'
            $ie_re = '/IE\d/';
            $m['motor'] = preg_replace($ie_re, "", $m['motor']);
            // IE info is in the Description only, not Ident Numb
            preg_match($ie_re, $row['Description'], $ie_matches);
            $ieClause = isset($ie_matches[0]) ? $ie_matches[0]." " : "";
            $voltageClause = array_key_exists('voltage', $m) ? " ". $m['voltage'] : "";
            return "KRT {$m['impeller']} {$m['pump']}_{$m['motor']}-S $ieClause({$m['impellerSize']})$voltageClause.pdf";

        } else {
            return null;
        }
    }

    public function getUserGroups() {
        $app = Factory::getApplication();
        $user = $app->getIdentity();

        if (!$user->id) {
            throw new \Exception('Not logged in', 403);
        }

        $groupIds = UserHelper::getUserGroups($user->id);

        $db = Factory::getDbo();
        $query = $db->getQuery(true)
            ->select($db->quoteName(['id', 'title']))
            ->from($db->quoteName('#__usergroups'))
            ->where('id IN (' . implode(',', array_map('intval', $groupIds)) . ')');

        $db->setQuery($query);
        $groups = $db->loadAssocList('id');  // Keyed by ID

        // Extract group titles
        return array_column($groups, 'title');
    }


}