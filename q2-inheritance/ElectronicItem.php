<?php

declare(strict_types=1);

// Name: Nicholas
// Student ID: 22489222
// Question 2: ElectronicItem

require_once 'Product.php';

class ElectronicItem extends Product
{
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
        return parent::getSummary()
            . ", Warranty: {$this->warrantyMonths} months";
    }
}