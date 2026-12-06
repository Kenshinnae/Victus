(() => {
	const reduced = matchMedia('(prefers-reduced-motion: reduce)');
	const panels = new Map();
	const groups = new Map();
	const nativeGrid = CSS.supports('selector(details::details-content)');
	const mobile = matchMedia('(max-width:900px)');
	const mast = document.querySelector('.mast');

	function prepare(details, summary) {
		let answer = details.querySelector(':scope > .disclosure-answer, :scope > .faq-answer');
		if (!answer) {
			answer = document.createElement('div');
			answer.className = 'disclosure-answer';
			while (summary.nextSibling) answer.append(summary.nextSibling);
			details.append(answer);
		}
		details.classList.add('vp-disclosure');
		answer.inert = !details.open;
		details.addEventListener('toggle', () => { answer.inert = !details.open; });
		let entrance;
		function show(expanded, motion = true) {
			entrance?.cancel();
			answer.inert = !expanded;
			details.classList.toggle('disclosure-instant', !motion);
			details.open = expanded;
			// Older engines keep closed details out of layout. Animate the incoming answer there.
			if (!nativeGrid && expanded && motion && !reduced.matches && answer.animate) {
				entrance = answer.animate([{height:'0px'}, {height:answer.scrollHeight + 'px'}], {
					duration:240, easing:'cubic-bezier(.32,0,.24,1)'
				});
			}
		}
		panels.set(details, {show, summary, answer});
	}

	function closeOthers(group, next, tappedSummary, motion = true) {
		const active = group.find(item => item !== next && item.open);
		if (!active) return;
		const previous = panels.get(active);
		if (tappedSummary && mobile.matches && (active.compareDocumentPosition(next) & Node.DOCUMENT_POSITION_FOLLOWING)) {
			const top = tappedSummary.getBoundingClientRect().top;
			const headerBottom = mast?.getBoundingClientRect().bottom ?? 0;
			if (top >= headerBottom && top - previous.answer.getBoundingClientRect().height < headerBottom + 8) {
				// The outgoing content is above the tap. Keep the new heading at the touch point.
				previous.show(false, false);
				const shift = tappedSummary.getBoundingClientRect().top - top;
				if (Math.abs(shift) > 1) window.scrollBy(0, shift);
				return;
			}
		}
		previous.show(false, motion);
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
		prepare(details, summary);
		if (!groups.has(name)) groups.set(name, []);
		const group = groups.get(name);
		group.push(details);
		summary.addEventListener('click', event => {
			if (event.defaultPrevented || event.target.closest('a')) return;
			event.preventDefault();
			const expand = !details.open;
			if (expand) closeOthers(group, details, summary);
			panels.get(details).show(expand);
		});
	});

	document.querySelectorAll('.sd-journey').forEach((journey, number) => {
		const sectors = [...journey.querySelectorAll('.sd-wheel-sector')];
		const phases = [...journey.querySelectorAll('.sd-phase')];
		if (!sectors.length || phases.length !== sectors.length || phases.some(p => !panels.has(p))) return;
		const desktop = matchMedia('(min-width:901px)');
		let selected = -1;
		let entrance;
		function select(index, animate, expanded = true, tappedSummary = null) {
			const changed = selected !== index;
			selected = index;
			const fold = animate && !desktop.matches;
			if (expanded) closeOthers(phases, phases[index], tappedSummary, fold);
			else panels.get(phases[index]).show(false, fold);
			phases.forEach((phase, i) => {
				const active = i === index;
				const panel = panels.get(phase);
				if (active && expanded && (!phase.open || !animate)) panel.show(true, fold);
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
				select(i, true, desktop.matches || !phase.open, summary);
			}, {capture:true});
		});
		journey.classList.add('is-interactive');
		select(0, false);
		desktop.addEventListener('change', () => select(selected, false));
		reduced.addEventListener('change', () => { if (reduced.matches) entrance?.cancel(); });
	});
})();
