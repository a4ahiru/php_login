<?php
mb_internal_encoding("utf8");

//セッションスタート
session_start();

//mypage.phpからの導線以外は、「login_error.php」へリダイレクト
    if (empty($_POST['from_mypage'])) {
        header("Location:login_error.php");
    }

?>

<!DOCTYPE HTML>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <title>マイページ登録</title>
        <link rel="stylesheet" type="text/css" href="css/mypage_hensyu.css">
    </head>
    <body>
        <!-- このbodyの中に、マイページとして表示する部分を記述していく(HTMLとsessionを記述。編集できるように、sessionはvalueに入れる。) -->
        <header>
            <img src ="./image/4eachblog_logo.jpg">
            <div class="logout" ><a href ="log_out.php">ログアウト</a></div>
        </header>
        <main>
            <div class="box">
                <h2>会員情報</h2>
                <div class="hello">
                    <?php echo "こんにちは! ".$_SESSION['name']."さん"; ?>
                </div>
                
                <form action="mypage_update.php" method="post">
                    <div class="box2">
                        <div class="profile_pic">
                            <img src="<?php echo $_SESSION['picture']; ?>">
                        </div>
                        
                        <div class="basic_info">
                            <p>氏名：<input type="text" size="30" value="<?php echo $_SESSION['name']; ?>" name="name" required></p>
                            <p>メールアドレス：<input type="text" size="30" value="<?php echo $_SESSION['mail']; ?>" name="mail" required></p>
                            <p>パスワード：<input type="text" size="30" value="<?php echo $_SESSION['password']; ?>" name="password" id="password" required></p>
                        </div>
                    </div>
                    
                    <div class="comments">
                        <textarea rows="5" cols="104" name="comments"><?php echo $_SESSION['comments']; ?></textarea>
                    </div>
                    
                    <!-- どのユーザーを更新するか判断するための隠しデータ -->
                    <input type="hidden" value="<?php echo $_SESSION['id']; ?>" name="id">
                    
                    <div class="button">
                        <input type="submit" class="submit_button" size="35" value="この内容に変更する">
                    </div>
                </form>



            </div>
        </main>

    </body>
</html>