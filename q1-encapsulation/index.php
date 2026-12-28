<?php
declare(strict_types=1);
// Name: Prince Kyei Baffour
// Student ID: 22440987
// Question 1

require_once __DIR__ . '/StudentRecord.php';
 $record = new StudentRecord("22440987", "Prince Kyei Baffour");
 echo "Valid score added: " . ($record->addScore("DCIT 201", 85.0) ? "true" : "false") . "\n";
 echo "Valid score added: " . ($record->addScore("DCIT 204", 72.0) ? "true" : "false") . "\n";
 echo "Add Score above 100 : " . ($record->addScore("DCIT 205", 105.0) ? "true" : "false") . "\n";
 echo "Add duplicate course : " . ($record->addScore("DCIT 201", 90.0) ? "true" : "false") . "\n";
 echo "Add badly formatted course : " . ($record->addScore("dcit201", 80.0) ? "true" : "false") . "\n";

 echo "Average: " . $record->getAverage() . "\n";
 echo "Grade for DCIT 201: " . $record->getGrade("DCIT 201") . "\n";
 echo "Grade for DCIT 204: " . $record->getGrade("DCIT 204") . "\n";
 echo "Grade for missing course: " . $record->getGrade("DCIT 999") . "\n";

 try {
 $record->setName("   ");
 } catch (InvalidArgumentException $e) {
 echo "Caught empty name: " . $e->getMessage() . "\n";
            }

     try {
    $x = $record->scores;
    } catch (Error $e) {
    echo "Caught private scores access: " . $e->getMessage() . "\n";
        }

    try {
   $record->studentId = "99999999";
   } catch (Error $e) {
   echo "Caught readonly studentId change: " . $e->getMessage() . "\n";
                            }
                            
 
