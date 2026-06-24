<?php
    mb_internal_encoding("utf8");

    //セッションスタート
    session_start();

    //DB接続・try catch文
    try {
        $pdo = new PDO("mysql:dbname=lesson01;host=localhost;", "root", "");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die("<p>申し訳ございません。現在サーバーが混み合っており一時的にアクセスができません。</p><a href='login.php'>ログイン画面へ</a>");
    }


    //preparedステートメント(update)でSQLをセット$ //bindValueメソッドでパラメータをセット
    $stmt = $pdo->prepare("update login_mypage set name = :name, mail = :mail, password = :password, comments = :comments where id = :id");
    $stmt->bindValue(':name', $_POST['name']);
    $stmt->bindValue(':mail', $_POST['mail']);
    $stmt->bindValue(':password', $_POST['password']);
    $stmt->bindValue(':comments', $_POST['comments']);
    $stmt->bindValue(':id', $_POST['id']);


    //executeでクエリを実行
    $stmt->execute();   

    //preparedステートメント（更新された情報をDBからselect文でSQLをセット $//bindValueメソッドでパラメータをセット
    $stmt = $pdo->prepare("select * from login_mypage where id = :id");
    $stmt->bindValue(':id', $_POST['id']);


    //executeでクエリを実行
    $stmt->execute();

    //データベースを接続
    $pdo=NULL;

    //fetch・while文でデータ取得し、sessionに代入
    while ($row = $stmt->fetch()) {
    $_SESSION['id'] = $row['id'];
    $_SESSION['name'] = $row['name'];
    $_SESSION['mail'] = $row['mail'];
    $_SESSION['password'] = $row['password'];
    $_SESSION['picture'] = $row['picture'];
    $_SESSION['comments'] = $row['comments'];
    }


    //mypage.phpへリダイレクト
    header("Location:mypage.php");

?>