<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Банкетам.Нет</title>
    <link rel="stylesheet" href="./css/global.css">
    <link rel="stylesheet" href="./css/admin.css">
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
        </nav>
    </header>   

    <main>
        <form method="post">
            <h1 style="text-align: center; font-size: 20px;">Изменение статуса заявки</h1>
            <input type="text" name="id" placeholder="id" required>
            <select name='status'>
                <option value='Банкет назначен'>Банкет назначен</option>
                <option value='Банкет завершен'>Банкет завершен</option>
            </select>
            <button type="submit">Изменить</button>
        </form>
        
        <?
            if (!(isset($_COOKIE['login'])) || !(isset($_COOKIE['isAdmin']))) {
                header('Location: ./index.php');
            } else if ($_COOKIE['isAdmin'] == '0') {
                header('Location: ./home.php');
            } else if ($_COOKIE['isAdmin'] == '1') {
    
    
                if (isset($_POST['id']) && isset($_POST['status'])) { 
                    $conn = new PDO('mysql:host=localhost;dbname=banketamnet','root','');
                    $dbh = $conn -> prepare("UPDATE tasks SET status = :status WHERE id = :id");
                    $dbh -> execute(['status' => $_POST['status'], 'id' => $_POST['id']]);
                }
    
                $conn = new PDO('mysql:host=localhost;dbname=banketamnet','root','');
                $dbh = $conn -> prepare("SELECT * FROM tasks");
                $dbh -> execute([]);
                $tasks = $dbh->fetchALL(PDO::FETCH_ASSOC);

                arsort($tasks);
    
                echo '<h1 style="text-align: center; font-size: 20px; padding-top: 20px;">Заявки пользователей</h1>';
                foreach ($tasks as $key => $value) {
                    echo "# - " . $tasks[$key]['id'] . '<br>';
                    echo "Наименование - " . $tasks[$key]['name'] . '<br>';
                    echo "Дата - " . $tasks[$key]['date'] . '<br>';
                    echo "Статус - " . $tasks[$key]['status'] . '<br>'; 
                    echo "Оплата - " . $tasks[$key]['oplata'] . '<br><br>';      
                }
    
    
            }
            
            if (!(isset($_COOKIE['login'])) || !(isset($_COOKIE['isAdmin']))) {
                header('Location: ./index.php');
            } else if ($_COOKIE['isAdmin'] == '0') {
                header('Location: ./home.php');
            } else if ($_COOKIE['isAdmin'] == '1') {
    
    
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
    
    
            }
    
        ?>
    </main>

</body>
</html>