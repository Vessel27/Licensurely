<?php

namespace App\Models;

use App\Core\Database;

final class Question
{
    public static function forSubject(int $subjectId, int $limit = 20): array
    {
        $statement = Database::connection()->prepare(
            'SELECT id, prompt, choice_a, choice_b, choice_c, choice_d, question_source
             FROM questions WHERE subject_id = :subject_id AND is_active = 1
             ORDER BY RAND() LIMIT ' . max(1, min(50, $limit))
        );
        $statement->execute(['subject_id' => $subjectId]);

        return $statement->fetchAll();
    }

    public static function byIdsForSubject(array $ids, int $subjectId): array
    {
        if ($ids === []) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $statement = Database::connection()->prepare(
            'SELECT id, prompt, choice_a, choice_b, choice_c, choice_d, correct_choice, explanation,
                    question_source
             FROM questions
             WHERE subject_id = ? AND is_active = 1 AND id IN (' . $placeholders . ')'
        );
        $statement->execute(array_merge([$subjectId], $ids));

        return $statement->fetchAll();
    }

    public static function add(
        int $subjectId,
        string $prompt,
        array $choices,
        string $correctChoice,
        string $explanation
    ): void {
        $statement = Database::connection()->prepare(
            'INSERT INTO questions
             (subject_id, prompt, choice_a, choice_b, choice_c, choice_d, correct_choice, explanation, question_source)
             VALUES (:subject_id, :prompt, :a, :b, :c, :d, :correct_choice, :explanation, \'custom\')'
        );
        $statement->execute([
            'subject_id' => $subjectId,
            'prompt' => $prompt,
            'a' => $choices['A'],
            'b' => $choices['B'],
            'c' => $choices['C'],
            'd' => $choices['D'],
            'correct_choice' => $correctChoice,
            'explanation' => $explanation,
        ]);
    }
}
