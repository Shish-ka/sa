<?php
error_reporting(E_ALL);
ini_set('display_errors', 'on');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $words = ["red" => "красный", "blue" => "синий", "green" => "зеленый"];
    foreach ($words as $word) {
        echo $word.'<br>';
    };
    var_dump($words);
    echo '<br>';

    function hello($name) {
    echo "Hello $name<br>";
    };
    hello('CSS');

    function hello2(...$names) {
        foreach ($names as $name) {
        echo "Hello $name<br>";
    };
    
    };
    hello2('C#', 'JS');

    function m($a, $b, $dd) {
        if($dd($b)){
            return $a/$b;
        }
        return 'Деление на ноль';
    };
    $del = function($num) {
        return $num != 0;
    };
    echo m(6, 2, $del).'<br>';

    $number = 89;
    $showNumber = function() use($number)
    {
        echo $number;
    };
    $showNumber();

    if(isset($num)){
        echo $num;
    };
    echo '<br>';




    
    class Person {
        // public $name, $age;
        private $name, $age;

        function __construct($name, $age) {
            $this->name = $name;
            $this->age = $age;
        }

        function message() {
            if($this->age()){
              return $this->name.' '.$this->age;  
            } else {
                return 'Нет 18 лет';
            }
        }
        function age() {
            return $this->age < 18 ? false : true;
        }
        function getAge() {
            return $this->age;
        }
    };

    // $chel = new Person;
    // $chel -> name = 'Tom';
    // $chel -> age = '25';
    $chel = new Person('Tom', 25);
    echo $chel -> message();
    echo '<br>';
    $chel2 = new Person('Bob', 16);
    echo $chel2 -> message();
    echo '<br>';
    echo $chel2 -> getAge();


    // var_dump($chel->name);



    ?>
</body>
</html>