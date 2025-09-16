<?php
$userName = "admin";
$passWord = 1234;

if($userName == "admin" && $passWord == 1234){
    echo "welcome aboard, captain";
}
else if($userName == "admin" && $passWord != 1234 ){
    echo "senha incorreta";
}
else if($userName != "admin" ){
    echo "Acesso negado";
};



?>