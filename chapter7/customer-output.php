<?php session_start(); ?>
<?php
include_once '../header.php';
require_once '../connect.php';
//requireはここにコードを書いた結果と同じになる
//関数の中の変数なら関数の外では使えないので安全
?>
<?php require_once 'menu.php'; ?>

<?php
if ($_REQUEST['token'] != $_SESSION['unique_id']) {
  echo 'トークンが一致しません';
  exit; //ここで停止
}

//パスワードをハッシュ化する
$pswd = password_hash($_REQUEST['password'], PASSWORD_DEFAULT);

//新規会員登録と顧客情報変更の際にこのファイルを使いまわしている
//ログインしてるかどうか
if (isset($_SESSION['customer'])) {
  //してたら(顧客情報変更)

  //var_dump($_SESSION['customer']['id']);
  $id = $_SESSION['customer']['id']; //顧客ID
  //ログイン済みならこれらを更新する
  $sql = $pdo->prepare('SELECT * FROM customer WHERE id !=? AND login=?');
  //idが違ってて､ログイン名が等しい(他人がいるか)
  //ログイン名を変更しようとした場合の処理

   //このアカウント名が使われているかの判定
  $sql->execute([$id, $_REQUEST['login']]);
  //fetchはDBの戻り値を配列に変える関数
  //上のSQL文でカラならばtrue(ログイン名は使われていない)
  $pdo_arr = $sql->fetchAll(PDO::FETCH_NUM);
  if (!empty($pdo_arr)) {
    echo 'ログイン名がすでに使用されていますので､変更してください｡';
    exit;
  }

  //ログインしてるので更新
  $sql = $pdo->prepare(
    'UPDATE customer set name=?,
    email=?,
    address=?,
    login=?,
    password=?
    WHERE id=?'
  );

  $res = $sql->execute([
    $_REQUEST['name'],
    $_REQUEST['email'],
    $_REQUEST['address'],
    $_REQUEST['login'],
    $pswd,
    $id
  ]);

  //セッション情報作り直し
  $_SESSION['customer'] = [
    'id' => $id,
    'name' => $_REQUEST['name'],
    'email' => $_REQUEST['email'],
    'address' => $_REQUEST['address'],
    'login' => $_REQUEST['login'],
  ];
  echo 'お客様情報を更新しました｡';
  // var_dump($res, $id, $_SESSION['customer']);

} else {
  //非ログインの場合は､新規会員登録
  $sql = $pdo->prepare('SELECT * FROM customer WHERE login=?');
 
  $sql->execute([$_REQUEST['login']]);

  $pdo_arr = $sql->fetchAll(PDO::FETCH_NUM);
  if (!empty($pdo_arr)) {
    echo 'ログイン名がすでに使用されていますので､変更してください｡';
    exit;
  }

  $sql = $pdo->prepare(
    'INSERT into customer(name, email, address, login, password) values(?,?,?,?,?)'
  );
  $sql->execute([
    $_REQUEST['name'],
    $_REQUEST['email'],
    $_REQUEST['address'],
    $_REQUEST['login'],
    $pswd,
  ]);
  $subject = 'お客様情報を登録しました｡ ';
  echo $subject;

  mb_language("Japanese");
  mb_internal_encoding("UTF-8");
  $to = $_REQUEST['email'];
  $message = "ナッツショップに会員登録しました.\r\nHow are you?";
  $headers = "From: postmaster@gfds.xyz";
  mb_send_mail($to, $subject, $message, $headers);

}


?>


<?php include '../footer.php';