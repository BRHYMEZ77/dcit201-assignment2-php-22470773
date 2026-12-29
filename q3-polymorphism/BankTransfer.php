<?php
//Gerrard Nii Odartey Mills-Lamptey, 22470773, Question 3

declare(strict_types= 1);

require_once __DIR__ . '/PaymentMethod.php';

class BankTransfer implements PaymentMethod{
    private const FLAT_FEE = 3.50;

    public function __construct(private string $bankName) {
    }

    public function getBankName(): string {
        return "Bank Transfer ({$this->bankName})";
    }

    public function getName(): string {
        return 'Bank Transfer';
    }

    public function getFee(float $amount): float
    {
        return self::FLAT_FEE;
    }
}
