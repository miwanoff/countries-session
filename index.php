<?php
require_once "functions.php";
include "header.php";

if (isset($_SESSION['authorized'])) {
    $autorized = $_SESSION['authorized'];
} else { 
    $autorized = false;
}

if (! $autorized) { 
    //echo $user_form;
    echo "<a href='login.php'>Sign in</a>";
    //echo "<a href='registration.php'>Sign up</a>";
} else {
    echo "Hello, {$_SESSION['login']} ";
    // if (check_admin($login, $password)) {
    //     echo "<a href='secret-info.php?login=$login'>Захищена інформація</a>";
    // }
    echo "<a href='logout.php'>Logout</a>";
}

$str_form_sort = '<h3>Сортувати по:</h3>
<form action="index.php" method="post" name="sort_form">
    <select name="sort" id="sort" size="1">
        <option value="name">назва країни</option>
        <option value="capital">столиця</option>
        <option value="area">площа</option>
        <option value="population">середнє населення</option>
    </select>
    <input type="submit" name="gosort" value="OK">
</form>';
echo $str_form_sort; 
$sort_countries = out_arr();
if (isset($_POST['gosort'])) {
    $how_to_sort = $_POST['sort']; 
    sorting($how_to_sort); 
    $sort_countries = out_arr(); 
    //print_r($sort_countries);   

}
for ($i = 0; $i < count($sort_countries); $i++) {
    echo $sort_countries[$i];
}

$str_form_search = "
<div class=\"container\">
    <h3>Search:</h3>
    <form name='searchForm' action='index.php' method='post' onSubmit='return overify_login(this);'>
        <input type='text' name='search' class='form-control'>
        <input type='submit' name='gosearch' value='Confirm' class='btn btn-secondary my-2'>
        <input type='reset' name='clear' value='Reset' class='btn btn-secondary my-2'>
    </form>
</div>";

echo $str_form_search;

if (isset($_POST['gosearch'])) {
    $data = test_input($_POST['search']); 
    $out  = out_search($data); 
    
    // виклик функції out_arr() з action.php для отримання массиву
    if (count($out) > 0) {
        foreach ($out as $row) { //вывод массива построчно
            echo $row;
        }
    } else // если нет данных
    {
        echo "Nothing found...";
    }
}

include "footer.php";