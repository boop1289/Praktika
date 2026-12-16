<?php
// Розенберг Денис, ИС-381
header('Content-Type: text/html; charset=utf-8');
class User {
    public function __construct(private string $login, private string $password, private string $email) {}
    public function showInfo(): void {
        echo 'Логин: ' . htmlspecialchars($this->login) . '<br>';
        echo 'Пароль: ' . str_repeat('*', strlen($this->password)) . '<br>';
        echo 'Email: ' . htmlspecialchars($this->email) . '<br><br>';
    }
    public function __destruct() {
        echo "Пользователь {$this->login} удалён из системы<br>";
    }
}
$u1 = new User('ivan_petrov', '1234', 'ivan@example.com');
$u2 = new User('denis', '5678', 'denis@example.com');
$u1->showInfo();
$u2->showInfo();
unset($u1);
echo 'Конец скрипта<br>';
