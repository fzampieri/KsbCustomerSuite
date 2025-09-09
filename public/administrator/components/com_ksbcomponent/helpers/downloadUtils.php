<?php 
// $vendorDir = dirname(__DIR__,4).'/components/com_ksbcomponent/vendor/autoload.php';
// $processorDir = dirname(__DIR__,4) .'/components/com_ksbcomponent/KsbSqlTemplates/KsbSqlTemplateProcessor.php';
// require_once $vendorDir;
// require_once $processorDir;

JLoader:: import('/vendor/autoload', JPATH_COMPONENT);
JLoader:: import('/KsbSqlTemplates/KsbSqlTemplateProcessor', JPATH_COMPONENT);
JLoader:: import('/helpers/config.php', JPATH_COMPONENT_ADMINISTRATOR);

use PhpOffice\PhpWord\Exception\CopyFileException;
use PhpOffice\PhpWord\Exception\CreateTemporaryFileException;


// echo( "In download Utils");
function downloadFile($template_type, $useTestDb, $identifier, $debugOn)
{

   
    $processor = getTemplateProcessor($identifier, $template_type, $useTestDb);
    
    if($debugOn ?? false)
    {
        $processor -> debugOn();
    }

    // $processor -> debugOn();
    $filePath = $processor->generateToFile();
    // print_r($filePath);
    $fileName = basename($filePath);
    $mimeType = mime_content_type($filePath);

    ob_clean();
    header("Content-Disposition: attachment; filename=\"{$fileName}\"");
    header("Content-Type: $mimeType");
    readfile($filePath);
    unlink($filePath);
    return;
}
?>
