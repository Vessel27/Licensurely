<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Catalog;
use App\Models\Question;

final class AdminController extends Controller
{
    public function index(): void
    {
        Auth::requireAdmin();
        $this->render('admin/index', [
            'title' => 'Content management',
            'courses' => Catalog::courses(),
            'subjects' => Catalog::allSubjects(),
        ]);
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
            redirect('/admin');
        }

        Catalog::addCourse($name, $code, $description);
        flash('success', 'Course added. Add its subjects to organize the reviewer.');
        redirect('/admin');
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
            redirect('/admin');
        }

        Catalog::addSubject($courseId, $name, $category);
        flash('success', 'Subject added. You can now add questions to it.');
        redirect('/admin');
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
            redirect('/admin');
        }

        Question::add($subjectId, $prompt, $choices, $correct, $explanation);
        flash('success', 'Question added to the practice bank.');
        redirect('/admin');
    }
}
