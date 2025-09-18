<table class="table table-striped cart">
<tr><th>商品番号</th><th>商品名</th>
<th>価格</th><th>個数</th><th>小計</th><th></th></tr>


<?php
if(!empty($_SESSION['cart'])){

  $total = 0;
  foreach($_SESSION['cart'] as $id=>$product){
    $subtotal = $product['price'] * $product['count'];
    $total += $subtotal;

?>

    <tr>
    <td><?=$id ?></td>
    <td><a href="detail.php?id=<?=$id ?>"> <?= $product['name']?></a></td>
    <td><?= number_format($product['price'])?></td>
    <td><?=$product['count']?></td>
    <td><?= number_format($subtotal)?></td>
    <td><a href="cart-delete.php?id=<?= $id?>"onclick="return sakujo()">削除</a></td>
    </tr>

  <?php } ?>

  <tr>
    <td colspan="4">合計</td>
    <td class="text-end"> <?=number_format($total)?></td>
    <td></td>
  </tr>

</table>

<?php
}else{
  echo 'カートに商品がありません｡';
}

?>

<script>
  function sakujo(){
    var flg = confirm("削除してもいいですか?");
    if (!flg){
      return false
    }
  }
</script>

