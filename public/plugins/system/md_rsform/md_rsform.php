<?php
/**
 * @package     RSForm for YOOtheme Pro - System Plugin
 *
 * @copyright   Copyright (C) 2022 Josh Gilson. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

// no direct access
defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\Application\CMSApplication;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Uri\Uri;

use YOOtheme\Application;
use YOOtheme\Path;


class plgSystemMd_Rsform extends CMSPlugin
{

    /**
     * Application object
     *
     * @var    CMSApplication
     * @since  2.0
     */
    protected $app;

    /**
     * Database object
     *
     * @var    JDatabaseDriver
     * @since  1.0
     */
    protected $db;

    public function onAfterInitialise()
    {

        if (class_exists(Application::class, false)) {

            $app = Application::getInstance();

            $root = __DIR__;
            $rootUrl = Uri::root(true);

            $themeroot = Path::get('~theme');
            $loader = require "{$themeroot}/vendor/autoload.php";
            $loader->setPsr4("md_rsform\\", __DIR__ . "/element/md_rsform");

            // set alias
            Path::setAlias('~md_rsform', $root);
            Path::setAlias('~md_rsform:rel', $rootUrl . '/plugins/system/md_rsform');

            // bootstrap modules
            $app->load('~md_rsform/bootstrap.php');

        }

        $this->firstTime();

    }


	//New

    public function onRsformFormSave()
    {

        $this->createElementJson();
    }

    public function onRsformFormDelete()
    {
        $this->createElementJson();
    }

    public function onRsformBackendFormCopy()
    {
        $this->createElementJson();
    }


	// old


    public function rsfp_onFormSave()
    {

        $this->createElementJson();
    }

    public function rsfp_onFormDelete()
    {
        $this->createElementJson();
    }

    public function rsfp_bk_onFormCopy()
    {
        $this->createElementJson();
    }

    protected function firstTime()
    {
        $path = __DIR__ . DIRECTORY_SEPARATOR . 'setup';
        if (!file_exists($path)) {
            if ($this->createElementJson() !== false) {
                file_put_contents($path, md5(time()));
            }
        }
    }

    protected function createElementJson()
    {


        file_put_contents(JPATH_PLUGINS . '/system/md_rsform/element/md_rsform/element.json', $this->buildElementJson());
        return true;

    }


    protected function buildElementJson()
    {

        $jsonText = file_get_contents(JPATH_PLUGINS . '/system/md_rsform/base_element.json');

        $find = array(
            '"{{Form-Data}}"'
        );

        $with = array(
            json_encode($this->getFormData())
        );

        return str_replace($find, $with, $jsonText);
    }

    protected function getFormData()
    {
        $query = $this->db->getQuery(true)
            ->select(array('FormId', 'FormName'))
            ->from('#__rsform_forms');

        $results = $this->db->setQuery($query)->loadObjectList();
        $replaceObject = new stdClass();
        foreach ($results as $obj) {
            $replaceObject->{"{$obj->FormName} ({$obj->FormId})"} = $obj->FormId;
        }

//	    JFactory::getApplication()->enqueueMessage(json_encode($replaceObject), 'error');


	    return $replaceObject;
    }

}
