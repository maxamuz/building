<?php
/**
 * Template part for displaying the Blog/News block
 */
?>
<section id="blog-block" class="blog-block bg-light">
    <div class="container">
        <header class="section-header text-center mb-5" data-aos="fade-up">
            <h2 class="section-title">Блог и Новости</h2>
            <p class="lead">Все самое интересное о жизни в наших кварталах</p>
        </header>

        <div class="blog-grid grid grid-3" data-aos="fade-up">
            <article class="blog-card" data-aos="zoom-in">
                <div class="blog-thumb">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/blog-1.jpg" alt="Blog 1">
                    <span class="blog-category">Новости строительства</span>
                </div>
                <div class="blog-info p-4">
                    <p class="blog-date">15 октября 2026</p>
                    <h3>Завершено остекление 1-го корпуса ЖК Изумрудный</h3>
                    <p class="blog-excerpt">Работы идут с опережением графика на 2 месяца. Уже приступили к внутренним отделочным работам.</p>
                    <a href="#" class="btn btn-outline btn-sm mt-3">Читать далее</a>
                </div>
            </article>
            
            <article class="blog-card" data-aos="zoom-in" data-aos-delay="100">
                <div class="blog-thumb">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/blog-2.jpg" alt="Blog 2">
                    <span class="blog-category">Советы по выбору</span>
                </div>
                <div class="blog-info p-4">
                    <p class="blog-date">10 октября 2026</p>
                    <h3>Как выбрать идеальную планировку для семьи?</h3>
                    <p class="blog-excerpt">Разбираем основные критерии: количество санузлов, гардеробные зоны и мастер-спальни.</p>
                    <a href="#" class="btn btn-outline btn-sm mt-3">Читать далее</a>
                </div>
            </article>
            
            <article class="blog-card" data-aos="zoom-in" data-aos-delay="200">
                <div class="blog-thumb">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/blog-3.jpg" alt="Blog 3">
                    <span class="blog-category">Интервью</span>
                </div>
                <div class="blog-info p-4">
                    <p class="blog-date">05 октября 2026</p>
                    <h3>Интервью с жильцами ЖК Комфорт Плюс</h3>
                    <p class="blog-excerpt">Почему они выбрали наш квартал и как им живется в новом доме? Реальные истории новоселов.</p>
                    <a href="#" class="btn btn-outline btn-sm mt-3">Читать далее</a>
                </div>
            </article>
        </div>
        
        <div class="all-posts mt-5 text-center" data-aos="fade-up">
            <a href="#" class="btn btn-primary">Все статьи и новости</a>
        </div>
    </div>
</section>
