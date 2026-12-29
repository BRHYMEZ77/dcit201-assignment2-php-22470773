<?php
// Gerrard Nii Odartey Mills-Lamptey, 22470773, Question 4

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter{

    protected function formatHeader(array $columns): string
    {
        return $this->formatRow($columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(',', array_map([$this, 'escape'], $row));
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
    
}