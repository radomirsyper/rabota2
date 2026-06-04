<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Банкетам.Нет</title>
    <link rel="stylesheet" href="./css/global.css">
    <link rel="stylesheet" href="./css/reg.css">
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
            <a href="./index.php">Авторизация</a>
            <a href="./reg.php">Регистрация</a>
        </nav>
    </header>
    
    <main>
        <h1 style="text-align: center; font-size: 20px;">Регистрация</h1>
        <form method="post">
            <input type="text" name="login" placeholder="login" required>
            <input type="password" name="password" placeholder="password" required>
            <input type="text" name="fio" placeholder="ФИО" required>
            <input type="email" name="email" placeholder="email" required>
            <input type="number" name="phone" placeholder="Телефон в формате 89***" required>
            <button type="submit">Зарегестрироватся</button>
        </form>
        <a href="./index.php">Уже зарегистрированы? Авторизация</a>
    
    
        <?
            if (isset($_POST['login']) && isset($_POST['password'])) {
                try {
                    $conn = new PDO('mysql:host=localhost;dbname=banketamnet','root','');
                    $dbh = $conn -> prepare("SELECT * FROM users WHERE login = :login");
                    $dbh -> execute(['login' => $_POST['login']]);
    
                    if ($dbh->rowCount() > 0) {
                        echo '<span style="color: red;">Такие данные уже есть</span>';
                    } else {
                        $dbh = $conn -> prepare("INSERT INTO users (login, password, fio, email, phone) VALUES (:login, :password, :fio, :email, :phone)");
                        $dbh -> execute(['login' => $_POST['login'], 'password' => $_POST['password'], 'fio' => $_POST['fio'], 'email' => $_POST['email'], 'phone' => $_POST['phone']]);
    
                        setcookie('login', $_POST['login'], time() + 3600, '/');
                        setcookie('isAdmin', '0', time() + 3600, '/');
                        header('Location: ./home.php');
                    }
    
                } catch (PDOException $error) {
                    print_r($error);
                }
            }
        ?>
    </main>

    

</body>
</html>