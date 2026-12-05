<?php
/* Template Name: Free Resources */
get_header();
?>
<main id="main" class="resources-page">
	<?php if ( isset( $_GET['vp_resource_request'] ) ) :
		$id = (int) get_query_var( 'vp_gate_id' );
		?>
		<section class="resource-request-page panel soft" id="resource-access"><div class="inner">
			<a class="resource-back" href="<?php the_permalink(); ?>">← All resources</a>
			<h1><?php echo esc_html( $id ? get_the_title( $id ) : 'Resource unavailable' ); ?></h1>
			<?php if ( $id ) : ?>
				<?php get_template_part( 'template-parts/resource-request-form', null, array( 'id' => $id, 'label' => get_post_meta( $id, 'resource_button', true ) ?: 'Download', 'same_tab' => true ) ); ?>
			<?php endif; ?>
		</div></section>
	<?php else : ?>
		<?php vp_editorial_sections( 'resources', get_queried_object_id() ); ?>
		<dialog class="resource-dialog" id="resource-access" aria-labelledby="resource-dialog-title">
			<button class="resource-dialog-close" type="button" aria-label="Close">×</button>
			<h2 id="resource-dialog-title">Get this resource</h2>
			<?php get_template_part( 'template-parts/resource-request-form', null, array( 'id' => 0, 'label' => 'Download' ) ); ?>
		</dialog>
	<?php endif; ?>
</main>
<?php get_footer();
