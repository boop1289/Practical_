<?php
header("Content-Type: text/html; charset=UTF-8");
class User {
    public string $login;
    private string $password;
    public string $email;

    public function __construct(string $login, string $password, string $email) {
        $this->login = $login;
        $this->password = $password;
        $this->email = $email;
    }
    public function showInfo(): void {
        echo "Логин: {$this->login}<br>Пароль: " . str_repeat('*', strlen($this->password)) . "<br>Email: {$this->email}<br><br>";
    }
    public function __destruct() {
        echo "Пользователь {$this->login} удалён из системы<br>";
    }
}
$user1 = new User('ivan_petrov', '1234', 'ivan@example.com');
$user2 = new User('anna', '5678', 'anna@example.com');
$user1->showInfo();
$user2->showInfo();
echo 'Вызов unset():<br>';
unset($user1);
echo 'Конец скрипта:<br>';
