    <?php 
    // Check if we're on login page
    $currentPage = $_SERVER['REQUEST_URI'] ?? '';
    $isLoginPage = strpos($currentPage, '/login') !== false;
    ?>
    
    <?php if ($isLoginPage): ?>
        </div> <!-- Close login-container -->
    <?php else: ?>
        </main>
        
        <!-- Footer -->
        <footer class="footer-sticky">
            <div class="container">
                <div class="row">
                    <div class="col-md-6">
                        <h5><i class="fas fa-stamp me-2"></i>E-Stamp Online</h5>
                        <p class="mb-0">Digital Stamp Issuing System</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <p class="mb-0">&copy; <?php echo date('Y'); ?> E-Stamp Online. All rights reserved.</p>
                    </div>
                </div>
            </div>
        </footer>
    <?php endif; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script src="/assets/js/app.js"></script>
</body>
</html>
