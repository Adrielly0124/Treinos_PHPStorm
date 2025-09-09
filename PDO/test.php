<?php

use Alura\Pdo\infrastructure\Repository\PdoStudentRepository

$pdo = new PDO('...');
$repository = new PdoStudentRepository($pdo);

empty($repository->allStudents());
