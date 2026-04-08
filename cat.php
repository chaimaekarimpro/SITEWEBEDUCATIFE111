<?php
$content = mb_convert_encoding(file_get_contents('log.txt'), 'UTF-8', 'UTF-16LE');
if (preg_match('/SQLSTATE.*?\]/s', $content, $matches)) {
    echo "ERROR: " . $matches[0] . "\n";
} else {
    echo substr($content, 0, 500);
}
