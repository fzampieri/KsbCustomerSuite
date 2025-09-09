<?php
/**
* @package RSForm! Pro
* @copyright (C) 2007-2019 www.rsjoomla.com
* @license GPL, http://www.gnu.org/copyleft/gpl.html
*/

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\HTML\HTMLHelper;

require_once JPATH_ADMINISTRATOR.'/components/com_rsform/helpers/field.php';

class RSFormProFieldRsfpsignature extends RSFormProField
{
	public function getPreviewInput()
	{
		return '<span class="rsficon rsficon-pencil-square" style="font-size:24px; margin-right:5px"></span>' . Text::_("PLG_SYSTEM_RSFPSIGNATURE_SIGNATURE");
	}

	protected function loadFiles()
	{
		static $done;

		if (!$done)
		{
			$done = true;

			// Load jQuery
			RSFormProAssets::addJquery();

			// Load our files
			$this->addScript(HTMLHelper::_('script', 'plg_system_rsfpsignature/jSignature.min.noconflict.js', array('pathOnly' => true, 'relative' => true)));
			$this->addScript(HTMLHelper::_('script', 'plg_system_rsfpsignature/signature.script.js', array('pathOnly' => true, 'relative' => true)));
			$this->addStyleSheet(HTMLHelper::_('stylesheet', 'plg_system_rsfpsignature/signature.css', array('pathOnly' => true, 'relative' => true)));
		}
	}

	public function getFormInput()
	{
		$id 		= 'rsfpsignature' . $this->componentId;
		$name		= $this->getName();
		$val 		= $this->getValue();
		$attr		= $this->getAttributes();
		$additional = '';

		// Load scripts and stylesheets
		$this->loadFiles();

		// Add our instance to JS
		$this->addScriptDeclaration("RSFormPro.Signature.ids.push('$id');");

		// Parse Additional Attributes
		if ($attr)
		{
			foreach ($attr as $key => $values)
			{
				$additional .= $this->attributeToHtml($key, $values);
			}
		}

		$button = '<button type="button" data-clear="' . $id . '"';
		if ($attr = $this->getButtonAttributes())
		{
			foreach ($attr as $key => $value)
			{
				$button .= $this->attributeToHtml($key, $value);
			}
		}

		$button .= '>' . Text::_("PLG_SYSTEM_RSFPSIGNATURE_CLEARSIGNATURE") . '</button>';

		$html = '<div class="rsfp-signature" ' . $additional . '>
				<div class="rsfp-signature-body" id="' . $id . '"></div>
				<input type="hidden" value="' . $this->escape($val) . '" id="hidden-' . $id . '" name="' . $name . '" />
				<div class="rsfp-signature-footer">
				  <div class="description">' . Text::_("PLG_SYSTEM_RSFPSIGNATURE_SIGNABOVE") . '</div>
				    ' . $button . '
				</div>
			</div>';

		return $html;
	}

	protected function getButtonAttributes()
	{
		return array('class' => 'button rsfp-clear-signature');
	}
}