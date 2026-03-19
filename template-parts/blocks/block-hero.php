<?php
/**
 * Template part for displaying the Hero Section block
 */
?>
<section id="hero-block" class="hero-block full-height">
    <!-- Placeholder for video background or slider -->
    <div class="hero-bg">
        <div class="video-overlay"></div>
        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/hero-placeholder.jpg" alt="Construction background">
    </div>
    
    <div class="container hero-container">
        <div class="hero-content">
            <h1 class="hero-title" data-aos="fade-up">Строим комфортные кварталы для счастливой жизни</h1>
            <p class="hero-subtitle" data-aos="fade-up" data-aos-delay="100">Ваш дом — ваша крепость. Надежность, комфорт и современная архитектура.</p>
            
            <div class="hero-capture-form" data-aos="fade-up" data-aos-delay="200">
                <h3>Запишитесь на просмотр</h3>
                <form class="capture-form flex">
                    <input type="text" placeholder="Ваше имя" required>
                    <input type="tel" placeholder="+7 (___) ___-__-__" required>
                    <button type="submit" class="btn btn-accent">Записаться</button>
                </form>
            </div>
            
            <div class="hero-badges flex" data-aos="fade-up" data-aos-delay="300">
                <div class="badge-item">
                    <i class="fas fa-certificate"></i>
                    <span>Топ-10 застройщиков</span>
                </div>
                <div class="badge-item">
                    <i class="fas fa-award"></i>
                    <span>Награда "Надежный дом"</span>
                </div>
                <div class="badge-item">
                    <i class="fas fa-medal"></i>
                    <span>15 лет качества</span>
                </div>
            </div>
        </div>
    </div>
</section>
