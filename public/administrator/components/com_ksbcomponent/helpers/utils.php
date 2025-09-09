<?php 

function convertWordToPdf($filePath){
    $outputDir = dirname($filePath);
    $config = require 'config.php';
    $sofficBin = escapeshellarg($config['soffice_bin']);
    $outputDirArg = escapeshellarg($outputDir);
    $fileArg = escapeshellarg($filePath);
    $cmd = "$sofficeBin --convert-to pdf --outdir $outputDirArg $fileArg";
    error_log($cmd);
    shell_exec($cmd);
    $pdfFilePath = str_replace('.docx','.pdf',$filePath);
    return $pdfFilePath;
}


?>