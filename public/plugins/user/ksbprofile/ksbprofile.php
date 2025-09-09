<?php
 /**
  * @version		
  * @copyright	Copyright (C) 2005 - 2010 Open Source Matters, Inc. All rights reserved.
  * @license		GNU General Public License version 2 or later; see LICENSE.txt
  */

 defined('JPATH_BASE') or die;

 use Joomla\CMS\Factory;
 use Joomla\CMS\Form\Form as JForm;
 use Joomla\Utilities\ArrayHelper;

  /**
   * An example custom profile plugin.
   *
   * @package		Joomla.Plugins
   * @subpackage	user.profile
   * @version		1.6
   */
  class PlgUserKsbprofile extends JPlugin
  {
	/**
	 * @param	string	The context for the data
	 * @param	int		The user id
	 * @param	object
	 * @return	boolean
	 * @since	1.6
	 */
	function onContentPrepareData($context, $data)
	{
		// Check we are manipulating a valid form.
		if (!in_array($context, array('com_users.profile','com_users.registration','com_users.user','com_admin.profile'))){
			return true;
		}

		$userId = isset($data->id) ? $data->id : 0;

		// Load the profile data from the database.
		$db = Factory::getDbo();
		try 
		{
			$db->setQuery(
				'SELECT profile_key, profile_value FROM #__user_profiles' .
				' WHERE user_id = '.(int) $userId .
				' AND profile_key LIKE \'ksbprofile.%\'' .
				' ORDER BY ordering'
			);
			$results = $db->loadRowList();
		}
		catch(RuntimeException $e)
		{
			echo $e->getMessage();
		}

		// Merge the profile data.
		$data->ksbprofile = array();
		foreach ($results as $v) {
			$k = str_replace('ksbprofile.', '', $v[0]);
			$data->ksbprofile[$k] = json_decode($v[1], true);
		}

		return true;
	}

	/**
	 * @param	JForm	The form to be altered.
	 * @param	array	The associated data for the form.
	 * @return	boolean
	 * @since	1.6
	 */
	function onContentPrepareForm($form, $data)
	{
		// Load user_profile plugin language
		$lang = Factory::getLanguage();
		$lang->load('plg_user_ksbprofile', JPATH_ADMINISTRATOR);

		if (!($form instanceof JForm)) {
			$this->_subject->setError('JERROR_NOT_A_FORM');
			return false;
		}
		// Check we are manipulating a valid form.
		if (!in_array($form->getName(), array('com_users.profile', 'com_users.registration','com_users.user','com_admin.profile'))) {
			return true;
		}
		// Frontend user profile form
		if ($form->getName()=='com_users.profile')
		{
			// Add the profile fields to the form.
			JForm::addFormPath(dirname(__FILE__).'/profiles');
			$form->loadFile('profile', false);
	
			// Toggle whether the application engineer email field is required.
			if ($this->params->get('profile-require-app_email', 1) > 0) {
				$form->setFieldAttribute('application_engineer_email', 'required', $this->params->get('profile-require-app_email') == 2, 'ksbprofile');
			} else {
				$form->removeField('application_engineer_email', 'ksbprofile');
			}
			// Toggle whether the regional manager email field is required.
			if ($this->params->get('profile-require-reg_manager', 1) > 0) {
				$form->setFieldAttribute('regional_manager_email', 'required', $this->params->get('profile-require-reg_manager') == 2, 'ksbprofile');
			} else {
				$form->removeField('regional_manager_email', 'ksbprofile');
			}
			// Toggle whether the National Sales Manager Email field is required.
			if ($this->params->get('profile-require-ter_manager', 1) > 0) {
				$form->setFieldAttribute('national_sales_manager_email', 'required', $this->params->get('profile-require-ter_manager') == 2, 'ksbprofile');
			} else {
				$form->removeField('national_sales_manager_email', 'ksbprofile');
			}
			// Toggle whether the application type field is required.
			if ($this->params->get('profile-require-app_type', 1) > 0) {
				$form->setFieldAttribute('application_type', 'required', $this->params->get('profile-require-app_type') == 2, 'ksbprofile');
			} else {
				$form->removeField('application_type', 'ksbprofile');
			}
			// Toggle whether the Spaix Team field is required.
			if ($this->params->get('profile-require-spaix_team', 1) > 0) {
				$form->setFieldAttribute('spaix_team', 'required', $this->params->get('profile-require-spaix_team') == 2, 'ksbprofile');
			} else {
				$form->removeField('spaix_team', 'ksbprofile');
			}
			// Toggle whether the Spaix Group field is required.
			if ($this->params->get('profile-require-spaix_group', 1) > 0) {
				$form->setFieldAttribute('spaix_group', 'required', $this->params->get('profile-require-spaix_group') == 2, 'ksbprofile');
			} else {
				$form->removeField('spaix_group', 'ksbprofile');
			}

			// Make the fields read only
			$form->setFieldAttribute('application_engineer_email', 'readonly', 'true', 'ksbprofile');
			$form->setFieldAttribute('regional_manager_email', 'readonly', 'true', 'ksbprofile');
			$form->setFieldAttribute('national_sales_manager_email', 'readonly', 'true', 'ksbprofile');
			$form->setFieldAttribute('application_type', 'readonly', 'true', 'ksbprofile');
			$form->setFieldAttribute('spaix_team', 'readonly', 'true', 'ksbprofile');
			$form->setFieldAttribute('spaix_group', 'readonly', 'true', 'ksbprofile');
		}

		// Backend profle edit/registration form
		elseif ($form->getName()=='com_users.registration' || $form->getName()=='com_users.user' )
		{		
			// Add the registration fields to the form.
			JForm::addFormPath(dirname(__FILE__).'/profiles');
			$form->loadFile('profile', false);
			
			// Toggle whether the application engineer field is required.
			if ($this->params->get('register-require-app_email', 1) > 0) {
				$form->setFieldAttribute('application_engineer_email', 'required', $this->params->get('register-require-app_email') == 2, 'ksbprofile');
			} else {
				$form->removeField('application_engineer_email', 'ksbprofile');
			}
			// Toggle whether the regional manager email field is required.
			if ($this->params->get('register-require-reg_manager', 1) > 0) {
				$form->setFieldAttribute('regional_manager_email', 'required', $this->params->get('profile-require-reg_manager') == 2, 'ksbprofile');
			} else {
				$form->removeField('regional_manager_email', 'ksbprofile');
			}
			// Toggle whether the territorial manager email field is required
			if ($this->params->get('register-require-ter_manager', 1) > 0) {
				$form->setFieldAttribute('national_sales_manager_email', 'required', $this->params->get('profile-require-ter_manager') == 2, 'ksbprofile');
			} else {
				$form->removeField('national_sales_manager_email', 'ksbprofile');
			}
			// Toggle whether the application type field is required.
			if ($this->params->get('register-require-app_type', 1) > 0) {
				$form->setFieldAttribute('application_type', 'required', $this->params->get('profile-require-app_type') == 2, 'ksbprofile');
			} else {
				$form->removeField('application_type', 'ksbprofile');
			}
			// Toggle whether the Spaix Team field is required.
			if ($this->params->get('register-require-spaix_team', 1) > 0) {
				$form->setFieldAttribute('spaix_team', 'required', $this->params->get('profile-require-spaix_team') == 2, 'ksbprofile');
			} else {
				$form->removeField('spaix_team', 'ksbprofile');
			}
			// Toggle whether the Spaix Group field is required.
			if ($this->params->get('register-require-spaix_group', 1) > 0) {
				$form->setFieldAttribute('spaix_group', 'required', $this->params->get('profile-require-spaix_group') == 2, 'ksbprofile');
			} else {
				$form->removeField('spaix_group', 'ksbprofile');
			}
		}			
	}

	function onUserAfterSave($data, $isNew, $result, $error)
	{
		$userId	= ArrayHelper::getValue($data, 'id', 0, 'int');

		if ($userId && $result && isset($data['ksbprofile']) && (count($data['ksbprofile'])))
		{
			try
			{
				$db = Factory::getDbo();
				$db->setQuery('DELETE FROM #__user_profiles WHERE user_id = '.$userId.' AND profile_key LIKE \'ksbprofile.%\'');
				$db->execute();

				$tuples = array();
				$order	= 1;
				foreach ($data['ksbprofile'] as $k => $v) {
					$tuples[] = '('.$userId.', '.$db->quote('ksbprofile.'.$k).', '.$db->quote(json_encode($v)).', '.$order++.')';
				}

				$db->setQuery('INSERT INTO #__user_profiles VALUES '.implode(', ', $tuples));
				$db->execute();
			}
			catch (JException $e) {
				$this->_subject->setError($e->getMessage());
				return false;
			}
		}

		return true;
	}

	/**
	 * Remove all user profile information for the given user ID
	 *
	 * Method is called after user data is deleted from the database
	 *
	 * @param	array		$user		Holds the user data
	 * @param	boolean		$success	True if user was succesfully stored in the database
	 * @param	string		$msg		Message
	 */
	function onUserAfterDelete($user, $success, $msg)
	{
		if (!$success) {
			return false;
		}

		$userId	= ArrayHelper::getValue($user, 'id', 0, 'int');

		if ($userId)
		{
			try
			{
				$db = Factory::getDbo();
				$db->setQuery(
					'DELETE FROM #__user_profiles WHERE user_id = '.$userId .
					" AND profile_key LIKE 'ksbprofile.%'"
				);

				$db->execute();
			}
			catch (JException $e)
			{
				$this->_subject->setError($e->getMessage());
				return false;
			}
		}

		return true;
	}


 }