<?php
declare(strict_types=1);
// Name: Prince Kyei Baffour
// Student ID: 22440987
// Question 3
  require_once __DIR__ . '/MobileMoney.php';
  require_once __DIR__ . '/CardPayment.php';
  require_once __DIR__ . '/CashPayment.php';
  require_once __DIR__ . '/BankTransfer.php';
  require_once __DIR__ . '/checkout.php';

 $methods = [
        new MobileMoney(Network::MTN, "0241234567"),
            new CardPayment("1234567890123456"),
                new CashPayment(),
                    new BankTransfer("GCB Bank"),
                    ];
 
  foreach ($methods as $method) {
        echo checkout($method, 100.00) . "\n";
        }
  
  try {
        new MobileMoney(Network::Telecel, "12345");
        } catch (InvalidArgumentException $e) {
            echo "Caught invalid phone: " . $e->getMessage() . "\n";
            }
            
  