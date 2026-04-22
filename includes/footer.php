    <?php if (isset($showPublicFooter) && $showPublicFooter): ?>
    <footer class="footer">
        <div class="f-logo">Ani<span>malia</span></div>
        <div class="f-links">
            <a class="f-link" href="<?= url() ?>#features">About</a>
            <a class="f-link" href="<?= url() ?>#marketplace">Blog</a>
            <a class="f-link" href="#">Privacy</a>
            <a class="f-link" href="#">Terms</a>
            <a class="f-link" href="#">Contact</a>
        </div>
        <div class="f-copy">© 2026 Animalia. All rights reserved.</div>
    </footer>
    <?php endif; ?>

    <script src="<?= asset('js/main.js') ?>"></script>
</body>
</html>
