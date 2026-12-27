<?php
declare(strict_types=1);
// Name: Prince Kyei Baffour
// Student ID: 22440987
// Question 1
 

class StudentRecord
{
private array $scores = [];

public function __construct(
public readonly string $studentId,
private string $name
     ) {
if (!preg_match('/^\d{8}$/', $studentId)) {
    throw new InvalidArgumentException("Student ID must be exactly 8 digits");
         }
}
 public function setName(string $name): void
 {
 $trimmed = trim($name);
 if ($trimmed === '') {
 throw new InvalidArgumentException("Name cannot be empty");
                     }
$this->name = $trimmed;
        }

public function getName(): string
      {
 return $this->name;
        }
                            
         }
        