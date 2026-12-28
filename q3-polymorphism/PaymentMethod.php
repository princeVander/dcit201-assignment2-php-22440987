<?php
declare(strict_types=1);
// Name: Prince Kyei Baffour
// Student ID: 22440987
// Question 3
 

 interface PaymentMethod
 {
public function getName(): string;
public function getFee(float $amount): float;
         }
         