<?php
// Gerrard Nii Odartey Mills-Lamptey, 22470773, Question 4


interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
