<?php
/**
 * Template part for displaying the Reviews block
 */
?>
<section id="reviews-block" class="reviews-block">
    <div class="container">
        <header class="section-header text-center mb-5" data-aos="fade-up">
            <h2 class="section-title">Отзывы и истории покупателей</h2>
            <p class="lead">Мы строим для людей, и их мнение — самое ценное</p>
        </header>

        <div class="reviews-grid grid grid-3" data-aos="fade-up">
            <div class="review-card" data-aos="zoom-in">
                <div class="review-header flex items-center mb-3">
                    <div class="review-avatar">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/avatar-1.jpg" alt="Avatar 1">
                    </div>
                    <div class="review-meta">
                        <h3>Иван и Мария Ивановы</h3>
                        <p>Покупатели в ЖК Изумрудный</p>
                    </div>
                </div>
                <div class="review-video">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/video-review-1.jpg" alt="Video Review">
                    <button class="play-btn"><i class="fas fa-play"></i></button>
                </div>
                <p class="review-text mt-3">"Очень довольны покупкой! Квартира светлая, планировка продуманная, а вид из окна просто потрясающий. Спасибо за наш дом!"</p>
                <div class="review-rating mt-2">
                    <i class="fas fa-star text-warning"></i>
                    <i class="fas fa-star text-warning"></i>
                    <i class="fas fa-star text-warning"></i>
                    <i class="fas fa-star text-warning"></i>
                    <i class="fas fa-star text-warning"></i>
                </div>
            </div>
            
            <div class="review-card" data-aos="zoom-in" data-aos-delay="100">
                <div class="review-header flex items-center mb-3">
                    <div class="review-avatar">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/avatar-2.jpg" alt="Avatar 2">
                    </div>
                    <div class="review-meta">
                        <h3>Елена Петрова</h3>
                        <p>Покупатель в ЖК Комфорт</p>
                    </div>
                </div>
                <div class="review-img">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/review-photo-1.jpg" alt="Review Photo">
                </div>
                <p class="review-text mt-3">"Заехали сразу после сдачи дома. Качество отделки White Box отличное, ремонт прошел быстро и без проблем. Инфраструктура в квартале радует."</p>
                <div class="review-rating mt-2">
                    <i class="fas fa-star text-warning"></i>
                    <i class="fas fa-star text-warning"></i>
                    <i class="fas fa-star text-warning"></i>
                    <i class="fas fa-star text-warning"></i>
                    <i class="fas fa-star text-warning"></i>
                </div>
            </div>
            
            <div class="review-card" data-aos="zoom-in" data-aos-delay="200">
                <div class="review-header flex items-center mb-3">
                    <div class="review-avatar">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/avatar-3.jpg" alt="Avatar 3">
                    </div>
                    <div class="review-meta">
                        <h3>Сергей Волков</h3>
                        <p>Покупатель в ЖК Парковый</p>
                    </div>
                </div>
                <div class="review-text-block">
                    <p class="review-text">"Ипотека от Сбербанка прошла быстро, менеджеры застройщика помогли с документами. Уже получили ключи и готовимся к новоселью!"</p>
                    <div class="review-source mt-3 flex items-center">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/yandex-maps.png" alt="Yandex Maps" style="width: 20px; height: 20px; margin-right: 10px;">
                        <span>Отзыв из Яндекс.Карт</span>
                    </div>
                </div>
                <div class="review-rating mt-2">
                    <i class="fas fa-star text-warning"></i>
                    <i class="fas fa-star text-warning"></i>
                    <i class="fas fa-star text-warning"></i>
                    <i class="fas fa-star text-warning"></i>
                    <i class="fas fa-star text-warning"></i>
                </div>
            </div>
        </div>
        
        <div class="review-summary mt-5 flex justify-around" data-aos="fade-up">
            <div class="summary-item text-center">
                <span class="summary-number">4.9/5.0</span>
                <p>Оценка на картах</p>
            </div>
            <div class="summary-item text-center">
                <span class="summary-number">98%</span>
                <p>Рекомендуют нас друзьям</p>
            </div>
            <div class="summary-item text-center">
                <span class="summary-number">5000+</span>
                <p>Реальных отзывов</p>
            </div>
        </div>
    </div>
</section>
