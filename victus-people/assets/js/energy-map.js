// Trace the gesture artwork once as each colour enters the viewport.
(() => {
	const reduced = matchMedia('(prefers-reduced-motion: reduce)');
	const ns = 'http://www.w3.org/2000/svg';
	// Brush routes in the local coordinate system of each cropped figure.
	const routes = {
		blue: 'M45 5 Q19 -2 21 20 L30 39 Q10 43 4 87 Q5 122 30 88 L34 60 L27 96 L57 93 L76 50 L52 38 L55 16 L51 42 L30 41 L63 49 L47 66 L71 54 L57 74 L62 94 L55 106 L12 108 L18 122 L19 105 L62 102 L63 116',
		red: 'M30 11 Q50 -9 55 20 Q58 35 44 37 L31 22 L35 41 L9 64 L3 84 L37 115 L15 85 L31 63 L43 99 L32 58 L54 79 L34 46 L63 67 L40 42 L69 44 L98 75 L68 104 L66 61 L84 80 L68 92 L65 113',
		green: 'M43 4 Q23 -3 24 21 L35 36 L52 32 L51 15 L51 34 L73 43 L76 66 L17 88 L2 82 L1 63 L12 41 L34 36 L3 60 L29 66 L54 43 L31 74 L55 57 L25 63 L69 90 L78 72 L68 102 L35 81 L11 105',
		yellow: 'M76 27 Q99 5 99 39 Q99 53 86 56 L73 37 L79 60 L41 64 L4 56 L0 35 L5 73 L63 77 L87 99 L78 68 L118 59 L95 89 L115 70 L115 104 L112 53 L143 32 L155 16 L142 3 L143 16 L111 45'
	};

	function draw(figure, id, route, delay) {
		const ink = figure.lastElementChild;
		const mask = document.createElementNS(ns, 'mask');
		const brush = document.createElementNS(ns, 'path');
		const box = figure.viewBox.baseVal;
		mask.id = id;
		brush.setAttribute('transform', `translate(${box.x} ${box.y})`);
		brush.setAttribute('d', route);
		brush.setAttribute('fill', 'none');
		brush.setAttribute('stroke', 'white');
		brush.setAttribute('stroke-width', '21');
		brush.setAttribute('stroke-linejoin', 'round');
		brush.setAttribute('stroke-linecap', 'round');
		mask.append(brush);
		figure.prepend(mask);
		const length = brush.getTotalLength();
		brush.setAttribute('stroke-dasharray', length);
		ink.setAttribute('mask', `url(#${id})`);
		const motion = brush.animate([{strokeDashoffset: length}, {strokeDashoffset: 0}], {
			duration: 950, delay, easing: 'ease-in-out', fill: 'backwards'
		});
		motion.onfinish = motion.oncancel = () => {
			ink.removeAttribute('mask');
			mask.remove();
		};
	}

	function trace(tile, delay) {
		const figure = tile.querySelector('.energy-gesture');
		if (!figure || reduced.matches || !figure.animate || figure.querySelector('mask')) return;
		draw(figure, tile.closest('.energy-map').id + '-' + tile.dataset.colour, routes[tile.dataset.colour], delay);
	}

	function reveal(tile) {
		if (reduced.matches || !tile.animate) return;
		const delay = tile.dataset.x === 'extrovert' ? 110 : 0;
		trace(tile, delay);
		tile.querySelector('em').animate([
			{ opacity: .15, transform: 'translateY(.38em)' },
			{ opacity: 1, transform: 'translateY(0)' }
		], { delay: delay + 100, duration: 560, easing: 'cubic-bezier(.18,.85,.22,1)', fill: 'backwards' });
	}

	const entrance = !reduced.matches && 'IntersectionObserver' in window && new IntersectionObserver(entries => {
		for (const entry of entries) {
			if (entry.intersectionRatio < .28) continue;
			entrance.unobserve(entry.target);
			reveal(entry.target);
		}
	}, {threshold: .28});

	document.querySelectorAll('.energy-map').forEach(map => {
		const tiles = map.querySelectorAll('article');
		const axes = map.querySelectorAll('.energy-axis');
		let selected = null;

		function highlight(tile) {
			tiles.forEach(item => item.classList.toggle('is-active', tile === item));
			map.style.setProperty('--accent', tile ? getComputedStyle(tile).getPropertyValue('--hue') : '');
			axes.forEach(axis => axis.classList.toggle('is-highlighted', !!tile &&
				(axis.classList.contains('axis-' + tile.dataset.x) || axis.classList.contains('axis-' + tile.dataset.y))));
		}
		function select(tile) {
			selected = tile;
			if (tile) trace(tile, 0);
			tiles.forEach(item => item.querySelector('button').setAttribute('aria-pressed', String(item === tile)));
			highlight(tile);
		}

		tiles.forEach(tile => {
			const button = tile.querySelector('button');
			button.hidden = false;
			button.addEventListener('pointerenter', e => { if (e.pointerType === 'mouse') highlight(tile); });
			button.addEventListener('pointerleave', e => { if (e.pointerType === 'mouse') highlight(selected); });
			button.addEventListener('focus', () => { if (button.matches(':focus-visible')) highlight(tile); });
			button.addEventListener('blur', () => highlight(selected));
			button.addEventListener('click', () => select(tile === selected ? null : tile));
			if (entrance) entrance.observe(tile);
		});
		document.addEventListener('keydown', e => {
			if (e.key === 'Escape' && (selected || map.contains(e.target))) select(null);
		});
		document.addEventListener('pointerdown', e => { if (selected && !map.contains(e.target)) select(null); });
		reduced.addEventListener('change', () => {
			if (reduced.matches) map.getAnimations({subtree: true}).forEach(motion => motion.cancel());
		});
	});
})();
