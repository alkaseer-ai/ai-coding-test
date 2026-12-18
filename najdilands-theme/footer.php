<?php
/**
 * Footer.
 *
 * @package najdilands
 */
?>
</main>

<footer class="site-footer">
	<div class="container footer-grid">
		<div class="footer-brand">
			<?php echo najdi_logo( 'logo-footer' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<p><?php najdi_e( 'ديار الكرم النجدية — ضيافة سعودية أصيلة وخدمات تشغيلية متكاملة للشركات والمنشآت.', 'Najdi Lands — authentic Saudi hospitality and integrated operational services for companies and facilities.' ); ?></p>
		</div>

		<div>
			<h3><?php najdi_e( 'روابط سريعة', 'Quick Links' ); ?></h3>
			<?php
			wp_nav_menu( array(
				'theme_location' => 'footer',
				'container'      => false,
				'menu_class'     => 'footer-menu',
				'fallback_cb'    => 'najdi_fallback_menu',
				'depth'          => 1,
			) );
			?>
		</div>

		<div>
			<h3><?php najdi_e( 'تواصل معنا', 'Contact' ); ?></h3>
			<ul class="contact-list">
				<li><?php najdi_e( 'الرياض، المملكة العربية السعودية', 'Riyadh, Saudi Arabia' ); ?></li>
				<li><a href="tel:+966000000000" dir="ltr">+966 00 000 0000</a></li>
				<li><a href="mailto:info@najdilands.sa">info@najdilands.sa</a></li>
			</ul>
			<div class="social">
				<a href="#" aria-label="X">X</a>
				<a href="#" aria-label="Instagram">IG</a>
				<a href="#" aria-label="LinkedIn">in</a>
			</div>
		</div>
	</div>
	<div class="footer-bottom">
		<div class="container">
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php najdi_e( 'ديار الكرم النجدية (Najdi Lands). جميع الحقوق محفوظة.', 'Najdi Lands. All rights reserved.' ); ?></p>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
