<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Attempt;
use App\Models\Catalog;
use App\Models\Question;

final class AdminController extends Controller
{
    public function dashboard(): void
    {
        Auth::requireAdmin();
        $courses = Catalog::courses();

        $this->render('admin/dashboard', [
            'title' => 'Admin dashboard',
            'stats' => Attempt::adminDashboardStats(),
            'catalog' => [
                'courses' => count($courses),
                'subjects' => array_sum(array_map(static fn (array $course): int => (int) $course['subject_count'], $courses)),
                'questions' => array_sum(array_map(static fn (array $course): int => (int) $course['question_count'], $courses)),
            ],
            'recentAttempts' => Attempt::recentForAdmin(),
        ]);
    }

    public function index(): void
    {
        Auth::requireAdmin();
        $this->render('admin/index', [
            'title' => 'Content management',
            'courses' => Catalog::courses(),
            'subjects' => Catalog::allSubjects(),
        ]);
    }

    public function progress(): void
    {
        Auth::requireAdmin();

        $attempts = $this->attemptsWithAnswers();
        [$mostMissed, $mostCorrect] = $this->questionRankings($attempts);

        $this->render('admin/progress', [
            'title' => 'Learner progress',
            'learners' => Attempt::adminProgress(),
            'attempts' => $attempts,
            'mostMissed' => $mostMissed,
            'mostCorrect' => $mostCorrect,
        ]);
    }

    public function reports(): void
    {
        Auth::requireAdmin();

        $attempts = $this->attemptsWithAnswers();
        [$mostMissed, $mostCorrect] = $this->questionRankings($attempts);
        $this->render('admin/reports', [
            'title' => 'Question reports',
            'overview' => $this->reportOverview($attempts),
            'mostMissed' => $mostMissed,
            'mostCorrect' => $mostCorrect,
        ]);
    }

    private function attemptsWithAnswers(): array
    {
        $attempts = Attempt::adminAttempts();
        foreach ($attempts as &$attempt) {
            $attempt['answers'] = json_decode($attempt['answers_json'], true, 512, JSON_THROW_ON_ERROR);
            unset($attempt['answers_json']);
        }
        unset($attempt);

        return $attempts;
    }

    private function questionRankings(array $attempts): array
    {
        $questionPerformance = [];
        foreach ($attempts as $attempt) {
            foreach ($attempt['answers'] as $answer) {
                $source = in_array($answer['question_source'] ?? '', ['sample', 'custom'], true)
                    ? $answer['question_source']
                    : 'existing';
                $questionId = isset($answer['question_id']) ? (int) $answer['question_id'] : null;
                $prompt = (string) ($answer['prompt'] ?? '');
                $key = hash('sha256', serialize([
                    (int) $attempt['subject_id'],
                    $questionId,
                    $source,
                    $prompt,
                ]));

                if (!isset($questionPerformance[$key])) {
                    $questionPerformance[$key] = [
                        'course_name' => $attempt['course_name'],
                        'subject_name' => $attempt['subject_name'],
                        'question_id' => $questionId,
                        'question_source' => $source,
                        'prompt' => $prompt,
                        'total_answers' => 0,
                        'correct_answers' => 0,
                        'incorrect_answers' => 0,
                        'skipped_answers' => 0,
                    ];
                }

                $isCorrect = !empty($answer['correct']);
                $isSkipped = ($answer['selected'] ?? '') === '';
                $questionPerformance[$key]['total_answers']++;
                $questionPerformance[$key]['correct_answers'] += $isCorrect ? 1 : 0;
                $questionPerformance[$key]['incorrect_answers'] += $isCorrect ? 0 : 1;
                $questionPerformance[$key]['skipped_answers'] += $isSkipped ? 1 : 0;
            }
        }
        $questionPerformance = array_values($questionPerformance);

        $mostMissed = $questionPerformance;
        usort($mostMissed, static function (array $left, array $right): int {
            return (int) $right['incorrect_answers'] <=> (int) $left['incorrect_answers']
                ?: (int) $right['total_answers'] <=> (int) $left['total_answers'];
        });
        $mostCorrect = $questionPerformance;
        usort($mostCorrect, static function (array $left, array $right): int {
            return (int) $right['correct_answers'] <=> (int) $left['correct_answers']
                ?: (int) $right['total_answers'] <=> (int) $left['total_answers'];
        });

        return [
            array_slice($mostMissed, 0, 10),
            array_slice($mostCorrect, 0, 10),
        ];
    }

    private function reportOverview(array $attempts): array
    {
        $learnerIds = [];
        $subjects = [];
        $overview = [
            'practice_sets' => count($attempts),
            'questions_answered' => 0,
            'correct_answers' => 0,
            'incorrect_answers' => 0,
            'skipped_answers' => 0,
        ];

        foreach ($attempts as $attempt) {
            $learnerIds[(int) $attempt['user_id']] = true;
            $subjectId = (int) $attempt['subject_id'];
            if (!isset($subjects[$subjectId])) {
                $subjects[$subjectId] = [
                    'course_name' => $attempt['course_name'],
                    'subject_name' => $attempt['subject_name'],
                    'practice_sets' => 0,
                    'questions_answered' => 0,
                    'correct_answers' => 0,
                    'incorrect_answers' => 0,
                    'skipped_answers' => 0,
                ];
            }
            $subjects[$subjectId]['practice_sets']++;

            foreach ($attempt['answers'] as $answer) {
                $isCorrect = !empty($answer['correct']);
                $isSkipped = ($answer['selected'] ?? '') === '';
                $overview['questions_answered']++;
                $overview['correct_answers'] += $isCorrect ? 1 : 0;
                $overview['incorrect_answers'] += $isCorrect ? 0 : 1;
                $overview['skipped_answers'] += $isSkipped ? 1 : 0;

                $subjects[$subjectId]['questions_answered']++;
                $subjects[$subjectId]['correct_answers'] += $isCorrect ? 1 : 0;
                $subjects[$subjectId]['incorrect_answers'] += $isCorrect ? 0 : 1;
                $subjects[$subjectId]['skipped_answers'] += $isSkipped ? 1 : 0;
            }
        }

        $overview['active_learners'] = count($learnerIds);
        $overview['accuracy'] = $overview['questions_answered'] > 0
            ? (int) round($overview['correct_answers'] / $overview['questions_answered'] * 100)
            : 0;

        $subjects = array_values($subjects);
        foreach ($subjects as &$subject) {
            $subject['accuracy'] = $subject['questions_answered'] > 0
                ? (int) round($subject['correct_answers'] / $subject['questions_answered'] * 100)
                : 0;
        }
        unset($subject);
        usort($subjects, static function (array $left, array $right): int {
            return (int) $right['questions_answered'] <=> (int) $left['questions_answered']
                ?: strcmp($left['subject_name'], $right['subject_name']);
        });

        return [
            'summary' => $overview,
            'subjects' => $subjects,
        ];
    }

    public function addCourse(): void
    {
        Auth::requireAdmin();
        $this->verifyCsrf();
        $name = trim((string) ($_POST['name'] ?? ''));
        $code = trim((string) ($_POST['code'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        if ($name === '' || strlen($name) > 160 || $code === '' || strlen($code) > 20) {
            flash('danger', 'A course name and short course code are required.');
            redirect('/admin/content');
        }

        Catalog::addCourse($name, $code, $description);
        flash('success', 'Course added. Add its subjects to organize the reviewer.');
        redirect('/admin/content');
    }

    public function addSubject(): void
    {
        Auth::requireAdmin();
        $this->verifyCsrf();
        $courseId = filter_var($_POST['course_id'] ?? null, FILTER_VALIDATE_INT);
        $name = trim((string) ($_POST['name'] ?? ''));
        $category = (string) ($_POST['category'] ?? '');
        if (!$courseId || $name === '' || strlen($name) > 160
            || !in_array($category, ['gen_ed', 'prof_ed', 'major'], true)) {
            flash('danger', 'Choose a course, enter a subject name, and choose a valid category.');
            redirect('/admin/content');
        }

        Catalog::addSubject($courseId, $name, $category);
        flash('success', 'Subject added. You can now add questions to it.');
        redirect('/admin/content');
    }

    public function addQuestion(): void
    {
        Auth::requireAdmin();
        $this->verifyCsrf();
        $subjectId = filter_var($_POST['subject_id'] ?? null, FILTER_VALIDATE_INT);
        $prompt = trim((string) ($_POST['prompt'] ?? ''));
        $choices = [];
        foreach (['A', 'B', 'C', 'D'] as $letter) {
            $choices[$letter] = trim((string) ($_POST['choice_' . strtolower($letter)] ?? ''));
        }
        $correct = strtoupper((string) ($_POST['correct_choice'] ?? ''));
        $explanation = trim((string) ($_POST['explanation'] ?? ''));
        if (!$subjectId || $prompt === '' || strlen($prompt) > 10000
            || in_array('', $choices, true) || !in_array($correct, ['A', 'B', 'C', 'D'], true)) {
            flash('danger', 'Complete the question, all four choices, and select the correct answer.');
            redirect('/admin/content');
        }

        Question::add($subjectId, $prompt, $choices, $correct, $explanation);
        flash('success', 'Question added to the practice bank.');
        redirect('/admin/content');
    }
}
