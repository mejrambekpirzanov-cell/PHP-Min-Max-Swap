
<?php

$array = [1, 0, 6, 9, 4, 5, 2, 3, 8, 7];

// Сохраняем исходный массив
$original_array = $array;

// Инициализация переменных
$min = $array[0];
$max = $array[0];

$min_index = 0;
$max_index = 0;

// Поиск минимального и максимального элементов
foreach ($array as $key => $value) {

    if ($value < $min) {
        $min = $value;
        $min_index = $key;
    }

    if ($value > $max) {
        $max = $value;
        $max_index = $key;
    }
}

// Вывод найденных значений
echo "Минимальное значение: $min, индекс: $min_index<br>";
echo "Максимальное значение: $max, индекс: $max_index<br><br>";

// Вывод исходного массива
echo "Исходный массив:<br>";
print_r($original_array);

echo "<br><br>";

// Обмен элементов местами
$temp = $array[$min_index];

$array[$min_index] = $array[$max_index];

$array[$max_index] = $temp;

// Вывод измененного массива
echo "<br>Массив после обмена:<br>";
print_r($array);

?>
