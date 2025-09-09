<?php
/**
 * @package    KsbComponent
 *
 * @author     grant <your@email.com>
 * @copyright  A copyright
 * @link       http://your.url.com
 */

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\DI\Container;

defined('_JEXEC') or die;

// Access check.
if (!Factory::getUser()->authorise('core.manage', 'com_ksbcomponent')) {
    throw new InvalidArgumentException(Text::_('JERROR_ALERTNOAUTHOR'), 404);
}

// Require the helper
require_once JPATH_COMPONENT_ADMINISTRATOR . '/helpers/ksbcomponent.php';

$container = Factory::getContainer();
$container->share(
    'InforPdo',
    function(Container $container){
        $params= JComponentHelper::getParams('com_ksbcomponent');
        if(!$params->get('infor_dsn')){
            throw new Exception("infor_dsn not set. Please configure this in Administrator->System->Global Configuration->KsbComponent");
        }
        $Infor_PDO_dsn = $params->get('infor_dsn');
        $Infor_PDO_username = $params->get('infor_username');
        $Infor_PDO_password = $params->get('infor_password');
        $options = [
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];
        try{
            $inforDb = new PDO($Infor_PDO_dsn, $Infor_PDO_username, $Infor_PDO_password, $options);
            return $inforDb;
        }
        catch(\PDOException $e){
            throw new RuntimeException('Database connection failed: ' . $e->getMessage());
        }
    }
);

// Execute the task
$controller = BaseController::getInstance('KsbComponent');
$controller->execute(Factory::getApplication()->input->get('task'));
$controller->redirect();
