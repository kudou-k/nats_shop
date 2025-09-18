<?php session_start(); ?>
<?php include '../header.php'; ?>
<?php require 'menu.php'; ?>

<?php
if (isset($_SESSION['customer'])){
  unset($_SESSION['customer']);
  echo 'ログアウトしました｡';
}else{
  echo 'すでにログアウトしています｡';
}

?>

<?php include '../footer.php';