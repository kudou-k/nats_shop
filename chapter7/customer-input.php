<?php session_start(); ?>
<?php require '../header.php'; ?>
<?php require 'menu.php'; ?>
<?php
	$name=$address=$login=$password=$email = '';
	if (isset($_SESSION['customer'])) {
		$name=$_SESSION['customer']['name'];
		$address=$_SESSION['customer']['address'];
		$login=$_SESSION['customer']['login'];
		$email=$_SESSION['customer']['email'];
	}

	$_SESSION['unique_id'] = uniqid();
  //トークン→ランダムな長い文字を生成します

?>
<script src="https://yubinbango.github.io/yubinbango/yubinbango.js" charset="UTF-8"></script>
      
<form action="customer-output.php" method="post" class="h-adr">
  <span class="p-country-name" style="display:none;">Japan</span>
  <!-- //csrf対策	
   秘密の合言葉を作る 
  -->
  <input type='hidden' value="<?=$_SESSION['unique_id']?>" name='token'>
  
  <table>
    <tr>
      <td>お名前</td>
      <td><input type="text" name="name" value="<?= $name?>" required></td>
    </tr>

    <tr>
      <td>〒</td>
      <td> <input type="text" class="p-postal-code" size="8" maxlength="8"></td>
    </tr>
    
    <tr>
      <td>ご住所</td>
      <td>
        <input type="text" class="p-region p-locality p-street-address p-extended-address"  name="address" value="<?= $address?>"  required>
      </td>
    </tr>
    
    <tr>
      <td>メールアドレス</td>
      <td><input type="email" name="email" value=""  required></td>
    </tr>

    <tr>
      <td>ログイン名</td>
      <td><input type="text" name="login" value="<?= $login?>"  required>
        <div id="username-error" style="display:none">⚠このログイン名は誰かに使われてます</div>
      </td>
    </tr>

    <tr>
      <td>パスワード</td>
      <td>
        <input type="password" name="password" class="pswd" size="13" maxlength="13" value="<?= $password?>"  required>
      </td>
    </tr>

        <tr>
          <td>パスワード確認</td>
          <td>
            <input type="password" name="password-c" class="pswd" size="13" value="<?= $password?>"  required> 
            <button id="show" type="button" class="btn"><i class="bi bi-eye"></i></button> 
          </td>
        </tr>
      </table>
      
      <input id="submit_btn" type="button" size="30" class="btn btn-primary" value="送信">
</form>



<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(window).on("load", function() {

	// ユーザー名入力時にAJAXで重複チェック
	$('[name="login"]').on('change', function() {
		//入力値の取得
		var username = $(this).val();
		if (username !== "") {
			$.ajax({
				url: 'check_username.php', // サーバー側で重複をチェックするPHPファイル
				type: 'POST',
				data: { 'username': username },
			})
			.done(function(response) {  // AJAX成功時に実行される
				// php からの戻り値↑が入ってる
				if (response === 'exists') {
					$('#username-error').show();  // 重複があればエラーメッセージを表示
					$('[value="確定"]').attr('disabled',true);
				} else {
					$('#username-error').hide();  // 重複していなければエラーメッセージを非表示
					$('[value="確定"]').removeAttr('disabled',false);
				}
			})
			.fail(function() {  // AJAX失敗時のエラーハンドリング
				alert('エラーが発生しました。');
			});
		}
	});

  setTimeout(function() {
    //ブラウザが勝手に入れてくるので最初に消す
    $('[name="login"]').val(''); 
    $('[name="email"]').val(''); 
    $('[name="password"]').val(''); 
  },1000);
});

// 表示するボタンでtype属性をtextに変更
$('#show').click(function(){
    if ($(this).html() === `<i class="bi bi-eye"></i>`) {
        // コンテンツの表示・非表示を切り替える
        $('.pswd').attr('type','text');
        // ボタンのテキストを切り替える
        $(this).html(`<i class="bi bi-eye-slash"></i>`);
    } else {
        $('.pswd').attr('type','password');
        $(this).html(`<i class="bi bi-eye"></i>`);
    }
})


    //パスワードの照合
    $('#submit_btn').click(function(){
        var pswd_1 = $('[name="password"]').val();
        var pswd_2 = $('[name="password-c"]').val();
        if(pswd_1 != pswd_2 ){
            $('.h-adr').append(
            `<div class="alert alert-warning alert-dismissible fade show" role="alert">
              <strong>パスワードが違います!</strong> 
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>`);
        }else{
            $('.h-adr').submit()
        }
    })

    // 共通セレクタなのでカンマでつなげます
    $('[name="password"],[name="password-c"]').focus(function(){
        $('#art').remove();
    });

</script>

<?php require '../footer.php'; ?>