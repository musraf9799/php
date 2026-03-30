<?php
// $a=10;
// $b=10;
// $c="10";
// $d=5;
// //  var_dump($a==$c);

//  var_dump($a===$c);

//  var_dump($a!=$d);
?>

<!-- <?php
// $name = "musraf dewra";
// $selery = "10000";
// define ("Bonas",2000);
// $total = $selery + Bonas;
// echo  "$name:" . $name . "<br>";
// echo  "$selery:" . $selery . "<br>";
// echo  "Bonas:" . Bonas . "<br>";
// echo  "$total:" . $total . "<br>";

// $name = "rahul";
// $marks = "80" ;
// define ("Bonas", 20);
// $total = $marks + Bonas;
// echo "$name: " . $name . "<br>";
// echo "$marks: " . $marks . "<br>";
// echo "Bonas: " . Bonas . "<br>";
// echo "$total: " . $total . "<br>";   

// ?> -->


<?php
$name = "rahul";
$marks = 80;

define("BONUS", 20); // constant, note: $ nahi lagta

$total = $marks + BONUS;

echo "Name: " . $name . "<br>";
echo "Marks: " . $marks . "<br>";
echo "Bonus: " . BONUS . "<br>";
echo "Total: " . $total . "<br>";
?>