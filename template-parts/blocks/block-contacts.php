<?php
/**
 * Template part for displaying the Contacts Section block
 */
?>
<section id="contacts-block" class="contacts-block">
    <div class="container">
        <header class="section-header text-center mb-5" data-aos="fade-up">
            <h2 class="section-title">Контакты и офисы продаж</h2>
            <p class="lead">Мы всегда на связи и ждем вас в гости</p>
        </header>

        <div class="contacts-grid grid grid-2" data-aos="fade-up">
            <div class="contact-info">
                <div class="office-list mb-4">
                    <div class="office-item p-4 bg-light rounded mb-3 active">
                        <h3 class="flex items-center"><i class="fas fa-building mr-2"></i> Центральный офис</h3>
                        <p><i class="fas fa-map-marker-alt mr-2"></i> г. Москва, ул. Строителей, 15</p>
                        <p><i class="fas fa-clock mr-2"></i> Пн-Пт: 09:00 - 20:00, Сб-Вс: 10:00 - 18:00</p>
                        <p><i class="fas fa-phone mr-2"></i> +7 (800) 123-45-67</p>
                        <p><i class="fas fa-envelope mr-2"></i> central@building-company.ru</p>
                    </div>
                    
                    <div class="office-item p-4 bg-light rounded mb-3">
                        <h3 class="flex items-center"><i class="fas fa-map mr-2"></i> Офис на стройплощадке ЖК Изумрудный</h3>
                        <p><i class="fas fa-map-marker-alt mr-2"></i> ул. Мира, 45, корп. 1</p>
                        <p><i class="fas fa-clock mr-2"></i> Пн-Вс: 10:00 - 19:00</p>
                        <p><i class="fas fa-phone mr-2"></i> +7 (800) 123-45-68</p>
                        <p><i class="fas fa-envelope mr-2"></i> emerald@building-company.ru</p>
                    </div>
                </div>
                
                <div class="contact-actions flex">
                    <button class="btn btn-primary mr-3"><i class="fas fa-comment"></i> Написать в чат</button>
                    <div class="social-icons flex">
                        <a href="#" class="social-icon bg-success text-white p-2 rounded mr-2"><i class="fab fa-whatsapp"></i></a>
                        <a href="#" class="social-icon bg-info text-white p-2 rounded mr-2"><i class="fab fa-telegram-plane"></i></a>
                        <a href="#" class="social-icon bg-primary text-white p-2 rounded"><i class="fab fa-vk"></i></a>
                    </div>
                </div>
            </div>
            
            <div class="contact-map">
                <div class="map-container">
                    <!-- Placeholder for Yandex/Google Map -->
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/map-placeholder.jpg" alt="Map Placeholder">
                </div>
                
                <form class="contact-callback mt-4 p-4 bg-light rounded">
                    <h3>Задайте вопрос</h3>
                    <div class="form-grid grid grid-2 gap-2 mt-3">
                        <input type="text" placeholder="Имя" class="p-2 border rounded">
                        <input type="tel" placeholder="Телефон" class="p-2 border rounded">
                    </div>
                    <textarea placeholder="Ваше сообщение" rows="3" class="p-2 border rounded mt-2 full-width"></textarea>
                    <button type="submit" class="btn btn-primary full-width mt-3">Отправить</button>
                </form>
            </div>
        </div>
    </div>
</section>
