<?php
// Gerrard Nii Odartey Mills-Lamptey, 22470773, Question 4

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter {
     protected function formatHeader(array $columns): string
    {
        $heading = "# {$this->title}";

        if ($columns === []) {
            return $heading;
        }

        $divider = array_fill(0, count($columns), '---');

        return $heading . "\n\n"
            . $this->formatRow($columns) . "\n"
            . $this->formatRow($divider);
    }

    protected function formatRow(array $row): string
    {

 
}