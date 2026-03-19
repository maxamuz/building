<?php
/**
 * Template part for displaying the 3D Tours block
 */
?>
<section id="tours-3d-block" class="tours-3d-block bg-dark text-white">
    <div class="container">
        <header class="section-header text-center mb-5" data-aos="fade-up">
            <h2 class="section-title text-white">Виртуальные 3D-туры</h2>
            <p class="lead opacity-75">Прогуляйтесь по вашей будущей квартире прямо сейчас</p>
        </header>

        <div class="tours-grid grid grid-3" data-aos="fade-up">
            <div class="tour-card" data-aos="zoom-in">
                <div class="tour-thumb">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/tour-1.jpg" alt="Tour 1">
                    <div class="tour-overlay flex items-center justify-center">
                        <i class="fas fa-vr-cardboard"></i>
                    </div>
                </div>
                <h3>1-комнатная "Скандинавия"</h3>
                <p>Современный минимализм и функциональность</p>
                <button class="btn btn-accent btn-sm mt-3">Начать тур</button>
            </div>
            
            <div class="tour-card" data-aos="zoom-in" data-aos-delay="100">
                <div class="tour-thumb">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/tour-2.jpg" alt="Tour 2">
                    <div class="tour-overlay flex items-center justify-center">
                        <i class="fas fa-vr-cardboard"></i>
                    </div>
                </div>
                <h3>2-комнатная "Лофт"</h3>
                <p>Просторная гостиная и панорамные окна</p>
                <button class="btn btn-accent btn-sm mt-3">Начать тур</button>
            </div>
            
            <div class="tour-card" data-aos="zoom-in" data-aos-delay="200">
                <div class="tour-thumb">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/tour-3.jpg" alt="Tour 3">
                    <div class="tour-overlay flex items-center justify-center">
                        <i class="fas fa-vr-cardboard"></i>
                    </div>
                </div>
                <h3>3-комнатная "Классика"</h3>
                <p>Для большой семьи и уютных вечеров</p>
                <button class="btn btn-accent btn-sm mt-3">Начать тур</button>
            </div>
        </div>
        
        <div class="finish-selection mt-5 p-4 bg-primary rounded" data-aos="fade-up">
            <div class="finish-header flex justify-between items-center mb-4">
                <h3>Выбор отделки: 360° панорама</h3>
                <div class="finish-btns flex">
                    <button class="finish-btn active">Черновая</button>
                    <button class="finish-btn">Чистовая "White Box"</button>
                    <button class="finish-btn">Дизайнерская "Под ключ"</button>
                </div>
            </div>
            <div class="panorama-container">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/panorama-360.jpg" alt="360 Panorama">
                <div class="panorama-controls flex items-center justify-center">
                    <i class="fas fa-arrows-alt"></i> Вращайте для обзора 360°
                </div>
            </div>
        </div>
    </div>
</section>
