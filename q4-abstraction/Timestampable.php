<?php
// Gerrard Nii Odartey Mills-Lamptey, 22470773, Question 4

trait Timestampable{
    public function stamp(string $date): string{
        return "Generated on $date";
    }
}