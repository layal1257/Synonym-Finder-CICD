<?php
$config = require '/etc/synonyms-db.php';

$conn = new mysqli(
    $config['host'],
    $config['user'],
    $config['password'],
    $config['database']
);

$conn->set_charset("utf8mb4");