<?php
declare(strict_types=1);

/*
Добавление автозагрузки классов
*/
spl_autoload_register(function (string $className): void {

	$className = str_replace('App\\', '', $className);
	$filePath = __DIR__ . '/src/' . str_replace('\\', '/', $className) . '.php';
	
	if (file_exists($filePath)) {
		require_once $filePath;
	}
});

use App\Classes\User;
use App\Classes\SuperUser;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<title>Пользователи</title>
</head>
<body>
<?php
echo "<h2>Обычные пользователи:</h2>";

$user1 = new User('Кевин', 'kevin2', 'dramaqueen');
$user2 = new User('Нил', 'neil10', 'imfine');
$user3 = new User('Эндрю', 'andrew3', '12345678');

$user1->showInfo();
$user2->showInfo();
$user3->showInfo();

echo "<h2>Супер-пользователь:</h2>";

$superUser = new SuperUser('Таня', 'admin', 'secret', 'Администратор');
$superUser->showInfo();
?>

	<p>Конец скрипта. Сейчас сработают деструкторы:</p>

<?php
unset($user1, $user2, $user3, $superUser);
?>
</body>
</html>
