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
}
