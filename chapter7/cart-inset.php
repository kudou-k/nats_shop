<?php session_start();
include '../header.php';
require 'menu.php';

/*
カートには一つずつしか入れられない
*/

$id=$_REQUEST['id']; //選んだ商品のid

if(isset($_SESSION['cart'])){
  //カートが作成されてなければカラの配列を作成(初期化)
  $_SESSION['procuct']=[];
}

$count=0;
if(isset($_SESSION['cart'][$id])){
  //すでにカートに同じ商品が入っていれば $countに代入
  $count = $_SESSION['cart'][$id]['count'];
}

//カートを更新
//3次元配列
$_SESSION['cart'][$id]=[
  'name' => $_REQUEST['name'], //nameというキーで商品名を代入(上書き)
  'price' => $_REQUEST['price'],  //値段をpriceというキーで代入
  'count' => $count+$_REQUEST['count'] //数量だけは本の数量に加算
];

echo '<p>カートに商品を追加しました｡</p><hr>';
require 'cart.php'; //カートの表示


include '../footer.php';