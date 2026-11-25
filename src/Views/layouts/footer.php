  </main>
  <footer class="site-footer">
    <p>Online School Sports Day System · BIT Year 3 · <?= date('Y') ?></p>
  </footer>
  <script src="<?= \App\Support\Url::base() ?>/assets/js/api.js"></script>
  <script src="<?= \App\Support\Url::base() ?>/assets/js/app.js"></script>
  <?php foreach (($scripts ?? []) as $s): ?>
  <script src="<?= \App\Support\Url::base() ?>/assets/js/<?= \App\Support\View::e($s) ?>"></script>
  <?php endforeach; ?>
</body>
</html>
