<?php
/**
 * Template part for displaying the Current Projects block
 */
?>
<section id="projects-block" class="projects-block">
    <div class="container">
        <header class="section-header text-center mb-5" data-aos="fade-up">
            <h2 class="section-title">Текущие проекты</h2>
            <div class="project-filters flex justify-center mb-4">
                <button class="filter-btn active" data-filter="all">Все</button>
                <button class="filter-btn" data-filter="building">Строится</button>
                <button class="filter-btn" data-filter="ready">Сдан</button>
                <button class="filter-btn" data-filter="soon">Скоро в продаже</button>
            </div>
        </header>

        <div class="projects-grid grid grid-3">
            <!-- Project Card 1 -->
            <div class="project-card" data-aos="zoom-in">
                <div class="project-thumb">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/project-1.jpg" alt="Project 1">
                    <span class="project-status building">Строится</span>
                </div>
                <div class="project-info">
                    <h3>ЖК "Изумрудный квартал"</h3>
                    <p class="project-address"><i class="fas fa-map-marker-alt"></i> ул. Мира, 45</p>
                    <div class="project-meta flex">
                        <div class="meta-item">
                            <span class="label">Сдача</span>
                            <span class="value">IV кв. 2026</span>
                        </div>
                        <div class="meta-item">
                            <span class="label">Цена от</span>
                            <span class="value">6.5 млн ₽</span>
                        </div>
                    </div>
                    <div class="project-progress mt-3">
                        <div class="progress-bar-container">
                            <div class="progress-bar" style="width: 65%;"></div>
                        </div>
                        <span class="progress-text">Стадия: 65% готово</span>
                    </div>
                    <a href="#" class="btn btn-primary full-width mt-4">Выбрать квартиру</a>
                </div>
            </div>

            <!-- Project Card 2 -->
            <div class="project-card" data-aos="zoom-in" data-aos-delay="100">
                <div class="project-thumb">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/project-2.webp" alt="Project 2">
                    <span class="project-status ready">Сдан</span>
                </div>
                <div class="project-info">
                    <h3>ЖК "Комфорт Плюс"</h3>
                    <p class="project-address"><i class="fas fa-map-marker-alt"></i> ул. Ленина, 12</p>
                    <div class="project-meta flex">
                        <div class="meta-item">
                            <span class="label">Сдача</span>
                            <span class="value">Готов</span>
                        </div>
                        <div class="meta-item">
                            <span class="label">Цена от</span>
                            <span class="value">8.2 млн ₽</span>
                        </div>
                    </div>
                    <div class="project-progress mt-3">
                        <div class="progress-bar-container">
                            <div class="progress-bar" style="width: 100%;"></div>
                        </div>
                        <span class="progress-text">Сдан в эксплуатацию</span>
                    </div>
                    <a href="#" class="btn btn-primary full-width mt-4">Выбрать квартиру</a>
                </div>
            </div>

            <!-- Project Card 3 -->
            <div class="project-card" data-aos="zoom-in" data-aos-delay="200">
                <div class="project-thumb">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/project-3.jpg" alt="Project 3">
                    <span class="project-status building">Строится</span>
                </div>
                <div class="project-info">
                    <h3>ЖК "Парковый"</h3>
                    <p class="project-address"><i class="fas fa-map-marker-alt"></i> пр. Октябрьский, 89</p>
                    <div class="project-meta flex">
                        <div class="meta-item">
                            <span class="label">Сдача</span>
                            <span class="value">I кв. 2027</span>
                        </div>
                        <div class="meta-item">
                            <span class="label">Цена от</span>
                            <span class="value">5.8 млн ₽</span>
                        </div>
                    </div>
                    <div class="project-progress mt-3">
                        <div class="progress-bar-container">
                            <div class="progress-bar" style="width: 30%;"></div>
                        </div>
                        <span class="progress-text">Стадия: 30% готово</span>
                    </div>
                    <a href="#" class="btn btn-primary full-width mt-4">Выбрать квартиру</a>
                </div>
            </div>
        </div>
    </div>
</section>
