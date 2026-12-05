<dialog class="photo-viewer" aria-label="Photo gallery">
	<div class="viewer-content">
		<button type="button" class="viewer-close" aria-label="Close gallery" autofocus><span aria-hidden="true">×</span></button>
		<figure><img class="viewer-image" alt=""><figcaption class="viewer-caption"></figcaption></figure>
		<div class="viewer-controls">
			<button type="button" data-viewer-dir="-1" aria-label="Previous photo"><img src="<?php echo vp_icon_url( 'arrow.svg' ); ?>" alt=""></button>
			<span class="viewer-count" role="status"></span>
			<button type="button" data-viewer-dir="1" aria-label="Next photo"><img src="<?php echo vp_icon_url( 'arrow.svg' ); ?>" alt=""></button>
		</div>
	</div>
</dialog>
