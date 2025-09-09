<?php
defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;

class PlgSystemKsbreactscript extends JPlugin
{
    public function onBeforeCompileHead()
    {
        $app = Factory::getApplication();
        if ($app->isClient('administrator')) {
            return;
        }
        // Register and load the JS file
        /* @var \Joomla\CMS\WebAsset\WebAssetManager $wa */
        $wa = $app->getDocument()->getWebAssetManager();
        $modifiedTime = filemtime(JPATH_ROOT . "/media/com_ksbcomponent/js/react-app.js");
        $wa->registerScript(
            'com.ksbcomponent.reactapp',
            'media/com_ksbcomponent/js/react-app.js?hash=' . $modifiedTime,
            ['version' => 'auto']
        )->useScript('com.ksbcomponent.reactapp');

        $input = $app->input;
        $view = $input->getCmd('view');
        $document = $app->getDocument();
        $user = $app->getIdentity();
        $params = JComponentHelper::getParams('com_ksbcomponent');

        $document->addScriptOptions('com_ksbcomponent', [
            'view' => $view,
            'user' => [
                'id' => $user->id,
                'username' => $user->username,
                'name' => $user->name
            ],
            'KNOCK_PUBLIC_KEY' => $params->get('knock_public_key'),
            'KNOCK_CHANNEL_ID' => $params->get('knock_channel_id'),
        ]);
    }
}
