<?php
/**
* @package RSForm! Pro
* @copyright (C) 2007-2019 www.rsjoomla.com
* @license GPL, http://www.gnu.org/copyleft/gpl.html
*/

defined('_JEXEC') or die;

require_once JPATH_ADMINISTRATOR.'/components/com_rsform/helpers/fields/rsfpsignature.php';

class RSFormProFieldBootstrap5Rsfpsignature extends RSFormProFieldRsfpsignature
{
	protected function getButtonAttributes()
	{
		return array('class' => 'btn btn-secondary rsfp-clear-signature');
	}
}