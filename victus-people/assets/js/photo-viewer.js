(() => {
	const viewer = document.querySelector('.photo-viewer');
	if (!viewer || !viewer.showModal) return;
	const image = viewer.querySelector('.viewer-image');
	const caption = viewer.querySelector('.viewer-caption');
	const counter = viewer.querySelector('.viewer-count');
	const arrows = [...viewer.querySelectorAll('[data-viewer-dir]')];
	let links = [], index = 0, opener, touch;

	function show(position) {
		index = (position + links.length) % links.length;
		const link = links[index];
		image.alt = link.querySelector('img').alt;
		image.src = link.href;
		caption.textContent = link.dataset.caption || '';
		counter.textContent = 'Photo ' + (index + 1) + ' of ' + links.length;
		arrows.forEach(button => { button.hidden = links.length < 2; });
	}

	document.addEventListener('click', event => {
		const link = event.target.closest('.gallery-photo');
		if (!link || event.defaultPrevented || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
		const group = link.closest('[data-gallery], [data-reviews]');
		if (!group) return;
		event.preventDefault();
		links = [...group.querySelectorAll('.gallery-photo')];
		opener = link;
		show(links.indexOf(link));
		viewer.showModal();
	});
	arrows.forEach(button => button.addEventListener('click', () => show(index + Number(button.dataset.viewerDir))));
	viewer.querySelector('.viewer-close').addEventListener('click', () => viewer.close());
	viewer.addEventListener('click', event => {
		if (event.target === viewer || event.target.tagName === 'FIGURE') viewer.close();
	});
	viewer.addEventListener('keydown', event => {
		if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') return;
		event.preventDefault();
		show(index + (event.key === 'ArrowRight' ? 1 : -1));
	});
	image.addEventListener('touchstart', event => {
		touch = event.touches.length === 1 ? event.touches[0] : null;
	}, {passive: true});
	image.addEventListener('touchcancel', () => { touch = null; });
	image.addEventListener('touchend', event => {
		if (!touch || event.touches.length) return;
		const end = event.changedTouches[0];
		const dx = end.clientX - touch.clientX;
		if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(end.clientY - touch.clientY) * 1.4) show(index + (dx < 0 ? 1 : -1));
		touch = null;
	}, {passive: true});
	viewer.addEventListener('close', () => {
		touch = null;
		image.removeAttribute('src');
		opener?.focus({preventScroll: true});
	});
})();
