<?php
require __DIR__ . '/core/Database.php';
require __DIR__ . '/core/Artikel.php';

$db = new Database('localhost', 'root', '', 'db_uas_web2');
$db->initializeSchema();
$artikelModel = new Artikel($db);
