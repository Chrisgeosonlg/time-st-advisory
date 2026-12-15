<?php // Set $join for a "Create an account" button next to the search button.
// Searches the portal once its address is set in config.php, and this website's own list until then
$portal = $cfg['portal_url']; ?>
<form class="search<?= $portal && !empty($join) ? ' joined' : '' ?>" action="<?= $portal ? e($portal) . '/jobs' : 'careers.php#vacancies' ?>" method="get" role="search">
  <label>Job title or keyword<input type="search" name="q" value="<?= e($q ?? '') ?>" maxlength="80"></label>
  <div class="place"><label for="where">Location</label>
    <div class="pin"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21.5C8 16.8 5 13.2 5 9.5a7 7 0 0 1 14 0c0 3.7-3 7.3-7 12z"/><circle cx="12" cy="9.5" r="2.2"/></svg><input type="text" id="where" placeholder="Region" name="<?= $portal ? 'location' : 'where' ?>" value="<?= e($where ?? '') ?>" maxlength="80" autocomplete="off"></div>
    <ul id="regions" role="listbox" aria-label="Regions of Tanzania" hidden><?php foreach (require __DIR__ . '/regions.php' as $region => $towns): ?><li role="option" id="r-<?= strtolower(strtr($region, ' ', '-')) ?>" aria-selected="false" data-name="<?= $region ?>"><?= $region ?><small><?= $towns ?></small></li><?php endforeach ?></ul>
    <p class="sr" role="status"></p></div>
  <?php if ($portal && !empty($join)): ?><div class="actions"><button class="btn">Search jobs</button><a class="btn line" href="<?= e($portal) ?>/register">Create an account</a></div><?php else: ?><button class="btn">Search jobs</button><?php endif ?>
</form>
<script src="assets/regions.js" defer></script>
