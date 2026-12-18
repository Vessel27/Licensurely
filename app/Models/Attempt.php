<?php

namespace App\Models;

use App\Core\Database;

final class Attempt
{
    public static function create(int $userId, int $subjectId, int $score, int $total, array $answers): int
    {
        $statement = Database::connection()->prepare(
            'INSERT INTO attempts (user_id, subject_id, score, total_questions, answers_json)
             VALUES (:user_id, :subject_id, :score, :total, :answers)'
        );
        $statement->execute([
            'user_id' => $userId,
            'subject_id' => $subjectId,
            'score' => $score,
            'total' => $total,
            'answers' => json_encode($answers, JSON_THROW_ON_ERROR),
        ]);

        return (int) Database::connection()->lastInsertId();
    }

    public static function summaryForUser(int $userId): array
    {
        $statement = Database::connection()->prepare(
            'SELECT COUNT(*) AS attempts, COALESCE(SUM(score), 0) AS correct,
                    COALESCE(SUM(total_questions), 0) AS answered,
                    COALESCE(ROUND(AVG(score / NULLIF(total_questions, 0) * 100)), 0) AS average_score
             FROM attempts WHERE user_id = :user_id'
        );
        $statement->execute(['user_id' => $userId]);

        return $statement->fetch();
    }

    public static function recentForUser(int $userId, int $limit = 5): array
    {
        $statement = Database::connection()->prepare(
            'SELECT a.*, s.name AS subject_name, s.category, c.name AS course_name
             FROM attempts a
             JOIN subjects s ON s.id = a.subject_id
             JOIN courses c ON c.id = s.course_id
             WHERE a.user_id = :user_id ORDER BY a.created_at DESC LIMIT ' . max(1, min(20, $limit))
        );
        $statement->execute(['user_id' => $userId]);

        return $statement->fetchAll();
    }

    public static function adminProgress(): array
    {
        $statement = Database::connection()->query(
            'SELECT u.id, u.name, u.email, COUNT(a.id) AS practice_sets,
                    COALESCE(SUM(a.total_questions), 0) AS questions_answered,
                    COALESCE(SUM(a.score), 0) AS correct_answers,
                    COALESCE(SUM(a.total_questions - a.score), 0) AS incorrect_answers,
                    COALESCE(ROUND(100 * SUM(a.score) / NULLIF(SUM(a.total_questions), 0)), 0) AS accuracy,
                    MAX(a.created_at) AS last_activity
             FROM users u
             LEFT JOIN attempts a ON a.user_id = u.id
             WHERE u.role = \'student\'
             GROUP BY u.id, u.name, u.email
             ORDER BY last_activity DESC, u.name'
        );

        return $statement->fetchAll();
    }

    public static function adminDashboardStats(): array
    {
        return Database::connection()->query(
            'SELECT
                (SELECT COUNT(*) FROM users WHERE role = \'student\') AS learners,
                (SELECT COUNT(*) FROM attempts) AS practice_sets,
                (SELECT COALESCE(SUM(total_questions), 0) FROM attempts) AS questions_answered,
                COALESCE((
                    SELECT ROUND(100 * SUM(score) / NULLIF(SUM(total_questions), 0))
                    FROM attempts
                ), 0) AS overall_accuracy'
        )->fetch();
    }

    public static function recentForAdmin(int $limit = 8): array
    {
        return Database::connection()->query(
            'SELECT a.id, a.created_at, a.score, a.total_questions,
                    u.name AS user_name, s.name AS subject_name, c.name AS course_name
             FROM attempts a
             JOIN users u ON u.id = a.user_id
             JOIN subjects s ON s.id = a.subject_id
             JOIN courses c ON c.id = s.course_id
             ORDER BY a.created_at DESC, a.id DESC
             LIMIT ' . max(1, min(50, $limit))
        )->fetchAll();
    }

    public static function adminAttempts(): array
    {
        $statement = Database::connection()->query(
            'SELECT a.id, a.user_id, a.subject_id, a.created_at, a.score, a.total_questions, a.answers_json,
                    u.name AS user_name,
                    c.name AS course_name, s.name AS subject_name
             FROM attempts a
             JOIN users u ON u.id = a.user_id
             JOIN subjects s ON s.id = a.subject_id
             JOIN courses c ON c.id = s.course_id
             ORDER BY a.created_at DESC, a.id DESC'
        );

        return $statement->fetchAll();
    }
}
