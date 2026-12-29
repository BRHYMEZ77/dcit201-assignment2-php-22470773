<?php
//Gerrard Nii Odartey Mills-Lamptey, 22470773, Question 3

declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
