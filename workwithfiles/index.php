<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    session_start(); //Запускаем сессию в самом начале PHP кода;
    $filename = "text.txt";
    // $file = fopen($filename, "a");

    // fwrite($file, "MyText\n");

    // fclose($file);

    $file = fopen($filename, "r");

    $content = fread($file, filesize($filename));

    fclose($file);
    echo "<pre>".$content."</pre>";

    //file_put_contents("a.txt", "HEY JOE") //Быстро помещаем текст в файл;
    //echo file_get_contents("a.txt"); //Быстро выводим тескт из файла;

    //echo file_exists("a.txt"); //Проверяем наличие файла;
    //rename('a.txt', 'aa.txt');
    //unlink('a.txt'); //Удаляем файл;
    //echo __FILE__; //Информация о текущем файле;
    //echo fileperms(__FILE__); //Проверяем уровень прав файла;
    //chmod(__FILE__, 0777); //Меняем права файла;

    //phpinfo();
    // echo "<pre>";
    // print_r($_SERVER);
    // echo "</pre>";


    // $message = "!!!HELLO PHP!!!";
    // $to = "Ivanyusha1@gmail.com";
    // $from = "Ex@gmail.com";
    // $subject = "Them of message";




// КУКИ/СЕССИЯ

$user = "IVAN";
setcookie("user_name", $user, time() + 15); //Добавляем куки, чтобы его удалить надо время не добавить, а отнять;
print_r($_COOKIE);

echo($_COOKIE["user_name"]);

$_SESSION['user_name'] = "IVAN-PROGRAMMER"; //Добавляем элемент в массив сессии; 
echo $_SESSION["user_name"]; //Вывожу элемент из массива сессии;
unset($_SESSION['user_name']); //Удаляю элемент из сессии;
session_destroy(); //Полностью вырубаю сессию;

    ?>
</body>
</html>