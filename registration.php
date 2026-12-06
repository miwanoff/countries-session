<?php
require_once "functions.php";

if (! empty($_SESSION['authorized'])) {
    header("Location: index.php");
    exit;
}

if (isset($_POST["go"])) {
    $login    = trim($_POST["login"]); 
    $password = trim($_POST["password"]); 
    add_user($login, $password); 
    header("Location: index.php");
    exit;
}

$user_form = '<form action="' . htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') . '" method="post" name="autoForm" class="login-form">
<input type="text" name="login" placeholder="Input login">
<input type="password" name="password" placeholder="Input password">
<input type="submit" value="Go" name="go">
</form>
<div id="massage"></div>';
include "header.php";
echo "<h2>Sign up</h2>";
echo $user_form;
include "footer.php";