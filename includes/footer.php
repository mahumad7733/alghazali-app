    <footer class="footer mt-5" style="background-color: var(--footer-bg) !important; color: white;">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold mb-3"><?php echo $settings['site_name']; ?></h5>
                    <p class="opacity-75">نحن نقدم أفضل خدمات السفر والعمرة بأعلى معايير الجودة والاحترافية، نسعى دائماً لخدمتكم وتسهيل إجراءاتكم.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold mb-3">روابط سريعة</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="index.php" class="text-white text-decoration-none opacity-75 hover-opacity-100"><i class="fas fa-chevron-left me-2 small"></i> الرئيسية</a></li>
                        <li class="mb-2"><a href="about.php" class="text-white text-decoration-none opacity-75 hover-opacity-100"><i class="fas fa-chevron-left me-2 small"></i> من نحن</a></li>
                        <li class="mb-2"><a href="services.php" class="text-white text-decoration-none opacity-75 hover-opacity-100"><i class="fas fa-chevron-left me-2 small"></i> خدماتنا</a></li>
                        <li class="mb-2"><a href="contact.php" class="text-white text-decoration-none opacity-75 hover-opacity-100"><i class="fas fa-chevron-left me-2 small"></i> اتصل بنا</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold mb-3">تواصل معنا</h5>
                    <p class="mb-2 opacity-75"><i class="fas fa-map-marker-alt me-2"></i> <?php echo $settings['address']; ?></p>
                    <p class="mb-2 opacity-75"><i class="fas fa-phone me-2"></i> <?php echo $settings['phone']; ?></p>
                    <p class="mb-3 opacity-75"><i class="fas fa-envelope me-2"></i> <?php echo $settings['email']; ?></p>
                    
                    <h6 class="fw-bold mb-3">تابعنا على</h6>
                    <div class="footer-social-links">
                        <?php if(!empty($social_links)): ?>
                            <?php foreach($social_links as $link): ?>
                                <a href="<?php echo $link['link_url']; ?>" target="_blank" class="text-white me-3 fs-4 opacity-75 hover-opacity-100" title="<?php echo $link['platform_name']; ?>">
                                    <i class="<?php echo $link['platform_icon']; ?>"></i>
                                </a>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <small class="text-muted">لم يتم إضافة روابط تواصل بعد.</small>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <hr class="opacity-25">
            <div class="text-center py-3">
                <div class="d-flex flex-column flex-md-row justify-content-center align-items-center gap-2 gap-md-4 opacity-75">
                    <p class="mb-0">
                        <?php 
                            if(!empty($settings['copyright_text'])) {
                                echo $settings['copyright_text'];
                            } else {
                                echo "&copy; " . date('Y') . " جميع الحقوق محفوظة لـ <span class='fw-bold'>" . $settings['site_name'] . "</span>";
                            }
                        ?>
                    </p>
                    <div class="d-none d-md-block" style="width: 1px; height: 15px; background: rgba(255,255,255,0.3);"></div>
                    <p class="mb-0">
                        برمجة بواسطة: 
                        <?php if(!empty($settings['developer_name'])): ?>
                            <?php if(!empty($settings['developer_link'])): ?>
                                <a href="<?php echo $settings['developer_link']; ?>" target="_blank" class="text-white text-decoration-none fw-bold hover-opacity-100"><?php echo $settings['developer_name']; ?></a>
                            <?php else: ?>
                                <span class="fw-bold"><?php echo $settings['developer_name']; ?></span>
                            <?php endif; ?>
                        <?php else: ?>
                            <span class="fw-bold">المبرمج</span>
                        <?php endif; ?>
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <style>
        .hover-opacity-100:hover { opacity: 1 !important; transition: 0.3s; }
        .footer-social-links a { transition: 0.3s; display: inline-block; }
        .footer-social-links a:hover { transform: translateY(-3px); color: var(--qawafel-green) !important; }
        .footer { background-color: var(--footer-bg) !important; color: white !important; }
        .footer a { color: white !important; }
    </style>

    <!-- زر تبديل الوضع الليلي/النهاري -->
    <button class="theme-toggle" id="themeToggle" onclick="toggleTheme()" title="تبديل الوضع الليلي/النهاري">
        <i class="fas fa-moon" id="themeIcon"></i>
    </button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true,
            offset: 100
        });

        // كود تبديل الوضع الليلي/النهاري
        function toggleTheme() {
            const body = document.body;
            const themeIcon = document.getElementById('themeIcon');
            
            body.classList.toggle('dark-mode');
            
            // تغيير الأيقونة
            if (body.classList.contains('dark-mode')) {
                themeIcon.classList.remove('fa-moon');
                themeIcon.classList.add('fa-sun');
                localStorage.setItem('theme', 'dark');
            } else {
                themeIcon.classList.remove('fa-sun');
                themeIcon.classList.add('fa-moon');
                localStorage.setItem('theme', 'light');
            }
        }

        // تحميل الوضع المحفوظ عند فتح الصفحة
        window.addEventListener('DOMContentLoaded', (event) => {
            const savedTheme = localStorage.getItem('theme');
            const themeIcon = document.getElementById('themeIcon');
            
            if (savedTheme === 'dark') {
                document.body.classList.add('dark-mode');
                themeIcon.classList.remove('fa-moon');
                themeIcon.classList.add('fa-sun');
            }
        });
    </script>
</body>
</html>
