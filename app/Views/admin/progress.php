<section class="dashboard-head admin-head">
    <div class="container">
        <div class="section-kicker">ADMIN REPORTS</div>
        <h1>Learner progress.</h1>
        <p class="section-lead">Review practice history, individual answers, and question performance across all learners.</p>
        <div class="d-flex flex-wrap gap-2 mt-2">
            <a class="btn btn-soft" href="<?= e(url('/admin/reports')) ?>">View question reports</a>
            <a class="btn btn-soft" href="<?= e(url('/admin/content')) ?>">Back to content management</a>
        </div>
    </div>
</section>

<section class="container admin-content">
    <div class="bank-overview">
        <div class="section-kicker">ALL LEARNERS</div>
        <h2 class="section-title">Progress summary</h2>
        <div class="table-responsive recent-table-wrap">
            <table class="table align-middle recent-table">
                <thead>
                <tr>
                    <th>Learner</th>
                    <th>Practice sets</th>
                    <th>Questions</th>
                    <th>Correct</th>
                    <th>Incorrect</th>
                    <th>Accuracy</th>
                    <th>Last activity</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($learners as $learner): ?>
                    <tr>
                        <td>
                            <strong><?= e($learner['name']) ?></strong><br>
                            <span class="text-muted"><?= e($learner['email']) ?></span>
                        </td>
                        <td><?= (int) $learner['practice_sets'] ?></td>
                        <td><?= (int) $learner['questions_answered'] ?></td>
                        <td><?= (int) $learner['correct_answers'] ?></td>
                        <td><?= (int) $learner['incorrect_answers'] ?></td>
                        <td><?= (int) $learner['accuracy'] ?>%</td>
                        <td><?= e($learner['last_activity'] ?? 'No attempts yet') ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if ($learners === []): ?>
                    <tr><td colspan="7" class="text-muted">No learner accounts yet.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="bank-overview">
        <div class="section-kicker">QUESTION ANALYSIS</div>
        <h2 class="section-title">Most often missed</h2>
        <p class="section-lead">Questions are ranked by incorrect answers. Skipped questions are counted as incorrect for scoring and shown separately.</p>
        <div class="table-responsive recent-table-wrap">
            <table class="table align-middle recent-table">
                <thead>
                <tr>
                    <th>Course / subject</th>
                    <th>Question and source</th>
                    <th>Incorrect</th>
                    <th>Correct</th>
                    <th>Skipped</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($mostMissed as $question): ?>
                    <tr>
                        <td><?= e($question['course_name']) ?><br><span class="text-muted"><?= e($question['subject_name']) ?></span></td>
                        <td>
                            <strong><?= e($question['prompt']) ?></strong><br>
                            <span class="text-muted"><?= e(match ($question['question_source']) {
                                'sample' => 'Sample question',
                                'custom' => 'Admin-created custom question',
                                default => 'Existing question (source not recorded)',
                            }) ?></span>
                        </td>
                        <td><?= (int) $question['incorrect_answers'] ?></td>
                        <td><?= (int) $question['correct_answers'] ?></td>
                        <td><?= (int) $question['skipped_answers'] ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if ($mostMissed === []): ?>
                    <tr><td colspan="5" class="text-muted">No submitted answers to analyze yet.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="bank-overview">
        <div class="section-kicker">QUESTION ANALYSIS</div>
        <h2 class="section-title">Most often answered correctly</h2>
        <div class="table-responsive recent-table-wrap">
            <table class="table align-middle recent-table">
                <thead>
                <tr>
                    <th>Course / subject</th>
                    <th>Question and source</th>
                    <th>Correct</th>
                    <th>Incorrect</th>
                    <th>Total answers</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($mostCorrect as $question): ?>
                    <tr>
                        <td><?= e($question['course_name']) ?><br><span class="text-muted"><?= e($question['subject_name']) ?></span></td>
                        <td>
                            <strong><?= e($question['prompt']) ?></strong><br>
                            <span class="text-muted"><?= e(match ($question['question_source']) {
                                'sample' => 'Sample question',
                                'custom' => 'Admin-created custom question',
                                default => 'Existing question (source not recorded)',
                            }) ?></span>
                        </td>
                        <td><?= (int) $question['correct_answers'] ?></td>
                        <td><?= (int) $question['incorrect_answers'] ?></td>
                        <td><?= (int) $question['total_answers'] ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if ($mostCorrect === []): ?>
                    <tr><td colspan="5" class="text-muted">No submitted answers to analyze yet.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="bank-overview">
        <div class="section-kicker">FULL HISTORY</div>
        <h2 class="section-title">Practice attempts and answers</h2>
        <?php foreach ($attempts as $attempt): ?>
            <details class="admin-attempt">
                <summary>
                    <strong><?= e($attempt['user_name']) ?></strong>
                    <span class="text-muted"><?= e($attempt['course_name']) ?> · <?= e($attempt['subject_name']) ?></span>
                    <span><?= (int) $attempt['score'] ?>/<?= (int) $attempt['total_questions'] ?> correct</span>
                    <span class="text-muted"><?= e($attempt['created_at']) ?></span>
                </summary>
                <div class="admin-attempt-answers">
                    <?php foreach ($attempt['answers'] as $index => $answer): ?>
                        <?php
                        $choices = is_array($answer['choices'] ?? null) ? $answer['choices'] : [];
                        $selected = in_array($answer['selected'] ?? '', ['A', 'B', 'C', 'D'], true)
                            ? $answer['selected']
                            : '';
                        $correctChoice = in_array($answer['correct_choice'] ?? '', ['A', 'B', 'C', 'D'], true)
                            ? $answer['correct_choice']
                            : '';
                        ?>
                        <article class="admin-answer">
                            <div class="d-flex justify-content-between gap-3 flex-wrap">
                                <strong>Question <?= (int) $index + 1 ?></strong>
                                <span class="badge <?= !empty($answer['correct']) ? 'text-bg-success' : 'text-bg-danger' ?>">
                                    <?= !empty($answer['correct']) ? 'Correct' : 'Incorrect' ?>
                                </span>
                            </div>
                            <p class="text-muted small mt-2 mb-1"><?= e(match ($answer['question_source'] ?? 'existing') {
                                'sample' => 'Sample question',
                                'custom' => 'Admin-created custom question',
                                default => 'Existing question (source not recorded)',
                            }) ?></p>
                            <p class="mb-2"><?= e($answer['prompt'] ?? '') ?></p>
                            <ul class="mb-2">
                                <?php foreach (['A', 'B', 'C', 'D'] as $letter): ?>
                                    <li><strong><?= $letter ?>.</strong> <?= e($choices[$letter] ?? '') ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <p class="mb-1"><strong>Learner answer:</strong>
                                <?= $selected === '' ? 'Not answered' : e($selected . '. ' . ($choices[$selected] ?? '')) ?>
                            </p>
                            <p class="mb-1"><strong>Correct answer:</strong>
                                <?= $correctChoice === '' ? 'Unavailable' : e($correctChoice . '. ' . ($choices[$correctChoice] ?? '')) ?>
                            </p>
                            <?php if (!empty($answer['explanation'])): ?>
                                <p class="text-muted mb-0"><strong>Explanation:</strong> <?= e($answer['explanation']) ?></p>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                </div>
            </details>
        <?php endforeach; ?>
        <?php if ($attempts === []): ?>
            <p class="text-muted mt-3">No practice attempts yet.</p>
        <?php endif; ?>
    </div>
</section>
