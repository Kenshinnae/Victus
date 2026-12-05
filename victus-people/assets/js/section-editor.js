/* Visual references for the theme's ACF editors. ACF owns the fields, actions and order. */
(function () {
	'use strict';
	const examples = window.vpSectionExamples;
	const available = new Set(examples.names);
	const builders = new Set(Object.keys(examples.palettes));
	const serviceGroups = {
		'More service sections': ['resources', 'why_choose'],
		'Insights Discovery': ['colour_model', 'profile', 'audience_workshop', 'training_options', 'comparison', 'evidence'],
		'High-Performing Teams': ['results', 'team_practices', 'team_modules', 'programme_steps', 'trusted', 'how_we_work'],
		'Leadership Development': ['intro_columns', 'leadership_training', 'audience_cards', 'leadership_modules', 'programme_overview', 'journey', 'coaching_method'],
		'Executive Coaching': ['coaching_overview', 'coaching_benefits', 'breakthrough', 'online_support'],
		'Cross-Cultural Training': ['intro_video', 'research_stats', 'report', 'culture_videos', 'mistakes', 'audience_video', 'course_topics', 'consultation']
	};

	function make(tag, className, text) {
		const node = document.createElement(tag);
		if (className) node.className = className;
		if (text) node.textContent = text;
		return node;
	}

	function imageFor(key) {
		const img = make('img', 'vp-example-image');
		img.src = examples.base + encodeURIComponent(key) + '.webp';
		img.alt = '';
		img.loading = 'lazy';
		return img;
	}

	function openExample(key, title, trigger) {
		const dialog = make('dialog', 'vp-example-dialog');
		const heading = make('h2', '', title);
		heading.id = 'vp-example-heading';
		dialog.setAttribute('aria-labelledby', heading.id);
		const close = make('button', 'button', 'Close');
		close.type = 'button';
		const bar = make('div', 'vp-example-dialog-bar');
		bar.append(heading, close);
		dialog.append(bar, make('p', '', 'Layout example · Reference image from the theme design.'), imageFor(key));
		document.body.append(dialog);
		dialog.addEventListener('click', e => { if (e.target === dialog || e.target === close) dialog.close(); });
		dialog.addEventListener('close', () => { dialog.remove(); trigger.focus(); }, {once: true});
		dialog.showModal();
		close.focus();
	}

	function exampleButton(key, title) {
		const button = make('button', 'vp-example-button');
		button.type = 'button';
		const label = 'View layout example: ' + title;
		button.title = label;
		button.setAttribute('aria-label', label);
		button.setAttribute('aria-haspopup', 'dialog');
		button.append(imageFor(key));
		button.dataset.example = key;
		button.dataset.exampleTitle = title;
		return button;
	}

	function previewButton() {
		const native = document.getElementById('post-preview');
		if (!native) return null;
		const button = make('button', 'button vp-preview-page', 'Preview page');
		button.type = 'button';
		button.title = 'Open the WordPress page preview in a new tab';
		button.addEventListener('click', () => native.click());
		return button;
	}

	function decoratePicker(control, group) {
		const template = control.querySelector(':scope > .tmpl-popup');
		if (!template) return;
		const parser = document.createElement('template');
		parser.innerHTML = template.textContent;
		const list = parser.content.querySelector('ul');
		if (!list) return;
		list.classList.add('vp-layout-picker');
		const links = new Map(Array.from(list.querySelectorAll('a[data-layout]'), link => [link.dataset.layout, link]));
		for (const [name, link] of links) {
			if (available.has(name)) link.prepend(imageFor(name));
		}
		function addGroup(title, names) {
			const options = names.map(name => links.get(name)).filter(Boolean);
			if (!options.length) return;
			list.append(make('li', 'vp-layout-category', title));
			for (const option of options) {
				list.append(option.closest('li'));
				links.delete(option.dataset.layout);
			}
		}
		addGroup('Reusable sections', Object.values(examples.palettes[group]));
		if (group === 'service_sections') {
			for (const [title, names] of Object.entries(serviceGroups)) addGroup(title, names);
		}
		addGroup('Page designs', Array.from(links.keys()));
		template.textContent = list.outerHTML;
	}

	function summary(row, fields = row.querySelector(':scope > .acf-fields')) {
		if (!fields) return '';
		function textValue(name) {
			const field = fields.querySelector(':scope > .acf-field[data-name="' + name + '"]');
			const input = field?.querySelector('textarea, input[type="text"], select');
			const value = input?.matches('select') ? (input.value && input.selectedOptions[0]?.textContent) : input?.value;
			return (value || '').replace(/<[^>]*>|\s+/g, ' ').replace(/\s+/g, ' ').trim();
		}
		const heading = textValue('heading');
		const accent = textValue('accent');
		if (heading && accent) return row.dataset.layout === 'event_benefits' ? accent + ' ' + heading : heading + ' ' + accent;
		if (row.dataset.layout === 'home_hero') return ['hero_first', 'hero_second', 'hero_accent'].map(textValue).filter(Boolean).join(' ');
		const homeTitle = fields.querySelector(':scope > [data-name$="_title"], :scope > [data-name="client_heading"], :scope > [data-name="review_heading"]');
		if (homeTitle && row.dataset.layout?.startsWith('home_')) return textValue(homeTitle.dataset.name);
		for (const name of ['heading', 'editorial_heading', 'resource', 'quote', 'venue', 'title', 'eyebrow', 'context', 'lead']) {
			const text = textValue(name);
			if (text) return text;
		}
		return '';
	}

	function updateRow(row) {
		const header = row.querySelector(':scope > .acf-fc-layout-actions-wrap');
		const handle = header?.querySelector('.acf-fc-layout-handle');
		if (!handle) return;
		const key = row.dataset.layout;
		if (available.has(key) && !header.querySelector('.vp-example-button')) header.prepend(exampleButton(key, row.dataset.label || key));
		let heading = handle.querySelector('.vp-layout-summary');
		if (!heading) {
			heading = make('span', 'vp-layout-summary');
			handle.append(heading);
		}
		const copy = summary(row);
		if (heading.textContent !== copy) heading.textContent = copy;
		heading.hidden = !heading.textContent;
		if (row.hasAttribute('data-enabled')) {
			const model = acf.getField(jQuery(row.closest('.acf-field-flexible-content')));
			if (typeof model?.onClickToggleLayout === 'function') {
				let visibility = header.querySelector('.vp-layout-visibility');
				if (!visibility) {
					visibility = make('button', 'vp-layout-visibility');
					visibility.type = 'button';
					visibility.setAttribute('role', 'switch');
					visibility.setAttribute('aria-label', 'Show on page: ' + row.dataset.label);
					handle.after(visibility);
				}
				const shown = row.dataset.enabled === '1';
				visibility.setAttribute('aria-checked', String(shown));
				visibility.textContent = shown ? 'Shown' : 'Hidden';
				visibility.title = shown ? 'Hide this section on the page' : 'Show this section on the page';
			}
		}
		const toggle = header.querySelector('a[data-name="collapse-layout"]');
		toggle?.setAttribute('aria-expanded', String(!row.classList.contains('-collapsed')));
	}

	function prepareBuilder(field) {
		const group = field.dataset.name;
		const control = field.querySelector(':scope > .acf-input > .acf-flexible-content');
		const values = control?.querySelector(':scope > .values');
		if (!values || !builders.has(group) || control.classList.contains('vp-section-builder')) return;
		control.classList.add('vp-section-builder');
		decoratePicker(control, group);
		const rows = Array.from(values.children).filter(row => row.matches('.layout'));
		// Start with a page outline on first visit. Afterwards use ACF's own saved open/closed state.
		try {
			const id = document.getElementById('post_ID')?.value;
			const pref = 'vp-editor-outline:' + id + ':' + group;
			if (id && rows.length && !localStorage.getItem(pref)) {
				if (!rows.some(row => row.classList.contains('-collapsed'))) rows.forEach(row => row.classList.add('-collapsed'));
				localStorage.setItem(pref, 'seen');
			}
		} catch { /* ACF retains its normal state when browser storage is unavailable. */ }
		const stateChanges = new MutationObserver(records => {
			new Set(records.map(record => record.target)).forEach(updateRow);
		});
		function attach(row) {
			updateRow(row);
			stateChanges.observe(row, {attributes: true, attributeFilter: ['class', 'data-enabled']});
		}
		rows.forEach(attach);
		const toolbar = make('div', 'vp-editor-toolbar');
		const preview = previewButton();
		toolbar.append(make('span', '', 'Open a section and edit its text directly.'));
		if (preview) toolbar.append(preview);
		control.prepend(toolbar);
		control.addEventListener('click', e => {
			const button = e.target.closest('.vp-layout-visibility');
			const row = button?.closest('.layout');
			if (row?.parentElement === values) acf.getField(jQuery(field)).onClickToggleLayout(e, jQuery(row));
		});
		const changed = target => {
			const row = target.closest('.layout');
			if (row?.parentElement === values) updateRow(row);
		};
		field.addEventListener('input', e => changed(e.target));
		// Select2, including the Resource selector, uses jQuery change events.
		jQuery(field).on('change.vpSection', e => changed(e.target));
		new MutationObserver(records => {
			for (const rec of records) {
				for (const el of rec.addedNodes) if (el.nodeType === 1 && el.matches('.layout')) attach(el);
			}
		}).observe(values, {childList: true});
	}

	const settingsExamples = {
		options_brand: ['site_header', 'Header across the site'],
		options_social_tab: ['site_social', 'Social icons in the header and footer'],
		options_contact: ['site_footer', 'Contact details shared across the site'],
		options_footer_tab: ['site_footer', 'Footer across the site'],
		options_resources_tab: ['resources', 'Resource links on service pages'],
		options_case_chart_tab: ['case_findings', 'Colour wheel on case studies']
	};
	function tabExample(tab) {
		const key = tab.dataset.key?.replace(/^field_vp_/, '') || '';
		const name = key.replace(/^case_case_/, 'case_').replace(/_tab$/, '');
		const title = tab.textContent.trim();
		return settingsExamples[key] || [name, title];
	}

	function guide(key, title, showPreview) {
		const box = make('div', 'vp-editor-guide');
		box.append(exampleButton(key, title));
		const caption = make('div');
		caption.append(make('strong', '', title), make('span', '', 'Layout example · Select image to enlarge'));
		box.append(caption);
		const preview = showPreview && previewButton();
		if (preview) box.append(preview);
		return box;
	}

	// Case stories have a fixed sequence. ACF accordions provide the editing panels
	// and open the right panel on validation. The header uses the service editor controls.
	function prepareCaseEditor(box) {
		if (box.classList.contains('vp-case-outline')) return;
		const panels = Array.from(box.querySelectorAll(':scope > .inside > .acf-accordion'));
		if (!panels.length) return;
		box.classList.add('vp-case-outline');
		const toolbar = make('div', 'vp-editor-toolbar');
		toolbar.append(make('span', '', 'Open a section to edit its content.'));
		const preview = previewButton();
		if (preview) toolbar.append(preview);
		panels[0].before(toolbar);

		let number = 0;
		for (const panel of panels) {
			const header = panel.querySelector(':scope > .acf-accordion-title');
			const content = panel.querySelector(':scope > .acf-accordion-content');
			const label = header.querySelector('label');
			const title = label.textContent.trim();
			const group = content.querySelector(':scope > .acf-fields > .acf-field-group');
			const fields = group ? group.querySelector(':scope > .acf-input > .acf-fields') : content.querySelector(':scope > .acf-fields');
			const key = group?.dataset.name || 'case_directory';
			panel.id = key.replace(/_/g, '-');
			content.id = panel.id + '-fields';

			const trigger = make('button', 'vp-case-toggle');
			trigger.type = 'button';
			trigger.setAttribute('aria-controls', content.id);
			if (group) trigger.append(make('span', 'vp-case-number', String(++number)));
			const main = make('span', 'vp-case-caption');
			const excerpt = make('span', 'vp-layout-summary');
			main.append(make('span', '', title), excerpt);
			trigger.append(main);
			label.replaceWith(trigger);
			const updateState = () => trigger.setAttribute('aria-expanded', String(panel.classList.contains('-open')));
			new MutationObserver(updateState).observe(panel, {attributes: true, attributeFilter: ['class']});
			updateState();
			const updateSummary = () => { excerpt.textContent = summary(panel, fields); };
			fields.addEventListener('input', updateSummary);
			updateSummary();

			if (available.has(key)) {
				const example = exampleButton(key, title);
				example.addEventListener('click', event => {
					event.stopPropagation();
					openExample(key, title, example);
				});
				header.prepend(example);
			}
			const visible = fields.querySelector(':scope > [data-name="visible"]');
			const checkbox = visible?.querySelector('input[type=checkbox]');
			if (checkbox) {
				const control = make('button', 'vp-layout-visibility');
				control.type = 'button';
				control.setAttribute('role', 'switch');
				control.setAttribute('aria-label', 'Show on page: ' + title);
				const sync = () => {
					control.setAttribute('aria-checked', String(checkbox.checked));
					control.textContent = checkbox.checked ? 'Shown' : 'Hidden';
				};
				control.addEventListener('click', event => {
					event.stopPropagation();
					checkbox.click();
				});
				jQuery(checkbox).on('change.vpCase', sync);
				header.append(control);
				visible.hidden = true;
				sync();
			}
			header.addEventListener('click', () => {
				const fragment = panel.classList.contains('-open') ? '' : '#' + panel.id;
				history.replaceState(history.state, '', location.pathname + location.search + fragment);
			});
			if (location.hash === '#' + panel.id || (!group && location.hash === '#directory')) {
				if (!panel.classList.contains('-open')) trigger.click();
				requestAnimationFrame(() => panel.scrollIntoView({block: 'start'}));
			}
		}
	}

	function prepareTabs(wrap) {
		const list = wrap.querySelector('.acf-tab-group');
		if (!list || wrap.dataset.vpExamples || !Array.from(list.querySelectorAll('[data-key]')).some(tab => available.has(tabExample(tab)[0]))) return;
		wrap.dataset.vpExamples = 'ready';
		let panel, current;
		function update() {
			const tab = list.querySelector('li.active [data-key]');
			if (tab === current) return;
			current = tab;
			panel?.remove();
			if (!tab) return;
			const [key, title] = tabExample(tab);
			if (!available.has(key)) return;
			panel = guide(key, title, true);
			wrap.after(panel);
		}
		new MutationObserver(update).observe(list, {subtree: true, attributes: true, attributeFilter: ['class']});
		update();
	}

	function enhance(scope) {
		if (scope.matches?.('.acf-field-flexible-content')) prepareBuilder(scope);
		scope.querySelectorAll('.acf-field-flexible-content').forEach(prepareBuilder);
		scope.querySelectorAll('.acf-tab-wrap').forEach(prepareTabs);
		scope.querySelectorAll('#acf-group_vp_case_builder').forEach(prepareCaseEditor);
	}
	document.addEventListener('click', e => {
		const trigger = e.target.closest('.vp-example-button');
		if (trigger && available.has(trigger.dataset.example)) openExample(trigger.dataset.example, trigger.dataset.exampleTitle, trigger);
	});
	acf.addAction('append', $el => { if ($el?.[0]) enhance($el[0]); });
	acf.addAction('ready', function () {
		enhance(document);
		const resource = document.querySelector('#acf-group_vp_resource .acf-field[data-name="resource_file"]');
		const featured = document.querySelector('#acf-group_vp_resource [data-name="feature_only"] input[type="checkbox"]');
		if (resource && featured) {
			let panel;
			function update() {
				panel?.remove();
				const key = featured.checked ? 'resource_feature' : 'resource_directory';
				if (available.has(key)) {
					panel = guide(key, featured.checked ? 'Featured resource placement' : 'Card in the Free Resources directory', false);
					resource.before(panel);
				}
			}
			jQuery(featured).on('change.vpSection', update);
			update();
		}
	});
})();
