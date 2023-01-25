<?php
require_once "./vendor/autoload.php";

//  Initialize MySQL Database
$DBA = new \Tina4\DataMySQL(
    "localhost:competition_entries_db",
    "kwanda",
    "root",
    "d/m/Y"
);

$config = new \Tina4\Config();
\Tina4\Initialize();
echo new \Tina4\Tina4Php($config);
