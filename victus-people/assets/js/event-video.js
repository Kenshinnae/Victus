document.querySelectorAll('a[data-video]').forEach(link => {
	link.addEventListener('click', event => {
		if (event.defaultPrevented || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
		event.preventDefault();
		const player = document.createElement('iframe');
		player.title = link.getAttribute('aria-label') || 'Workshop video';
		player.tabIndex = 0;
		player.src = 'https://www.youtube-nocookie.com/embed/' + link.dataset.video + '?autoplay=1';
		player.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
		player.allowFullscreen = true;
		player.referrerPolicy = 'strict-origin-when-cross-origin';
		link.replaceWith(player);
		player.focus();
	});
});
