<?php
// parser.php

// 1. Читаем содержимое файла source.html в переменную
$filename = 'source.html';

if (!file_exists($filename)) {
    die("Ошибка: Файл $filename не найден!");
}

$html = file_get_contents($filename);

// 2. Инициализируем DOMDocument
$dom = new DOMDocument();

// Подавляем ошибки парсинга из-за особенностей HTML5
libxml_use_internal_errors(true);
// Загружаем HTML с сохранением кодировки UTF-8
$dom->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'));
libxml_clear_errors();

// 3. ИТЕРАЦИЯ: Удаляем тег <title>
$titles = $dom->getElementsByTagName('title');
while ($titles->length > 0) {
    $titleNode = $titles->item(0);
    $titleNode->parentNode->removeChild($titleNode);
}

// 4. ИТЕРАЦИЯ: Удаляем мета-теги (keywords и description)
$metas = $dom->getElementsByTagName('meta');

// Создаем список на удаление, чтобы итерация по $metas не сбилась
$nodesToRemove = [];

foreach ($metas as $meta) {
    $nameAttr = strtolower($meta->getAttribute('name'));
    
    if ($nameAttr === 'description' || $nameAttr === 'keywords') {
        $nodesToRemove[] = $meta;
    }
}

// Проходим циклом по найденным узлам и удаляем их
foreach ($nodesToRemove as $node) {
    $node->parentNode->removeChild($node);
}

// 5. Выводим результат
echo "<h2>Результат обработки (теги удалены):</h2>";
echo "<pre>" . htmlspecialchars($dom->saveHTML()) . "</pre>";

// Если нужно сохранить результат в новый файл:
// file_put_contents('result.html', $dom->saveHTML());
?>