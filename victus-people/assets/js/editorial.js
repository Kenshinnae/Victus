(() => {
	const reduced = matchMedia('(prefers-reduced-motion: reduce)');

	let renderedSearch = location.search;

	// Keep category links and pagination usable with JavaScript disabled.
	document.querySelectorAll('[data-article-directory]').forEach(directory => {
		let controller;
		directory.addEventListener('click', async event => {
			const link = event.target.closest('a[data-filter], a[data-more]');
			if (!link || event.defaultPrevented || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
			event.preventDefault();
			const append = link.hasAttribute('data-more');
			const url = link.href;
			controller?.abort();
			const request = new AbortController();
			controller = request;
			const list = directory.querySelector('.blog-results');
			list.setAttribute('aria-busy', 'true');
			try {
				const response = await fetch(url, {signal: request.signal});
				if (!response.ok) throw Error('Article directory unavailable');
				const next = new DOMParser().parseFromString(await response.text(), 'text/html').getElementById(directory.id);
				const incoming = next?.querySelector('.blog-results');
				if (!incoming) throw Error('Article directory unavailable');
				const cards = Array.from(incoming.children);
				if (!reduced.matches) cards.forEach(card => card.classList.add('vp-enter'));
				if (append) list.append(...cards);
				else {
					list.replaceChildren(...cards);
					directory.querySelectorAll('[data-filter]').forEach(filter => {
						if (filter === link) filter.setAttribute('aria-current', 'true');
						else filter.removeAttribute('aria-current');
					});
					if (location.href !== url) history.pushState(null, '', url);
					renderedSearch = location.search;
				}
				const paging = directory.querySelector('.blog-paging');
				if (append) {
					const more = next.querySelector('[data-more]');
					if (more) link.href = more.href;
					else link.remove();
					cards[0]?.querySelector('a')?.focus();
				} else {
					paging.replaceChildren(...next.querySelector('.blog-paging').childNodes);
				}
				directory.querySelector('[role=status]').textContent = list.querySelectorAll('.article-card').length + ' articles shown.';
			} catch (error) {
				if (error.name !== 'AbortError') location.assign(url);
			} finally {
				if (request === controller) list.removeAttribute('aria-busy');
			}
		});
	});
	// Restore the server-rendered selection when traversing category history.
	if (document.querySelector('[data-article-directory]')) {
		window.addEventListener('popstate', () => {
			if (location.search !== renderedSearch) location.reload();
		});
	}

	// Imported comparison tables can start with a one-cell note followed by a row of column labels.
	document.querySelectorAll('.post-copy .wp-block-table table').forEach(table => {
		if (table.tBodies.length !== 1 || table.tFoot || table.querySelector('table, [rowspan], [colspan]')) return;
		const body = table.tBodies[0];
		const rows = Array.from(body.rows);
		let heading = table.tHead?.rows[0];
		let note;
		if (!heading) {
			if (rows[0]?.cells.length !== 1 || !rows[1] || rows[1].cells[0]?.textContent.trim() !== '') return;
			note = rows.shift();
			heading = rows.shift();
		}
		const labels = Array.from(heading.cells, cell => cell.textContent.trim());
		if (labels.length < 2 || labels.length > 4 || labels.slice(1).some(label => !label) ||
			table.tHead?.rows.length > 1 || !rows.length || rows.some(row => row.cells.length !== labels.length) ||
			heading.querySelector('a, button, input, select, textarea')) return;

		if (note) {
			note.cells[0].colSpan = labels.length;
			note.classList.add('comparison-note');
		}
		heading.classList.add('comparison-head');
		table.classList.add('post-comparison');
		table.setAttribute('role', 'table');
		body.setAttribute('role', 'rowgroup');
		table.tHead?.setAttribute('role', 'rowgroup');
		for (const row of table.rows) row.setAttribute('role', 'row');
		for (const cell of heading.cells) cell.setAttribute('role', 'columnheader');
		for (const row of rows) {
			Array.from(row.cells).forEach((cell, index) => {
				cell.setAttribute('role', index ? 'cell' : 'rowheader');
				if (!index) return;
				const label = document.createElement('span');
				label.className = 'comparison-label';
				label.setAttribute('aria-hidden', 'true');
				label.textContent = labels[index];
				cell.prepend(label);
			});
		}
	});

	const toc = document.querySelector('.post-toc');
	if (toc) {
		const headings = Array.from(document.querySelectorAll('.post-copy h2')).filter(h => h.textContent.trim());
		const links = headings.map(heading => {
			if (!heading.id) {
				const slug = heading.textContent.trim().toLowerCase().replace(/[^\p{L}\p{N}]+/gu, '-').replace(/^-+|-+$/g, '') || 'section';
				let id = slug;
				for (let suffix = 2; document.getElementById(id); suffix += 1) id = slug + '-' + suffix;
				heading.id = id;
			}
			const anchor = document.createElement('a');
			anchor.href = '#' + encodeURIComponent(heading.id);
			anchor.textContent = heading.textContent.trim();
			const li = document.createElement('li');
			li.append(anchor);
			toc.querySelector('ol').append(li);
			return anchor;
		});
		if (links.length) {
			toc.hidden = false;
			let pending = false;
			const update = () => {
				const limit = (document.querySelector('.site-header')?.getBoundingClientRect().bottom || 0) + 30;
				let current = -1;
				headings.forEach((h, i) => { if (h.getBoundingClientRect().top <= limit) current = i; });
				links.forEach((a, i) => {
					if (i === current) a.setAttribute('aria-current', 'location');
					else a.removeAttribute('aria-current');
				});
				pending = false;
			};
			window.addEventListener('scroll', () => { if (!pending) { pending = true; requestAnimationFrame(update); } }, {passive: true});
			update();
			if (location.hash) {
				try { const target = document.getElementById(decodeURIComponent(location.hash.slice(1))); if (headings.includes(target)) target.scrollIntoView(); } catch {}
			}
		}
	}

	document.querySelectorAll('.other-articles').forEach(section => {
		const track = section.querySelector('.gallery-track');
		const dots = section.querySelector('.related-dots');
		let positions = [];
		function sync() {
			let closest = 0;
			positions.forEach((left, i) => { if (Math.abs(left - track.scrollLeft) < Math.abs(positions[closest] - track.scrollLeft)) closest = i; });
			Array.from(dots.children).forEach((button, i) => {
				if (i === closest) button.setAttribute('aria-current', 'true');
				else button.removeAttribute('aria-current');
			});
		}
		function resize() {
			const end = track.scrollWidth - track.clientWidth;
			const left = track.firstElementChild.offsetLeft;
			positions = [...new Set(Array.from(track.children, card => Math.min(end, card.offsetLeft - left)))];
			if (positions.length === 1) positions = [];
			dots.replaceChildren(...positions.map((point, i) => {
				const button = document.createElement('button');
				button.type = 'button';
				button.setAttribute('aria-label', 'Article position ' + (i + 1));
				button.addEventListener('click', () => track.scrollTo({left: point, behavior: reduced.matches ? 'instant' : 'smooth'}));
				return button;
			}));
			sync();
		}
		resize();
		if ('ResizeObserver' in window) new ResizeObserver(resize).observe(track);
		else window.addEventListener('resize', resize);
		track.addEventListener('scroll', sync, {passive: true});
	});
})();
