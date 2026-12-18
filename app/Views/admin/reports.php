<section class="content-header">
    <div class="container-fluid">
        <div class="row align-items-end mb-3">
            <div class="col-sm-8">
                <h1>Question reports</h1>
                <p class="text-secondary mb-0">Find questions learners miss most often and questions they answer correctly most often.</p>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">
        <?php $summary = $overview['summary']; ?>
        <?php $subjectChartData = array_map(static fn (array $subject): array => [
            'label' => $subject['subject_name'] . ' · ' . $subject['course_name'],
            'correctPercent' => $subject['questions_answered'] > 0 ? (int) $subject['accuracy'] : 0,
            'missedPercent' => $subject['questions_answered'] > 0 ? 100 - (int) $subject['accuracy'] : 0,
            'correct' => (int) $subject['correct_answers'],
            'missed' => (int) $subject['incorrect_answers'],
            'responses' => (int) $subject['questions_answered'],
            'practiceSets' => (int) $subject['practice_sets'],
        ], $overview['subjects']); ?>
        <div class="row report-visualizations">
            <div class="col-lg-5">
                <figure class="report-graph">
                    <figcaption class="report-graph-header">
                        <div>
                            <span class="report-graph-kicker">ALL LEARNERS</span>
                            <h2>Overall answer accuracy</h2>
                            <p><?= (int) $summary['active_learners'] ?> active learners · <?= (int) $summary['practice_sets'] ?> practice sets · <?= (int) $summary['questions_answered'] ?> responses</p>
                        </div>
                        <strong class="report-graph-score"><?= (int) $summary['accuracy'] ?><span>%</span></strong>
                    </figcaption>
                    <?php if ($summary['questions_answered'] > 0): ?>
                        <div class="report-chart-frame report-overall-chart-frame">
                            <canvas id="overallAnswerChart"
                                    aria-label="Overall correct and missed answer distribution"
                                    data-correct="<?= (int) $summary['correct_answers'] ?>"
                                    data-missed="<?= (int) $summary['incorrect_answers'] ?>"></canvas>
                        </div>
                    <?php else: ?>
                        <p class="report-empty-state">No answer data to graph yet.</p>
                    <?php endif; ?>
                    <ul class="report-legend">
                        <li><span class="report-legend-dot report-dot-correct"></span>Correct <strong><?= (int) $summary['correct_answers'] ?></strong></li>
                        <li><span class="report-legend-dot report-dot-missed"></span>Missed, including skipped <strong><?= (int) $summary['incorrect_answers'] ?></strong></li>
                        <li><span class="report-legend-dot report-dot-skipped"></span>Skipped <strong><?= (int) $summary['skipped_answers'] ?></strong></li>
                    </ul>
                </figure>
            </div>
            <div class="col-lg-7">
                <figure class="report-graph report-subject-graph">
                    <figcaption class="report-graph-header">
                        <div>
                            <span class="report-graph-kicker">SUBJECT BREAKDOWN</span>
                            <h2>Accuracy by subject</h2>
                            <p>Correct and missed responses for each subject with recorded practice.</p>
                        </div>
                    </figcaption>
                    <?php if ($subjectChartData !== []): ?>
                        <div class="report-chart-frame report-subject-chart-frame" style="height: <?= max(240, count($subjectChartData) * 42) ?>px">
                            <canvas id="subjectAccuracyChart"
                                    aria-label="Answer accuracy by subject"
                                    data-chart="<?= e(json_encode($subjectChartData, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR)) ?>"></canvas>
                        </div>
                    <?php else: ?>
                        <p class="report-empty-state">No subject activity to graph yet.</p>
                    <?php endif; ?>
                    <?php if ($subjectChartData !== []): ?>
                        <div class="report-legend report-subject-legend">
                            <span><span class="report-legend-dot report-dot-correct"></span>Correct</span>
                            <span><span class="report-legend-dot report-dot-missed"></span>Missed, including skipped</span>
                        </div>
                    <?php endif; ?>
                </figure>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Most missed questions</h3>
                    </div>
                    <div class="card-body">
                        <p class="text-secondary">Ranked by incorrect responses. Skipped answers are included as incorrect and shown separately.</p>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                <tr>
                                    <th scope="col">Rank</th>
                                    <th scope="col">Course / subject</th>
                                    <th scope="col">Question</th>
                                    <th scope="col">Incorrect</th>
                                    <th scope="col">Correct</th>
                                    <th scope="col">Skipped</th>
                                    <th scope="col">Responses</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($mostMissed as $index => $question): ?>
                                    <tr>
                                        <td><span class="badge text-bg-danger"><?= (int) $index + 1 ?></span></td>
                                        <td>
                                            <?= e($question['course_name']) ?><br>
                                            <span class="text-secondary small"><?= e($question['subject_name']) ?></span>
                                        </td>
                                        <td>
                                            <strong><?= e($question['prompt']) ?></strong><br>
                                            <span class="text-secondary small"><?= e(match ($question['question_source']) {
                                                'sample' => 'Sample question',
                                                'custom' => 'Admin-created custom question',
                                                default => 'Existing question (source not recorded)',
                                            }) ?></span>
                                        </td>
                                        <td class="fw-semibold"><?= (int) $question['incorrect_answers'] ?></td>
                                        <td><?= (int) $question['correct_answers'] ?></td>
                                        <td><?= (int) $question['skipped_answers'] ?></td>
                                        <td><?= (int) $question['total_answers'] ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if ($mostMissed === []): ?>
                                    <tr><td colspan="7" class="text-center text-secondary py-4">No submitted answers to analyze yet.</td></tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Most often answered correctly</h3>
                    </div>
                    <div class="card-body">
                        <p class="text-secondary">Ranked by the number of correct responses.</p>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                <tr>
                                    <th scope="col">Rank</th>
                                    <th scope="col">Course / subject</th>
                                    <th scope="col">Question</th>
                                    <th scope="col">Correct</th>
                                    <th scope="col">Incorrect</th>
                                    <th scope="col">Responses</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($mostCorrect as $index => $question): ?>
                                    <tr>
                                        <td><span class="badge text-bg-success"><?= (int) $index + 1 ?></span></td>
                                        <td>
                                            <?= e($question['course_name']) ?><br>
                                            <span class="text-secondary small"><?= e($question['subject_name']) ?></span>
                                        </td>
                                        <td>
                                            <strong><?= e($question['prompt']) ?></strong><br>
                                            <span class="text-secondary small"><?= e(match ($question['question_source']) {
                                                'sample' => 'Sample question',
                                                'custom' => 'Admin-created custom question',
                                                default => 'Existing question (source not recorded)',
                                            }) ?></span>
                                        </td>
                                        <td class="fw-semibold"><?= (int) $question['correct_answers'] ?></td>
                                        <td><?= (int) $question['incorrect_answers'] ?></td>
                                        <td><?= (int) $question['total_answers'] ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if ($mostCorrect === []): ?>
                                    <tr><td colspan="6" class="text-center text-secondary py-4">No submitted answers to analyze yet.</td></tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
