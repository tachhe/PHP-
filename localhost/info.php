<?php


if(strlen($_POST['password']) < 6)
    {
        foreach($_POST as $key => $value)
            {
                echo "<p>$value</br>";
            }
        
    }
    else
    {
        header('location: index.php');
    }


?>