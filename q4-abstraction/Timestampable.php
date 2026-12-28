<?php
declare(strict_types=1);
// Name: Prince Kyei Baffour
// Student ID: 22440987
// Question 4
  
trait Timestampable
{
    public function stamp(string $date): string
        {
                return "Generated on " . $date;
               
                }
                    }
                