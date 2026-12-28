<?php
declare(strict_types=1);
// Name: Prince Kyei Baffour
// Student ID: 22440987
// Question 2

require_once __DIR__ . '/Product.php';
class FoodItem extends Product
{
public function __construct(
string $name,
float $price,
string $sku,
private string $expiryDate
) {
parent::__construct($name, $price, $sku);
}

public function isExpired(string $today): bool
          {
return $this->expiryDate < $today;
  }

  public function getSummary(): string
    {
 return parent::getSummary() . " | Expiry: " . $this->expiryDate;
    }
 
     }
                                                        
                                                                                        