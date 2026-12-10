<?php
header("Content-Type: text/html; charset=UTF-8");
interface Loggable {
    public function log(string $message): void;
    public function getLogs(): array;
}
interface Storable {
    public function save(): bool;
    public function load(int $id): mixed;
}
class Article implements Loggable, Storable {
    private array $logs = [];
    public string $title;
    public string $text;

    public function __construct(string $title, string $text) {
        $this->title = $title;
        $this->text = $text;
    }
    public function log(string $message): void {
        $this->logs[] = $message;
    }
    public function getLogs(): array {
        return $this->logs;
    }
    public function save(): bool {
        $this->log('Статья сохранена');
        return true;
    }
    public function load(int $id): mixed {
        return ['id' => $id, 'title' => 'Заглушка', 'text' => 'Текст статьи'];
    }
}
function process(Storable $item): void { $item->save(); }
$article = new Article('PHP', 'Интерфейсы PHP');
echo $article->title . ': ' . $article->text . '<br>';
$article->log('Статья создана');
echo 'save(): '; var_export($article->save()); echo '<br>';
echo 'load(1):<pre>'; print_r($article->load(1)); echo '</pre>';
process($article);
echo 'getLogs():<pre>'; print_r($article->getLogs()); echo '</pre>';
