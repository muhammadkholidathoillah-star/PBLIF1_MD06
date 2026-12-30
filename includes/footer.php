
      <p id="nf" class="mut" hidden>Tidak ada hasil yang cocok dengan pencarian Anda.</p>
    </main>

  </div>

<?php if (!empty($flash) && $flash['tipe'] === 'ok'): ?>
  <div class="toast" role="status"><?= e($flash['pesan']) ?></div>
<?php endif; ?>

  <script src="js/app.js"></script>
<?= $skripTambahan ?? '' ?>
</body>
</html>
