<form class="search" action="careers.php#vacancies" method="get" role="search">
  <label>Job title or keyword<input type="search" name="q" value="<?= e($q ?? '') ?>" maxlength="80"></label>
  <div class="place"><label for="where">Location</label>
    <input type="text" id="where" name="where" value="<?= e($where ?? '') ?>" maxlength="80" autocomplete="off">
    <ul id="regions" role="listbox" aria-label="Regions of Tanzania" hidden><?php foreach (require __DIR__ . '/regions.php' as $region => $towns): ?><li role="option" id="r-<?= strtolower(strtr($region, ' ', '-')) ?>" aria-selected="false" data-name="<?= $region ?>"><?= $region ?><small><?= $towns ?></small></li><?php endforeach ?></ul>
    <p class="sr" role="status"></p></div>
  <button class="btn">Search jobs</button>
</form>
<script src="assets/regions.js" defer></script>
