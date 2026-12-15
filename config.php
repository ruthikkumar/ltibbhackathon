<?php

session_start();

$host = "mysqldb"; /* Host name */
$user = "root"; /* User */
$password = "admin123"; /* Password */
$dbname = "customers"; /* Database name */

//$host = getenv('DB_HOST');
//$port = getenv('DB_PORT');
//$user = getenv('DB_USER');
//$password = getenv('DB_PASSWORD');
//$dbname = getenv('DB_NAME');

$con = mysqli_connect($host, $user, $password,$dbname);
// Check connection
if (!$con) {
 die("Connection failed: " . mysqli_connect_error());
}
