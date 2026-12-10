<?php
header("Content-Type: text/html; charset=UTF-8");
trait JsonExporter {
    public function describe(): string {
        return json_encode(['type' => 'Report'], JSON_UNESCAPED_UNICODE);
    }
}
trait XmlExporter {
    public function describe(): string {
        return '<report><type>Report</type></report>';
    }
}
class Report {
    use JsonExporter, XmlExporter {
        JsonExporter::describe insteadof XmlExporter;
        XmlExporter::describe as describeAsXml;
    }
}
$report = new Report();
echo 'Часть А<br>JSON: ' . htmlspecialchars($report->describe()) . '<br>';
echo 'XML: ' . htmlspecialchars($report->describeAsXml()) . '<br><br>';
// Трейт Loggable из задания 3, повторён для самостоятельного запуска файла.
trait Loggable {
    private array $logs = [];
    public function log(string $message): void {
        $this->logs[] = date('Y-m-d H:i:s') . ' ' . $message;
    }
    public function printLogs(): void {
        foreach ($this->logs as $log) { echo htmlspecialchars($log) . '<br>'; }
    }
}
trait CrudOperations {
    use Loggable;
    private array $items = [];
    public function create(int $id, string $name): void {
        $this->items[$id] = $name;
        $this->log("Создан товар $id");
    }
    public function read(int $id): ?string {
        if (isset($this->items[$id])) {
            return $this->items[$id];
        }
        return null;
    }
    public function update(int $id, string $name): void {
        if (isset($this->items[$id])) {
            $this->items[$id] = $name;
            $this->log("Обновлён товар $id");
        }
    }
    public function delete(int $id): void {
        unset($this->items[$id]);
        $this->log("Удалён товар $id");
    }
}
class Product { use CrudOperations; }
$product = new Product();
echo 'Часть Б<br>';
$product->create(1, 'Книга');
echo 'Чтение: ' . $product->read(1) . '<br>';
$product->update(1, 'Учебник');
echo 'После обновления: ' . $product->read(1) . '<br>';
$product->delete(1);
echo 'После удаления: '; var_export($product->read(1)); echo '<br>';
$product->log('Проверка завершена');
$product->printLogs();
