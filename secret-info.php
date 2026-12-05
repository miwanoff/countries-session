<?php
require_once "functions.php";

$login = $_SESSION['login'];
if (!empty($_SESSION['authorized']) && check_admin($login)) {

    include "db.php";
    include "header.php";  
    echo "<h2>Secret info for $login</h2>";
    include "footer.php";
} else {
    header("Location: index.php");
}