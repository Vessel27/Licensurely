<section class="dashboard-head admin-head">
    <div class="container d-flex flex-wrap justify-content-between align-items-end gap-3">
        <div><div class="section-kicker">ADMIN WORKSPACE</div><h1>Build the question bank.</h1><p class="section-lead">Add board programs, organize subjects by review category, and write original practice questions with explanations.</p></div>
        <a class="btn btn-primary mb-3" href="<?= e(url('/admin/progress')) ?>">View learner progress</a>
    </div>
</section>
<section class="container admin-content">
    <div class="admin-grid">
        <article class="admin-card">
            <div class="section-kicker">STEP 01</div><h2>Add a course</h2><p>Create a licensure program in the course library.</p>
            <form method="post" action="<?= e(url('/admin/course')) ?>">
                <?= csrf_field() ?>
                <label class="form-label" for="course-name">Course name</label><input class="form-control mb-3" id="course-name" name="name" maxlength="160" placeholder="e.g. Bachelor of Elementary Education" required>
                <label class="form-label" for="course-code">Short code</label><input class="form-control mb-3" id="course-code" name="code" maxlength="20" placeholder="e.g. BEEd" required>
                <label class="form-label" for="course-description">Description <span class="optional">(optional)</span></label><textarea class="form-control mb-3" id="course-description" name="description" rows="2" maxlength="500"></textarea>
                <button class="btn btn-primary" type="submit">Add course</button>
            </form>
        </article>
        <article class="admin-card">
            <div class="section-kicker">STEP 02</div><h2>Add a subject</h2><p>Place each subject under its course and category.</p>
            <form method="post" action="<?= e(url('/admin/subject')) ?>">
                <?= csrf_field() ?>
                <label class="form-label" for="subject-course">Course</label><select class="form-select mb-3" id="subject-course" name="course_id" required><option value="">Select a course</option><?php foreach ($courses as $course): ?><option value="<?= (int) $course['id'] ?>"><?= e($course['code'] . ' — ' . $course['name']) ?></option><?php endforeach; ?></select>
                <label class="form-label" for="subject-name">Subject name</label><input class="form-control mb-3" id="subject-name" name="name" maxlength="160" placeholder="e.g. Foundations of Education" required>
                <label class="form-label" for="subject-category">Category</label><select class="form-select mb-3" id="subject-category" name="category" required><option value="gen_ed">General Education</option><option value="prof_ed">Professional Education</option><option value="major">Major</option></select>
                <button class="btn btn-primary" type="submit">Add subject</button>
            </form>
        </article>
        <article class="admin-card admin-card-wide">
            <div class="section-kicker">STEP 03</div><h2>Add a practice question</h2><p>Write original questions and include a clear explanation for the answer.</p>
            <form method="post" action="<?= e(url('/admin/question')) ?>">
                <?= csrf_field() ?>
                <label class="form-label" for="question-subject">Subject</label><select class="form-select mb-3" id="question-subject" name="subject_id" required><option value="">Select a subject</option><?php foreach ($subjects as $subject): ?><option value="<?= (int) $subject['id'] ?>"><?= e($subject['course_name'] . ' · ' . category_label($subject['category']) . ' · ' . $subject['name']) ?></option><?php endforeach; ?></select>
                <label class="form-label" for="question-prompt">Question</label><textarea class="form-control mb-3" id="question-prompt" name="prompt" rows="3" maxlength="10000" required></textarea>
                <div class="row g-3">
                    <?php foreach (['a' => 'A', 'b' => 'B', 'c' => 'C', 'd' => 'D'] as $field => $letter): ?>
                        <div class="col-md-6"><label class="form-label" for="choice-<?= $field ?>">Choice <?= $letter ?></label><input class="form-control" id="choice-<?= $field ?>" name="choice_<?= $field ?>" maxlength="2000" required></div>
                    <?php endforeach; ?>
                </div>
                <div class="row g-3 mt-1">
                    <div class="col-md-4"><label class="form-label" for="correct-choice">Correct answer</label><select class="form-select" id="correct-choice" name="correct_choice" required><option value="A">A</option><option value="B">B</option><option value="C">C</option><option value="D">D</option></select></div>
                    <div class="col-md-8"><label class="form-label" for="explanation">Explanation <span class="optional">(optional)</span></label><input class="form-control" id="explanation" name="explanation" maxlength="10000"></div>
                </div>
                <button class="btn btn-primary mt-4" type="submit">Add question to bank</button>
            </form>
        </article>
    </div>
    <div class="bank-overview"><div class="section-kicker">LIBRARY OVERVIEW</div><h2 class="section-title">Courses in your bank</h2><div class="table-responsive recent-table-wrap"><table class="table align-middle recent-table"><thead><tr><th>Course</th><th>Code</th><th>Subjects</th><th>Questions</th></tr></thead><tbody><?php foreach ($courses as $course): ?><tr><td class="fw-semibold"><?= e($course['name']) ?></td><td><?= e($course['code']) ?></td><td><?= e($course['subject_count']) ?></td><td><?= e($course['question_count']) ?></td></tr><?php endforeach; ?></tbody></table></div></div>
</section>
