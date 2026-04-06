<?php
// $x=20;
// echo " before condicition";
// if($x==20){
//     goto jump;
// }
// $name="anail";
// echo $name;

// jump:
// echo "statement is humped is not rite";
?>
<?php
$y = 21;
$name = "junaid";

if($y==21){
    goto jump;
    echo "21 right condition";
}elseif($name=="junaid"){
    goto jump;
}else{
    echo "last statement";
}
jump:
echo "\n Jump successful - lbl reached!";
?>