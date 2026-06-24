<?php
    //ログイン時にアクセスした場合は、マイページにリダイレクトできるようにしましょう。
    if (isset($_SESSION['id'])) {
        header("Location:mypage.php");
    }

?>


<!DOCTYPE HTML>
<html lang="ja">
    <head>
        <meta charset ="UTF-8">
        <title>マイページ登録</title>
        <link rel ="stylesheet" type="text/css" href="./css/login_error.css">
    </head>

    <body>
        <header>
            <img src ="./image/4eachblog_logo.jpg">
            <div class="login" ><a href ="login.php">ログイン</a></div>
        </header>

        <main>
            <form action ="mypage.php" method="post">
                <div class = "form_contents">

                    <div class ="error_Messeage">メールアドレスまたはパスワードが間違っています。</div>

                    <div class="mail">
                        <label>メールアドレス</label><br>
                        <input type="text" class="formbox" size ="40" name="mail">
                    </div>

                    <div class="password">
                        <label>パスワード</label><br>
                        <input type="password" class="formbox" size="40" name="password">
                    </div>

                    <div class="password">
                        <label><input type="checkbox" class="formbox" size="40" name="login_keep" value="login_keep">ログイン状態を保持する</label>
                    </div>

                    <div class="loginbutton">
                        <input type="submit" class="submit_button" size="35" value="ログイン">
                    </div>

                </div>
            </form>
        </main>
        
        <footer>
            Ⓒ 2018 interNous.inc. All rights reserved
        </footer>

        <script>

            function checkPassword(){
                let password = document.querySelector('#password');
                let check = document.querySelector('#check');

                if(password.value!=check.value){
                    check.setCustomValidity("パスワードが一致しません。");
                }else{
                    check.setCustomValidity("");
                }
            }

        </script>
    </body>
</html>
