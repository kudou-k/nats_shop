<?php session_start(); ?>
<?php include '../header.php'; ?>
<?php require 'menu.php'; ?>

<?php
unset($_SESSION['cart'][$_REQUEST['id']]);
echo 'カートから商品を削除しました｡';
echo '<hr>';
require 'cart.php';

?>

<?php include '../footer.php';