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
         $this->setName($name);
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
                            
         
 public function addScore(string $courseCode, float $score): bool
{
    if (!preg_match('/^[A-Z]{4} \d{3}$/', $courseCode)) {
        return false;
    }
    if ($score < 0 || $score > 100) {
        return false;
    }
    if (array_key_exists($courseCode, $this->scores)) {
        return false;
    }
    $this->scores[$courseCode] = $score;
    return true;
}
}