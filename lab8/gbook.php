<?php
declare(strict_types=1);
/* ЗАДАНИЕ 1
- Создайте файл config.php и определите в нём константы DB_NAME, DB_USER, DB_PASSWORD, DB_HOST, DB_CHARSET
- С помощью require_once подключите config.php 
*/
require_once 'config.php';

// Подключение к БД
$link = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
if (!$link) {
    die('Ошибка подключения: ' . mysqli_connect_error());
}
mysqli_set_charset($link, DB_CHARSET);

// Обработка добавления записи (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($link, htmlspecialchars(trim($_POST['name'] ?? '')));
    $email = mysqli_real_escape_string($link, htmlspecialchars(trim($_POST['email'] ?? '')));
    $msg = mysqli_real_escape_string($link, htmlspecialchars(trim($_POST['msg'] ?? '')));

    if (!empty($name) && !empty($msg)) {
        $sql = "INSERT INTO msgs (name, email, msg) VALUES ('$name', '$email', '$msg')";
        mysqli_query($link, $sql);
        // Перезапрос страницы
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }
}

/*
ЗАДАНИЕ 3
*/
if (isset($_GET['del'])) {
    $id = (int)$_GET['del'];
    if ($id > 0) {
        $sql = "DELETE FROM msgs WHERE id = $id";
        mysqli_query($link, $sql);
        // Перезапрос страницы (ИСПРАВЛЕНО ЗДЕСЬ)
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<title>Гостевая книга</title>
</head>
<body>

<h1>Гостевая книга</h1>

<form action="<?= $_SERVER['PHP_SELF'] ?>" method="post">
    Ваше имя:<br>
    <input type="text" name="name" required><br>
    Ваш E-mail:<br>
    <input type="email" name="email"><br>
    Сообщение:<br>
    <textarea name="msg" cols="50" rows="5" required></textarea><br>
    <br>
    <input type="submit" value="Добавить!">
</form>

<?php
/*
ЗАДАНИЕ 2
*/
$sql = "SELECT * FROM msgs ORDER BY id DESC";
$result = mysqli_query($link, $sql);
$num = mysqli_num_rows($result);
mysqli_close($link);

echo "<p>Записей в гостевой книге: $num</p>";

if ($num > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<hr>";
        echo "<strong>" . htmlspecialchars($row['name']) . "</strong>";
        if (!empty($row['email'])) {
            echo " (" . htmlspecialchars($row['email']) . ")";
        }
        echo "<p>" . nl2br(htmlspecialchars($row['msg'])) . "</p>";
        
        // Ссылка на удаление с подтверждением
        echo "<div style='text-align: right;'>";
        echo "<a href='?del={$row['id']}' onclick=\"return confirm('Вы уверены, что хотите удалить это сообщение?');\">Удалить</a>";
        echo "</div>";
    }
}
?>

</body>
</html>
