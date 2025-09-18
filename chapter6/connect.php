<?php
//後からだと大変なので､各ファイルからrequireで読み込み

if( $_SERVER['HTTP_HOST'] == 'localhost'){
  $host   = 'localhost';
  $dbname = 'shop'; 
  $user   = 'root';
  $pswd   = 'Wert3333-';
  
} else {
  $host   = 'localhost';
  $dbname = 'xs619812_xss';  // xserverで変わる情報
  $user   = 'xs619812_xss'; 
  $pswd   = 'Wert3333-'; 
}

// 例外的なエラーをキャッチして自動分岐します
try{

  $pdo = new PDO(
    "mysql:host=$host;dbname=$dbname;charset=utf8",
    $user, 
    $pswd 
  );
} catch (Exception $e) {
  echo 'どれかまちがってる';
}