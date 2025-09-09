<?php

$option = array(); //prevent problems

$option['driver'] = 'sqlsrv';            // Database driver name sqlsrv or mssql idk which
$option['host'] = 'ksbusa-sql01.ksbusa.com';    // Database host name
$option['user'] = 'KsbIncLive';       // User for database authentication
$option['password'] = '4415PPLive';   // Password for database authentication
$option['database'] = 'ksbsyte9';      // Database name
$option['prefix'] = 'rcs_';             // Database prefix (may be empty)

$db = JDatabaseDriver::getInstance($option);

/*
    "Infor_PDO_dsn" => "sqlsrv:Server=ksbusa-sql01.ksbusa.com;Database=ksbsyte9",
    "Infor_PDO_username" => "KsbIncLive",
    "Infor_PDO_password" => "4415PPLive",
 */

return $db;
