<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Банкетам.Нет</title>
    <link rel="stylesheet" href="./css/global.css">
    <link rel="stylesheet" href="./css/formirovanie.css">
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
            <a href="./home.php">Вернуться</a>
        </nav>
    </header>

    <main>
        <h1 style="text-align: center; font-size: 20px;">Оставьте отзыв</h1>
        <form method="post">
            <select name='name'>
                <option value='Плохо'>Плохо</option>
                <option value='Нормально'>Нормально</option>
                <option value='Отлично'>Отлично</option>
            </select>
            <input type="date" name="date" placeholder="дата" required>
            <input type="text" name="otziv" placeholder="Расскажите о вашем опыте" required>
            
            <button type="submit">Отправить</button>
        </form>
        <?
            if (!(isset($_COOKIE['login'])) || !(isset($_COOKIE['isAdmin'])) || $_COOKIE['isAdmin'] == '1') {
                header('Location: ./index.php');
            }
    
            if (isset($_POST['name']) && isset($_POST['date']) && isset($_POST['otziv'])) {
                $conn = new PDO('mysql:host=localhost;dbname=banketamnet','root','');
                $dbh = $conn -> prepare("INSERT INTO otziv (login, name, date, otziv) VALUES (:login, :name, :date, :otziv)");
                $dbh -> execute(['login' => $_COOKIE['login'], 'name' => $_POST['name'], 'date' => $_POST['date'], 'otziv' => $_POST['otziv']]);
                echo '<p>Ваш отзыв отправлен!</p>';
            }
    
        ?>
    </main>

</body>
</html>