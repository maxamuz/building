<?php
/**
 * Template part for displaying the Construction Progress block
 */
?>
<section id="construction-progress-block" class="construction-progress">
    <div class="container">
        <header class="section-header text-center mb-5" data-aos="fade-up">
            <h2 class="section-title">Ход строительства</h2>
            <p class="lead">Следите за прогрессом в режиме реального времени</p>
        </header>

        <div class="progress-tabs flex justify-center mb-5" data-aos="fade-up">
            <button class="tab-btn active">ЖК Изумрудный</button>
            <button class="tab-btn">ЖК Комфорт</button>
            <button class="tab-btn">ЖК Парковый</button>
        </div>

        <div class="progress-grid grid grid-2" data-aos="fade-up">
            <div class="video-monitor">
                <div class="monitor-header flex justify-between items-center mb-2">
                    <h3>Онлайн-наблюдение</h3>
                    <span class="live-status"><i class="fas fa-circle"></i> LIVE</span>
                </div>
                <div class="video-container">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/construction-live.jpg" alt="Live Camera">
                    <button class="play-btn"><i class="fas fa-play"></i></button>
                </div>
            </div>
            
            <div class="photo-reports">
                <div class="reports-header flex justify-between items-center mb-2">
                    <h3>Фотоотчеты по месяцам</h3>
                    <div class="report-nav">
                        <button class="prev-report"><i class="fas fa-chevron-left"></i></button>
                        <button class="next-report"><i class="fas fa-chevron-right"></i></button>
                    </div>
                </div>
                <div class="report-main">
                    <div class="report-month">Октябрь 2026</div>
                    <div class="report-gallery grid grid-2">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/report-1.jpg" alt="Report 1">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/report-2.jpg" alt="Report 2">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/report-3.jpg" alt="Report 3">
                        <div class="more-photos flex items-center justify-center">+15 фото</div>
                    </div>
                </div>
                
                <div class="house-progress mt-4">
                    <h3>Прогресс по дому №1: 75%</h3>
                    <div class="progress-bar-container">
                        <div class="progress-bar" style="width: 75%;"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="calendar-construction mt-5 text-center" data-aos="fade-up">
            <a href="#" class="btn btn-outline"><i class="fas fa-calendar-alt"></i> Полный график работ</a>
        </div>
    </div>
</section>
