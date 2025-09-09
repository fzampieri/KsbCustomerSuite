<?php
/**
 * @package     Joomla.Site
 * @subpackage  Templates.protostar
 *
 * @copyright   Copyright (C) 2005 - 2020 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

/** @var JDocumentError $this */

$app = JFactory::getApplication();
$user = JFactory::getUser();

// Getting params from template
$params = $app->getTemplate(true)->params;

// Detecting Active Variables
$option = $app->input->getCmd('option', '');
$view = $app->input->getCmd('view', '');
$layout = $app->input->getCmd('layout', '');
$task = $app->input->getCmd('task', '');
$itemid = $app->input->getCmd('Itemid', '');
$format = $app->input->getCmd('format', 'html');
$sitename = htmlspecialchars($app->get('sitename'), ENT_QUOTES, 'UTF-8');

if ($task === 'edit' || $layout === 'form') {
    $fullWidth = 1;
} else {
    $fullWidth = 0;
}
$companyName = $params->get("companyname");

// Add JavaScript Frameworks
JHtml::_('bootstrap.framework');

// Logo file or site title param
if ($params->get('logoFile')) {
    $logo = '<img src="' . JUri::root() . $params->get('logoFile') . '" alt="' . $sitename . '" />';
} elseif ($params->get('sitetitle')) {
    $logo = '<span class="site-title" title="' . $sitename . '">' . htmlspecialchars($params->get('sitetitle')) . '</span>';
} else {
    $logo = '<span class="site-title" title="' . $sitename . '">' . $sitename . '</span>';
}
?>
<!DOCTYPE html>
<html lang="<?php echo $this->language; ?>" dir="<?php echo $this->direction; ?>">
<head>
    <meta charset="utf-8"/>
    <title><?php echo $this->title; ?> <?php echo htmlspecialchars($this->error->getMessage(), ENT_QUOTES, 'UTF-8'); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php // Use of Google Font ?>
    <?php if ($params->get('googleFont')) : ?>
        <link href="https://fonts.googleapis.com/css?family=<?php echo $params->get('googleFontName'); ?>"
              rel="stylesheet"/>
    <?php endif; ?>
    <link href="<?php echo $this->baseurl; ?>/templates/<?php echo $this->template; ?>/css/template.css" rel="stylesheet"/>
    <link href="<?php echo $this->baseurl; ?>/templates/<?php echo $this->template; ?>/css/custom.css" rel="stylesheet"/>

    <?php if ($app->get('debug_lang', '0') == '1' || $app->get('debug', '0') == '1') : ?>
        <link href="<?php echo JUri::root(true); ?>/media/cms/css/debug.css" rel="stylesheet"/>
    <?php endif; ?>
    <?php // If Right-to-Left ?>
    <?php if ($this->direction === 'rtl') : ?>
        <link href="<?php echo JUri::root(true); ?>/media/jui/css/bootstrap-rtl.css" rel="stylesheet"/>
    <?php endif; ?>
    <?php if (file_exists('templates/' . $this->template . '/css/user.css')) : ?>
        <link href="<?php echo $this->baseurl; ?>/templates/<?php echo $this->template; ?>/css/user.css"
              rel="stylesheet"/>
    <?php endif; ?>
    <link href="<?php echo $this->baseurl; ?>/templates/<?php echo $this->template; ?>/favicon.ico" rel="shortcut icon"
          type="image/vnd.microsoft.icon"/>
    <?php // Template color ?>
    <!--[if lt IE 9]><script src="<?php echo JUri::root(true); ?>/media/jui/js/html5.js"></script><![endif]-->
</head>
<body class="site <?php echo $option
    . ' view-' . $view
    . ($layout ? ' layout-' . $layout : ' no-layout')
    . ($task ? ' task-' . $task : ' no-task')
    . ($itemid ? ' itemid-' . $itemid : '')
    . ($params->get('fluidContainer') ? ' fluid' : '')
    . ($this->direction === 'rtl' ? ' rtl' : '');
?>">
<!-- Body -->
<div class="body" id="top">
    <!-- Header -->
    <header class="header ksb-header" role="banner">
        <div class="container-fluid header-container">
            <div class="header-inner clearfix">
                <div class="header-logo">
                    <a href="/">
                        <?php if ($params->get("sitetype") == "spareparts"): ?>
                            <img style="height:23px; object-fit:contain; max-width: none; width: unset" src="/templates/protostar-ksb/img/KSBSupremeServ_Logo_2D_White.svg"/>
                        <?php else: ?>
                            <img src="/templates/protostar-ksb/img/KSB_logo_white.png"/>
                        <?php endif; ?>
                    </a>
                </div>
                <div class="header-text-div">
                    <a class="brand" href="/">
                        <div class="header-title"><?php echo $params->get("sitetitle", "Resource Center"); ?></div>
                        <div class="header-subtitle">Sales Channel Partner Support Site</div>
                    </a>
                </div>
                <div class="header-position-0">
                </div>
            </div>
            <nav class="navigation" role="navigation">
                <div class="navbar pull-left">
                    <a class="btn btn-navbar collapsed" data-toggle="collapse" data-target=".nav-collapse">
                        <span class="element-invisible"><?php echo JTEXT::_('TPL_PROTOSTAR_TOGGLE_MENU'); ?></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </a>
                </div>
                <div class="nav-collapse">
                    <?php echo $this->loadRenderer('modules')->render('position-1', array('style' => 'none')); ?>
                </div>
            </nav>
        </div>
    </header>
    <div class="container">
        <div class="row-fluid">
            <?php
            $hideBody = false;
            if($this->error->getMessage() == JText::_('COM_USERS_ACTIVATION_TOKEN_NOT_FOUND')) {
                // Terrible kludge to address an unsolvable problem with our emailing system:
                // Verification links somehow get automatically clicked often (likely some email link scanner or
                // something) and a subsequent click by the user shows the COM_USERS_ACTIVATION_TOKEN_NOT_FOUND error
                // message. So, instead, hijack this error page to pretend the verification was successful.
                //
                // Side effect to the user experience: A user may have their account approved by an admin before they
                // actually verified their email. This might have the tiniest bit of confusion.
                $hideBody = true;
                echo "
                    <main id=\"content\" role=\"main\">
                        <h1>
                            Thank you.
                        </h1>
                        <p>
                            Your email address has been verified and your submission has been received at $companyName Please allow up to
                            3 business days for your account to be activated. A notification will sent to the email address you provided
                            when the account becomes active.
                        </p>
                        <p>
                            If you have any questions about this process, please contact
                            {$params->get('supportemail')}
                        </p>
                        <script>
                        document.title = \"Email verified\";
                        </script>
                    </main>
                ";
            }
            ?>
            <main id="content" role="main" <?php echo $hideBody ? 'hidden' : ''; ?>>
                <!-- Begin Content -->
                <h1 class="page-header"><?php echo JText::_('JERROR_LAYOUT_PAGE_NOT_FOUND'); ?></h1>
                <div class="well">
                    <div class="row-fluid">
                        <div class="span6">
                            <p>
                                <strong><?php echo JText::_('JERROR_LAYOUT_ERROR_HAS_OCCURRED_WHILE_PROCESSING_YOUR_REQUEST'); ?></strong>
                            </p>
                            <p><?php echo JText::_('JERROR_LAYOUT_NOT_ABLE_TO_VISIT'); ?></p>
                            <ul>
                                <li><?php echo JText::_('JERROR_LAYOUT_AN_OUT_OF_DATE_BOOKMARK_FAVOURITE'); ?></li>
                                <li><?php echo JText::_('JERROR_LAYOUT_MIS_TYPED_ADDRESS'); ?></li>
                                <li><?php echo JText::_('JERROR_LAYOUT_SEARCH_ENGINE_OUT_OF_DATE_LISTING'); ?></li>
                                <li><?php echo JText::_('JERROR_LAYOUT_YOU_HAVE_NO_ACCESS_TO_THIS_PAGE'); ?></li>
                            </ul>
                        </div>
                        <div class="span6">
                            <?php if ($format === 'html' && JModuleHelper::getModule('mod_search')) : ?>
                                <p><strong><?php echo JText::_('JERROR_LAYOUT_SEARCH'); ?></strong></p>
                                <p><?php echo JText::_('JERROR_LAYOUT_SEARCH_PAGE'); ?></p>
                                <?php $module = JModuleHelper::getModule('mod_search'); ?>
                                <?php echo JModuleHelper::renderModule($module); ?>
                            <?php endif; ?>
                            <p><?php echo JText::_('JERROR_LAYOUT_GO_TO_THE_HOME_PAGE'); ?></p>
                            <p><a href="<?php echo $this->baseurl; ?>/index.php" class="btn"><span class="icon-home"
                                                                                                   aria-hidden="true"></span> <?php echo JText::_('JERROR_LAYOUT_HOME_PAGE'); ?>
                                </a></p>
                        </div>
                    </div>
                    <hr/>
                    <p><?php echo JText::_('JERROR_LAYOUT_PLEASE_CONTACT_THE_SYSTEM_ADMINISTRATOR'); ?></p>
                    <blockquote>
                        <span class="label label-inverse"><?php echo $this->error->getCode(); ?></span> <?php echo htmlspecialchars($this->error->getMessage(), ENT_QUOTES, 'UTF-8'); ?>
                        <?php if ($this->debug) : ?>
                            <br/><?php echo htmlspecialchars($this->error->getFile(), ENT_QUOTES, 'UTF-8'); ?>:<?php echo $this->error->getLine(); ?>
                        <?php endif; ?>
                    </blockquote>
                    <?php if ($this->debug) : ?>
                        <div>
                            <?php echo $this->renderBacktrace(); ?>
                            <?php // Check if there are more Exceptions and render their data as well ?>
                            <?php if ($this->error->getPrevious()) : ?>
                                <?php $loop = true; ?>
                                <?php // Reference $this->_error here and in the loop as setError() assigns errors to this property and we need this for the backtrace to work correctly ?>
                                <?php // Make the first assignment to setError() outside the loop so the loop does not skip Exceptions ?>
                                <?php $this->setError($this->_error->getPrevious()); ?>
                                <?php while ($loop === true) : ?>
                                    <p><strong><?php echo JText::_('JERROR_LAYOUT_PREVIOUS_ERROR'); ?></strong></p>
                                    <p>
                                        <?php echo htmlspecialchars($this->_error->getMessage(), ENT_QUOTES, 'UTF-8'); ?>
                                        <br/><?php echo htmlspecialchars($this->_error->getFile(), ENT_QUOTES, 'UTF-8'); ?>
                                        :<?php echo $this->_error->getLine(); ?>
                                    </p>
                                    <?php echo $this->renderBacktrace(); ?>
                                    <?php $loop = $this->setError($this->_error->getPrevious()); ?>
                                <?php endwhile; ?>
                                <?php // Reset the main error object to the base error ?>
                                <?php $this->setError($this->error); ?>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <!-- End Content -->
            </main>
        </div>
    </div>
</div>
<!-- Footer -->
<footer class="footer" role="contentinfo">
    <?php if ($app->getMenu()->getActive()->alias == 'login'): ?>
        <img class="www-ring" src="/templates/protostar-ksb/img/www_ring_500x500.png" />
    <?php endif ?>
    <img src="/templates/protostar-ksb/img/Hall_RCS_Footer_1670.png" class="hof-footer-img" />
    <div class="footer-banner">
        <div>
            <div class="footer-tagline">	&#11166; Our technology. Your success.</div>
            <div class="footer-tagline-subtitle">Pumps &bull; Valves &bull; Service</div>
        </div>
        <div class="copyright">
            © <?=date("Y")?> <?=$companyName?> All rights reserved.
        </div>
    </div>
</footer>>
<?php if ($format === 'html') : ?>
    <?php echo $this->loadRenderer('modules')->render('debug', array('style' => 'none')); ?>
<?php endif; ?>
</body>
</html>
