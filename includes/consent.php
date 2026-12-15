<?php // Cookie banner. assets/consent.js shows it, saves the choice and loads visitor statistics only after "Accept". ?>
<section class="consent" id="consent" aria-labelledby="consent-title" data-stats="<?= e($cfg['analytics_id']) ?>" hidden>
  <div><h2 id="consent-title" tabindex="-1">Your cookie choice</h2>
  <p>We use one cookie to remember your choice. Optional cookies for visitor statistics stay off unless you accept. <a href="privacy.php#cookies">Read more</a></p></div>
  <div class="choice"><button class="btn" type="button" data-choice="no">Decline</button><button class="btn" type="button" data-choice="yes">Accept</button></div>
</section>
