<?php
/**
 * Template part for displaying the Mortgage Calculator block
 */
?>
<section id="mortgage-calculator-block" class="mortgage-calculator">
    <div class="container">
        <header class="section-header text-center mb-5" data-aos="fade-up">
            <h2 class="section-title">Ипотечный калькулятор</h2>
            <p class="lead">Рассчитайте условия вашей будущей покупки</p>
        </header>

        <div class="calculator-wrapper grid grid-2" data-aos="fade-up">
            <div class="calculator-form">
                <div class="form-group mb-4">
                    <label>Стоимость недвижимости, ₽</label>
                    <input type="number" value="7500000">
                    <input type="range" min="3000000" max="50000000" step="100000" value="7500000">
                </div>
                
                <div class="form-group mb-4">
                    <label>Первоначальный взнос, ₽</label>
                    <input type="number" value="1500000">
                    <input type="range" min="0" max="40000000" step="50000" value="1500000">
                </div>
                
                <div class="form-group mb-4">
                    <label>Срок кредита, лет</label>
                    <input type="number" value="20">
                    <input type="range" min="1" max="30" step="1" value="20">
                </div>
                
                <div class="form-group mb-4">
                    <label>Процентная ставка, %</label>
                    <select>
                        <option>Господдержка 2020 (8.0%)</option>
                        <option>Семейная ипотека (6.0%)</option>
                        <option>IT-ипотека (5.0%)</option>
                        <option>Стандартная программа (16.0%)</option>
                    </select>
                </div>
            </div>
            
            <div class="calculator-result">
                <div class="result-card p-4 bg-primary text-white rounded">
                    <h3>Ежемесячный платеж</h3>
                    <p class="monthly-payment">42,500 ₽/мес</p>
                    
                    <hr class="my-3 opacity-25">
                    
                    <div class="result-meta flex justify-between mb-2">
                        <span>Сумма кредита:</span>
                        <span>6,000,000 ₽</span>
                    </div>
                    <div class="result-meta flex justify-between mb-2">
                        <span>Срок:</span>
                        <span>20 лет</span>
                    </div>
                    <div class="result-meta flex justify-between mb-4">
                        <span>Переплата:</span>
                        <span>4,200,000 ₽</span>
                    </div>
                    
                    <button class="btn btn-accent full-width">Онлайн-заявка в банки</button>
                    <p class="disclaimer mt-2 text-center opacity-75">Не является публичной офертой</p>
                </div>
                
                <div class="bank-partners mt-4 flex items-center justify-around">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/bank-sber.png" alt="Sber">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/bank-vtb.png" alt="VTB">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/bank-alfa.png" alt="Alfa">
                </div>
            </div>
        </div>
    </div>
</section>
