<?php
// Moritech Cyberspace - Reusable FAQ Section
// Usage: include and pass $faqs array of ['question' => '', 'answer' => '']
if (empty($faqs)) return;
?>
<div class="faq-section">
    <div class="section-title"><h2>Frequently Asked Questions</h2></div>
    <?php foreach ($faqs as $faq): ?>
        <div class="faq-item">
            <div class="faq-question"><?php echo h($faq['question']); ?></div>
            <div class="faq-answer"><p><?php echo nl2br(h($faq['answer'])); ?></p></div>
        </div>
    <?php endforeach; ?>
</div>