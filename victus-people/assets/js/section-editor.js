/* Visual references for the theme's ACF editors. ACF owns the fields, actions and order. */
(function () {
	'use strict';
	const examples = window.vpSectionExamples;
	const available = new Set(Object.keys(examples.images));
	const builders = new Set(Object.keys(examples.palettes));
	const descriptions = {
		common_text: 'A heading and formatted paragraphs.',
		common_media: 'Place a photo to the left or right of your text.',
		common_gallery: 'Arrange photos visitors can enlarge.',
		common_faq: 'Add questions with expandable answers.',
		common_cta: 'Highlight an invitation and link to the next step.',
		common_form: 'Use Fluent Forms for sign-ups, enquiries or feedback.',
		home_hero: 'Open with a headline, background image and button.',
		home_highlights: 'Show client logos and optional key figures.',
		home_process: 'Introduce up to four interactive steps.',
		home_services: 'Display published services as linked cards.',
		home_reviews: 'Show client quotes, portraits and company logos.',
		home_articles: 'Display published articles in a carousel.',
		home_problems: 'Describe common team challenges.',
		home_outcomes: 'Show what teams can achieve in 90 days.',
		home_score: 'Pair workshop photos with a score and case studies.',
		home_giving: 'Share a community story, photo and links.',
		home_faq: 'Answer common questions about your work.',
		home_end: 'Close the page with an invitation and button.',
		about_hero: 'Introduce the organisation with a cover photo.',
		founders: 'Tell the founders’ story with a byline.',
		values: 'Explain your values in a series of cards.',
		advantages: 'Combine supporting figures, benefits and an image.',
		quote: 'Feature a quotation and an invitation to talk.',
		certifications: 'Display partner and accreditation logos.',
		contact_hero: 'Introduce the contact page.',
		contact_form: 'Show an enquiry form with contact details.',
		blog_hero: 'Introduce the article collection.',
		articles: 'List articles by category with featured posts.',
		banner: 'Introduce case studies with a rating badge.',
		directory: 'Choose featured cases and control pagination.',
		closing: 'Invite readers to take the next step.',
		event_hero: 'Introduce the event with a badge and cover image.',
		event_details: 'Show the event date, time and location.',
		event_video: 'Feature a video with a poster and introduction.',
		event_gallery: 'Pair workshop photos with a satisfaction score.',
		event_reviews: 'Show selected client testimonial cards.',
		event_benefits: 'Explain event benefits with alternating photos.',
		event_faq: 'Answer common questions about attending.',
		event_closing: 'Invite readers to enquire about the event.',
		resources_hero: 'Introduce the resource collection.',
		resource_intro: 'Add a heading and short introduction.',
		resource_feature: 'Spotlight one downloadable resource.',
		resource_directory: 'Browse downloads by category.',
		editorial: 'Add a heading and formatted text.',
		gallery: 'Arrange workshop photos in a gallery.',
		faq: 'Add expandable questions about this service.',
		resources: 'Link to related downloadable resources.',
		why_choose: 'Present a checklist with a supporting photo.',
		colour_model: 'Describe the four energies beside the built-in 3D wheel.',
		profile: 'Present a personal profile and sample download.',
		audience_workshop: 'Describe the audience and benefits with photos.',
		training_options: 'Compare individual and team programmes.',
		comparison: 'Compare three models and edit the four colour profiles and communication tips.',
		evidence: 'Share research and supporting documentation.',
		results: 'Highlight performance and satisfaction scores.',
		team_practices: 'Introduce team habits with a workshop image.',
		team_modules: 'List the available team masterclasses.',
		programme_steps: 'Map programme milestones on a timeline.',
		trusted: 'Feature a client story with supporting media.',
		how_we_work: 'Explain the approach with a checklist and photo.',
		intro_columns: 'Present two blocks of text side by side.',
		leadership_training: 'Pair development topics with training photos.',
		audience_cards: 'Show who the programme is designed for.',
		leadership_modules: 'List leadership masterclasses.',
		programme_overview: 'Outline the programme and its audience.',
		journey: 'Explain the four phases of the coaching journey.',
		coaching_method: 'Present coaching benefits and methods.',
		coaching_overview: 'Describe coaching and self-awareness.',
		coaching_benefits: 'Illustrate coaching outcomes with photos.',
		breakthrough: 'Outline the steps in a breakthrough session.',
		online_support: 'Describe online resources and materials.',
		intro_video: 'Introduce the training with a video.',
		research_stats: 'Highlight a result with figures and a source.',
		report: 'Show a report cover and download button.',
		culture_videos: 'Explain cultural differences through two videos.',
		mistakes: 'Reveal common mistakes in expandable rows.',
		audience_video: 'Present audience groups alongside a video.',
		course_topics: 'Describe course topics and delivery options.',
		consultation: 'Invite readers to a consultation.',
	};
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

	function imageFor(key, enlarged = false) {
		const img = make('img', 'vp-example-image');
		img.alt = '';
		if (!enlarged) {
			img.loading = 'lazy';
			img.addEventListener('load', () => {
				img.classList.toggle('is-tall', img.naturalHeight > img.naturalWidth);
			});
		}
		img.src = examples.images[key];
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
		const preview = !document.querySelector('#acf-group_vp_case, #acf-group_vp_resource') && previewButton();
		if (preview) close.before(preview);
		dialog.append(bar, make('p', '', preview ? 'Layout example. Use Preview page to see your changes.' : 'Layout example. The content shown here is a sample.'), imageFor(key, true));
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
		if (!native && !acf.isGutenberg()) return null;
		const button = make('button', 'button vp-preview-page', 'Preview page');
		button.type = 'button';
		button.title = 'Open the WordPress page preview in a new tab';
		button.addEventListener('click', async () => {
			if (native) return native.click();
			const tab = window.open('about:blank', '_blank');
			if (!tab) return;
			tab.opener = null;
			button.disabled = true;
			try {
				const editor = wp.data.dispatch('core/editor');
				const link = await editor.__unstableSaveForPreview({forceIsAutosaveable: true});
				if (!link || wp.data.select('core/editor').didPostSaveRequestFail()) throw new Error();
				tab.location.replace(link);
			} catch {
				tab.close();
				wp.data.dispatch('core/notices').createErrorNotice('The preview could not open. Save your changes and try again.');
			} finally {
				button.disabled = false;
			}
		});
		return button;
	}

	// ACF applies layout limits to its own menu before we present the choices.
	function openPicker(field, trigger) {
		const group = field.dataset.name;
		const model = acf.getField(jQuery(field));
		if (!model.validateAdd()) return;
		const parser = document.createElement('template');
		parser.innerHTML = model.getPopupHTML();
		const links = new Map(Array.from(parser.content.querySelectorAll('a[data-layout]'), link => [link.dataset.layout, link]));
		const dialog = make('dialog', 'vp-layout-picker');
		const bar = make('div', 'vp-example-dialog-bar');
		const heading = make('h2', '', 'Add section');
		heading.id = 'vp-picker-title';
		dialog.setAttribute('aria-labelledby', heading.id);
		const close = make('button', 'button', 'Cancel');
		close.type = 'button';
		bar.append(heading, close);
		dialog.append(bar);
		let nextFocus = trigger;
		function addGroup(title, names) {
			const options = names.map(name => links.get(name)).filter(Boolean);
			if (!options.length) return;
			const grid = make('div', 'vp-layout-choices');
			dialog.append(make('h3', '', title), grid);
			for (const option of options) {
				const key = option.dataset.layout;
				const button = make('button', 'vp-layout-choice');
				button.type = 'button';
				button.dataset.layout = key;
				button.disabled = option.classList.contains('disabled');
				if (available.has(key)) button.append(imageFor(key));
				const text = make('span');
				text.append(make('strong', '', option.title), make('span', '', button.disabled ? 'Layout limit reached' : descriptions[key]));
				button.append(text);
				grid.append(button);
				links.delete(key);
			}
		}
		const palette = examples.palettes[group];
		addGroup('Standard layouts', [palette.text, palette.media, palette.gallery, palette.faq, palette.cta, palette.form]);
		if (group === 'service_sections') {
			for (const [title, names] of Object.entries(serviceGroups)) addGroup(title, names);
		}
		addGroup('Page designs', Array.from(links.keys()));
		dialog.addEventListener('click', event => {
			if (event.target === close || event.target === dialog) return dialog.close();
			const choice = event.target.closest('.vp-layout-choice');
			if (!choice || choice.disabled) return;
			const before = trigger.dataset.context === 'top-actions' ? model.$layouts().first() : jQuery(trigger).closest('.layout');
			const row = model.add({layout: choice.dataset.layout, before: before.length ? before : false});
			if (!row) return;
			nextFocus = row[0].querySelector('a[data-name="collapse-layout"]');
			dialog.close();
			row[0].scrollIntoView({block: 'nearest'});
		});
		dialog.addEventListener('close', () => {
			dialog.remove();
			nextFocus?.focus({preventScroll: true});
		}, {once: true});
		document.body.append(dialog);
		dialog.showModal();
		close.focus();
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
		if (row.dataset.layout === 'common_form') {
			return [heading, textValue('section_form') || 'Choose a form'].filter(Boolean).join(' · ');
		}
		const accent = textValue('accent');
		if (heading && accent) return row.dataset.layout === 'event_benefits' ? accent + ' ' + heading : heading + ' ' + accent;
		if (row.dataset.layout === 'home_hero') return ['hero_first', 'hero_second', 'hero_accent'].map(textValue).filter(Boolean).join(' ');
		const homeTitle = fields.querySelector(':scope > [data-name$="_title"], :scope > [data-name="client_heading"]');
		if (homeTitle && row.dataset.layout?.startsWith('home_') && textValue(homeTitle.dataset.name)) return textValue(homeTitle.dataset.name);
		for (const name of ['heading', 'editorial_heading', 'resource', 'quote', 'venue', 'title', 'eyebrow', 'context', 'lead']) {
			const text = textValue(name);
			if (text) return text;
		}
		const photos = fields.querySelectorAll('.acf-gallery-attachment');
		if (photos.length) return photos.length + (photos.length === 1 ? ' photo' : ' photos');
		for (const input of fields.querySelectorAll('input[type="text"]:enabled, textarea:enabled')) {
			if (input.closest('.acf-clone, .acf-relationship')) continue;
			const value = input.value.replace(/<[^>]*>|\s+/g, ' ').trim();
			if (value) return value;
		}
		return '';
	}

	// Follow the selected presentation, including when ACF duplicates or moves a row.
	function exampleForRow(row) {
		const key = row.dataset.layout;
		const selected = name => row.querySelector(':scope > .acf-fields > [data-name="' + name + '"] input:checked')?.value;
		const hasItems = name => row.querySelector(':scope > .acf-fields > [data-name="' + name + '"] .acf-row:not(.acf-clone)');
		if (key === 'home_score' && !selected('show_cases')) return 'home_score_gallery';
		if (key === 'home_highlights' && !hasItems('metrics') && row.querySelector('[data-name="clients"] .acf-gallery-attachment')) return 'home_highlights_clients';
		if (key === 'event_video') {
			if (selected('style') === 'navy') return 'event_video_navy';
			if (!hasItems('points')) return 'event_video_plain';
		}
		if (key === 'resource_feature' && selected('image_side') === 'right') return 'resource_feature_right';
		if (key === 'common_media' && selected('image_side') === 'left') return 'common_media_left';
		return key;
	}

	function updateRow(row) {
		const header = row.querySelector(':scope > .acf-fc-layout-actions-wrap');
		const handle = header?.querySelector('.acf-fc-layout-handle');
		if (!handle) return;
		const key = exampleForRow(row);
		const current = header.querySelector('.vp-example-button');
		if (available.has(key) && current?.dataset.example !== key) {
			const button = exampleButton(key, row.dataset.label || key);
			if (current) current.replaceWith(button);
			else header.prepend(button);
		}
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
		const controls = header.querySelector('.acf-fc-layout-controls');
		if (!controls.querySelector('.vp-move')) {
			for (const [direction, icon] of [['up', 'arrow-up-alt2'], ['down', 'arrow-down-alt2']]) {
				const move = make('button', 'vp-move dashicons dashicons-' + icon);
				move.type = 'button';
				move.dataset.move = direction;
				move.title = 'Move ' + direction;
				move.setAttribute('aria-label', 'Move ' + row.dataset.label + ' ' + direction);
				controls.insertBefore(move, controls.querySelector('[data-name="add-layout"]'));
			}
			for (const [name, action] of Object.entries({'add-layout': 'Insert before', 'duplicate-layout': 'Duplicate', 'remove-layout': 'Delete', 'more-layout-actions': 'More actions for', 'collapse-layout': 'Toggle'})) {
				controls.querySelector('[data-name="' + name + '"]')?.setAttribute('aria-label', action + ' ' + row.dataset.label);
			}
		}
		const toggle = header.querySelector('a[data-name="collapse-layout"]');
		toggle?.setAttribute('aria-expanded', String(!row.classList.contains('-collapsed')));
	}

	// The block editor covers the title when its Meta Boxes panel opens.
	// Keep this input bound to the WordPress page title, with no extra post meta.
	function addPageTitle(field) {
		const label = make('label', 'vp-page-title', 'Page title');
		const input = make('input', 'widefat');
		input.type = 'text';
		label.append(input);
		field.prepend(label);
		const sync = () => {
			const title = wp.data.select('core/editor').getEditedPostAttribute('title') || '';
			if (input.value !== title) input.value = title;
		};
		input.addEventListener('input', () => wp.data.dispatch('core/editor').editPost({title: input.value}));
		sync();
		const unsubscribe = wp.data.subscribe(() => {
			if (!input.isConnected) unsubscribe();
			else sync();
		}, 'core/editor');
	}

	function prepareBuilder(field) {
		const group = field.dataset.name;
		const control = field.querySelector(':scope > .acf-input > .acf-flexible-content');
		const values = control?.querySelector(':scope > .values');
		if (!values || !builders.has(group) || control.classList.contains('vp-section-builder')) return;
		control.classList.add('vp-section-builder');
		if (group === 'service_sections') prepareServiceHero(field, control);
		if (group === 'builder_sections' && acf.isGutenberg()) addPageTitle(field);
		const model = acf.getField(jQuery(field));
		const empty = control.querySelector(':scope > .no-value-message');
		if (empty && group === 'builder_sections') empty.textContent = 'Select Add section to start building your page.';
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
			if (records.some(record => record.attributeName === 'data-enabled')) updateFormLinks();
		});
		function updateFormLinks() {
			let number = 0;
			for (const row of values.querySelectorAll(':scope > .layout[data-layout="common_form"]')) {
				const input = row.querySelector('[data-name="section_form"] > .acf-input');
				const select = input?.querySelector('select');
				if (!select) continue;
				let hint = input.querySelector('.vp-form-anchor');
				if (!hint) {
					hint = make('p', 'description vp-form-anchor');
					hint.append('Link a button to this section using ', make('code'), '.');
					input.append(hint);
				}
				hint.hidden = row.dataset.enabled === '0' || !select.value || select.value === input.parentElement.dataset.unavailable;
				if (!hint.hidden) hint.querySelector('code').textContent = ++number === 1 ? '#form' : '#form-' + number;
			}
		}
		function attach(row) {
			updateRow(row);
			stateChanges.observe(row, {attributes: true, attributeFilter: ['class', 'data-enabled']});
		}
		rows.forEach(attach);
		function updateMoveButtons() {
			updateFormLinks();
			const all = Array.from(values.children).filter(el => el.matches('.layout') && el.querySelector('.vp-move'));
			all.forEach((row, index) => {
				row.querySelector('[data-move="up"]').disabled = index === 0;
				row.querySelector('[data-move="down"]').disabled = index === all.length - 1;
			});
		}
		updateMoveButtons();
		const toolbar = make('div', 'vp-editor-toolbar');
		const preview = previewButton();
		const instructions = group === 'service_sections'
			? 'Page hero stays first. Drag other sections to reorder them. Click a thumbnail to preview or Shown to hide.'
			: 'Click Add section to choose a layout. Drag to reorder, click a thumbnail to preview, or click Shown to hide.';
		toolbar.append(make('span', '', instructions));
		if (preview) toolbar.append(preview);
		control.prepend(toolbar);
		const announcement = make('span', 'screen-reader-text');
		announcement.setAttribute('role', 'status');
		control.append(announcement);
		control.addEventListener('click', event => {
			// ACF normally skips confirmation on Shift-click.
			const remove = event.target.closest('[data-name="remove-layout"]');
			if (remove && event.shiftKey && remove.closest('.acf-flexible-content') === control) {
				event.preventDefault();
				event.stopPropagation();
				remove.click();
				return;
			}
			const add = event.target.closest('[data-name="add-layout"]');
			if (!add || add.closest('.acf-flexible-content') !== control) return;
			event.preventDefault();
			event.stopPropagation();
			openPicker(field, add);
		}, true);
		control.addEventListener('click', e => {
			const button = e.target.closest('.vp-layout-visibility, .vp-move');
			const row = button?.closest('.layout');
			if (row?.parentElement !== values) return;
			if (!button.dataset.move) return model.onClickToggleLayout(e, jQuery(row));
			const up = button.dataset.move === 'up';
			const sibling = up ? row.previousElementSibling : row.nextElementSibling;
			if (!sibling) return;
			// Match ACF's drag lifecycle so rich text editors survive the move.
			acf.doAction('unmount', jQuery(row));
			if (up) sibling.before(row);
			else sibling.after(row);
			acf.doAction('remount', jQuery(row));
			model.render();
			model.$input().trigger('change');
			const position = Array.from(values.children).indexOf(row) + 1;
			announcement.textContent = row.dataset.label + ' moved to position ' + position + ' of ' + values.children.length + '.';
			updateMoveButtons();
			if (button.disabled) row.querySelector('.vp-move:enabled')?.focus();
			else button.focus();
		});
		const changed = target => {
			const row = target.closest('.layout');
			if (row?.parentElement === values) updateRow(row);
		};
		field.addEventListener('input', e => changed(e.target));
		// Select2, including the Resource selector, uses jQuery change events.
		jQuery(field).on('change.vpSection', e => {
			changed(e.target);
			if (e.target.closest('[data-name="section_form"]')) updateFormLinks();
		});
		new MutationObserver(records => {
			for (const rec of records) {
				for (const el of rec.addedNodes) if (el.nodeType === 1 && el.matches('.layout')) attach(el);
			}
			updateMoveButtons();
		}).observe(values, {childList: true});
	}

	const settingsExamples = {
		options_navigation_tab: ['site_header', 'Main navigation'],
		options_brand: ['site_header_hero', 'Header over the homepage banner'],
		options_social_tab: ['site_social', 'Social icons in the header and footer'],
		options_contact: ['site_contact', 'Contact details shared across the site'],
		options_footer_tab: ['site_footer', 'Footer across the site'],
		options_resources_tab: ['resources', 'Resource links on service pages'],
		options_case_chart_tab: ['site_case_chart', 'Colour wheel on case studies']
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

	// ACF owns the accordion and validation. The switch uses the original saved checkbox.
	function prepareFixedPanel(panel, fields, key, number) {
		const header = panel.querySelector(':scope > .acf-accordion-title');
		const content = panel.querySelector(':scope > .acf-accordion-content');
		const label = header.querySelector('label');
		const title = label.textContent.trim();
		panel.id = key.replace(/_/g, '-');
		content.id = panel.id + '-fields';

		const trigger = make('button', 'vp-case-toggle');
		trigger.type = 'button';
		trigger.setAttribute('aria-controls', content.id);
		if (number) trigger.append(make('span', 'vp-case-number', String(number)));
		const main = make('span', 'vp-case-caption');
		const excerpt = make('span', 'vp-layout-summary');
		main.append(make('span', '', title), excerpt);
		trigger.append(main);
		label.replaceWith(trigger);
		const updateState = () => trigger.setAttribute('aria-expanded', String(panel.classList.contains('-open')));
		new MutationObserver(updateState).observe(panel, {attributes: true, attributeFilter: ['class']});
		updateState();
		const isHero = key === 'service_detail';
		const pageTitle = isHero && document.getElementById('title');
		const updateSummary = () => {
			excerpt.textContent = isHero
				? fields.querySelector('[data-name="detail_heading"] textarea')?.value.trim() || pageTitle?.value || ''
				: summary(panel, fields);
		};
		if (pageTitle) pageTitle.addEventListener('input', updateSummary);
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
		const visible = fields.querySelector(isHero ? ':scope > [data-name="detail_hide_hero"]' : ':scope > [data-name="visible"]');
		const checkbox = visible?.querySelector('input[type=checkbox]');
		if (checkbox) {
			const control = make('button', 'vp-layout-visibility');
			control.type = 'button';
			control.setAttribute('role', 'switch');
			control.setAttribute('aria-label', 'Show on page: ' + title);
			const sync = () => {
				const shown = isHero ? !checkbox.checked : checkbox.checked;
				control.setAttribute('aria-checked', String(shown));
				control.textContent = shown ? 'Shown' : 'Hidden';
			};
			control.addEventListener('click', event => {
				event.stopPropagation();
				checkbox.click();
			});
			jQuery(checkbox).on('change.vpSection', sync);
			header.append(control);
			visible.hidden = true;
			sync();
		}
		return {header, trigger};
	}

	// The hero belongs to the page outline, but is not a sortable or repeatable layout.
	// Keep its original input names and place it outside ACF's .values list.
	function prepareServiceHero(field, control) {
		const panel = field.parentElement.querySelector(':scope > .acf-accordion[data-key="field_vp_service_detail_accordion"]');
		if (!panel) return;
		const fields = panel.querySelector(':scope > .acf-accordion-content > .acf-fields');
		const {trigger} = prepareFixedPanel(panel, fields, 'service_detail');
		const pin = () => {
			if (control.contains(panel)) return;
			const outline = make('div', 'vp-fixed-outline');
			control.querySelector(':scope > .no-value-message, :scope > .values').before(outline);
			outline.append(panel);
		};
		// If ACF restored the card tab, let it reveal the accordion before moving it.
		if (panel.classList.contains('acf-hidden')) {
			acf.addAction('show_field/key=field_vp_service_detail_accordion', pin);
		} else {
			pin();
		}
		control.addEventListener('click', event => {
			const action = event.target.closest('.acf-fc-expand-all, .acf-fc-collapse-all');
			if (action && action.matches('.acf-fc-expand-all') !== panel.classList.contains('-open')) trigger.click();
		});
	}

	function prepareCaseEditor(box) {
		if (box.classList.contains('vp-case-outline')) return;
		const panels = Array.from(box.querySelectorAll(':scope > .inside > .acf-accordion'));
		if (!panels.length) return;
		box.classList.add('vp-case-outline', 'vp-fixed-outline');
		const toolbar = make('div', 'vp-editor-toolbar');
		toolbar.append(make('span', '', 'Open a section to edit its content. The template sets the order. Click Shown or Hidden to change visibility.'));
		const preview = previewButton();
		if (preview) toolbar.append(preview);
		panels[0].before(toolbar);

		let number = 0;
		for (const panel of panels) {
			const content = panel.querySelector(':scope > .acf-accordion-content');
			const group = content.querySelector(':scope > .acf-fields > .acf-field-group');
			const fields = group ? group.querySelector(':scope > .acf-input > .acf-fields') : content.querySelector(':scope > .acf-fields');
			const key = group?.dataset.name || 'case_directory';
			const {header, trigger} = prepareFixedPanel(panel, fields, key, group ? ++number : 0);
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
	// Exclude deleted values even if Save is pressed during ACF's exit animation.
	acf.addAction('remove', $el => {
		if ($el.is('.vp-section-builder > .values > .layout')) $el.find(':input').prop('disabled', true);
	});
	acf.addAction('append', $el => { if ($el?.[0]) enhance($el[0]); });
	acf.addAction('check_screen_complete', () => {
		if (!acf.isGutenberg() || !document.querySelector('#acf-group_vp_page_builder:not(.acf-hidden)')) return;
		document.querySelector('.edit-post-meta-boxes-main__presenter button[aria-expanded=false]')?.click();
	});
	acf.addAction('ready', function () {
		enhance(document);
		const quote = document.querySelector('#acf-group_vp_case .acf-field[data-name="quote"]');
		if (quote && available.has('testimonial_card')) quote.before(guide('testimonial_card', 'Testimonial card', false));
		for (const select of document.querySelectorAll('.vp-menu-location select')) {
			const edit = select.nextElementSibling;
			const syncMenu = () => {
				const url = new URL(edit.href);
				url.searchParams.set('menu', select.value);
				edit.href = url.href;
				edit.hidden = select.value === '0';
			};
			select.addEventListener('change', syncMenu);
			syncMenu();
		}
		const resource = document.querySelector('#acf-group_vp_resource .acf-field[data-name="resource_file"]');
		const featured = document.querySelector('#acf-group_vp_resource [data-name="feature_only"] input[type="checkbox"]');
		const inline = document.querySelector('#acf-group_vp_resource [data-name="resource_inline_form"] input[type="checkbox"]');
		if (resource && featured) {
			let panel;
			function update() {
				panel?.remove();
				const banner = inline?.checked ? 'resource_feature' : 'resource_feature_right';
				const key = featured.checked ? banner : 'resource_card';
				if (available.has(key)) {
					panel = guide(key, featured.checked ? 'Featured resource placement' : 'Card in the Free Resources directory', false);
					if (!featured.checked) panel.querySelector('div span').textContent = 'Cards crop the cover to a square. Keep titles inside the centre square.';
					resource.before(panel);
				}
			}
			jQuery(featured).add(inline).on('change.vpSection', update);
			update();
		}
	});
})();
