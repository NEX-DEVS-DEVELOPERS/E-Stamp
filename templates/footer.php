    <?php 
    // Check if we're on login page
    $currentPage = $_SERVER['REQUEST_URI'] ?? '';
    $isLoginPage = strpos($currentPage, '/login') !== false;
    ?>
    
    <?php if ($isLoginPage): ?>
        </div> <!-- Close login-container -->
    <?php else: ?>
        </main>
    <?php endif; ?>
    
    <!-- Partners Section -->
    <div class="footer-partners">
        <div class="partners-content">
            <span class="partners-text">Partners</span>
            <div class="bank-logo">
                <img src="/images/bankLogo-BOP.png" alt="BOP The Bank of Punjab" class="bop-logo">
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <footer class="custom-footer">
        <div class="footer-content">
            <div class="footer-info-section">
                <div class="footer-column">
                    <h6>About Us</h6>
                    <ul>
                        <li><a href="#">e-Stamping</a></li>
                        <li><a href="#">Board Of Revenue</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h6>Help</h6>
                    <ul>
                        <li><a href="#">FAQs</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h6>Contact Us</h6>
                    <ul>
                        <li><a href="mailto:estamp-support@punjab-zameen.gov.pk">estamp-support@punjab-zameen.gov.pk</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-branding">
                <div class="footer-logos">
                    <img src="/images/footer-logo.png" alt="Footer Logo" class="footer-logo">
                </div>
                <div class="footer-copyright">
                    © Copyrights GOP 2019, All Rights Reserved
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script src="/assets/js/app.js"></script>
</body>
</html>
