/* Edit the existing ACF controls where the content appears in the section. */
(function () {
	'use strict';

	// Each entry marks the first field of an area, in the same order as the form.
	const areas = {
		home_hero: { hero_first: 'Headline and introduction', hero_rating: 'Rating badge', hero_image: 'Background image', hero_cta_label: 'Button' },
		home_highlights: { metrics: 'Numbers', client_heading: 'Client logos' },
		home_outcomes: { results_eyebrow: 'Section opening', results: 'Outcomes', results_cta_label: 'Button' },
		home_problems: { problem_eyebrow: 'Section opening', problems: 'Challenges' },
		home_process: { process_title: 'Section heading', steps: 'Steps' },
		home_faq: { faq_eyebrow: 'Section heading', faqs: 'Questions and answers' },
		home_score: { score_eyebrow: 'Section heading', score_value: 'Satisfaction score', activities: 'Workshop photos', show_cases: 'Case study cards' },
		home_reviews: { selected_testimonials: 'Testimonials to show' },
		home_services: { service_eyebrow: 'Section heading', selected_services: 'Services to show' },
		home_articles: { articles_eyebrow: 'Section heading', articles: 'Featured articles', articles_cta_label: 'Button' },
		home_giving: { giving_eyebrow: 'Story', giving_image: 'Photo', giving_cta_label: 'First button', foundation_cta_label: 'Foundation button' },
		home_end: { closing_eyebrow: 'Invitation', closing_cta_label: 'Button' },
		contact_form: { heading: 'Enquiry form', contact_heading: 'Contact details', notice_label: 'Privacy link' },
		common_faq: { heading: 'Section heading', items: 'Questions and answers' },
		common_media: { heading: 'Text', image: 'Image and position' },
		common_gallery: { heading: 'Section heading', photos: 'Photos' },
		common_cta: { heading: 'Invitation', link: 'Button' },
		about_hero: { eyebrow: 'Headline', image: 'Cover image' },
		founders: { heading: 'Introduction', subheading: 'Founders’ story', byline: 'Author' },
		values: { eyebrow: 'Section opening', cards: 'Value cards' },
		advantages: { heading: 'Section heading', stats: 'Figures', items: 'Advantages', image: 'Photo' },
		quote: { quote: 'Quotation', button: 'Button' },
		certifications: { heading: 'Section heading', logos: 'Partner logos' },
		articles: { heading: 'Section heading', pinned: 'Featured posts', categories: 'Article listing' },
		directory: { eyebrow: 'Section opening', pinned: 'Featured cases', batch: 'Load more' },
		closing: { eyebrow: 'Invitation', button: 'Button' },
		resource_feature: { resource: 'Featured resource', accent: 'Presentation' },
		resource_directory: { heading: 'Section heading', category_order: 'Categories' },
		resource_item: { resource_file: 'Download', resource_categories: 'Resource card', feature_only: 'Placement and form' },
		event_hero: { badge: 'Event badge', heading: 'Headline', background: 'Background image' },
		event_details: { event_date: 'Date and time', venue: 'Venue' },
		event_video: { style: 'Text and appearance', poster: 'Video' },
		event_gallery: { eyebrow: 'Section heading', photos: 'Workshop gallery', score: 'Satisfaction score' },
		event_reviews: { eyebrow: 'Section heading', stories: 'Testimonials to show' },
		event_benefits: { accent: 'Section heading', items: 'Benefits' },
		event_faq: { eyebrow: 'Section heading', items: 'Questions and answers' },
		event_closing: { eyebrow: 'Invitation', button: 'Button' },
		service_detail: { detail_eyebrow: 'Section opening', detail_image: 'Cover image', detail_cta_label: 'Button' },
		service_card: { teaser: 'Card summary', service_cta_label: 'Button' },
		faq: { eyebrow: 'Section heading', questions: 'Questions and answers' },
		programme_steps: { heading: 'Section opening', items: 'Milestones' },
		audience_workshop: { heading: 'Audience', heading_2: 'Benefits', label: 'Button', photos: 'Photos' },
		audience_video: { heading: 'Section opening', photo: 'Video', questions: 'Audience groups' },
		breakthrough: { heading: 'Introduction', title_2: 'Session steps' },
		trusted: { heading: 'Client story', photo: 'Client artwork', photo_2: 'Video' },
		results: { heading: 'Heading and score', number: 'Performance', description_3: 'Sales', number_2: 'Communication and source' },
		coaching_overview: { heading: 'Introduction', description_2: 'Benefits' },
		coaching_method: { heading: 'Coaching', label: 'Benefits', photo: 'Coaching photo', heading_2: 'Method', photo_2: 'Method photo' },
		coaching_benefits: { heading: 'Introduction', photo: 'Profile image', subtitle: 'Reflection and benefits', heading_2: 'Self-awareness', photo_2: 'Coaching photo' },
		colour_model: { heading: 'Section opening', points: 'Four colour energies', title: 'Model explanation' },
		mistakes: { heading: 'Section opening', questions: 'Leadership mistakes' },
		culture_videos: { heading: 'Section heading', photo: 'First video', subtitle: 'Observations', copy: 'Explanation', photo_2: 'Second video' },
		consultation: { photo: 'Photo', heading: 'Invitation', label: 'Button' },
		course_topics: { heading: 'Section opening', questions: 'Course topics', label: 'Delivery format' },
		journey: { eyebrow: 'Section opening', phases: 'Journey phases' },
		how_we_work: { heading: 'Introduction and checklist', photo: 'Workshop photo' },
		intro_video: { heading: 'Introduction', photo: 'Video' },
		leadership_modules: { eyebrow: 'Section opening', modules: 'Masterclasses' },
		team_modules: { eyebrow: 'Section opening', modules: 'Masterclasses' },
		leadership_training: { heading: 'Training introduction', photo: 'Training photo', photo_2: 'Practice photo', heading_2: 'Development' },
		comparison: { eyebrow: 'Introduction', discovery: 'Compare three models', description_3: 'Model takeaways', heading_2: 'Four colour energies and communication tips', thinking: 'Communication diagram labels' },
		audience_cards: { heading: 'Section heading', items: 'Audience cards' },
		online_support: { heading: 'Introduction and materials', photo: 'Course photo' },
		profile: { heading: 'Introduction', label: 'Profile components', label_2: 'Sample profile button', photo: 'Workshop photo', label_3: 'Example' },
		report: { photo: 'Report cover', heading: 'Introduction', label: 'Report button' },
		evidence: { eyebrow: 'Evidence topics', label: 'Documentation button', photo: 'Workshop photo', description: 'Follow-up', label_2: 'Practical tip' },
		resources: { appearance: 'Section heading', label_assessment: 'Resource links' },
		programme_overview: { heading: 'Introduction', label: 'Audience checklist' },
		research_stats: { heading: 'Featured result', items: 'Supporting figures', description: 'Source' },
		team_practices: { heading: 'Team practices', photo: 'Workshop photo' },
		training_options: { eyebrow: 'Section opening', title: 'Individual option', title_2: 'Team option', photo: 'Video' },
		intro_columns: { heading: 'Section heading', title: 'Left column', title_2: 'Right column' },
		why_choose: { heading: 'Introduction', appearance: 'Checklist', appearance_3: 'Photo' },
	};
	const prepared = new WeakSet();
	const disclose = new WeakMap();
	let sequence = 0;

	// ACF saves flexible and repeater rows by index. Keep optional values with
	// their own row even while a condition hides them, including after a move.
	acf.addAction('disable_field', (field, context) => {
		if (context !== 'conditional_logic' || !/^field_vps?_/.test(field.get('key')) || field.get('required')) return;
		if (!field.$el.closest('.layout[data-layout], .acf-row').length || field.$el.closest('.acf-clone, [data-id="acfcloneindex"]').length) return;
		field.enable(field.getConditions().cid, context);
	});

	function textStyle(field) {
		const name = field.dataset.name || '';
		if (!['textarea', 'text'].includes(field.dataset.type)) return '';
		if (/(^|_)eyebrow$/.test(name)) return 'eyebrow';
		if (name === 'accent' || name.endsWith('_accent')) return 'accent';
		if (/^(hero_first|hero_second|worked|growing)$/.test(name) || /(^|_)(heading|title)(?:_\d+)?$/.test(name)) return 'heading';
		if (name === 'question') return 'question';
		if (/^(body|intro|quote|answer|description|subheading)$/.test(name) || /_(intro|copy)$/.test(name)) return 'body';
		return '';
	}

	function styleField(field) {
		const style = textStyle(field);
		if (!style) return;
		const input = field.querySelector(':scope > .acf-input textarea, :scope > .acf-input input[type=text]');
		const label = field.querySelector(':scope > .acf-label > label');
		if (!input || !label) return;
		field.dataset.vpText = style;
		// In a blank section the same label doubles as the writing prompt.
		if (!input.placeholder) input.placeholder = label.textContent.trim().replace(/\s*\*$/, '');
		if (input.tagName === 'TEXTAREA') input.rows = style === 'body' ? 2 : 1;
	}

	function disclosure(fields, title) {
		const button = document.createElement('button');
		button.type = 'button';
		button.className = 'vp-inline-disclosure';
		button.textContent = title;
		const ids = fields.map(field => {
			if (!field.id) field.id = 'vp-inline-control-' + (++sequence);
			return field.id;
		});
		button.setAttribute('aria-controls', ids.join(' '));
		fields[0].before(button);
		function setOpen(state) {
			button.setAttribute('aria-expanded', String(state));
			fields.forEach(f => f.classList.toggle('vp-folded-field', !state));
		}
		button.addEventListener('click', () => setOpen(button.getAttribute('aria-expanded') === 'false'));
		for (const field of fields) disclose.set(field, () => setOpen(true));
		setOpen(false);
		// Both tabs and conditional logic can hide all the fields in a group.
		if (fields.some(f => f.dataset.vpTabField || f.hasAttribute('data-conditions'))) {
			const update = () => { button.hidden = fields.every(f => f.hidden || f.classList.contains('acf-hidden')); };
			const observer = new MutationObserver(update);
			fields.forEach(f => observer.observe(f, {attributes: true, attributeFilter: ['class']}));
			update();
		}
	}

	function mount(fields, section) {
		if (!fields.length || prepared.has(fields[0]) || fields[0].closest('.acf-clone, [data-id="acfcloneindex"]')) return;
		prepared.add(fields[0]);
		const markers = areas[section] || {};
		const groups = [];
		for (const field of fields) {
			field.classList.add('vp-edit-field');
			styleField(field);
			const name = field.dataset.name;
			if (name === 'visible' || name === 'detail_hide_hero') { field.classList.add('vp-visible-control'); continue; }
			if (!groups.length || markers[name]) groups.push({title: markers[name], fields: []});
			groups.at(-1).fields.push(field);
		}
		if (section === 'intro_columns' || section === 'common_media') {
			fields[0].parentElement.classList.add('vp-spatial-editor');
			return;
		}
		const namesSettings = title => /\bbutton\b|\bappearance\b|privacy link|placement and form/i.test(title);
		for (let i = 1; i < groups.length; i++) {
			const previous = groups[i - 1].fields;
			if (previous.at(-1)?.dataset.type === 'message') groups[i].fields.unshift(previous.pop());
		}
		for (const group of groups.slice(1)) {
			if (group.title && (groups.length >= 4 || namesSettings(group.title))) disclosure(group.fields, group.title);
		}
	}

	function directFields(list) { return Array.from(list.children).filter(f => f.matches('.acf-field:not([hidden])')); }

	function initialize(scope) {
		function visit(selector, action) {
			if (scope.matches?.(selector)) action(scope);
			scope.querySelectorAll(selector).forEach(action);
		}
		visit('.acf-postbox[id^="acf-group_vp_"] .layout[data-layout] > .acf-fields', list => {
			const fields = directFields(list);
			if (!fields.length || prepared.has(fields[0]) || list.closest('.acf-clone')) return;
			// ACF's Duplicate command copies DOM decoration as well as the inputs.
			list.querySelectorAll(':scope > .vp-inline-disclosure').forEach(el => el.remove());
			for (const field of fields) {
				field.classList.remove('vp-folded-field');
				if (field.id.startsWith('vp-inline-control-')) field.removeAttribute('id');
			}
			mount(fields, list.parentElement.dataset.layout);
		});
		visit('.acf-field-group[data-key^="field_vp_case_case_"] > .acf-input > .acf-fields', list => {
			for (const field of directFields(list)) {
				field.classList.add('vp-edit-field');
				if (field.dataset.name === 'heading') styleField(field);
			}
		});
		visit('#acf-group_vp_resource > .inside', list => mount(directFields(list), 'resource_item'));
		visit('#acf-group_vp_service [data-key="field_vp_service_detail_accordion"] > .acf-accordion-content > .acf-fields', list => {
			mount(directFields(list), 'service_detail');
		});
		visit('#acf-group_vp_service > .inside', list => {
			const first = list.querySelector(':scope > [data-name="teaser"]');
			const fields = [];
			for (let f = first; f?.matches('.acf-field:not(.acf-field-tab)'); f = f.nextElementSibling) { fields.push(f); f.dataset.vpTabField = '1'; }
			mount(fields, 'service_card');
		});
		visit('.layout[data-layout$="faq"] .acf-row .acf-field', field => {
			if (field.closest('.acf-clone')) return;
			styleField(field);
			const control = field.querySelector(':scope > .acf-input input[type=text], :scope > .acf-input textarea');
			if (!control) return;
			const caption = {question: 'Question', answer: 'Answer'}[field.dataset.name];
			if (caption) {
				if (!field.querySelector(':scope > .acf-label label')) control.setAttribute('aria-label', caption);
				if (!control.placeholder) control.placeholder = caption;
			}
		});
	}

	function reveal(target) {
		for (let field = target?.closest('.acf-field'); field; field = field.parentElement?.closest('.acf-field')) {
			if (field.classList.contains('vp-folded-field')) disclose.get(field)?.();
		}
	}
	acf.addAction('invalid_field', field => reveal(field.$el[0]));
	document.addEventListener('invalid', e => reveal(e.target), true);
	acf.addAction('ready', () => initialize(document));
	acf.addAction('append', $el => initialize($el[0]));
})();
