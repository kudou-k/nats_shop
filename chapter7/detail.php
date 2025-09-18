<?php
session_start();
include '../header.php';
require 'menu.php';
require '../connect.php';

// var_dump($_SESSION['customer']);
// 三項演算子
$customer_id = isset($_SESSION['customer'])
? $_SESSION['customer']['id']
: 0;

$query = 'SELECT * from product
LEFT JOIN(
SELECT product_id FROM `favorite`
WHERE customer_id = ?
) AS sub
ON sub.product_id =id
WHERE id= ? ';

$sql=$pdo->prepare($query);
$sql->execute([
  $customer_id ,
  $_REQUEST['id']
]);

foreach ($sql as $row) {

  ?>

<div class="col-md-8 col-lg-6 m-auto">
  <p><img alt="image" src="image/<?= $row['id'] ?>.jpg"></p>
  <form action="cart-inset.php" method="post">
  <p>商品番号: <?= $row['id'] ?></p>
  <p>商品名: <?= $row['name'] ?></p>
  <p>価格: <?= $row['price'] ?></p>
  <p>個数:
    <select name="count">
      <?php
      for ($i = 1; $i <= 10; $i++) {
        echo "<option value='$i'>$i</option>";

      }
      ?>
      </select>
      </p>

      <input type="hidden" name="id" value="<?= $row['id'] ?>">
      <input type="hidden" name="name" value="<?= $row['name'] ?>">
      <input type="hidden" name="price" value="<?= $row['price'] ?>">

<p><input type="submit" value="カートに追加"></p>
</form>
<p>

<!--登録済み判定-->
<?php if (empty($row['product_id'])) { ?>
<a href="favorite-inset.php?id=<?= $row['id'] ?>">お気に入りに追加</a>
<?php } else { ?>
  <span>お気に入りに登録されています｡</span>
  <?php } ?>

</p>

</div>

<?php
}

include '../footer.php';