(() => {
	const reduced = matchMedia('(prefers-reduced-motion: reduce)');
	const panels = new Map();
	const groups = new Map();
	const canFoldClosed = CSS.supports('selector(details::details-content)');

	function prepare(details, summary) {
		let answer = details.querySelector(':scope > .disclosure-answer, :scope > .faq-answer');
		if (!answer) {
			answer = document.createElement('div');
			answer.className = 'disclosure-answer';
			while (summary.nextSibling) answer.append(summary.nextSibling);
			details.append(answer);
		}
		const state = {animation: null};
		function finish() {
			details.classList.remove('is-folding');
			answer.inert = false;
			state.animation = null;
		}
		function show(expanded, motion = true) {
			const height = details.open || state.animation ? answer.getBoundingClientRect().height : 0;
			state.animation?.cancel();
			const animate = motion && !reduced.matches && answer.animate && (expanded || canFoldClosed);
			details.classList.toggle('is-folding', !expanded && Boolean(animate));
			answer.inert = !expanded && Boolean(animate);
			details.open = expanded;
			if (!animate) { finish(); return; }
			const target = expanded ? answer.scrollHeight : 0;
			const style = getComputedStyle(details);
			const time = style.getPropertyValue('--reveal').trim();
			const duration = parseFloat(time) * (time.endsWith('ms') ? 1 : 1000);
			const animation = answer.animate([{height: height + 'px'}, {height: target + 'px'}], {
				duration: Number.isFinite(duration) ? duration : 360,
				easing: style.getPropertyValue('--hover-ease').trim() || 'ease'
			});
			state.animation = animation;
			animation.onfinish = () => {
				if (state.animation !== animation) return;
				finish();
			};
		}
		const panel = {show, state, summary};
		panels.set(details, panel);
		return panel;
	}

	// Honour named groups from ACF or WordPress. Consecutive unnamed Details blocks
	// form their own accordion, including inside columns and nested answers.
	const automatic = new WeakMap();
	const usedNames = new Set([...document.querySelectorAll('details[name]')].map(el => el.getAttribute('name')));
	let groupNumber = 0;
	document.querySelectorAll('main details').forEach(details => {
		const summary = details.querySelector(':scope > summary');
		if (!summary) return;
		let name = details.getAttribute('name');
		if (!name) {
			name = automatic.get(details.previousElementSibling);
			if (!name) {
				do { name = 'vp-details-' + (++groupNumber); } while (usedNames.has(name));
			}
			automatic.set(details, name);
			details.setAttribute('name', name);
		}
		const panel = prepare(details, summary);
		if (!groups.has(name)) groups.set(name, []);
		const group = groups.get(name);
		group.push(details);
		panel.summary.addEventListener('click', event => {
			if (event.defaultPrevented || event.target.closest('a')) return;
			event.preventDefault();
			const expand = !details.open;
			if (expand) {
				group.forEach(other => {
					if (other !== details && other.open) panels.get(other).show(false);
				});
			}
			panel.show(expand);
		});
	});
	reduced.addEventListener('change', () => {
		if (reduced.matches) panels.forEach(({state, show}, details) => { if (state.animation) show(details.open, false); });
	});

	document.querySelectorAll('.sd-journey').forEach((journey, number) => {
		const sectors = [...journey.querySelectorAll('.sd-wheel-sector')];
		const phases = [...journey.querySelectorAll('.sd-phase')];
		if (!sectors.length || phases.length !== sectors.length || phases.some(p => !panels.has(p))) return;
		const desktop = matchMedia('(min-width:901px)');
		let selected = -1;
		let entrance;
		function select(index, animate, expanded = true) {
			const changed = selected !== index;
			selected = index;
			phases.forEach((phase, i) => {
				if (phase.open && (i !== index || !expanded)) panels.get(phase).show(false, animate && !desktop.matches);
			});
			phases.forEach((phase, i) => {
				const active = i === index;
				const panel = panels.get(phase);
				if (active && expanded && (!phase.open || !animate)) panel.show(true, animate && !desktop.matches);
				phase.classList.toggle('is-selected', active);
				sectors[i].setAttribute('aria-pressed', String(active && expanded));
				panel.summary.tabIndex = desktop.matches ? -1 : 0;
			});
			if (changed && desktop.matches) {
				entrance?.cancel();
				if (animate && !reduced.matches) {
					entrance = phases[index].animate([{opacity:.6, transform:'translateY(5px)'}, {opacity:1, transform:'translateY(0)'}],
						{duration:320, easing:'cubic-bezier(.2,.75,.25,1)'});
				}
			}
		}
		sectors.forEach((sector, i) => {
			const phase = phases[i];
			phase.id = 'journey-' + (number + 1) + '-phase-' + (i + 1);
			sector.setAttribute('role', 'button');
			sector.setAttribute('tabindex', '0');
			sector.setAttribute('aria-controls', phase.id);
			const summary = panels.get(phase).summary;
			const phaseTitle = summary.querySelector('.sd-phase-heading strong')?.textContent.trim() || summary.textContent.trim();
			const curvedLabel = sector.querySelector('textPath');
			if (phaseTitle && curvedLabel) {
				curvedLabel.textContent = phaseTitle.toUpperCase();
				// Long editor-supplied names still fit inside one quarter of the wheel.
				if (curvedLabel.getComputedTextLength() > 300) {
					curvedLabel.setAttribute('textLength', '300');
					curvedLabel.setAttribute('lengthAdjust', 'spacingAndGlyphs');
				}
			}
			sector.setAttribute('aria-label', summary.innerText.trim().replace(/\s+/g, ' ') || sector.dataset.label);
			sector.addEventListener('click', () => select(i, true));
			sector.addEventListener('keydown', event => {
				const next = {ArrowRight:(i + 1) % sectors.length, ArrowDown:(i + 1) % sectors.length,
					ArrowLeft:(i + sectors.length - 1) % sectors.length, ArrowUp:(i + sectors.length - 1) % sectors.length,
					Home:0, End:sectors.length - 1, Enter:i, ' ':i}[event.key];
				if (next === undefined) return;
				event.preventDefault();
				sectors[next].focus();
				select(next, true);
			});
			panels.get(phase).summary.addEventListener('click', event => {
				event.preventDefault();
				select(i, true, desktop.matches || !phase.open);
			}, {capture:true});
		});
		journey.classList.add('is-interactive');
		select(0, false);
		desktop.addEventListener('change', () => select(selected, false));
		reduced.addEventListener('change', () => { if (reduced.matches) entrance?.cancel(); });
	});
})();
