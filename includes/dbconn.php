<?php
    $dbuser="root";
    $dbpass="";
    $host="localhost";
    $db="hostelmsphp";
$mysqli = new mysqli($host, $dbuser, $dbpass, $db);
if ($mysqli->connect_error) {
    die('DB Connection Error (' . $mysqli->connect_errno . ') ' . $mysqli->connect_error);
}
error_log("DB connected successfully to hostelmsphp");

?>