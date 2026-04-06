<?php
$name="musraf";
$marks="100";
define("Bons",10);
for($i =0; $i <=5;$i++){
$total=$marks+Bons;

echo "Name:" .$name."<br>";
echo "Marks:" .$marks."<br>";
echo "Bons:" .Bons."<br>";
echo "Total" .$total."<br>";

if($total>=100){
echo "excllent";
 }elseif($total>=80){
    echo "good";
}
else{
    echo "tray again";
}
echo "<br><br>";
}
?>