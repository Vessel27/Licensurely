<section class="dashboard-head">
    <div class="container">
        <div class="section-kicker">YOUR LEARNING SPACE</div>
        <h1>Good to see you, <?= e(explode(' ', \App\Core\Auth::user()['name'])[0]) ?>.</h1>
        <p class="section-lead">A steady practice habit can take you a long way. What would you like to work on today?</p>
        <div class="stats-grid">
            <div class="stat-card"><span class="stat-icon">◷</span><span class="stat-label">Practice sets</span><strong><?= e($stats['attempts']) ?></strong></div>
            <div class="stat-card"><span class="stat-icon">✓</span><span class="stat-label">Questions answered</span><strong><?= e($stats['answered']) ?></strong></div>
            <div class="stat-card"><span class="stat-icon">↗</span><span class="stat-label">Average score</span><strong><?= e($stats['average_score']) ?><small>%</small></strong></div>
        </div>
    </div>
</section>
<section class="container dashboard-content">
    <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
        <div><div class="section-kicker">YOUR REVIEW LIBRARY</div><h2 class="section-title">Choose a course</h2></div>
        <span class="course-count"><?= count($courses) ?> courses available</span>
    </div>
    <?php if ($courses === []): ?>
        <div class="empty-state"><div class="empty-icon">✦</div><h3>Your course library is getting ready.</h3><p>An administrator can add courses and subject question banks from the content manager.</p></div>
    <?php else: ?>
        <div class="course-grid">
            <?php foreach ($courses as $course): ?>
                <a class="course-card <?= $selectedCourse && (int) $selectedCourse['id'] === (int) $course['id'] ? 'course-card-active' : '' ?>" href="<?= e(url('/dashboard?course=' . (int) $course['id'])) ?>">
                    <span class="course-code"><?= e($course['code']) ?></span>
                    <h3><?= e($course['name']) ?></h3>
                    <p><?= e($course['description'] ?: 'Explore subjects and practice questions for this program.') ?></p>
                    <span class="course-meta"><?= e($course['subject_count']) ?> subjects <span>·</span> <?= e($course['question_count']) ?> questions</span>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($selectedCourse): ?>
        <div class="subjects-heading">
            <div><div class="section-kicker"><?= e($selectedCourse['code']) ?> · SUBJECTS</div><h2 class="section-title"><?= e($selectedCourse['name']) ?></h2></div>
            <a class="text-link" href="<?= e(url('/dashboard')) ?>">Change course</a>
        </div>
        <?php if ($subjects === []): ?>
            <div class="empty-state compact-empty"><h3>No subjects have been added yet.</h3><p>Check back soon or ask an administrator to set up this course.</p></div>
        <?php else: ?>
            <div class="subject-list">
                <?php foreach ($subjects as $subject): ?>
                    <div class="subject-row">
                        <span class="subject-mark"><?= $subject['category'] === 'gen_ed' ? 'G' : ($subject['category'] === 'prof_ed' ? 'P' : 'M') ?></span>
                        <div class="subject-info"><span class="category-label category-<?= e($subject['category']) ?>"><?= e(category_label($subject['category'])) ?></span><h3><?= e($subject['name']) ?></h3><span><?= e($subject['question_count']) ?> practice questions</span></div>
                        <?php if ((int) $subject['question_count'] > 0): ?>
                            <a class="btn btn-primary btn-sm" href="<?= e(url('/review/start?subject_id=' . (int) $subject['id'])) ?>">Practice <span aria-hidden="true">→</span></a>
                        <?php else: ?>
                            <span class="coming-soon">Coming soon</span>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <div class="recent-section">
        <div class="d-flex justify-content-between align-items-end mb-3"><div><div class="section-kicker">YOUR MOMENTUM</div><h2 class="section-title">Recent practice</h2></div></div>
        <?php if ($recentAttempts === []): ?>
            <div class="recent-empty">Your practice history will show up here after your first set.</div>
        <?php else: ?>
            <div class="table-responsive recent-table-wrap"><table class="table align-middle recent-table"><thead><tr><th>Subject</th><th>Course</th><th>Score</th><th>Date</th></tr></thead><tbody>
                <?php foreach ($recentAttempts as $attempt): ?>
                    <tr><td><span class="category-label category-<?= e($attempt['category']) ?>"><?= e(category_label($attempt['category'])) ?></span><div class="fw-semibold mt-1"><?= e($attempt['subject_name']) ?></div></td><td><?= e($attempt['course_name']) ?></td><td><strong><?= e($attempt['score']) ?>/<?= e($attempt['total_questions']) ?></strong></td><td><?= e(date('M j, Y', strtotime($attempt['created_at']))) ?></td></tr>
                <?php endforeach; ?>
            </tbody></table></div>
        <?php endif; ?>
    </div>
</section>
