</main>
<footer class="site-foot"><div class="wrap">
  <div><img src="assets/img/logo-on-dark.svg" alt="Time ST Advisory. People. Performance. Progress" width="300" height="41" loading="lazy"></div>
  <ul><?php foreach ($nav as $file => $label): ?><li><a href="<?= $file ?>"><?= $label ?></a></li><?php endforeach ?><li><a href="insights.php">Insights</a></li></ul>
  <address><?= e($cfg['office']) ?><br>
    <?php if ($cfg['phone']): ?><a href="tel:<?= e(preg_replace('/[^+\d]/', '', $cfg['phone'])) ?>"><?= e($cfg['phone']) ?></a><br><?php endif ?>
    <?php if ($cfg['email']): ?><a href="mailto:<?= e($cfg['email']) ?>"><?= e($cfg['email']) ?></a><?php endif ?></address>
  <p>© <?= date('Y') ?> Time ST Advisory</p>
</div></footer>
<script>
const b=document.querySelector('.menu'),n=document.getElementById('nav');
b.addEventListener('click',()=>{const o=n.classList.toggle('open');b.setAttribute('aria-expanded',o);b.textContent=o?'Close':'Menu'});
document.addEventListener('keydown',k=>{if(k.key==='Escape'&&n.classList.contains('open')){b.click();b.focus()}});
</script>
</body>
</html>
