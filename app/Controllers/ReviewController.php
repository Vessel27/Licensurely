<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Attempt;
use App\Models\Catalog;
use App\Models\Question;

final class ReviewController extends Controller
{
    public function start(): void
    {
        Auth::requireUser();
        $subjectId = filter_input(INPUT_GET, 'subject_id', FILTER_VALIDATE_INT);
        if (!$subjectId || !($subject = Catalog::subject($subjectId))) {
            flash('warning', 'Choose a subject to start a practice set.');
            redirect('/dashboard');
        }

        $questions = Question::forSubject($subjectId, 20);
        if ($questions === []) {
            flash('info', 'This subject does not have any questions yet. Ask an administrator to add questions.');
            redirect('/dashboard?course=' . (int) $subject['course_id']);
        }

        $quizKey = bin2hex(random_bytes(16));
        $_SESSION['quizzes'] ??= [];
        $_SESSION['quizzes'][$quizKey] = [
            'subject_id' => $subjectId,
            'question_ids' => array_map(static fn ($question) => (int) $question['id'], $questions),
        ];
        if (count($_SESSION['quizzes']) > 5) {
            $_SESSION['quizzes'] = array_slice($_SESSION['quizzes'], -5, null, true);
        }

        $this->render('review/quiz', [
            'title' => 'Practice: ' . $subject['name'],
            'subject' => $subject,
            'questions' => $questions,
            'quizKey' => $quizKey,
        ]);
    }

    public function submit(): void
    {
        Auth::requireUser();
        $this->verifyCsrf();
        $quizKey = $_POST['quiz_key'] ?? '';
        $quiz = is_string($quizKey) ? ($_SESSION['quizzes'][$quizKey] ?? null) : null;
        $postedIds = $_POST['question_ids'] ?? [];
        if (!$quiz || !is_array($postedIds) || count($postedIds) < 1 || count($postedIds) > 20) {
            flash('danger', 'That practice set was not valid. Please start another set.');
            redirect('/dashboard');
        }

        $subjectId = (int) $quiz['subject_id'];
        $ids = array_values(array_unique(array_filter(
            array_map(
                static fn ($id) => is_string($id) || is_int($id) ? filter_var($id, FILTER_VALIDATE_INT) : false,
                $postedIds
            ),
            static fn ($id) => $id !== false && $id > 0
        )));
        $questions = Question::byIdsForSubject($ids, $subjectId);
        if (count($ids) !== count($postedIds) || $ids !== $quiz['question_ids'] || count($questions) !== count($ids)) {
            flash('danger', 'The practice set changed or was invalid. Please start another set.');
            redirect('/dashboard');
        }

        $byId = [];
        foreach ($questions as $question) {
            $byId[(int) $question['id']] = $question;
        }

        $answers = $_POST['answers'] ?? [];
        if (!is_array($answers)) {
            $answers = [];
        }
        $score = 0;
        $results = [];
        foreach ($ids as $id) {
            $question = $byId[$id];
            $answer = $answers[$id] ?? '';
            $selected = is_string($answer) ? strtoupper($answer) : '';
            if (!in_array($selected, ['A', 'B', 'C', 'D'], true)) {
                $selected = '';
            }
            $correct = $selected === $question['correct_choice'];
            $score += $correct ? 1 : 0;
            $results[] = [
                'question_id' => (int) $question['id'],
                'question_source' => $question['question_source'],
                'prompt' => $question['prompt'],
                'choices' => [
                    'A' => $question['choice_a'],
                    'B' => $question['choice_b'],
                    'C' => $question['choice_c'],
                    'D' => $question['choice_d'],
                ],
                'selected' => $selected,
                'correct_choice' => $question['correct_choice'],
                'correct' => $correct,
                'explanation' => $question['explanation'],
            ];
        }

        $user = Auth::user();
        $attemptId = Attempt::create((int) $user['id'], $subjectId, $score, count($results), $results);
        unset($_SESSION['quizzes'][$quizKey]);
        $this->render('review/result', [
            'title' => 'Practice results',
            'results' => $results,
            'score' => $score,
            'attemptId' => $attemptId,
            'subject' => Catalog::subject($subjectId),
        ]);
    }
}
