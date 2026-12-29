<?php
// Gerrard Nii Odartey Mills-Lamptey, 22470773, Question 1

declare (strict_types= 1);

class StudentRecord {
   private array $scores = [];

   public function __construct(public readonly string $studentId, private string $name)
   {
        if (!preg_match('/^\d{8}$/D', $studentId)) {
            throw new InvalidArgumentException("Student ID must be an 8-digit number.");
        }

        $this->setName($name);
   }

    public function setName(string $name): void
    {
        $name = trim($name);
        if ($name === '') {
            throw new InvalidArgumentException('Name cannot be empty.');
        }
        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

   public function addScore(string $courseCode, float $score): bool
    {
        if (!preg_match('/^[A-Z]{4} \d{3}$/D', $courseCode)
            || $score < 0 || $score > 100
            || isset($this->scores[$courseCode])) {
            return false;
        }
        $this->scores[$courseCode] = $score;
        return true;
    }
}
