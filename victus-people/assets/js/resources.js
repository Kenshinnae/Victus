(() => {
	'use strict';
	const libraries = document.querySelectorAll('.resource-directory[data-category-key]');
	for (const library of libraries) {
		const links = Array.from(library.querySelectorAll('[data-category]'));
		const groups = Array.from(library.querySelectorAll('[data-group]'));
		if (!links.length) continue;
		const key = library.dataset.categoryKey;
		const sync = () => {
			const url = new URL(location.href);
			const selected = links.find(link => link.dataset.category === url.searchParams.get(key)) ||
				links.find(link => link.dataset.category === library.dataset.initial) || links[0];
			for (const link of links) {
				if (link === selected) link.setAttribute('aria-current', 'true');
				else link.removeAttribute('aria-current');
				const destination = new URL(url);
				destination.searchParams.set(key, link.dataset.category);
				destination.hash = library.id;
				link.href = destination.href;
			}
			for (const group of groups) group.hidden = group.dataset.group !== selected.dataset.category;
			const count = groups.find(group => !group.hidden).childElementCount;
			library.querySelector('[role=status]').textContent = selected.textContent + ', ' + count + (count === 1 ? ' resource.' : ' resources.');
		};
		for (const link of links) {
			link.addEventListener('click', event => {
				if (event.button || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
				event.preventDefault();
				if (link.hasAttribute('aria-current')) return;
				history.pushState(null, '', link.href);
				window.dispatchEvent(new Event('vp-resource-filter'));
			});
		}
		window.addEventListener('vp-resource-filter', sync);
		window.addEventListener('popstate', sync);
		sync();
	}
})();

// Each trigger points to the standalone form as well as opening the in-page dialog.
(() => {
	const dialog = document.querySelector('.resource-dialog');
	if (!dialog || typeof dialog.showModal !== 'function') return;
	const form = dialog.querySelector('form');
	const resource = form?.elements.namedItem('resource_id');
	if (!resource) return;
	const email = form.elements.namedItem('resource_email');
	if (email) {
		email.autocomplete = 'email';
		if (email.placeholder === 'Your Email....') email.placeholder = 'you@example.com';
	}
	const submit = form.querySelector('button.ff-btn-submit');
	const defaultLabel = submit?.textContent.trim();
	let opener;
	document.addEventListener('click', event => {
		const link = event.target.closest('a[data-request-title]');
		if (!link || event.defaultPrevented || event.button || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
		event.preventDefault();
		opener = link;
		if (resource.value !== link.dataset.resourceId) {
			const field = email?.closest('.ff-el-group');
			field?.querySelectorAll('.error.text-danger').forEach(error => error.remove());
			field?.classList.remove('ff-el-is-error');
			email?.removeAttribute('aria-invalid');
		}
		resource.value = link.dataset.resourceId;
		if (submit && !submit.querySelector('img')) {
			const label = link.dataset.requestButton || defaultLabel;
			submit.textContent = label;
			submit.setAttribute('aria-label', label);
		}
		dialog.querySelector('h2').textContent = link.dataset.requestTitle;
		dialog.showModal();
		dialog.scrollTop = 0;
		// Keep the on-screen keyboard closed until a touch user taps the field.
		if (!event.detail || matchMedia('(pointer: fine)').matches) email?.focus({preventScroll: true});
	});
	dialog.querySelector('.resource-dialog-close').addEventListener('click', () => dialog.close());
	dialog.addEventListener('click', event => {
		if (event.target !== dialog) return;
		const rect = dialog.getBoundingClientRect();
		if (event.clientX < rect.left || event.clientX > rect.right || event.clientY < rect.top || event.clientY > rect.bottom) dialog.close();
	});
	dialog.addEventListener('close', () => opener?.focus({preventScroll:true}));
})();
