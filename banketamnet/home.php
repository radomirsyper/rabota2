<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Банкетам.Нет</title>
    <link rel="stylesheet" href="./css/global.css">
    <link rel="stylesheet" href="./css/home.css">
    <link rel="stylesheet" href=".css/bootstrap.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&display=swap" rel="stylesheet">
</head>
<body>

    <header>
        <img src="./img/logo.jpg" alt="logo">
        <h1>Банкетам.Нет</h1>
        <nav>
            <a href="./logout.php">Выход из аккаунта</a>
            <a href="./formirovanie.php">Оставить заявку</a>
            <a href="./otziv.php">Оставить отзыв</a>
        </nav>
    </header>

    
    <main>

        
        <?
        if (!(isset($_COOKIE['login'])) || !(isset($_COOKIE['isAdmin']))) {
                header('Location: ./index.php');
            } else if ($_COOKIE['isAdmin'] == '0') {
                $conn = new PDO('mysql:host=localhost;dbname=banketamnet','root','');
    
                $dbh = $conn -> prepare("SELECT * FROM tasks where login = :login");
                $dbh -> execute(['login' => $_COOKIE['login']]);
    
                $tasks = $dbh->fetchALL(PDO::FETCH_ASSOC);
    
                arsort($tasks);

                echo '<h1 style="text-align: center; font-size: 20px;">Ваши заявки</h1>';
                foreach ($tasks as $key => $value) {
                    echo "# - " . $tasks[$key]['id'] . '<br>';
                    echo "Наименование - " . $tasks[$key]['name'] . '<br>';
                    echo "Дата - " . $tasks[$key]['date'] . '<br>';
                    echo "Статус - " . $tasks[$key]['status'] . '<br>';      
                    echo "Оплата - " . $tasks[$key]['oplata'] . '<br><br>';      
                }
                
    
            } else if ($_COOKIE['isAdmin'] == '1') {
                header('Location: ./admin.php');
            }
        ?>
        <div id="slider">
            <button onclick='slidedown()'><</button>
            <img src='./img/1.jpg' alt='slide1'>
            <button onclick='slideup()'>></button>
        </div>
<?
    $conn = new PDO('mysql:host=localhost;dbname=banketamnet','root','');
                $dbh = $conn -> prepare("SELECT * FROM otziv");
                $dbh -> execute([]);
                $otziv = $dbh->fetchALL(PDO::FETCH_ASSOC);

                arsort($otziv);
    
                echo '<h1 style="text-align: center; font-size: 20px; padding-top: 20px;">Отзывы пользователей</h1>';
                foreach ($otziv as $key => $value) {
                    echo "# - " . $otziv[$key]['id'] . '<br>';
                    echo "Логин - " . $otziv[$key]['login'] . '<br>';
                    echo "Оценка - " . $otziv[$key]['name'] . '<br>';
                    echo "Дата - " . $otziv[$key]['date'] . '<br>';
                    echo "Отзыв - " . $otziv[$key]['otziv'] . '<br><br>';  
                }
    ?>

    </main>

    <script src='./slider.js'></script>

</body>
</html>