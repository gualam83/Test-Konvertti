<?php
/**
 * Template Part
 * Services
 *
 * @package konvertti
 * @version 1.0.0
 */

$args = wp_parse_args(
	$args,
	array(
		'services' => array(),
	)
);

$services = $args['services'];

if ( empty( $services ) ) :
	?>
	<p class="ki-services-empty"><?php echo esc_html__( 'No services items found.', 'gustavo-amaya' ); ?></p>
	<?php
	return;
endif;
?>

	<div class="ki-services-wrapper">
		<?php foreach ( $services as $index => $service ) :
		$post = get_post( $service['post_id'] );
		if ( ! $post ) continue;
		setup_postdata( $post );
		?>

		<?php if ( 0 === $index ) : ?>
		<div class="ki-services-featured">
			<article class="ki-services-item">
				<a href="<?php echo esc_url( $service['url'] ); ?>" class="ki-services-link-wrap" rel="noopener noreferrer">
					<?php if ( has_post_thumbnail() ) : ?>
						<div class="ki-services-thumb"><?php the_post_thumbnail( 'large' ); ?></div>
					<?php endif; ?>
					<div class="ki-services-header">
						<h3 class="ki-services-title"><?php the_title(); ?></h3>
					</div>
				</a>
			</article>
		</div>

		<?php if ( count( $services ) > 1 ) : ?>
			<div class="ki-services-buttons">
				<button class="ki-services-prev" type="button" aria-label="Anterior">&larr;</button>
				<button class="ki-services-next" type="button" aria-label="Siguiente">&rarr;</button>
			</div>
		<?php endif; ?>

		<div class="ki-services-slider">
			<div class="ki-services-track-wrap">
				<div class="ki-services-track">

					<?php else : ?>
						<article class="ki-services-item">
							<a href="<?php echo esc_url( $service['url'] ); ?>" class="ki-services-link-wrap" rel="noopener noreferrer">
								<?php if ( has_post_thumbnail() ) : ?>
									<div class="ki-services-thumb"><?php the_post_thumbnail( 'large' ); ?></div>
								<?php endif; ?>
								<div class="ki-services-header">
									<h3 class="ki-services-title"><?php the_title(); ?></h3>
								</div>
							</a>
						</article>
					<?php endif; ?>

					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</div>

<?php wp_reset_postdata(); ?>
