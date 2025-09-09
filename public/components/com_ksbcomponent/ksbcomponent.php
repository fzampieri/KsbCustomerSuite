<?php
/**
 * @package    KsbComponent
 *
 * @author     grant <your@email.com>
 * @copyright  A copyright
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 * @link       http://your.url.com
 */

require __DIR__.'/vendor/autoload.php';

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\DI\Container;

defined('_JEXEC') or die;

$app = Factory::getApplication();
$user = $app->getIdentity();

// Only some tasks are public access. Everything else should require login
$ALLOWED_TASKS = array("Projects.getSpaixProjectXml","Users.getRegionalManager","Users.handleAuth0Registration");
$ALLOWED_VIEWS = array("claims");
if ($user->guest 
    && !in_array($app->input->get('view'), $ALLOWED_VIEWS)
    && !in_array($app->input->get('task'), $ALLOWED_TASKS)) {
    Factory::getApplication()->setHeader('status', 403, true);
    Factory::getApplication()->redirect(JRoute::_('index.php?option=com_users&view=login', false));
    Factory::getApplication()->close();
}

// TODO this could fail on Joomla 3. The Repair Field Service site needs update to version 4 or 5
//      in order to have getContainer(). Upgrade all sites to 4+
try {
    // Inject InforPdo into dependency injection container.
    // TODO figure out how to make services/provider.php service provider work for this
    $container = JFactory::getContainer();
    $container->share(
        'InforPdo',
        function (Container $container) {
            $params = JComponentHelper::getParams('com_ksbcomponent');
            if (!$params->get('infor_dsn')) {
                throw new Exception("infor_dsn not set. Please configure this in Adminstrator->System->Global Configuration->KsbComponent");
            }
            $Infor_PDO_dsn = $params->get('infor_dsn');
            $Infor_PDO_username = $params->get('infor_username');
            $Infor_PDO_password = $params->get('infor_password');
            $options = [
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ];
            try {
                $inforDb = new PDO($Infor_PDO_dsn, $Infor_PDO_username, $Infor_PDO_password, $options);
                return $inforDb;
            } catch (\PDOException $e) {
                throw new RuntimeException('Database connection failed: ' . $e->getMessage());
            }
        }
    );
    // TODO figure out autoloading. I shouldn't have to require this here if autoloading for this
    //      extension worked
    require_once __DIR__ . '/utils/KsbComponentUtils.php';
    $container->share(
        KsbComponentUtils::class,
        function () {
            require_once __DIR__ . '/utils/KsbComponentUtils.php';
            return new KsbComponentUtils();
        }
    );
} catch (Throwable $e) {

}

JTable::addIncludePath(JPATH_COMPONENT_ADMINISTRATOR . '/tables');


$container->share(
    KsbComponentModelInfor::class,
    function() {
        global $controller;
        return $controller->getModel('Infor', 'KsbComponentModel');
    }
);

$config = Factory::getConfig();
$debug  = $config->get('debug'); // returns 1 if debug mode is enabled, 0 otherwise

try {
    $controller = BaseController::getInstance('KsbComponent');
    $controller->execute(Joomla\CMS\Factory::getApplication()->input->get('task'));
    $controller->redirect();
} catch (\Throwable $e) {
    if (\Joomla\CMS\Factory::getConfig()->get('debug')) {
        // use custom pretty error handler if debug mode is enabled
        // Do NOT enable "Debug System" in prod
        $whoops = new \Whoops\Run;
        $whoops->pushHandler(new \Whoops\Handler\PrettyPageHandler);
        $whoops->handleException($e);
    } else {
        throw $e; // let Joomla handle it
    }
}