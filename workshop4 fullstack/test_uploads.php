<?php

$folder = __DIR__ . '/uploads';

echo "Folder exists: " . (is_dir($folder) ? "YES" : "NO") . "<br>";
echo "Folder writable: " . (is_writable($folder) ? "YES" : "NO") . "<br>";

$file = $folder . '/test.txt';

if (file_put_contents($file, 'Testing upload permissions') !== false) {
    echo "File creation: SUCCESS";
} else {
    echo "File creation: FAILED";
}