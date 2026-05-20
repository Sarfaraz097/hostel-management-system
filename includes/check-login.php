<?php
function check_login()
{
    error_reporting(E_ALL);
    if (!isset($_SESSION['id']) || strlen($_SESSION['id']) == 0) {
        error_log("check_login: No session ID, redirecting. Session: " . print_r($_SESSION, true));
        $host = $_SERVER['HTTP_HOST'];
        $uri  = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
        $extra = "index.php";
        $_SESSION["id"] = "";
        header("Location: http://$host$uri/$extra");
        exit();
    }
    error_log("check_login: Session valid for ID=" . $_SESSION['id']);
}

?>