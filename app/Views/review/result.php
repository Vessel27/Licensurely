<section class="result-section">
    <div class="container result-container">
        <div class="result-banner">
            <span class="section-kicker">PRACTICE COMPLETE</span>
            <h1>Every set is a step forward.</h1>
            <div class="score-circle"><strong><?= $score ?></strong><span>out of <?= count($results) ?></span></div>
            <p><?= e($subject['name']) ?> · <?= e($subject['course_name']) ?></p>
            <a class="btn btn-primary" href="<?= e(url('/dashboard?course=' . (int) $subject['course_id'])) ?>">Back to your subjects</a>
        </div>
        <div class="result-review">
            <div class="section-kicker">ANSWER REVIEW</div>
            <h2 class="section-title">Learn from each answer</h2>
            <?php foreach ($results as $index => $item): ?>
                <article class="review-answer <?= $item['correct'] ? 'answer-correct' : 'answer-incorrect' ?>">
                    <div class="review-status"><?= $item['correct'] ? '✓ Correct' : '↻ Review this one' ?> <span>Question <?= $index + 1 ?></span></div>
                    <h3><?= e($item['prompt']) ?></h3>
                    <?php if (!$item['correct']): ?><p class="your-answer">Your answer: <?= $item['selected'] ? e($item['selected'] . '. ' . $item['choices'][$item['selected']]) : 'Not answered' ?></p><?php endif; ?>
                    <p class="correct-answer">Correct answer: <?= e($item['correct_choice'] . '. ' . $item['choices'][$item['correct_choice']]) ?></p>
                    <?php if ($item['explanation'] !== ''): ?><p class="answer-explanation"><?= e($item['explanation']) ?></p><?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
