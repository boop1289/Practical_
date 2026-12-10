<?php
header("Content-Type: text/html; charset=UTF-8");
trait Loggable {
    private array $logs = [];
    public function log(string $message): void {
        $this->logs[] = date('Y-m-d H:i:s') . ' ' . $message;
    }
    public function printLogs(): void {
        foreach ($this->logs as $log) { echo htmlspecialchars($log) . '<br>'; }
    }
}
trait Timestampable {
    private string $createdAt;
    public function setCreatedAt(): void {
        $this->createdAt = date('Y-m-d H:i:s');
    }
    public function getCreatedAt(): string {
        return $this->createdAt;
    }
}
class Order {
    use Loggable, Timestampable;
    private string $item;

    public function __construct(string $item) {
        $this->item = $item;
        $this->setCreatedAt();
        $this->log("Создан заказ: {$item}");
    }
}
class User { use Loggable; }
$order = new Order('Книга');
echo 'Время создания заказа: ' . $order->getCreatedAt() . '<br>';
$order->printLogs();
$user = new User();
$user->log('Пользователь вошёл в систему');
$user->printLogs();
