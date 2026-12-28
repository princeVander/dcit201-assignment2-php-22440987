<?php
declare(strict_types=1);
// Name: Prince Kyei Baffour
// Student ID: 22440987
// Question 4
 
 interface Exportable
 {
     public function export(array $rows): string;
         public function getFileExtension(): string;
         }
         