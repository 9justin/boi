<?php
// Ferme main > page-content > main-content > app-layout
// Puis bottom nav mobile + scripts
?>
</main>
<div class="footer-bar">&copy; <?= date('Y') ?> <strong><?= SITE_NAME ?></strong></div>
</div><!-- /main-content -->
</div><!-- /app-layout -->

<!-- ─── BOTTOM NAV (visible uniquement sur mobile via CSS) ─── -->
<nav class="bottom-nav">
  <?php foreach ($bottomMenus as $m):
    $active = basename($_SERVER['PHP_SELF']) === $m['url'];
  ?>
  <a href="<?= $m['url'] ?>" class="bottom-nav-item <?= $active ? 'active' : '' ?>">
    <span class="bnav-icon"><?= $m['icon'] ?></span>
    <span><?= $m['label'] ?></span>
    <?php if (!empty($m['badge']) && $m['badge'] > 0): ?>
      <span class="bottom-nav-dot"></span>
    <?php endif; ?>
  </a>
  <?php endforeach; ?>
</nav>

<div id="toastBox"></div>
<script src="js/utils.js"></script>
<?php if (!empty($extraJs)): ?>
  <script src="js/<?= $extraJs ?>.js"></script>
<?php endif; ?>
</body>
</html>
