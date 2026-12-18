<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Attempt;
use App\Models\Catalog;

final class DashboardController extends Controller
{
    public function home(): void
    {
        $user = Auth::user();
        if ($user) {
            redirect(Auth::landingPath());
        }

        $this->render('home', ['title' => 'Study with purpose']);
    }

    public function dashboard(): void
    {
        Auth::requireUser();
        $user = Auth::user();
        $courses = Catalog::courses();
        $selectedCourseId = filter_input(INPUT_GET, 'course', FILTER_VALIDATE_INT) ?: 0;
        $selectedCourse = null;
        foreach ($courses as $course) {
            if ((int) $course['id'] === $selectedCourseId) {
                $selectedCourse = $course;
                break;
            }
        }

        $this->render('dashboard', [
            'title' => 'Your study dashboard',
            'courses' => $courses,
            'selectedCourse' => $selectedCourse,
            'subjects' => $selectedCourse ? Catalog::subjectsForCourse($selectedCourseId) : [],
            'stats' => Attempt::summaryForUser((int) $user['id']),
            'recentAttempts' => Attempt::recentForUser((int) $user['id']),
        ]);
    }
}
