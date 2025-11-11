<?php
// Create an array with categories and expenses.
$expenses =[
    "food" => 1200,
    "Transport" => 800,
    "Entertainment" => 500,
    "Utilities" => 1500,
    "Others" => 400
];
echo "<pre>";
print_r($expenses);
echo "</pre>";
echo "<br>";
// Use array functions like array_push, array_pop, array_merge, and array_sum.
$fruits = ["Apple", "Banana", "Mango", "Orange", "Grapes"];
echo "<pre>";
print_r($fruits);
echo "</pre>"."<br>";
// array_push
array_push($fruits,"Jackfruits", "Lichi");
echo "<pre>";
print_r($fruits)."<br>";
echo "</pre>"."<br>";
// array_pop
array_pop($fruits);
echo "<pre>";
print_r($fruits)."<br>";
echo "</pre>"."<br>";
// array_merge
$a1 =["Apple", "Banana"];
$a2 =["Mango", "Orange"];
echo "<pre>";
print_r(array_merge($a1,$a2));
echo "</pre>"."<br>";
// array_sum
$a =[15,25,35];
echo array_sum($a);
echo "<br>";
// Convert a string of expenses to array (explode) and back to string (implode).

$expenseString = "1200,800,500,1500,400";
$expenseArray = explode(" ", $expenseString);
echo "<pre>";
print_r($expenseArray);
echo "</pre>"."<br>";
// Use string functions like strtoupper, strlen, substr, and str_replace.
$message = "Hello world";
echo strtoupper($message)."<br>";
echo strlen($message)."<br>";
echo substr($message,6)."<br>";
echo str_replace("world","Bangladesh",$message)."<br>";
// Create a file named expenses.txt and write your expense data into it.
$file = fopen("expenses.txt",'w');
fwrite($file,"Hello laravel");







?>