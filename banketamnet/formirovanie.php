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
        <h1 style="text-align: center; font-size: 20px;">Формирование заявки</h1>
        <form method="post">
            <select name='name'>
                <option value='Банкетный зал'>Банкетный зал</option>
                <option value='Беседка'>Беседка</option>
                <option value='Стол на открытом воздухе'>Стол на открытом воздухе</option>
            </select>
            <input type="date" name="date" placeholder="дата" required>
            <select name='oplata'>
                <option value='Наличными'>Наличными</option>
                <option value='Картой онлайн'>Картой онлайн</option>
                <option value='Картой на месте'>Картой на месте</option>
            </select>
            <button type="submit">Отправить</button>
        </form>
        <?
            if (!(isset($_COOKIE['login'])) || !(isset($_COOKIE['isAdmin'])) || $_COOKIE['isAdmin'] == '1') {
                header('Location: ./index.php');
            }
    
            if (isset($_POST['name']) && isset($_POST['date']) && isset($_POST['oplata'])) {
                $conn = new PDO('mysql:host=localhost;dbname=banketamnet','root','');
                $dbh = $conn -> prepare("INSERT INTO tasks (login, name, date, oplata) VALUES (:login, :name, :date, :oplata)");
                $dbh -> execute(['login' => $_COOKIE['login'], 'name' => $_POST['name'], 'date' => $_POST['date'], 'oplata' => $_POST['oplata']]);
                echo '<p>Заявка отправлена на рассмотрение</p>';
            }
    
        ?>
    </main>

</body>
</html>