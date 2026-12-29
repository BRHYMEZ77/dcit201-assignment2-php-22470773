<?php
// Gerrard Nii Odartey Mills-Lamptey, 22470773, Question 4

declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/SaveReport.php';

$rows = [
    ['Name' => 'Ama Mensah',   'Lab 1' => 18, 'Lab 2' => 17, 'Total' => 35],
    ['Name' => 'Kofi Boateng', 'Lab 1' => 15, 'Lab 2' => 19, 'Total' => 34],
    ['Name' => 'Esi Owusu',    'Lab 1' => 20, 'Lab 2' => 16, 'Total' => 36],
];

$title = 'Lab Scores';
$date = date('Y-m-d');

$exporters = [
    new CsvExporter($title, $date),
    new MarkdownExporter($title, $date),
];

foreach ($exporters as $exporter) {
    echo '--- ' . get_class($exporter) . " ---\n";
    echo $exporter->export($rows);
    echo 'Saved to: ' . saveReport($exporter, $rows, 'lab_scores') . "\n\n";
}

echo "--- Instantiating the abstract class ---\n";

