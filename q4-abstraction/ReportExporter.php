<?php
// Gerrard Nii Odartey Mills-Lamptey, 22470773, Question 4

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

abstract class ReportExporter implements Exportable{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    )
    {
    }
      abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Number of records: $count. " . $this->stamp($this->date);
    }

    
}