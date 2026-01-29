<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<!-- <form action="" method="post">

<input type="text" name="num" placeholder="Введите искоиое число">
<input type="submit" placeholder="!!!ИСКАТЬ!!!">

</form> -->
    <?php

$arr = [10, 54, 2];
print_r($arr);
foreach($arr as $key => $value)
    {
        echo "<br>$value";
    }
echo "<br>|";



// // unset($arr[1]); //Удаление элемента массива;
// // $arr = array_values($arr); //Обновляю значения в массиве;
// // foreach($arr as $key => $value)
// //     {
// //         echo "<br>$value";
// //     }
// // echo "<br>|";



// sort($arr); //Сортирую массив в порядке возрастания;
// foreach($arr as $key => $value)
//     {
//         echo "<br>$value";
//     }
// echo "<br>|";

// rsort($arr);
// foreach($arr as $key => $value)
//     {
//         echo "<br>$value";
//     }
// echo "<br>|";


$arr1 = ['fdf', 'fdf', 'lglg;'];


$arr[count($arr)+1] = random_int(1, 10);
shuffle($arr);
foreach($arr as $key => $val)
    {
        echo "<br>$val";
    }
echo "<br>|<br>";
$arr2 = array_merge($arr, $arr1);
foreach($arr2 as $key => $val)
    {
        echo "<br>$val";
    }
// if(in_array($_POST['num'], $arr)==true) // in_array - ищет в массиве заданое число.
//     {

//     echo "Ваше число: $_POST есть в базе данных!";

//     }
//     else
//         {
//     echo "Ваше число: $_POST не наблюдается в базе данных!";
//         }
// ?>

</body>
</html>

