<?php
/**
 * Template part for displaying the About Section block
 */
?>
<section id="about-block" class="about-block bg-light">
    <div class="container">
        <div class="about-grid grid grid-2 items-center">
            <div class="about-content" data-aos="fade-right">
                <h2 class="section-title">О компании</h2>
                <p class="lead">Строительная компания "Building" — ваш надежный партнер в создании будущего.</p>
                
                <div class="about-timeline">
                    <div class="timeline-item">
                        <span class="year">2009</span>
                        <p>Основание компании и первый сданный объект.</p>
                    </div>
                    <div class="timeline-item">
                        <span class="year">2015</span>
                        <p>Расширение географии присутствия и запуск масштабных кварталов.</p>
                    </div>
                    <div class="timeline-item">
                        <span class="year">2023</span>
                        <p>Лидерство на рынке по качеству строительства и инновационным решениям.</p>
                    </div>
                </div>

                <div class="about-stats flex">
                    <div class="stat-item">
                        <span class="stat-number">15+</span>
                        <span class="stat-label">Лет опыта</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">45+</span>
                        <span class="stat-label">Сданных объектов</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">12000+</span>
                        <span class="stat-label">Счастливых семей</span>
                    </div>
                </div>
            </div>
            
            <div class="about-visual" data-aos="fade-left">
                <div class="about-img-stack">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/about-1.jpg" alt="About Image 1" class="about-img-1">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/about-2.jpg" alt="About Image 2" class="about-img-2">
                </div>
                
                <div class="partners-block mt-4">
                    <h3>Наши партнеры:</h3>
                    <div class="partners-logos flex flex-wrap">
                        <i class="fab fa-cc-visa"></i>
                        <i class="fab fa-cc-mastercard"></i>
                        <i class="fas fa-university"></i>
                        <i class="fas fa-handshake"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
