<?php
/**
 * Template part for displaying the Promotions Section block
 */
?>
<section id="promotions-block" class="promotions-block bg-accent text-white">
    <div class="container">
        <div class="promotions-grid grid grid-2 items-center" data-aos="fade-up">
            <div class="promotion-content">
                <h2 class="section-title text-white">Акции и спецпредложения</h2>
                <p class="lead opacity-90">Успейте приобрести квартиру по выгодной цене</p>
                
                <div class="promotion-card p-4 bg-white text-dark rounded mt-4">
                    <div class="promo-badge bg-danger text-white p-2 inline-block rounded mb-2">Акция месяца!</div>
                    <h3>Скидка до 10% на квартиры в ЖК Изумрудный</h3>
                    <p class="promo-description">При полной оплате или ипотеке без субсидирования вы получаете максимальную выгоду.</p>
                    
                    <div class="promo-timer mt-4">
                        <p class="mb-2">До конца акции осталось:</p>
                        <div class="timer-grid flex">
                            <div class="timer-item text-center p-3 border rounded mr-2">
                                <span class="days">12</span>
                                <p>дней</p>
                            </div>
                            <div class="timer-item text-center p-3 border rounded mr-2">
                                <span class="hours">08</span>
                                <p>часов</p>
                            </div>
                            <div class="timer-item text-center p-3 border rounded mr-2">
                                <span class="minutes">45</span>
                                <p>минут</p>
                            </div>
                            <div class="timer-item text-center p-3 border rounded">
                                <span class="seconds">32</span>
                                <p>секунды</p>
                            </div>
                        </div>
                    </div>
                    <button class="btn btn-primary mt-4">Узнать подробнее</button>
                </div>
            </div>
            
            <div class="promotion-visual text-center">
                <div class="promotion-img-container">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/promotion-gift.png" alt="Gift Promotion" class="promotion-gift">
                    <div class="gift-text p-4 bg-primary text-white rounded mt-3">
                        <h3>Подарки при покупке!</h3>
                        <p>Кухня или сертификат на ремонт каждому покупателю до 31 октября.</p>
                    </div>
                </div>
                
                <div class="promotion-list mt-5 text-left">
                    <div class="promo-item flex items-center mb-3">
                        <i class="fas fa-check-circle mr-2 text-primary"></i>
                        <span>Семейная ипотека 6% на весь срок</span>
                    </div>
                    <div class="promo-item flex items-center mb-3">
                        <i class="fas fa-check-circle mr-2 text-primary"></i>
                        <span>Рассрочка 0% до конца строительства</span>
                    </div>
                    <div class="promo-item flex items-center">
                        <i class="fas fa-check-circle mr-2 text-primary"></i>
                        <span>Trade-in: старая квартира в зачет новой</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
