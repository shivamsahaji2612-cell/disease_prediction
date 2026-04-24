    </main>
    
    <!-- Footer -->
    <footer class="site-footer">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <div class="footer-brand">
                        <i class="fas fa-dna me-2"></i>
                        <strong>HealthPredict</strong>
                    </div>
                    <p class="footer-text mb-0">&copy; <?= date('Y') ?> &mdash; Biotech + PHP Disease Prediction System</p>
                </div>
                <div class="col-md-6 text-center text-md-end mt-3 mt-md-0">
                    <div class="footer-links">
                        <a href="<?= base_url('/') ?>">Home</a>
                        <a href="<?= base_url('about') ?>">About</a>
                        <?php if ($isLoggedIn ?? false): ?>
                        <a href="<?= base_url('predict') ?>">Predict</a>
                        <a href="<?= base_url('history') ?>">History</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom Scripts -->
    <script src="<?= base_url('assets/js/app.js') ?>"></script>
</body>
</html>
