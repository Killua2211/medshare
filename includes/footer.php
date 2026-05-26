        </main>

        <footer class="bg-white border-top mt-auto" style="background-color: var(--ms-bg-secondary) !important; border-top-color: var(--ms-border) !important; color: var(--ms-text);">
            <div class="container py-5">
                <div class="row g-4">
                    <div class="col-md-5">
                        <h3 class="fw-bold text-primary mb-3">MedShare</h3>
                        <p class="text-secondary mb-4">Connecting communities through secure medicine sharing so that every unused dose can change a life.</p>
                        <div class="d-flex gap-3">
                            <span class="badge rounded-pill bg-primary-subtle text-primary fw-semibold">Donate</span>
                            <span class="badge rounded-pill bg-success-subtle text-success fw-semibold">Support</span>
                            <span class="badge rounded-pill bg-info-subtle text-info fw-semibold">Share</span>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <h5 class="fw-semibold mb-3">Quick Links</h5>
                        <ul class="list-unstyled d-grid gap-2">
                            <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>index.php" class="footer-link">Home</a></li>
                            <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>about.php" class="footer-link">About Us</a></li>
                            <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>login.php" class="footer-link">Login</a></li>
                            <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>register.php" class="footer-link">Sign Up</a></li>
                            <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>admin_login.php" class="footer-link">Admin Login</a></li>
                        </ul>
                    </div>
                    <div class="col-6 col-md-4">
                        <h5 class="fw-semibold mb-3">Support</h5>
                        <ul class="list-unstyled d-grid gap-2">
                            <li><a href="#" class="footer-link">Help Center</a></li>
                            <li><a href="#" class="footer-link">Contact Us</a></li>
                            <li><a href="#" class="footer-link">Privacy Policy</a></li>
                            <li><a href="#" class="footer-link">Terms of Service</a></li>
                        </ul>
                    </div>
                </div>
                <div class="border-top mt-4 pt-3">
                    <p class="mb-0 text-center text-secondary small">&copy; <?php echo date('Y'); ?> MedShare. Empowering communities through medicine sharing.</p>
                </div>
            </div>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
        // Dark Mode Toggle
        (function() {
            const themeToggle = document.getElementById('themeToggle');
            const themeIcon = document.getElementById('themeIcon');
            const themeText = document.getElementById('themeText');
            const html = document.documentElement;
            const body = document.body;
            
            // Function to apply theme to both attributes
            function applyTheme(theme) {
                html.setAttribute('data-theme', theme);
                html.setAttribute('data-bs-theme', theme);
                body.setAttribute('data-bs-theme', theme);
                body.setAttribute('data-theme', theme);
                // Force update
                document.documentElement.style.colorScheme = theme;
            }
            
            // Get saved theme or default to light
            const currentTheme = localStorage.getItem('theme') || 'light';
            
            // Apply saved theme
            if (currentTheme === 'dark') {
                applyTheme('dark');
                if (themeIcon) {
                    themeIcon.classList.remove('fa-moon');
                    themeIcon.classList.add('fa-sun');
                }
            } else {
                applyTheme('light');
            }
            
            // Toggle theme function
            function toggleTheme() {
                const currentTheme = html.getAttribute('data-theme') || 'light';
                const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
                
                applyTheme(newTheme);
                localStorage.setItem('theme', newTheme);
                
                if (themeIcon) {
                    if (newTheme === 'dark') {
                        themeIcon.classList.remove('fa-moon');
                        themeIcon.classList.add('fa-sun');
                    } else {
                        themeIcon.classList.remove('fa-sun');
                        themeIcon.classList.add('fa-moon');
                    }
                }
                
            }
            
            // Add event listener
            if (themeToggle) {
                themeToggle.addEventListener('click', toggleTheme);
            }
            
            // Check for system preference on first load
            if (!localStorage.getItem('theme')) {
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                if (prefersDark) {
                    applyTheme('dark');
                    if (themeIcon) {
                        themeIcon.classList.remove('fa-moon');
                        themeIcon.classList.add('fa-sun');
                    }
                    if (themeText) {
                        themeText.textContent = 'Light Mode';
                    }
                    localStorage.setItem('theme', 'dark');
                }
            }
        })();

        document.addEventListener('DOMContentLoaded', () => {
            const alerts = document.querySelectorAll('[data-auto-dismiss="true"]');
            alerts.forEach(alert => {
                setTimeout(() => {
                    const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                    bsAlert.close();
                }, parseInt(alert.dataset.dismissDelay ?? '5000', 10));
            });

            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', event => {
                    const targetId = anchor.getAttribute('href');
                    if (targetId && targetId !== '#') {
                        event.preventDefault();
                        const target = document.querySelector(targetId);
                        if (target) {
                            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>