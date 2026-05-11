<?php

$peso = $_POST['peso']?? '';
$altura = $_POST['altura']?? '';

$soma = $peso / ($altura * $altura);
$imc_formatado = number_format($soma, 1, '.', '');

if($soma <= 18.50){
    $status = "Está abaixo do peso";
}
elseif($soma > 18.60 && $soma <= 24.99){
    $status = "Peso normal";
}
elseif($soma > 25 && $soma <= 29.99){
    $status = "Sobrepeso";
}  
elseif($soma > 30 && $soma <= 34.99){
    $status = "Obesidade Grau 1";
}
elseif($soma > 35 && $soma <=39.99){
    $status = "Obesidade  Grau 2";
}
else{
    $status = "Obesidade Mórbida";
}
$total = "Seu IMC é : $imc_formatado  status $status";

header("Location: painel.php?m=" . urlencode($total));
exit();
?>