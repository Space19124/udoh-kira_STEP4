<!doctype html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="">
        <title>入力内容確認</title>
    </head>
    <body>
        <header>
            <h1>入力内容確認</h1>
        </header>
        <main>
            <?php
                if($_SERVER["REQUEST_METHOD"] == "POST"){
                    $name = $_POST["name"];
                    $age = $_POST["age"];
                    $tel = $_POST["tel"];
                    $email = $_POST["email"];
                    $adress = $_POST["adress"];
                    $question = $_POST["question"];
                    $gender = $_POST["gender"];

                    if(!preg_match("/^[ぁ-んァ-ヶ一-龠a-zA-Z]+$/",$name)){
                        echo "<p>名前はひらがな・カタカナ・漢字・英字のみ使用できます。</p>";
                     }
                    elseif(!is_numeric($age) || $age < 1 || $age > 150){
                        echo "<p>年齢は1から150の間で入力してください。</p>";
                     }
                     elseif(!preg_match("/^0[0-9]{2}-[0-9]{4}-[0-9]{4}$/",$tel)){
                        echo "<p>電話番号は半角数字とハイフンのみ使用できます。</p>";  
                     }    
                    elseif(!filter_var($email,FILTER_VALIDATE_EMAIL,FILTER_FLAG_EMAIL_UNICODE)) {
                        echo "<p>メールアドレスは正しい形式で入力されていません。</p>";
                     }
                    elseif(!preg_match("/^[ぁ-んァ-ヶ一-龠a-zA-Z]+$/",$adress)){
                        echo "<p>住所はひらがな・かたかな・漢字・英字のみ使用できます。</p>";
                     }
                    elseif(!preg_match("/^[ぁ-んァ-ヶ一-龠a-zA-Z]+$/",$question)){
                        echo "<p>質問欄は何も入力されていません。</p>";
                     }
                    elseif(!in_array($gender,["man","woman"])){
                        echo "<p>性別を選択してください。</p>";
                    } 

                    echo "<p>名前：". htmlspecialchars($name,ENT_QUOTES,"UTF-8") . "</p>";
                    echo "<p>年齢：". htmlspecialchars($age,ENT_QUOTES,"UTF-8") . "</p>";
                    echo "<p>電話番号：". htmlspecialchars($tel,ENT_QUOTES,"UTF-8")."</p>";
                    echo "<p>メールアドレス：". htmlspecialchars($email,ENT_QUOTES,"UTF-8") . "</p>" ;
                    echo "<p>住所：" . htmlspecialchars($adress,ENT_QUOTES,"UTF-8") . "</p>";
                    echo "<p>質問：" . htmlspecialchars($question,ENT_QUOTES,"UTF-8") . "</p>";
                    echo "<p>性別：" . htmlspecialchars($gender,ENT_QUOTES,"UTF-8") . "</p>";
                    echo "<a href ='index.php'>戻る</a>";
                }
            ?>
        </main>
    </body>     