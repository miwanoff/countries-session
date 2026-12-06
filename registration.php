<?php
require_once "functions.php";
// include "header.php";
if (!empty($_SESSION['authorized'])) {
    header("Location: index.php");
    exit;
}

$user_form = '<form action="' . $_SERVER['PHP_SELF'] . '" method="post" name="autoForm" class="login-form">
<input type="text" name="login" placeholder="Input login">
<input type="password" name="pass" placeholder="Input password">
<input type="submit" value="Go" name="go">
</form>';

echo "<h2>Sign up</h2>";
if (! isset($_SESSION['authorized'])) {
    echo $user_form;
} else {
    echo "<p>" . "You are registered as " . $_SESSION['login'] . "</p>";
}