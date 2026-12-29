<?php
//Gerrard Nii Odartey Mills-Lamptey, 22470773, Question 3

declare(strict_types=1);

require_once __DIR__ ."/PaymentMethod.php";

class CashPayment implements PaymentMethod{
    public function getName(): string
    {
        return 'Cash Payment';
    }
    public function getFee(float $amount): float
    {
        return 0.0;
    }
}