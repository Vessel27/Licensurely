<section class="content-header">
    <div class="container-fluid">
        <div class="row align-items-end mb-3">
            <div class="col-sm-8">
                <h1>Dashboard</h1>
                <p class="text-secondary mb-0">A quick overview of learners, practice activity, and your review library.</p>
            </div>
            <div class="col-sm-4 text-sm-end mt-3 mt-sm-0">
                <a class="btn btn-primary" href="<?= e(url('/admin/content')) ?>">
                    <i class="bi bi-pencil-square me-1"></i> Manage content
                </a>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-3 col-6">
                <div class="small-box text-bg-primary">
                    <div class="inner">
                        <h3><?= (int) $stats['learners'] ?></h3>
                        <p>Registered learners</p>
                    </div>
                    <i class="small-box-icon bi bi-people-fill"></i>
                    <a href="<?= e(url('/admin/progress')) ?>" class="small-box-footer">
                        View learners <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box text-bg-success">
                    <div class="inner">
                        <h3><?= (int) $stats['practice_sets'] ?></h3>
                        <p>Practice sets completed</p>
                    </div>
                    <i class="small-box-icon bi bi-journal-check"></i>
                    <a href="<?= e(url('/admin/progress')) ?>" class="small-box-footer">
                        View activity <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box text-bg-warning">
                    <div class="inner">
                        <h3><?= (int) $stats['questions_answered'] ?></h3>
                        <p>Questions answered</p>
                    </div>
                    <i class="small-box-icon bi bi-check2-square"></i>
                    <a href="<?= e(url('/admin/progress')) ?>" class="small-box-footer">
                        See progress <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box text-bg-info">
                    <div class="inner">
                        <h3><?= (int) $stats['overall_accuracy'] ?><sup class="fs-6">%</sup></h3>
                        <p>Overall accuracy</p>
                    </div>
                    <i class="small-box-icon bi bi-bullseye"></i>
                    <a href="<?= e(url('/admin/reports')) ?>" class="small-box-footer">
                        Review question reports <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Recent learner activity</h3>
                        <div class="card-tools">
                            <a class="btn btn-tool" href="<?= e(url('/admin/progress')) ?>">View all</a>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                <tr>
                                    <th>Learner</th>
                                    <th>Course / subject</th>
                                    <th>Score</th>
                                    <th>Completed</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($recentAttempts as $attempt): ?>
                                    <tr>
                                        <td class="fw-semibold"><?= e($attempt['user_name']) ?></td>
                                        <td><?= e($attempt['course_name']) ?><br><span class="text-secondary small"><?= e($attempt['subject_name']) ?></span></td>
                                        <td>
                                            <?php $accuracy = $attempt['total_questions'] > 0 ? round($attempt['score'] / $attempt['total_questions'] * 100) : 0; ?>
                                            <span class="badge <?= $accuracy >= 70 ? 'text-bg-success' : 'text-bg-secondary' ?>">
                                                <?= (int) $attempt['score'] ?>/<?= (int) $attempt['total_questions'] ?>
                                            </span>
                                        </td>
                                        <td><?= e($attempt['created_at']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if ($recentAttempts === []): ?>
                                    <tr><td colspan="4" class="text-center text-secondary py-4">No practice activity yet.</td></tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Review library</h3>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between border-bottom pb-2 mb-2">
                            <span>Courses</span><strong><?= (int) $catalog['courses'] ?></strong>
                        </div>
                        <div class="d-flex justify-content-between border-bottom pb-2 mb-2">
                            <span>Subjects</span><strong><?= (int) $catalog['subjects'] ?></strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Active questions</span><strong><?= (int) $catalog['questions'] ?></strong>
                        </div>
                    </div>
                    <div class="card-footer">
                        <a href="<?= e(url('/admin/content')) ?>" class="link-primary link-underline-opacity-0">
                            Open content management <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
