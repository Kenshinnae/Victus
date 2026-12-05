<?php
$dark  = 'navy' === $args['style'];
$url   = $args['video_url'] ?? '';
$video = vp_event_youtube_id( $url );
?>
<section class="event-video <?php echo $dark ? 'angle-panel panel event-keynote' : 'wrap'; ?>">
	<div class="event-video-inner">
		<?php if ( $args['eyebrow'] ) : ?><p class="eyebrow"><?php echo esc_html( $args['eyebrow'] ); ?></p><?php endif; ?>
		<h2><?php echo vp_case_lines( $args['heading'] ); ?></h2>
		<?php if ( $args['points'] ) : ?><ul class="event-checks"><?php foreach ( $args['points'] as $point ) : ?><li><?php echo esc_html( $point['text'] ); ?></li><?php endforeach; ?></ul><?php endif; ?>
		<?php if ( $url || $args['poster'] ) : ?><div class="event-film">
			<?php if ( $url ) : ?><a href="<?php echo esc_url( $url ); ?>" <?php if ( $video ) : ?>data-video="<?php echo esc_attr( $video ); ?>"<?php else : ?>target="_blank" rel="noopener noreferrer"<?php endif; ?> aria-label="<?php echo esc_attr( 'Watch ' . $args['heading'] . ( $video ? '' : ' (opens in a new tab)' ) ); ?>">
			<?php endif; echo vp_photo( $args['poster'], 'full', array( 'sizes' => '(min-width: 1200px) 1096px, 92vw' ) ); ?>
			<?php if ( $video ) : ?><span class="event-play" aria-hidden="true"></span><?php endif; ?>
			<?php if ( $url && ! $args['poster'] && ! $video ) : ?><span class="event-watch">Watch keynote ↗</span><?php endif; ?>
			<?php if ( $url ) : ?></a><?php endif; ?>
		</div><?php endif; ?>
	</div>
</section>
