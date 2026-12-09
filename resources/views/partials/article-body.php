<?php
declare(strict_types=1);

/** @var string $body */
$lines = preg_split('/\R/', trim($body)) ?: [];
$inList = false;
$inQuote = false;

$closeList = static function () use (&$inList): void {
    if ($inList) {
        echo '</ul>';
        $inList = false;
    }
};
$closeQuote = static function () use (&$inQuote): void {
    if ($inQuote) {
        echo '</blockquote>';
        $inQuote = false;
    }
};

foreach ($lines as $line) {
    $line = trim($line);
    if ($line === '') {
        $closeList();
        $closeQuote();
        continue;
    }

    if (str_starts_with($line, '### ')) {
        $closeList(); $closeQuote();
        echo '<h3>' . e(substr($line, 4)) . '</h3>';
        continue;
    }
    if (str_starts_with($line, '## ')) {
        $closeList(); $closeQuote();
        echo '<h2>' . e(substr($line, 3)) . '</h2>';
        continue;
    }
    if (str_starts_with($line, '> ')) {
        $closeList();
        if (! $inQuote) { echo '<blockquote>'; $inQuote = true; }
        echo '<p>' . e(substr($line, 2)) . '</p>';
        continue;
    }
    if (str_starts_with($line, '- ') || str_starts_with($line, '* ')) {
        $closeQuote();
        if (! $inList) { echo '<ul>'; $inList = true; }
        echo '<li>' . e(substr($line, 2)) . '</li>';
        continue;
    }
    if ($line === '---') {
        $closeList(); $closeQuote();
        echo '<hr>';
        continue;
    }

    $closeList(); $closeQuote();
    echo '<p>' . e($line) . '</p>';
}
$closeList();
$closeQuote();