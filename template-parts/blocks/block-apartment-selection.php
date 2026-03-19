<?php
/**
 * Template part for displaying the Apartment Selection block
 */
?>
<section id="apartment-selection-block" class="apartment-selection bg-light">
    <div class="container">
        <header class="section-header text-center mb-5" data-aos="fade-up">
            <h2 class="section-title">Выбор квартиры</h2>
            <p class="lead">Интерактивный каталог с фильтрами</p>
        </header>

        <div class="apartment-filter-bar mb-5 flex flex-wrap" data-aos="fade-up">
            <div class="filter-item">
                <label>Комнат</label>
                <div class="rooms-btns flex">
                    <button class="room-btn active">Студия</button>
                    <button class="room-btn">1</button>
                    <button class="room-btn">2</button>
                    <button class="room-btn">3+</button>
                </div>
            </div>
            
            <div class="filter-item">
                <label>Площадь, м²</label>
                <div class="range-inputs flex">
                    <input type="number" placeholder="от 25">
                    <input type="number" placeholder="до 120">
                </div>
            </div>
            
            <div class="filter-item">
                <label>Цена, млн ₽</label>
                <div class="range-inputs flex">
                    <input type="number" placeholder="от 4">
                    <input type="number" placeholder="до 25">
                </div>
            </div>
            
            <div class="filter-item">
                <label>Срок сдачи</label>
                <select>
                    <option>Все сроки</option>
                    <option>Готов</option>
                    <option>2025</option>
                    <option>2026</option>
                </select>
            </div>
            
            <div class="filter-item flex items-end">
                <button class="btn btn-primary">Показать результаты</button>
            </div>
        </div>

        <div class="apartment-grid grid grid-4" data-aos="fade-up">
            <!-- Sample Plan Card 1 -->
            <div class="plan-card">
                <div class="plan-img">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/plan-1.jpg" alt="Plan 1">
                </div>
                <div class="plan-info">
                    <div class="plan-header flex justify-between items-center">
                        <h3>1-комнатная</h3>
                        <span class="plan-sq">38.5 м²</span>
                    </div>
                    <p class="plan-price">6,800,000 ₽</p>
                    <p class="plan-floor">Этаж: 5/12</p>
                    <div class="plan-actions flex mt-3">
                        <button class="btn btn-outline btn-sm" title="В избранное"><i class="far fa-heart"></i></button>
                        <button class="btn btn-outline btn-sm" title="Сравнить"><i class="fas fa-exchange-alt"></i></button>
                        <a href="#" class="btn btn-primary btn-sm flex-grow ml-2">Купить</a>
                    </div>
                </div>
            </div>

            <!-- More cards could follow... -->
            <?php for($i=2; $i<=4; $i++): ?>
            <div class="plan-card">
                <div class="plan-img">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/plan-<?php echo $i; ?>.jpg" alt="Plan <?php echo $i; ?>">
                </div>
                <div class="plan-info">
                    <div class="plan-header flex justify-between items-center">
                        <h3><?php echo $i; ?>-комнатная</h3>
                        <span class="plan-sq"><?php echo 35 + $i*10; ?>.2 м²</span>
                    </div>
                    <p class="plan-price"><?php echo 5 + $i*1.5; ?>,500,000 ₽</p>
                    <p class="plan-floor">Этаж: <?php echo $i*2; ?>/12</p>
                    <div class="plan-actions flex mt-3">
                        <button class="btn btn-outline btn-sm"><i class="far fa-heart"></i></button>
                        <button class="btn btn-outline btn-sm"><i class="fas fa-exchange-alt"></i></button>
                        <a href="#" class="btn btn-primary btn-sm flex-grow ml-2">Купить</a>
                    </div>
                </div>
            </div>
            <?php endfor; ?>
        </div>
    </div>
</section>
