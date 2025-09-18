<?php session_start(); ?>
<?php include '../header.php'; ?>
<?php require 'menu.php';?>

<p>
  <?php 
  if(isset($_SESSION['error'])){
    echo $_SESSION['error'];
    $_SESSION['error']=null;
  }
  ?>
</p>

<form action="login-output.php" method="post">
  ログイン名 <input type="text" name="login" class="mb-4 ms-4 ps-2 py-1"><br>
  パスワード <input type="password" name="password" class="mb-4 ms-4 ps-2 py-1"><br>
  <input type="submit" value="ログイン">
</form>


<?php include '../footer.php';