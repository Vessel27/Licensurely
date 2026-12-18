<section class="quiz-section">
    <div class="container quiz-container">
        <a class="back-link" href="<?= e(url('/dashboard?course=' . (int) $subject['course_id'])) ?>">← Back to subjects</a>
        <div class="quiz-heading">
            <span class="category-label category-<?= e($subject['category']) ?>"><?= e(category_label($subject['category'])) ?></span>
            <h1><?= e($subject['name']) ?></h1>
            <p><?= e($subject['course_name']) ?> <span>·</span> <?= count($questions) ?> questions</p>
        </div>
        <form method="post" action="<?= e(url('/review/submit')) ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="quiz_key" value="<?= e($quizKey) ?>">
            <?php foreach ($questions as $index => $question): ?>
                <article class="question-card">
                    <div class="question-number">QUESTION <?= $index + 1 ?> <span><?= $index + 1 ?> / <?= count($questions) ?></span></div>
                    <h2><?= e($question['prompt']) ?></h2>
                    <input type="hidden" name="question_ids[]" value="<?= (int) $question['id'] ?>">
                    <div class="answer-options">
                        <?php foreach (['A' => 'choice_a', 'B' => 'choice_b', 'C' => 'choice_c', 'D' => 'choice_d'] as $letter => $field): ?>
                            <label class="answer-option"><input type="radio" name="answers[<?= (int) $question['id'] ?>]" value="<?= $letter ?>"><span class="answer-letter"><?= $letter ?></span><span><?= e($question[$field]) ?></span></label>
                        <?php endforeach; ?>
                    </div>
                </article>
            <?php endforeach; ?>
            <div class="quiz-submit"><p>Your results and explanations will appear after you submit.</p><button class="btn btn-primary btn-lg" type="submit">Finish practice <span aria-hidden="true">→</span></button></div>
        </form>
    </div>
</section>
