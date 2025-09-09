<?php

namespace Alura\Pdo\Domain\Repository;

use Alura\Pdo\Domain\Model\Student;

interface StudentRepository
{
    public function allStudents(): array; /**acessa todos os estudantes*/
    public function studentsBirthAt(\DateTimeInterface $birthDate): array;/**devolver estudantes nascidos em determinada data*/
    public function save(Student $student): bool; /**salvar um aluno*/
    public function remove(Student $student): bool; /**remover um aluno*/


}