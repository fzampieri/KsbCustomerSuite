<?php
/**
 * @package     Joomla.Site
 * @subpackage  com_users
 *
 * @copyright   Copyright (C) 2005 - 2020 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

JHtml::_('behavior.keepalive');
JHtml::_('behavior.formvalidator');

$app = JFactory::getApplication();
$params = $app->getTemplate(true)->params;
$sitetitle = $params->get("sitetitle", "Resource Center");

$companyName = $params->get("companyname");
?>

<?php if (isset($_GET['content']) && $_GET['content'] == 'privacy'): ?>
<script>document.title = 'Privacy Notice - KSB <?php echo $sitetitle; ?>';</script>
    <h1>Privacy Notice</h1>
    <p>The <?=$companyName?> <?php echo $sitetitle; ?> Site is an exclusive-use, permissions-based website portal designed for the purpose
        of providing information to KSB Manufacturer Representatives, Authorized Dealers, and KSB associates. Much of
        the information on the Site cannot be found on public-facing websites, including ksb.com nor ksb.us.com. The
        <?php echo $sitetitle; ?> contains public, private, confidential, and strictly confidential information. Site Users are
        required to take the appropriate level of security and protections for the content presented and available for
        download. Access to the Site is controlled by <?=$companyName?> Any User account or access may be terminated at the
        discretion of <?=$companyName?>, at any time, without prior notice. Additionally, if employment with KSB or a KSB
        authorized Representative ends, your permission to visit and/or use the website is immediately and effectively
        withdrawn, regardless of any active credentials by which Site access is possible. Any user who visits the
        <?php echo $sitetitle; ?> without proper, active permission is subject to any and all applicable policy and legal
        applications.</p>
    <p>KSB respects your privacy. <?=$companyName?> will never sale or share User or Account information to a third party for
        the purpose of solicitation or any reason. (KSB may use your contact information to provide notifications
        related to the Site to its Users, as needed. To improve the content and layout of the <?php echo $sitetitle; ?>, <?=$companyName?>
        may collect User information. Primarily, data is viewed in aggregate to better leverage and improve the Site
        content and navigation processes. <?=$companyName?> uses Google Analytics which provides Site usage information, such
        as pages viewed and links clicked. The full details of how Google Analytics tracks and uses information is
        available through this link: <a href="https://policies.google.com/technologies/partner-sites">https://policies.google.com/technologies/partner-sites</a>.</p>
    <br/>
    <a href="/">Go Back</a>
<?php
    return;
endif
?>
<p class="login-bookmark-me">For convenient access, make sure to bookmark this page.</p>

<div class="login<?php echo $this->pageclass_sfx; ?>">
	<?php if ($this->params->get('show_page_heading')) : ?>
		<div class="page-header">
			<h1>
				<?php echo $this->escape($this->params->get('page_heading')); ?>
			</h1>
		</div>
	<?php endif; ?>

	<form action="<?php echo JRoute::_('index.php?option=com_users&task=user.login'); ?>" method="post" class="form-vertical well">
        <h1 style="color:black" class="login-description">
            Sign-In
        </h1>
		<fieldset>
            <div class="control-group">
                <div class="control-label">
                    <label id="username-lbl" for="username" class="required">
                        Email Address
                    </label>
                </div>
                <div class="controls">
                    <input type="text" name="username" id="username" value="" class="required validate-email" size="25" required="required" aria-required="true" autofocus="" aria-invalid="true">
                </div>
            </div>

            <div class="control-group">
                <div class="control-label">
                    <label id="password-lbl" for="password" class="required">
                        Password
                    </label>
                </div>
                <div class="controls">
                    <input type="password" name="password" id="password" value="" class="required" size="25" maxlength="99" required="required" aria-required="true">	</div>
            </div>
			<?php if ($this->tfa) : ?>
				<?php echo $this->form->renderField('secretkey'); ?>
			<?php endif; ?>
			<?php if (JPluginHelper::isEnabled('system', 'remember')) : ?>
				<div class="control-group" style="display:flex; align-items: center">
                    <div class="controls">
                        <input id="remember" type="checkbox" name="remember" class="inputbox" value="yes" style="margin-top: 0; vertical-align: top; margin-right: 5px;"/>
                    </div>
					<div class="control-label">
						<label for="remember" style='font-weight: normal'>
                            Keep me signed in (don't use on shared computers)
						</label>
					</div>

				</div>
			<?php endif; ?>
			<div class="control-group">
				<div class="controls">
					<button type="submit" class="btn btn-primary validate">
                        Access
					</button>
				</div>
			</div>
			<?php $return = $this->form->getValue('return', '', $this->params->get('login_redirect_url', $this->params->get('login_redirect_menuitem'))); ?>
			<input type="hidden" name="return" value="<?php echo base64_encode($return); ?>" />
			<?php echo JHtml::_('form.token'); ?>
		</fieldset>
        <div style="text-align: right">
            <a href="<?php echo JRoute::_('index.php?option=com_users&view=reset'); ?>">
		        Forgot password?
            </a>
        </div>
        <br/>
        <div>
            By continuing, you agree to <?=$companyName?>'s <a href="<?php echo JRoute::_('index.php?option=com_users&view=login&content=privacy'); ?>">Privacy Notice</a>.
        </div>
        <hr />
        <div style="color: grey">New to the KSB <?php echo $sitetitle; ?>?</div>
        <div class="control-group">
            <div class="controls">
                <a class="btn" href="<?php echo JRoute::_('index.php?option=com_users&view=registration'); ?>">
                    Request Access
                </a>
            </div>
        </div>
	</form>
</div>

