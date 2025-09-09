<?php
use Illuminate\Database\Capsule\Manager as Capsule;
use Illuminate\Database\Connection;

function getDb($database)
{
    $Infor_PDO_dsn = "sqlsrv:Server=ksbusa-sql01.ksbusa.com;Database=$database";
    $Infor_PDO_username = "KsbIncLive";
    $Infor_PDO_password = "4415PPLive";

    // overridable in Joomla global config settings
    $params = JComponentHelper::getParams('com_ksbcomponent');
    if ($params->get('infor_dsn')) {
        $Infor_PDO_dsn = $params->get('infor_dsn');
        $Infor_PDO_username = $params->get('infor_username');
        $Infor_PDO_password = $params->get('infor_password');
    }

    $inforDb = new PDO($Infor_PDO_dsn, $Infor_PDO_username, $Infor_PDO_password);
    $inforDb->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    return $inforDb;
}

// Capsule is a database tool for building SQL queries with SQL. Alternative to
// the basic PDO object
function getInforCapsuleConnection(): Connection {
    $capsule = new Capsule;
    $params = JComponentHelper::getParams('com_ksbcomponent');
    //sqlsrv:Server=host.docker.internal,1434;Database=ksbsyte9;LoginTimeout=5;Encrypt=Yes;TrustServerCertificate=Yes
    $host = "ksbusa-sql01.ksbusa.com";
    $port = "1433";
    $database = "ksbsyte9";
    $username = "KsbIncLive";
    $password = "4415PPLive";

    if ($params->get('infor_dsn')) {
        $dsn = $params->get('infor_dsn');
        $username = $params->get('infor_username');
        $password = $params->get('infor_password');

        preg_match('/Server=([^;,]+)(?:,(\d+))?/', $dsn, $matches);
        $host = $matches[1] ?? null;
        $port = $matches[2] ?? null;
    }
    $capsule->addConnection([
        'driver' => 'sqlsrv',
        'host' => $host,
        'port' => $port,
        'database' => $database,
        'username' => $username,
        'password' => $password,
        'charset' => 'utf8',
        'collation' => 'utf8_unicode_ci',
        'prefix' => '',
    ]);
    return $capsule->getConnection();
}
