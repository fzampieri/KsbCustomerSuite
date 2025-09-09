<?php
defined('_JEXEC') or die;

// Load React bundle
$document = Jfactory::getDocument();

$document->addScript("/media/com_ksbcomponent/js/react-app.js");
$document->addScriptOptions('com_ksbcomponent', ['view' => $this->getName()]);

?>

<div id="joomla-react-root"></div>
