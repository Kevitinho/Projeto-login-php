<?php 

$user= $_POST['user']?? '';
$password = $_POST['password']?? '';

if($user == "kevin" && $password == "12345"){
     header("Location: painel.php");
    exit;
}
else{
    $erro = "E-mail ou senha incorretos!";
    header("Location: index.php?erro=" . urlencode($erro));
}
?>
