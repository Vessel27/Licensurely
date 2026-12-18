<?php

namespace App\Models;

use App\Core\Database;

final class Catalog
{
    public static function subject(int $subjectId): ?array
    {
        $statement = Database::connection()->prepare(
            'SELECT s.*, c.name AS course_name, c.code AS course_code
             FROM subjects s JOIN courses c ON c.id = s.course_id
             WHERE s.id = :id AND s.is_active = 1 AND c.is_active = 1 LIMIT 1'
        );
        $statement->execute(['id' => $subjectId]);
        $subject = $statement->fetch();

        return $subject ?: null;
    }

    public static function courses(): array
    {
        return Database::connection()->query(
            'SELECT c.*, COUNT(DISTINCT s.id) AS subject_count, COUNT(DISTINCT q.id) AS question_count
             FROM courses c
             LEFT JOIN subjects s ON s.course_id = c.id
             LEFT JOIN questions q ON q.subject_id = s.id AND q.is_active = 1
             WHERE c.is_active = 1
             GROUP BY c.id
             ORDER BY c.name'
        )->fetchAll();
    }

    public static function subjectsForCourse(int $courseId): array
    {
        $statement = Database::connection()->prepare(
            'SELECT s.*, COUNT(q.id) AS question_count
             FROM subjects s
             LEFT JOIN questions q ON q.subject_id = s.id AND q.is_active = 1
             WHERE s.course_id = :course_id AND s.is_active = 1
             GROUP BY s.id
             ORDER BY FIELD(s.category, "gen_ed", "prof_ed", "major"), s.name'
        );
        $statement->execute(['course_id' => $courseId]);

        return $statement->fetchAll();
    }

    public static function allSubjects(): array
    {
        return Database::connection()->query(
            'SELECT s.id, s.name, s.category, c.name AS course_name
             FROM subjects s JOIN courses c ON c.id = s.course_id
             WHERE s.is_active = 1 AND c.is_active = 1
             ORDER BY c.name, FIELD(s.category, "gen_ed", "prof_ed", "major"), s.name'
        )->fetchAll();
    }

    public static function addCourse(string $name, string $code, string $description): void
    {
        $statement = Database::connection()->prepare(
            'INSERT INTO courses (name, code, description) VALUES (:name, :code, :description)'
        );
        $statement->execute(['name' => $name, 'code' => strtoupper($code), 'description' => $description]);
    }

    public static function addSubject(int $courseId, string $name, string $category): void
    {
        $statement = Database::connection()->prepare(
            'INSERT INTO subjects (course_id, name, category) VALUES (:course_id, :name, :category)'
        );
        $statement->execute(['course_id' => $courseId, 'name' => $name, 'category' => $category]);
    }
}
