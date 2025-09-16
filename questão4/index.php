<?php
$usuario= "admin";
$senha= 321;
if($usuario === "admin" && $senha == "1234"){
    echo "Bem-Vindo,admin";
}elseif($usuario === "admin" && $senha !== "1234"){
    echo "senha incorreta";
}else{
    echo "Acesso negado";
}
?>