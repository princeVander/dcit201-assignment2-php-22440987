<?php
declare(strict_types=1);
// Name: Prince Kyei Baffour
// Student ID: 22440987
// Question 4
  require_once __DIR__ . '/ReportExporter.php';
  
  class MarkdownExporter extends ReportExporter
  {
 public function getFileExtension(): string
        {
 return "md";
      }

protected function formatHeader(array $columns): string
      {
return "| " . implode(" | ", $columns) . " |\n| " . implode(" | ", array_fill(0, count($columns), "---")) . " |";
     }

protected function formatRow(array $row): string
     {
return "| " . implode(" | ", array_values($row)) . " |";
     }
     }
                                                            