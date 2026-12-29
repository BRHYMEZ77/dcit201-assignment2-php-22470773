<?php
//Gerrard Nii Odartey Mills-Lamptey, 22470773, Question 2

require_once __DIR__ . '/ElectronicItem.php';

class SmartPhone extends ElectronicItem{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGB
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

     public function getSummary(): string
    {
        return parent::getSummary() . ", Storage: {$this->storageGB}GB";
    }

}