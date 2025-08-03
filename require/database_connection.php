<?php

    require_once("database_settings.php");

    mysqli_report(false);

    $connection = mysqli_connect($host_name,$user_name, $password, $dbname);


    if (mysqli_errno($connection)) {

        echo "Connection Erorr". mysqli_error($connection);
    }


?>