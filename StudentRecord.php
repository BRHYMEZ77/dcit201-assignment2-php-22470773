<?php
// Gerrard Nii Odartey Mills-Lamptey, 22470773, Question 1

declare (strict_types= 1);

class StudentRecord {
   private array $scores = [];
   public function __construct(public readonly string $studentId, private string $name){
    if (!preg_match('/^\d{8}$/D', $studentId)) {
        throw new InvalidArgumentException("Student ID must be an 8-digit number.");
    };
    
   }
}

