<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header('Location: contact.php');
    exit;
}

$errors = [];
$name = '';
$company = '';
$email = '';
$age = '';
$message = '';

$name = $_POST["name"]??'';
$company = $_POST["companyName"]??'';
$email = $_POST["email"]??'';
$age = $_POST["age"]??'';
$message = $_POST["message"]??'';


if (!preg_match('/^[ぁ-んァ-ヶー一-龥々a-zA-Z\s]+$/u', $name)) {
    $errors['name'] = '名前はひらがな、カタカナ、漢字、英字、スペースのみで入力してください。';
}

if (!preg_match('/^[ぁ-んァ-ヶー一-龥々a-zA-Z\/\\-]+$/u', $company)) {
    $errors['company'] = '会社名はひらがな、カタカナ、漢字、英字、ー、-、/、\のみで入力してください。';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'メールアドレスの形式が正しくありません';
}

if (!ctype_digit($age) || $age < 0 || $age > 150) {
    $errors['age'] = '年齢は0～150の間で入力してください。';
}

if ($message === '') {
    $errors['message'] = 'お問い合わせ内容を入力してください。';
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
        <title>お問い合わせフォーム-確認画面</title>
    </head>

    <body>
        <header>
            <h2>お問い合わせフォーム-確認画面</h2>
        </header>
        <main>
            <aside class="sidebar">
                <ul>
                    <li><a href="#">トップページ</a></li>
                    <li><a href="#">人気投稿</a></li>
                    <li><a href="#">エンジニアおすすめ商品</a></li>
                    <li><a href="#">エンジニアおすすめ記事</a></li>
                    <li><a href="#">投稿ページ</a></li>
                </ul>
            </aside>
            
            <div class="box">
                <form action="send.php" method="POST">
                    <table>
                        <tr>
                            <th>名前</th>
                            <td>
                                <?php if ($name === ''): ?>
                                <?php elseif (isset($errors['name'])): ?>
                                    <span style="color: red;">
                                        <?php echo $errors['name']; ?>
                                    </span>

                                <?php else: ?>
                                    <?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <tr>
                            <th>会社名</th>
                            <td>
                                <?php if ($company === ''): ?>
                                <?php elseif (isset($errors['company'])): ?>
                                    <span style="color: red;">
                                        <?php echo $errors['company']; ?>
                                    </span>
                                <?php else: ?>
                                    <?php echo htmlspecialchars($company, ENT_QUOTES, 'UTF-8'); ?>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <tr>
                            <th class="wide-th">メールアドレス</th>
                            <td>
                                <?php if ($email === ''): ?>
                                <?php elseif (isset($errors['email'])): ?>
                                    <span style="color: red;">
                                        <?php echo $errors['email']; ?>
                                    </span>
                                <?php else: ?>
                                    <?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <tr>
                            <th>年齢</th>
                            <td>
                                <?php if ($age === ''): ?>
                                <?php elseif (isset($errors['age'])): ?>
                                    <span style="color: red;">
                                        <?php echo $errors['age']; ?>
                                    </span>
                                <?php else: ?>
                                    <?php echo htmlspecialchars($age, ENT_QUOTES, 'UTF-8'); ?>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <tr>
                            <th class="form-message">お問い合わせ内容</th>
                            <td>
                                <?php if ($message === ''): ?>
                                <?php elseif (isset($errors['message'])): ?>
                                    <span style="color: red;">
                                        <?php echo $errors['message']; ?>
                                    </span>
                                <?php else: ?>
                                    <?php echo nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8')); ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </table>
                    
                    <?php if (empty($errors)): ?>
                        <input type="hidden" name="name" value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>">
                        <input type="hidden" name="companyName" value="<?php echo htmlspecialchars($company, ENT_QUOTES, 'UTF-8'); ?>">
                        <input type="hidden" name="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>">
                        <input type="hidden" name="age" value="<?php echo htmlspecialchars($age, ENT_QUOTES, 'UTF-8'); ?>">
                        <input type="hidden" name="message" value="<?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>">

                        <input type="submit" value="送信">
                    <?php else: ?>
                        <p style="color: red; font-weight: bold;">入力内容にエラーがあります。修正してください。</p>
                    <?php endif; ?>
                </form>
                <footer>
                    <button type="button" onclick="history.back()" class="btn-back">戻る</button>
                </footer>
            </div>
        </main>
    </body>
</html>