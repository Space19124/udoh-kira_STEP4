<!doctype html>
<html lang="ja">
  <div class="container">  
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="style.css?<?php echo filemtime("style.css")?>">
        <title>フォーム入力</title> 
    </head>
    <body>
        <header>
            <h1>フォーム入力</h1><br><br>
        </header>
        <main>
            <form action="confirm.php" method="POST">
                <label for="name">名前：</label><br>
                <input type="text" id="name" name="name" title="ひらがな、カタカナ、漢字、英字のみ使用できます。" pattern="^[ぁ-んァ-ヶ一-龠a-zA-Z]+$"><br><br>
                <label for="age">年齢：</label><br>
                <input type="number" id="age" name="age" title="入力されていません。" min="0" max="150"><br><br>
                <label for="phone">電話番号：</label><br>
                <input type="tel" id="phone" name="phone" title="入力されていません。" pattern="^+$"><br><br>
                <label for="email">メールアドレス：</label><br>
                <input type="email" id="email" name="email" title="入力されていません。" pattern="^+$"><br><br>
                <label for="adress">住所：</label><br>
                <input type="text" id="adress" name="adress" title="ひらがな、カタカナ、漢字、英字のみ使用できます。" pattern="^[ぁ-んァ-ヶ一-龠a-zA-Z。、・]+$"><br><br>
                <label for="question">質問：</label><br>
                <textarea id="question" name="question"></textarea><br>
                <label for="gender">性別：</label><br>
                <select id="gender"name="gender" title="入力してください。">
                    <option id="man" name="man">男性</option>
                    <option id="woman" name="womon">女性</option>
                </select><br><br>
                <button type="submit">送信</button>   
            </form>
        </main>
        <footer>
            <p>&copy 2026 step-4 test php All rights Reserved.</p>
        </footer>
    </body>
  </div>  
</html>