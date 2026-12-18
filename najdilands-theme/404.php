<?php
/**
 * 404 template.
 *
 * @package najdilands
 */

get_header();
?>
<section class="page-hero">
	<div class="container">
		<h1>404</h1>
		<p><?php najdi_e( 'عذراً، الصفحة غير موجودة.', 'Sorry, page not found.' ); ?></p>
		<a class="btn btn-copper" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php najdi_e( 'العودة للرئيسية', 'Back to Home' ); ?></a>
	</div>
</section>
<?php
get_footer();
