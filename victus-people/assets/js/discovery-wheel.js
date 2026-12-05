// Keep the original responsive image until its artwork has loaded. It also supplies the print view.
(() => {
	const ns = 'http://www.w3.org/2000/svg';
	const radius = 242;
	const tilt = .95;
	const hubRadius = 41;
	const bandRadius = 212;
	const depth = 15;
	// Dominant face colours in the original Media Library wheel.
	const types = [
		['Reformer', '#a0559a'],
		['Director', '#b73332'],
		['Motivator', '#ee7f00'],
		['Inspirer', '#fcc950'],
		['Helper', '#c7d216'],
		['Supporter', '#8ba405'],
		['Coordinator', '#008986'],
		['Observer', '#0172b9']
	];

	function svg(tag, attrs, parent) {
		const el = document.createElementNS(ns, tag);
		for (const [name, value] of Object.entries(attrs)) el.setAttribute(name, value);
		if (parent) parent.append(el);
		return el;
	}

	// Use the same orthographic projection for every rim and spoke.
	function point(angle, r, down = 0) {
		return (r * Math.cos(angle)).toFixed(2) + ' ' + (r * tilt * Math.sin(angle) + down).toFixed(2);
	}

	function arc(r, forward) {
		return ' A ' + r + ' ' + (r * tilt).toFixed(2) + ' 0 0 ' + (forward ? '1 ' : '0 ');
	}

	function wedge(first, last, r, inner) {
		return 'M ' + point(first, inner) + ' L ' + point(first, r) + arc(r, true) + point(last, r) +
			' L ' + point(last, inner) + arc(inner, false) + point(first, inner) + ' Z';
	}

	function drawType(scene, defs, spec, index, uid, gestures) {
		const [name, colour] = spec;
		const mid = (-90 + index * 45) * Math.PI / 180;
		const first = mid - Math.PI / 8, last = mid + Math.PI / 8;
		const face = wedge(first, last, radius, hubRadius);
		const sector = svg('g', {class: 'discovery-sector'}, scene);
		sector.dataset.name = name;
		svg('path', {d: face, fill: colour}, sector);
		svg('path', {d: face, class: 'discovery-hit'}, sector);

		// Keep the band and its lettering stationary while the embossed gesture lifts.
		const piece = svg('g', {class: 'discovery-piece'}, sector);
		const scale = radius / 282.5;
		// The original illustration is 576 × 624 with its hub at (287, 326).
		svg('use', {href: gestures + '#' + name.toLowerCase(), x: -287 * scale, y: -326 * scale * tilt,
			width: 576 * scale, height: 624 * scale * tilt, fill: '#fff'}, piece);
		const reverse = Math.sin(mid) > .1;
		const baseline = reverse ? 233 : 222;
		const labelId = uid + '-label-' + index;
		svg('path', {id: labelId, d: 'M ' + point(reverse ? last : first, baseline) +
			arc(baseline, !reverse) + point(reverse ? first : last, baseline)}, defs);
		const label = svg('text', {class: 'discovery-type-name', fill: '#fff', 'text-anchor': 'middle', 'aria-hidden': 'true'}, sector);
		svg('textPath', {href: '#' + labelId, startOffset: '50%'}, label).textContent = name.toUpperCase();
		return sector;
	}

	function drawRim(scene, defs, uid) {
		// The visible cylindrical wall is one silhouette. Its colour joins align with the spokes above.
		const rim = 'M ' + point(0, radius) + arc(radius, true) + point(Math.PI, radius) +
			' v ' + depth + arc(radius, false) + point(0, radius, depth) + ' Z';
		const clip = svg('clipPath', {id: uid + '-rim-clip'}, defs);
		svg('path', {d: rim}, clip);
		const wall = svg('g', {'clip-path': 'url(#' + uid + '-rim-clip)'}, scene);
		let right = radius;
		for (let i = 2; i <= 6; i++) {
			const end = Math.min(Math.PI, (i * 45 - 67.5) * Math.PI / 180);
			const left = radius * Math.cos(end);
			svg('rect', {x: left, y: 0, width: right - left + 1, height: radius * tilt + depth, fill: types[i][1]}, wall);
			right = left;
		}
		gradient(defs, 'linearGradient', {id: uid + '-rim', x2: '1', y2: '.25'},
			[[0, '#142138', .43], [.38, '#252238', .16], [.7, '#252238', .19], [1, '#142138', .42]]);
		svg('path', {d: rim, fill: 'url(#' + uid + '-rim)'}, scene);
	}

	function gradient(defs, type, attrs, stops) {
		const fill = svg(type, attrs, defs);
		for (const [offset, colour, opacity] of stops) {
			svg('stop', {offset, 'stop-color': colour, 'stop-opacity': opacity}, fill);
		}
	}

	function bindSectors(parts, chart) {
		let hovered = null, focused = null, pinned = null;
		function update() {
			const selected = hovered || focused || pinned;
			for (const part of parts) {
				part.classList.toggle('is-raised', part === selected);
				part.setAttribute('aria-pressed', String(part === pinned));
			}
		}
		function clear() {
			hovered = focused = pinned = null;
			update();
		}
		for (const [i, item] of parts.entries()) {
			item.setAttribute('role', 'button');
			item.setAttribute('tabindex', '0');
			item.setAttribute('aria-label', item.dataset.name);
			item.setAttribute('aria-pressed', 'false');
			item.addEventListener('pointerenter', e => {
				if (e.pointerType !== 'touch') { hovered = item; update(); }
			});
			item.addEventListener('pointerleave', () => {
				if (hovered === item) { hovered = null; update(); }
			});
			item.addEventListener('focus', () => {
				if (item.matches(':focus-visible')) { focused = item; update(); }
			});
			item.addEventListener('blur', () => { focused = null; update(); });
			item.addEventListener('click', () => {
				if (pinned === item) { clear(); return; }
				pinned = item;
				update();
			});
			item.addEventListener('keydown', e => {
				if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); item.dispatchEvent(new Event('click')); }
				const step = {ArrowLeft: -1, ArrowUp: -1, ArrowRight: 1, ArrowDown: 1}[e.key];
				if (step) {
					e.preventDefault();
					hovered = null;
					parts[(i + step + parts.length) % parts.length].focus();
				}
			});
		}
		document.addEventListener('pointerdown', e => { if (pinned && !chart.contains(e.target)) clear(); });
		document.addEventListener('keydown', e => {
			if (e.key === 'Escape' && (pinned || hovered || focused)) clear();
		});
	}

	function typeChart(uid, gestures) {
		const chart = svg('svg', {viewBox: '0 0 526 516', class: 'discovery-chart'});
		const defs = svg('defs', {}, chart);
		gradient(defs, 'radialGradient', {id: uid + '-shadow'}, [[0, '#243249', .22], [.7, '#243249', .11], [1, '#243249', 0]]);
		svg('ellipse', {cx: 263, cy: 449, rx: 221, ry: 40, fill: 'url(#' + uid + '-shadow)'}, chart);
		const scene = svg('g', {transform: 'translate(263 246)'}, chart);
		drawRim(scene, defs, uid);
		const parts = types.map((spec, i) => drawType(scene, defs, spec, i, uid, gestures));
		const trim = svg('g', {'pointer-events': 'none', fill: 'none', stroke: '#fff'}, scene);
		gradient(defs, 'linearGradient', {id: uid + '-lip', x2: '.65', y2: '1'},
			[[0, '#fff', .35], [.48, '#fff', 0], [1, '#283348', .17]]);
		svg('ellipse', {rx: radius - .9, ry: (radius - .9) * tilt, stroke: 'url(#' + uid + '-lip)', 'stroke-width': 1.8}, trim);
		svg('ellipse', {rx: bandRadius, ry: bandRadius * tilt, 'stroke-width': 7}, trim);
		for (let i = 0; i < types.length; i++) {
			const angle = (i * 45 - 112.5) * Math.PI / 180;
			svg('path', {d: 'M ' + point(angle, hubRadius - 1) + ' L ' + point(angle, bandRadius), 'stroke-width': 1.2}, trim);
			svg('path', {d: 'M ' + point(angle, bandRadius) + ' L ' + point(angle, radius), 'stroke-width': 2.8}, trim);
		}
		const hub = svg('g', {'pointer-events': 'none'}, scene);
		svg('ellipse', {cy: 1.7, rx: hubRadius, ry: hubRadius * tilt, fill: '#253347', opacity: .22}, hub);
		[types[1], types[3], types[5], types[7]].forEach(([, colour], i) => {
			const angle = (i - 1) * Math.PI / 2;
			svg('path', {d: 'M 0 0 L ' + point(angle, hubRadius) + arc(hubRadius, true) +
				point(angle + Math.PI / 2, hubRadius) + ' Z', fill: colour, stroke: '#fff', 'stroke-width': 1}, hub);
		});
		return {chart, parts};
	}

	function loadSurface(url) {
		return new Promise((resolve, reject) => {
			const surface = new Image();
			surface.onload = resolve;
			surface.onerror = reject;
			surface.src = url;
		});
	}

	async function mount(figure, img, uid) {
		const link = img.closest('a');
		const caseWheel = figure.querySelector('[data-case-wheel]');
		if (caseWheel) {
			try {
				await Promise.all([...caseWheel.querySelectorAll('image')].map(node => loadSurface(node.getAttribute('href'))));
			} catch { return; }
			img.setAttribute('aria-hidden', 'true');
			figure.classList.add('has-discovery-chart');
			return;
		}
		if (!figure.dataset.gestures) return;
		try { await loadSurface(figure.dataset.gestures); } catch { return; }
		const {chart, parts} = typeChart(uid, figure.dataset.gestures);
		chart.setAttribute('role', link ? 'img' : 'group');
		chart.setAttribute('aria-label', img.alt || 'Insights Discovery colour wheel');
		(link || figure).append(chart);
		if (!link) bindSectors(parts, chart);
		img.setAttribute('aria-hidden', 'true');
		figure.classList.add('has-discovery-chart');
		if ('IntersectionObserver' in window && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
			const observer = new IntersectionObserver(entries => {
				if (!entries.some(entry => entry.isIntersecting)) return;
				observer.disconnect();
				chart.classList.add('discovery-enter');
			}, {threshold: .25});
			observer.observe(figure);
		}
	}

	document.querySelectorAll('[data-discovery-wheel]').forEach((figure, i) => {
		const img = figure.querySelector('img');
		if (!img || img.closest('[data-video]')) return;
		const ready = () => mount(figure, img, 'discovery-wheel-' + i);
		if (img.complete && img.naturalWidth) ready();
		else img.addEventListener('load', ready, {once: true});
	});
})();
