<?php
declare(strict_types=1);
// Name: Prince Kyei Baffour
// Student ID: 22440987
// Question 4
 
 require_once __DIR__ . '/CsvExporter.php';
 require_once __DIR__ . '/MarkdownExporter.php';
   
   $rows = [
        ["studentId" => "22440987", "name" => "Prince Kyei Baffour", "score" => 85],
            ["studentId" => "22440988", "name" => "Ama Mensah", "score" => 92],
            ];
   $csv = new CsvExporter("DCIT 201 Lab Scores", "2026-12-27");
   echo "Extension: " . $csv->getFileExtension() . "\n";
   echo $csv->export($rows) . "\n\n";
    
   $md = new MarkdownExporter("DCIT 201 Lab Scores", "2026-12-27");
   echo "Extension: " . $md->getFileExtension() . "\n";
   echo $md->export($rows) . "\n";

    
    try {
            $bad = new ReportExporter("DCIT 201", "2026-12-27");
            } catch (Error $e) {
                echo "Caught error: " . $e->getMessage() . "\n";
                }
    