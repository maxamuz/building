	<footer id="colophon" class="site-footer">
		<div class="container footer-inner">
			<div class="footer-widgets grid grid-4">
				<div class="footer-info">
					<div class="footer-logo">
						<?php the_custom_logo(); ?>
						<p class="site-title-footer"><?php bloginfo( 'name' ); ?></p>
					</div>
					<p class="footer-description"><?php bloginfo( 'description' ); ?></p>
					<div class="social-links">
						<a href="#"><i class="fab fa-vk"></i></a>
						<a href="#"><i class="fab fa-telegram"></i></a>
						<a href="#"><i class="fab fa-youtube"></i></a>
					</div>
				</div>
				
				<div class="footer-links">
					<h3><?php esc_html_e( 'Навигация', 'building' ); ?></h3>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer-menu',
							'menu_id'        => 'footer-menu',
							'container'      => false,
						)
					);
					?>
				</div>
				
				<div class="footer-projects">
					<h3><?php esc_html_e( 'Проекты', 'building' ); ?></h3>
					<ul>
						<li><a href="#"><?php esc_html_e( 'Жилой квартал "Изумрудный"', 'building' ); ?></a></li>
						<li><a href="#"><?php esc_html_e( 'ЖК "Комфорт Плюс"', 'building' ); ?></a></li>
						<li><a href="#"><?php esc_html_e( 'Парковый массив', 'building' ); ?></a></li>
					</ul>
				</div>
				
				<div class="footer-contacts">
					<h3><?php esc_html_e( 'Контакты', 'building' ); ?></h3>
					<p><i class="fas fa-map-marker-alt"></i> <?php esc_html_e( 'г. Москва, ул. Строителей, 15', 'building' ); ?></p>
					<p><i class="fas fa-phone"></i> <a href="tel:+78001234567">+7 (800) 123-45-67</a></p>
					<p><i class="fas fa-envelope"></i> <a href="mailto:info@building-company.ru">info@building-company.ru</a></p>
					<a href="#callback" class="btn btn-primary btn-sm"><?php esc_html_e( 'Обратная связь', 'building' ); ?></a>
				</div>
			</div>
			
			<div class="site-info">
				<div class="copyright">
					&copy; <?php echo date( 'Y' ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'Все права защищены.', 'building' ); ?>
				</div>
				<div class="developer">
					<a href="https://example.com" target="_blank"><?php esc_html_e( 'Создание сайта - Digital Dev', 'building' ); ?></a>
				</div>
			</div>
		</div>
	</footer>
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
