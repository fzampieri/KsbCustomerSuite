<?php

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;

defined('_JEXEC') or die;


class KsbComponentModelUsers extends BaseDatabaseModel
{

    private $inforDb;

    // Use this so we only lazily connect to the db object if its needed
    private function getInforDb() {
        $this->inforDb = Factory::getContainer()->get('InforPdo');
        return $this->inforDb;
    }

    //use test data
    public function getRegionalManager($parameters)
    {
        try
        {
            $stmt = $this->getInforDb()->prepare(self::Managers_sql);
            $stmt-> execute([
                'applicationType' =>$parameters['applicationType'],
                'zipCode'=>$parameters['zipCode'],
                'countyName'=>$parameters['countyName'],
                'state'=>$parameters['state']
            ]);

            $rows = $stmt->fetch(PDO::FETCH_ASSOC);

            if(!empty($rows))
            {

                $formatted_rows = [
                    "regionalManager"=> [
                        "name"=> $rows['regional_manager_name'],
                        "email"=>$rows['regional_manager_email'],
                        "contact"=>$rows['regional_contact_number']
                    ],
                    "national_sales_manager_email"=>$rows['territory_manager_email'],
                    "application_engineer_email"=>$rows['application_engineer_email']
                ];

                return $formatted_rows;
            }
            else
            {
                return;
            }
        }
        catch (Throwable $e)
        {
            throw $e;
        }
    }

    public function getApplicationEngineerUsers()
    {
        try
        {
            $db = Factory::getDbo();
            
            // First, get the group ID for "Application Engineer"
            $groupQuery = $db->getQuery(true)
                ->select($db->quoteName('id'))
                ->from($db->quoteName('#__usergroups'))
                ->where($db->quoteName('title') . ' = ' . $db->quote('Application Engineer'));
            
            $db->setQuery($groupQuery);
            $groupId = $db->loadResult();
            
            if (!$groupId) {
                return [];
            }
            
            // Get users in the Application Engineer group
            $userQuery = $db->getQuery(true)
                ->select([
                    $db->quoteName('u.username'),
                    $db->quoteName('u.email')
                ])
                ->from($db->quoteName('#__users', 'u'))
                ->join('INNER', $db->quoteName('#__user_usergroup_map', 'ugm') . ' ON ' . $db->quoteName('u.id') . ' = ' . $db->quoteName('ugm.user_id'))
                ->where($db->quoteName('ugm.group_id') . ' = ' . $db->quote($groupId))
                ->where($db->quoteName('u.block') . ' = 0') // Only active users
                ->order($db->quoteName('u.name'));
            
            $db->setQuery($userQuery);
            $results = $db->loadAssocList();
            
            return $results;
        }
        catch (Throwable $e)
        {
            throw $e;
        }
    }

    const Managers_sql = "    
    EXEC    [dbo].[KSBxGetRegionalManager]
		@applicationType = :applicationType,
		@zipCode = :zipCode,
		@countyName = :countyName,
		@state = :state
    ";
}