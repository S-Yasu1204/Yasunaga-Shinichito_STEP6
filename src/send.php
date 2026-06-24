<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header('Location: contact.php');
    exit;
}

$name = $_POST["name"] ?? '';
$companyName = $_POST["companyName"] ?? '';
$email = $_POST["email"] ?? '';
$age = $_POST["age"] ?? '';
$message = $_POST["message"] ?? '';

mb_language("Japanese");
mb_internal_encoding("UTF-8");

$to = "to@example.com";
$subject = "TEST";
$mail_body = "お問い合わせがありました。\n\n";
$mail_body .= "名前: ".$name."\n";
$mail_body .= "会社名: ".$companyName."\n";
$mail_body .= "年齢: ".$age."\n";
$mail_body .= "内容:\n".$message;
$headers = "From: ".$email;

if (mb_send_mail($to, $subject, $mail_body, $headers)) {
    $result_message = "お問い合わせが送信されました。ありがとうございます！";
} else {
    $result_message = "メールの送信に失敗しました。時間をおいて再度お試しください。";
}
?>

<!DOCTYPE html>
<html lang ="ja">
    <head>
        <meta charset="UTF-8">
        <meta name ="viewport" content ="width=device-width,initial-scale=1.0">
        <meta name ="description" content ="ページ説明文">
        <link rel ="stylesheet" href ="./style.css">
        <script src ="style.js" defer></script>
        <title>お問い合わせフォーム-送信完了画面</title>
    </head>

    <body>
        <header>
            <h1>お問い合わせフォーム-送信完了画面</h1>
        </header>

        <main>
            <?php echo $result_message; ?>
        </main>

        <footer>
            <a href ="contact.php">お問い合わせフォームに戻る</a>
        </footer>
    </body>
</html>