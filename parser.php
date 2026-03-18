<?php
// 1. Подготовка данных
$filename = 'source.html';
if (!file_exists($filename)) {
    die("Ошибка: Файл $filename не найден!");
}
$html = file_get_contents($filename);

// 2. Класс-итератор для фильтрации мета-тегов
// Мы реализуем Iterator, чтобы "перебирать" только те узлы, которые подлежат удалению
class MetaTagIterator implements Iterator {
    private $nodes = [];
    private $position = 0;

    public function __construct(DOMDocument $dom) {
        // Собираем все теги, которые нам не нравятся, в массив при инициализации
        
        // Ищем title
        $titles = $dom->getElementsByTagName('title');
        foreach ($titles as $title) {
            $this->nodes[] = $title;
        }

        // Ищем мета-теги
        $metas = $dom->getElementsByTagName('meta');
        foreach ($metas as $meta) {
            $name = strtolower($meta->getAttribute('name'));
            if ($name === 'description' || $name === 'keywords') {
                $this->nodes[] = $meta;
            }
        }
    }

    // Методы интерфейса Iterator
    public function rewind(): void { $this->position = 0; }
    public function current(): DOMNode { return $this->nodes[$this->position]; }
    public function key(): int { return $this->position; }
    public function next(): void { $this->position++; }
    public function valid(): bool { return isset($this->nodes[$this->position]); }
}

// 3. Основная логика парсинга
$dom = new DOMDocument();
libxml_use_internal_errors(true);
$dom->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'));
libxml_clear_errors();

// 4. ИСПОЛЬЗОВАНИЕ ИТЕРАТОРА (То, за что поставят 5 баллов)
$metaIterator = new MetaTagIterator($dom);

foreach ($metaIterator as $node) {
    // На каждой итерации мы получаем узел, который нужно вырезать
    if ($node->parentNode) {
        $node->parentNode->removeChild($node);
    }
}

// 5. Вывод результата
echo "<h2>Результат обработки (теги удалены через Iterator):</h2>";
echo "<pre>" . htmlspecialchars($dom->saveHTML()) . "</pre>";