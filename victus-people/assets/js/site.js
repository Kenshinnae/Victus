(() => {
	'use strict';
	// WebKit can treat focus moved into or out of a dialog after a tap as keyboard focus.
	const root = document.documentElement;
	document.addEventListener('pointerdown', () => root.classList.add('vp-pointer'), true);
	document.addEventListener('keydown', event => {
		if (event.key === 'Tab' || event.key.startsWith('Arrow')) root.classList.remove('vp-pointer');
	}, true);

	const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
	const behavior = () => reduced.matches ? 'instant' : 'smooth';
	if ('IntersectionObserver' in window && !reduced.matches) {
		const entrances = new IntersectionObserver(entries => {
			entries.forEach(entry => {
				if (!entry.isIntersecting) return;
				entry.target.classList.add('vp-enter');
				entrances.unobserve(entry.target);
			});
		});
		document.querySelectorAll('main > section:not(.hero, .detail-hero), .service-sections > *').forEach(section => {
			const heading = section.querySelector('h2');
			if (heading) entrances.observe(heading);
		});
	}
	document.querySelectorAll('.category-strip').forEach(strip => {
		const revealSelection = () => {
			const selected = strip.querySelector('[aria-current]');
			if (!selected || strip.scrollWidth <= strip.clientWidth) return;
			const track = strip.getBoundingClientRect();
			const chip = selected.getBoundingClientRect();
			const offset = chip.left < track.left || chip.width > track.width ? chip.left - track.left : Math.max(0, chip.right - track.right);
			if (Math.abs(offset) > 1) strip.scrollLeft += offset;
		};
		new MutationObserver(revealSelection).observe(strip, {subtree: true, attributes: true, attributeFilter: ['aria-current']});
		if ('ResizeObserver' in window) new ResizeObserver(revealSelection).observe(strip);
		document.fonts?.ready.then(revealSelection);
		revealSelection();
	});
	const header = document.querySelector('.site-header');
	if (header) {
		if (document.querySelector('.sd-courses, .case-directory, .post-toc') && 'ResizeObserver' in window) {
			new ResizeObserver(() => {
				document.documentElement.style.setProperty('--header-clearance', header.offsetHeight + 'px');
			}).observe(header);
		}
		const syncHeader = () => header.classList.toggle('is-scrolled', window.scrollY > 16);
		syncHeader();
		window.addEventListener('scroll', syncHeader, {passive: true});
		window.addEventListener('pageshow', syncHeader);
	}
	const menu = document.querySelector('.menu-toggle');
	const nav = document.getElementById('main-nav');
	if (menu && nav) {
		const desktop = matchMedia('(min-width: 1221px)');
		const mast = menu.closest('.mast');
		const branches = [];
		nav.querySelectorAll('li').forEach(item => {
			const panel = item.querySelector(':scope > .sub-menu');
			if (!panel) return;
			const label = item.querySelector(':scope > a, :scope > .menu-label');
			if (!label) return;
			const toggle = document.createElement('button');
			const title = label.textContent.trim();
			const serviceOverview = label.hash === '#services' && panel.querySelector('.vp-service-item');
			toggle.type = 'button';
			toggle.className = 'branch-toggle';
			panel.id = 'submenu-' + item.id;
			panel.inert = true;
			toggle.setAttribute('aria-expanded', 'false');
			toggle.setAttribute('aria-controls', panel.id);
			if (label.matches('a') && !serviceOverview) {
				toggle.classList.add('branch-arrow');
				toggle.setAttribute('aria-label', title + ' submenu');
				label.after(toggle);
			} else {
				toggle.append(...label.childNodes);
				label.replaceWith(toggle);
			}
			const branch = {item, toggle, panel, pinned: false};
			branches.push(branch);
			panel.style.setProperty('--submenu-rows', Math.ceil(panel.children.length / 2));
		});
		nav.classList.add('enhanced');

		function alignPanel(branch) {
			if (!desktop.matches || !branch.item.parentElement.classList.contains('menu-primary')) return;
			const left = branch.item.getBoundingClientRect().left;
			const gutter = 16;
			const x = Math.max(gutter, Math.min(left, document.documentElement.clientWidth - gutter - branch.panel.offsetWidth));
			branch.panel.style.setProperty('--submenu-offset', (x - left) + 'px');
		}
		function close(branch) {
			branch.pinned = false;
			branch.panel.inert = true;
			branch.item.classList.remove('is-open');
			branch.toggle.setAttribute('aria-expanded', 'false');
		}
		function open(branch) {
			branches.forEach(other => {
				if (other !== branch && !other.item.contains(branch.item)) close(other);
			});
			alignPanel(branch);
			branch.panel.inert = false;
			branch.item.classList.add('is-open');
			branch.toggle.setAttribute('aria-expanded', 'true');
		}
		function fitMobileMenu() {
			if (menu.getAttribute('aria-expanded') === 'true') {
				nav.style.setProperty('--nav-top', mast.getBoundingClientRect().bottom + 'px');
			}
		}
		function setMenu(expanded) {
			nav.inert = !desktop.matches && !expanded;
			menu.setAttribute('aria-expanded', String(expanded));
			menu.setAttribute('aria-label', expanded ? 'Close navigation' : 'Open navigation');
			if (expanded) {
				fitMobileMenu();
				nav.scrollTop = 0;
			} else {
				branches.forEach(close);
			}
		}
		branches.forEach(branch => {
			const {item, toggle, panel} = branch;
			item.addEventListener('pointerenter', event => {
				if (desktop.matches && event.pointerType === 'mouse') open(branch);
			});
			item.addEventListener('pointerleave', event => {
				if (desktop.matches && event.pointerType === 'mouse' && !branch.pinned && !panel.contains(document.activeElement)) close(branch);
			});
			toggle.addEventListener('click', () => {
				if (branch.pinned) { close(branch); return; }
				open(branch);
				branch.pinned = true;
			});
			toggle.addEventListener('keydown', event => {
				if (event.key !== 'ArrowDown') return;
				event.preventDefault();
				open(branch);
				panel.querySelector('a[href], button')?.focus();
			});
		});
		menu.addEventListener('click', () => setMenu(menu.getAttribute('aria-expanded') !== 'true'));
		document.addEventListener('click', event => {
			if (!menu.contains(event.target) && (!nav.contains(event.target) || event.target.closest('a'))) setMenu(false);
		});
		document.addEventListener('focusin', event => {
			branches.forEach(branch => { if (!branch.item.contains(event.target)) close(branch); });
			if (!nav.contains(event.target) && event.target !== menu) setMenu(false);
		});
		document.addEventListener('keydown', event => {
			if (event.key !== 'Escape') return;
			const branch = branches.filter(b => b.item.classList.contains('is-open')).pop();
			if (branch) {
				close(branch);
				branch.toggle.focus();
			} else if (menu.getAttribute('aria-expanded') === 'true') {
				setMenu(false);
				menu.focus({preventScroll: true});
			}
		});
		setMenu(false);
		desktop.addEventListener('change', () => setMenu(false));
		new ResizeObserver(fitMobileMenu).observe(mast);
		mast.addEventListener('transitionend', event => { if (event.target === mast) fitMobileMenu(); });
		window.visualViewport?.addEventListener('resize', fitMobileMenu);
		window.addEventListener('resize', () => branches.forEach(branch => { if (branch.item.classList.contains('is-open')) alignPanel(branch); }));
	}

	document.querySelectorAll('[data-steps]').forEach(group => {
		const buttons = Array.from(group.querySelectorAll('button'));
		const copies = buttons.map(button => document.getElementById(button.getAttribute('aria-controls')));
		// Reserve room for the longest description, including after a font or width change.
		const sizeObserver = new ResizeObserver(() => {
			const titlesHeight = buttons.reduce((sum, button) => sum + button.getBoundingClientRect().height, 0);
			const detailHeight = Math.max(0, ...copies.map(copy => copy.getBoundingClientRect().height));
			group.style.setProperty('--step-content-height', (titlesHeight + detailHeight) + 'px');
		});
		[...buttons, ...copies].forEach(element => sizeObserver.observe(element));
		function select(next) {
			if (buttons[next].getAttribute('aria-expanded') === 'true') return;
			buttons.forEach((button, index) => {
				button.setAttribute('aria-expanded', String(index === next));
				const copy = copies[index];
				copy.inert = index !== next;
				copy.setAttribute('aria-hidden', String(index !== next));
				if (index === next) copy.scrollTop = 0;
			});
		}
		buttons.forEach((button, index) => {
			// A stationary pointer can cross a new row when the previous detail collapses.
			button.addEventListener('pointermove', event => {
				if (event.pointerType === 'mouse' && !event.buttons) select(index);
			});
			button.addEventListener('click', () => select(index));
			button.addEventListener('keydown', event => {
				const forward = (index + 1) % buttons.length;
				const back = (index + buttons.length - 1) % buttons.length;
				const next = {ArrowRight: forward, ArrowDown: forward, ArrowLeft: back, ArrowUp: back, Home: 0, End: buttons.length - 1}[event.key];
				if (next === undefined) return;
				event.preventDefault();
				select(next);
				buttons[next].focus();
			});
		});
	});

	document.querySelectorAll('.metrics').forEach(metrics => {
		if (reduced.matches || !('IntersectionObserver' in window)) return;
		const observer = new IntersectionObserver(entries => {
			if (!entries.some(entry => entry.isIntersecting)) return;
			observer.disconnect();
			if (reduced.matches) return;
			const counters = [];
			metrics.querySelectorAll('.metric-figure').forEach(figure => {
				const final = figure.textContent.trim();
				const match = final.match(/^([^\d]*?)([-+]?(?:\d{1,3}(?:,\d{3})+|\d+)(?:\.\d+)?)([^\d]*)$/);
				if (!match) return;
				const [, prefix, digits, suffix] = match;
				const decimals = (digits.split('.')[1] || '').length;
				const goal = Number(digits.replaceAll(',', ''));
				if (!Number.isFinite(goal) || decimals > 20) return;
				const format = new Intl.NumberFormat('en', {
					useGrouping: digits.includes(','), minimumFractionDigits: decimals, maximumFractionDigits: decimals,
					signDisplay: digits.startsWith('+') ? 'always' : 'auto',
				});
				const current = document.createElement('span');
				current.className = 'metric-current';
				current.setAttribute('aria-hidden', 'true');
				figure.append(current);
				figure.classList.add('is-counting');
				counters.push({figure, current, goal, format, prefix, suffix});
			});
			const start = performance.now();
			function tick(now) {
				const progress = reduced.matches ? 1 : Math.min(1, Math.max(0, (now - start) / 1050));
				for (const {figure, current, goal, format, prefix, suffix} of counters) {
					if (progress === 1) {
						current.remove();
						figure.classList.remove('is-counting');
					} else {
						current.textContent = prefix + format.format(goal * (1 - (1 - progress) ** 3)) + suffix;
					}
				}
				if (progress < 1 && counters.length) requestAnimationFrame(tick);
			}
			tick(start);
		}, {threshold: .15});
		observer.observe(metrics);
	});

	document.querySelectorAll('[data-gallery]').forEach(gallery => {
		const track = gallery.querySelector('.gallery-track');
		const controls = gallery.querySelector('.slider-controls');
		if (!track || !track.firstElementChild || !controls) return;
		function updateControls() {
			controls.hidden = track.scrollWidth <= track.clientWidth + 1;
		}
		updateControls();
		if ('ResizeObserver' in window) {
			const observer = new ResizeObserver(updateControls);
			observer.observe(track);
			observer.observe(track.firstElementChild);
		} else {
			window.addEventListener('resize', updateControls);
		}
		gallery.querySelectorAll('[data-dir]').forEach(button => button.addEventListener('click', () => {
			const next = button.dataset.dir === 'next';
			const end = track.scrollWidth - track.clientWidth;
			const width = track.firstElementChild.getBoundingClientRect().width + parseFloat(getComputedStyle(track).gap);
			let position = track.scrollLeft + (next ? width : -width);
			if (next && track.scrollLeft >= end - 2) position = 0;
			if (!next && track.scrollLeft <= 2) position = end;
			track.scrollTo({left: position, behavior: behavior()});
		}));
	});

	// Keep the quote's scroll position visible even on devices with overlay scrollbars.
	document.querySelectorAll('.testimonial-quote').forEach(box => {
		const quote = box.querySelector('blockquote');
		const bar = box.querySelector('input');
		function measure() {
			box.classList.remove('has-scrollbar');
			bar.hidden = quote.scrollHeight <= quote.clientHeight;
			quote.tabIndex = bar.hidden ? -1 : 0;
			if (bar.hidden) return;
			box.classList.add('has-scrollbar');
			bar.max = quote.scrollHeight - quote.clientHeight;
			bar.value = quote.scrollTop;
			bar.style.setProperty('--thumb-size', Math.max(12, quote.clientHeight ** 2 / quote.scrollHeight) + 'px');
		}
		bar.addEventListener('input', () => { quote.scrollTop = Number(bar.value); });
		quote.addEventListener('scroll', () => { bar.value = quote.scrollTop; }, {passive:true});
		if ('ResizeObserver' in window) new ResizeObserver(measure).observe(box);
		else window.addEventListener('resize', measure);
		if (document.fonts) document.fonts.ready.then(measure);
		measure();
	});

	document.querySelectorAll('[data-home-carousel]').forEach(region => {
		const track = region.querySelector('[data-home-track]');
		const dots = region.querySelector('[data-home-dots]');
		const controls = region.querySelector('.slider-controls');
		let stops = [];
		function current() {
			return stops.reduce((closest, x, i) => Math.abs(x - track.scrollLeft) < Math.abs(stops[closest] - track.scrollLeft) ? i : closest, 0);
		}
		function sync() {
			if (!dots) return;
			const active = current();
			Array.from(dots.children).forEach((button, i) => button.setAttribute('aria-current', String(i === active)));
		}
		function go(i) {
			track.scrollTo({left:stops[i], behavior:behavior()});
		}
		function measure() {
			const max = track.scrollWidth - track.clientWidth;
			const start = track.firstElementChild.getBoundingClientRect().left;
			stops = [];
			for (const card of track.children) {
				const x = Math.min(max, Math.round(card.getBoundingClientRect().left - start));
				if (!stops.length || x > stops[stops.length - 1] + 2) stops.push(x);
			}
			if (controls) controls.hidden = stops.length < 2;
			if (!dots) return;
			if (dots.childElementCount !== stops.length) {
				dots.replaceChildren(...stops.map((_, i) => {
					const button = document.createElement('button');
					button.type = 'button';
					button.setAttribute('aria-label', 'Show testimonial slide ' + (i + 1) + ' of ' + stops.length);
					button.addEventListener('click', () => go(i));
					return button;
				}));
			}
			dots.hidden = stops.length < 2;
			sync();
		}
		region.querySelectorAll('[data-dir]').forEach(button => button.addEventListener('click', () => {
			const step = button.dataset.dir === 'next' ? 1 : -1;
			go((current() + step + stops.length) % stops.length);
		}));
		track.addEventListener('scroll', sync, {passive:true});
		if ('ResizeObserver' in window) new ResizeObserver(measure).observe(track);
		else window.addEventListener('resize', measure);
		measure();
	});

	document.querySelectorAll('[data-reviews]').forEach(region => {
		const slides = Array.from(region.querySelectorAll('.review'));
		if (slides.length < 2) return;
		const stage = region.querySelector('.review-stage');
		const counter = region.querySelector('[data-current]');
		let selected = 0;
		let transition;
		function move(direction) {
			selected = (selected + direction + slides.length) % slides.length;
			if (transition) transition.cancel();
			slides.forEach((slide, index) => { slide.hidden = index !== selected; });
			counter.textContent = String(selected + 1).padStart(2, '0');
			if (!reduced.matches) transition = stage.animate([{opacity: .12}, {opacity: 1}], {duration: 220, easing: 'ease-out'});
		}
		region.querySelectorAll('[data-dir]').forEach(button => button.addEventListener('click', () => move(button.dataset.dir === 'next' ? 1 : -1)));
		let start, swiped = false;
		stage.addEventListener('click', event => {
			if (swiped) event.preventDefault();
		}, {capture: true});
		stage.addEventListener('pointerdown', event => {
			swiped = false;
			if (event.isPrimary && event.button === 0) start = {x: event.clientX, y: event.clientY, id: event.pointerId};
		});
		stage.addEventListener('pointercancel', () => { start = null; });
		stage.addEventListener('pointerup', event => {
			if (!start || start.id !== event.pointerId) return;
			const dx = event.clientX - start.x;
			const dy = event.clientY - start.y;
			start = null;
			if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy) * 1.2) {
				swiped = true;
				move(dx < 0 ? 1 : -1);
				setTimeout(() => { swiped = false; }, 350);
			}
		});
	});

	document.querySelectorAll('[data-score]').forEach(figure => {
		const goal = Number(figure.dataset.score);
		const graphic = figure.querySelector('.score-graphic');
		const number = figure.querySelector('.score-number');
		const arc = figure.querySelector('.score-arc');
		const first = Math.min(12, goal);
		function draw(value) {
			number.textContent = value.toFixed(1) + '%';
			arc.style.strokeDasharray = value + ' 100';
			arc.style.visibility = value === 0 ? 'hidden' : 'visible';
			const high = value >= 80;
			graphic.style.setProperty('--score-color', high ? '#00cc66' : value >= 48 ? '#ff9a15' : '#ff3333');
			graphic.style.backgroundColor = high ? '#e5faf0' : value >= 48 ? '#fff5e6' : '#ffebeb';
		}
		draw(reduced.matches ? goal : first);
		if (reduced.matches || !('IntersectionObserver' in window)) { draw(goal); return; }
		const observer = new IntersectionObserver(entries => {
			if (!entries[0].isIntersecting) return;
			observer.disconnect();
			const start = performance.now();
			function tick(now) {
				const fraction = reduced.matches ? 1 : Math.min(1, (now - start) / 950);
				draw(first + (goal - first) * (1 - Math.pow(1 - fraction, 2)));
				if (fraction < 1) requestAnimationFrame(tick);
			}
			requestAnimationFrame(tick);
		}, {threshold: .25});
		observer.observe(figure);
	});
})();
