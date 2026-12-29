<?php
//Gerrard Nii Odartey Mills-Lamptey, 22470773, Question 2

require_once __DIR__ . '/Product.php';

class ElectronicItem extends Product{
     public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);
    }

      public function getSummary(): string
    {
        return parent::getSummary() . ", Warranty: {$this->warrantyMonths} months";
    }
}

