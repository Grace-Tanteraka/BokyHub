</main>

<footer class="pied">
    <div class="pied-interieur">
        <p>BokyHub, projet de gestion de bibliothèque.</p>
        <p>© <?= date('Y') ?></p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/assets/js/bokyhub.js?v=network-retry-1" nonce="<?= htmlspecialchars($nonce ?? '', ENT_QUOTES, 'UTF-8') ?>"></script>
<script src="/js/app.js" nonce="<?= htmlspecialchars($nonce ?? '', ENT_QUOTES, 'UTF-8') ?>"></script>
</body>
</html>