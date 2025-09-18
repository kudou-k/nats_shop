<?php include '../header.php'; ?>

<p>商品を追加します｡</p>
<form action="insert-output2.php" method="post" enctype="multipart/form-data">
  商品名<input type="text" name="name">
  価格<input type="text" name="price">
  商品画像<input type="file" name="file">
  <input type="submit" value="追加">
</form>

<?php include '../footer.php';