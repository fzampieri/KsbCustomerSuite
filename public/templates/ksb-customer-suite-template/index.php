<?php
/**
 * @package     Joomla.Site
 * @subpackage  Templates.protostar
 *
 * @copyright   Copyright (C) 2005 - 2020 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

/** @var JDocumentHtml $this */

$app = JFactory::getApplication();
$user = JFactory::getUser();

if ($app->getMenu()->getActive()) {
    $menuAlias = $app->getMenu()->getActive()->alias;
} else {
    $menuAlias = null;
}
// Output as HTML5
$this->setHtml5(true);

// Getting params from template
$params = $app->getTemplate(true)->params;

// Detecting Active Variables
$option = $app->input->getCmd('option', '');
$view = $app->input->getCmd('view', '');
$layout = $app->input->getCmd('layout', '');
$task = $app->input->getCmd('task', '');
$itemid = $app->input->getCmd('Itemid', '');
$sitename = htmlspecialchars($app->get('sitename'), ENT_QUOTES, 'UTF-8');

if ($task === 'edit' || $layout === 'form') {
    $fullWidth = 1;
} else {
    $fullWidth = 0;
}


// Add JavaScript Frameworks
JHtml::_('bootstrap.framework');
JHtml::_('jquery.framework');

// Add template js
JHtml::_('script', 'template.js', array('version' => 'auto', 'relative' => true));
JHtml::_('script', 'jquery-ui.min.js', array('version' => 'auto', 'relative' => true));

// Add html5 shiv
JHtml::_('script', 'jui/html5.js', array('version' => 'auto', 'relative' => true, 'conditional' => 'lt IE 9'));

// Add Stylesheets
JHtml::_('stylesheet', 'template.css', array('version' => 'auto', 'relative' => true));
JHtml::_('stylesheet', 'custom.css', array('version' => 'auto', 'relative' => true));
JHtml::_('stylesheet', 'jquery-ui.min.css', array('version' => 'auto', 'relative' => true));
// Use of Google Font
if ($this->params->get('googleFont')) {
    $font = $this->params->get('googleFontName');

    // Handle fonts with selected weights and styles, e.g. Source+Sans+Condensed:400,400i
    $fontStyle = str_replace('+', ' ', strstr($font, ':', true) ?: $font);

    JHtml::_('stylesheet', 'https://fonts.googleapis.com/css?family=' . $font);

}

// Template color
if ($this->params->get('templateColor')) {
    $this->addStyleDeclaration('
	body.site {
		border-top: 3px solid ' . $this->params->get('templateColor') . ';
		background-color: ' . $this->params->get('templateBackgroundColor') . ';
	}
	a {
		color: ' . $this->params->get('templateColor') . ';
	}
	.nav-list > .active > a,
	.nav-list > .active > a:hover,
	.dropdown-menu li > a:hover,
	.dropdown-menu .active > a,
	.dropdown-menu .active > a:hover,
	.nav-pills > .active > a,
	.nav-pills > .active > a:hover,
	.btn-primary {
		background: ' . $this->params->get('templateColor') . ';
	}');
}

// Check for a custom CSS file
JHtml::_('stylesheet', 'user.css', array('version' => 'auto', 'relative' => true));

// Check for a custom js file
JHtml::_('script', 'user.js', array('version' => 'auto', 'relative' => true));

// Load optional RTL Bootstrap CSS
JHtml::_('bootstrap.loadCss', false, $this->direction);

// Adjusting content width
$position7ModuleCount = $this->countModules('position-7');
$position8ModuleCount = $this->countModules('position-8');

if ($position7ModuleCount && $position8ModuleCount) {
    $span = 'span6';
} elseif ($position7ModuleCount && !$position8ModuleCount) {
    $span = 'span9';
} elseif (!$position7ModuleCount && $position8ModuleCount) {
    $span = 'span9';
} else {
    $span = 'span12';
}
?>
<!DOCTYPE html>
<html lang="<?php echo $this->language; ?>" dir="<?php echo $this->direction; ?>">
<head>
    <?php if ($_SERVER['SERVER_NAME'] == 'ksbresourcecenter-dev.com'): ?>
    <meta name="robots" content="noindex"/>
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-9HJNGXM077"></script>
    <?php else: ?>
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-C88EW4SRN6"></script>
    <?php endif ?>

    <meta name="viewport" content="width=1024"/>
    <jdoc:include type="head"/>

    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }

        gtag('js', new Date());

        gtag('config', 'G-9HJNGXM077');
    </script>

    <style>
        <?php if ($menuAlias == 'login'): ?>
        .rstbox {
            display: none;
        }

        <?php endif ?>
    </style>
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
        <?php if ($menuAlias == "failure-report-form-online"): ?>
            <?php require __DIR__ . "/supremeserv_header.php" ?>
        <?php else: ?>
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
                        <a class="brand" href="<?php echo $this->baseurl; ?>/">
                            <div class="header-title"><?php echo $params->get("sitetitle", "Resource Center"); ?></div>
                            <?php if ($params->get("sitetype") == "resourcecenter-canada"): ?>
                            <img src="/templates/protostar-ksb/img/maple_leaf.png" alt="Maple Leaf" class="maple-leaf"/>
                            <?php endif; ?>
                            <?php if ($params->get("sitesubtitle")) : ?>
                            <div class="header-subtitle"><?php echo $params->get("sitesubtitle"); ?></div>
                            <?php endif; ?>
                            <?php if ($this->params->get('sitedescription')) : ?>
                                <?php echo '<div class="site-description">' . htmlspecialchars($this->params->get('sitedescription'), ENT_COMPAT, 'UTF-8') . '</div>'; ?>
                            <?php endif; ?>
                        </a>
                    </div>
                    <div class="header-position-0">
                        <jdoc:include type="modules" name="position-0" style="none"/>
                    </div>
                </div>
                <?php if ($this->countModules('position-1')) : ?>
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
                            <jdoc:include type="modules" name="position-1" style="none"/>
                        </div>
                    </nav>
                <?php endif; ?>
            </div>
        <?php endif ?>
    </header>

    <div class="container<?php echo($params->get('fluidContainer') ? '-fluid' : ''); ?>">

        <jdoc:include type="modules" name="banner" style="xhtml"/>
        <div class="row-fluid">
            <?php if ($position8ModuleCount) : ?>
                <!-- Begin Sidebar -->
                <div id="sidebar" class="span3">
                    <div class="sidebar-nav">
                        <jdoc:include type="modules" name="position-8" style="xhtml"/>
                    </div>
                </div>
                <!-- End Sidebar -->
            <?php endif; ?>
            <main id="content" role="main" class="<?php echo $span; ?>">
                <!-- Begin Content -->
                <jdoc:include type="modules" name="position-3" style="xhtml"/>
                <jdoc:include type="message"/>
                <jdoc:include type="component"/>
                <div class="clearfix"></div>
                <jdoc:include type="modules" name="position-2" style="none"/>
                <!-- End Content -->
            </main>
            <?php if ($position7ModuleCount) : ?>
                <div id="aside" class="span3">
                    <!-- Begin Right Sidebar -->
                    <jdoc:include type="modules" name="position-7" style="well"/>
                    <!-- End Right Sidebar -->
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<!-- Footer -->
<footer class="footer" role="contentinfo">
    <?php if ($menuAlias == 'login'): ?>
        <img class="www-ring" src="/templates/protostar-ksb/img/www_ring_500x500.png"/>
    <?php endif ?>
    <img src="/templates/protostar-ksb/img/Hall_RCS_Footer_1670.png" class="hof-footer-img"/>
    <div class="footer-banner">
        <div>
            <img src="/templates/protostar-ksb/img/OTYS_Banner_White.png" alt="Our technology. Your success." class="otys-img">
        </div>
        <div class="copyright">
            © <?=date("Y")?> <?=$params->get('companyname')?>. All rights reserved.
        </div>
    </div>
</footer>
<jdoc:include type="modules" name="debug" style="none"/>
</body>
</html>
