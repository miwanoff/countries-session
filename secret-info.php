<?php
require_once "functions.php";
if (isset($_SESSION['authorized']) && isset($_GET['login']) && $_GET['login'] == "admin") {

    include "db.php";
    include "header.php";
    $login = $_GET['login'];
    echo "<h2>Secret info for $login</h2>";
    include "footer.php";
} else {
    header("Location: index.php");
}