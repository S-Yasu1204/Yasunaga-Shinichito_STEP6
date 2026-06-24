<!DOCTYPE html>
<html lang ="ja">
    <head>
        <meta charset="UTF-8">
        <meta name ="viewport" content ="width=device-width,initial-scale=1.0">
        <meta name ="description" content ="ページ説明文">
        <link rel ="stylesheet" href ="./style.css">
        <script src ="style.js" defer></script>
        <title>お問い合わせフォーム</title>
    </head>

    <body>
        <header>
            <h2>お問い合わせフォーム</h2>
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
                <form action="confirm.php" method="POST">
                    <table>
                        <tr>
                            <th><label for="name">名前</label></th>
                            <td><input type="text" id="name" name="name"></td>
                        </tr>

                        <tr>
                            <th><label for="companyName">会社名</label></th>
                            <td><input type="text" id="companyName" name="companyName"></td>
                        </tr>

                        <tr>
                            <th class="wide-th"><label for="email">メールアドレス</label></th>
                            <td><input type="text" id="email" name="email"></td>
                        </tr>

                        <tr>
                            <th><label for="age">年齢</label></th>
                            <td><input type="text" id="age" name="age"></td>
                        </tr>

                        <tr>
                            <th class="form-message"><label for="message">お問い合わせ内容</label></th>
                            <td><textarea id="message" name="message" rows="5" placeholder="お問い合わせ内容"></textarea></td>
                        </tr>
                    </table>

                    <input type="submit" value="送信">
                </form>
            </div>
        </main>
        <footer>
            <h3>横のボタンを押すとfooterの背景色が変わります。</h3>
            <input type="button" id="color-btn" value="押してみてね！">
        </footer>
    </body>
</html>