<?php 
$hoste = "127.0.0.1";
$username = "root";
$password = "root";
$datab = "money_tracker";

try{
  $pdo = new PDO("mysql:host=$hoste;dbname=$datab", $username, $password);
  $pdo->setAttribute(PDO::ATTR_ERRMODE , PDO::ERRMODE_EXCEPTION);
}
catch(PDOException $error){
  echo $error->getLine();
  echo $error->getMessage();
}

