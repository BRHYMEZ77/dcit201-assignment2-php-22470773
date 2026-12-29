<?php
//Gerrard Nii Odartey Mills-Lamptey, 22470773, Question 2

class Product {
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
}
}