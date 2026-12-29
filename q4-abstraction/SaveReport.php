<?php
// Gerrard Nii Odartey Mills-Lamptey, 22470773, Question 4

require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $folder = 'output';

    if (!is_dir($folder) && !mkdir($folder, 0755, true)) {
        throw new RuntimeException("Could not create the $folder folder.");
    }

    $path = "$folder/$basename." . $e->getFileExtension();

    if (file_put_contents($path, $e->export($rows)) === false) {
        throw new RuntimeException("Could not write $path.");
    }

    return $path;
}