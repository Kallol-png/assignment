<?php
define("Name","App");
define("Name2","Author");
// using echo
echo Name;
echo"<br>";
echo Name2;
echo"<br>";
// using print
print Name;
echo"<br>";
print Name2;
echo"<br>";
// using print
$Name= "App";
$Name2 = "Author";
printf(" %s, %s", $Name,$Name2);
echo"<br>";
// variables for food, transport, and other expenses.

$food = 800;
$transport = 400;
$other = 1200;

echo "food expense ".$food."<br>";
echo "transport expense ".$transport."<br>";
echo "other expense ".$other."<br>";
// Calculate total and average expense.
$total = $food + $transport + $other;
$average = $total/3;

echo "total expense ".$total."<br>";
echo "average expense ".$average."<br>";

// If total > 1000, show “Budget Exceeded”, else “Within Budget”.
$total = 2400;
if($total>1000){
echo "Budget Exceeded";
}else{
echo "Within Budget";
}
echo"<br>";
// Use ternary for expense range message.
$total = 2400;
$expense = ($total>1000)? "Budget Exceeded" : "Within Budget";
echo "ternary expense " .$expense."<br>";
// Use switch case for expense range message.
$total = 1500;
switch($total){
    case ($total<1000) :
        echo "Low expense";
        break;
    case ($total>1000 && $total<2000) :
        echo "Medium expense";
        break;
    default:{
       echo "High expense";
       break;
    }
}
echo"<br>";
// Write a function to calculate total expense.
function calculateTotalExpense($food, $transport, $other){
    $total = $food + $transport + $other;
    return $total;
}
echo calculateTotalExpense(800,400,1000);
echo"<br>";
// another function to check the budget and show the result.

function checkBudget($total, $budget){
if($total>$budget){
    echo "Over budget";
}elseif($total==$budget){
    echo "Perfect! you can meet your expense";
}else{
    echo "Within Budget! You saved some money.";
}
}
checkBudget(2500,2500);





?>