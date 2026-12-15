<form class="search" action="careers.php#vacancies" method="get" role="search">
  <label>Job title or keyword<input type="search" name="q" value="<?= e($q ?? '') ?>" maxlength="80"></label>
  <label>Location<input type="text" name="where" value="<?= e($where ?? '') ?>" maxlength="80"></label>
  <button class="btn">Search jobs</button>
</form>
