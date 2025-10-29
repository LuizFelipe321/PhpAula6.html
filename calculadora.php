<?php
function somar ($a,$b){
 return $a + $b;

}
function subtrair ($a,$b){
 return $a - $b;

}
function multiplicar ($a,$b){
 return $a * $b;

}
function dividir ($a,$b){
 return $a / $b;

}
if ($_SERVER ["REQUEST_METHOD"] == "POST"){
 $num1 = $_POST['num1'];
 $num2 = $_POST['num2'];
 $operacao = $_POST['operacao'];
 $resultado = ' ';

 switch ($operacao) {
   case 'soma':
     $resultado = somar($num1,$num2);
     break;

   case 'subtrair':
     $resultado = subtrair($num1,$num2);
     break;

   case 'multiplicar':
     $resultado = multiplicar($num1,$num2);
     break;

   case 'dividir':
     $resultado = dividir($num1,$num2);
     break;

   default:
     $resultado = "Operação inválida!";
 }
 echo "<p>Resultado: $resultado</p>";
}
?>