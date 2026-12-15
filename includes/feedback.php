<?php
// Real customer feedback, shown on the home page. Only add words a customer has agreed to publish. Example entry:
// ['text' => '...', 'stars' => 5, 'from' => 'HR Manager, Company name'],
$feedback = [];

// With no feedback yet, the preview shows marked samples and the live website hides the section.
$samples = !$feedback;
if ($samples && $cfg['live']) return;
if ($samples) $feedback = [
  ['text' => 'A customer’s own words about working with us will go here.', 'stars' => 5, 'from' => 'Job title, company name'],
  ['text' => 'A longer comment will fit here too, such as which service the customer used, how the work was handled and what improved for their team.', 'stars' => 5, 'from' => 'Job title, company name'],
  ['text' => 'One or two clear sentences from each customer are enough.', 'stars' => 5, 'from' => 'Job title, company name'],
];
?>
<section class="pad sand"><div class="wrap"><h2 class="mid">Customer feedback</h2>
<?php if ($samples): ?><p class="mid"><strong class="sample">Sample layout. Real customer feedback will replace this text.</strong></p><?php endif ?>
<ul class="feedback"><?php foreach ($feedback as $f): ?><li>
  <svg class="marks" viewBox="0 0 40 26" aria-hidden="true"><path d="M2 0h14v13L9 26H2l4-11H2zM24 0h14v13l-7 13h-7l4-11h-4z"/></svg>
  <blockquote><?= e($f['text']) ?></blockquote>
  <p class="stars" role="img" aria-label="<?= $samples ? 'Star rating' : (int) $f['stars'] . ' out of 5 stars' ?>"><?php for ($i = 1; $i <= 5; $i++): ?><svg viewBox="0 0 24 24"<?= $i > $f['stars'] ? ' class="off"' : '' ?>><path d="M12 2l3 6.6 7.2.8-5.4 4.8 1.5 7.1L12 17.7l-6.3 3.6 1.5-7.1L1.8 9.4 9 8.6z"/></svg><?php endfor ?></p>
  <p class="from"><?= e($f['from']) ?></p></li><?php endforeach ?></ul></div></section>
