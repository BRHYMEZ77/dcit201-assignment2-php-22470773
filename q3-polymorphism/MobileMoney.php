<?php
//Gerrard Nii Odartey Mills-Lamptey, 22470773, Question 3

declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/Network.php';

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {
    }
}       