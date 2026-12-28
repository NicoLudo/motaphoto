<footer class="site-footer">
	<nav class="site-footer__nav">
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'footer',
				'container'      => false,
				'menu_class'     => 'site-footer__menu',
			)
		);
		?>
	</nav>
</footer>

<?php get_template_part('template-parts/popup-contact'); ?>
<?php wp_footer(); ?>
</body>
</html>
