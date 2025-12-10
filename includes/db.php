<?php
// Database connection - change credentials as needed
$DB_HOST = '127.0.0.1';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'carpool';

$cn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if($cn->connect_errno){
    die("Failed to connect to MySQL: (" . $cn->connect_errno . ") " . $cn->connect_error);
}
$cn->set_charset('utf8mb4');
?>