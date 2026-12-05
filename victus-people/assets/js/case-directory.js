document.querySelectorAll('[data-directory]').forEach(directory => {
	const list = directory.querySelector('.case-card-list');
	const status = directory.querySelector('[data-case-status]');
	let loading = false;

	directory.addEventListener('click', async event => {
		const link = event.target.closest('[data-case-more]');
		if (!link || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
		event.preventDefault();
		if (loading) return;
		loading = true;
		list.setAttribute('aria-busy', 'true');
		const url = link.href;
		try {
			const response = await fetch(url);
			if (!response.ok) throw new Error('Page unavailable');
			const page = new DOMParser().parseFromString(await response.text(), 'text/html');
			const next = page.getElementById(directory.id);
			const cards = next?.querySelectorAll('.case-card');
			if (!cards?.length) throw new Error('No results in response');
			if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
				cards.forEach(card => card.classList.add('vp-enter'));
			}
			list.append(...cards);
			const more = next.querySelector('[data-case-more]');
			if (more) link.href = more.href;
			else link.remove();
			status.textContent = cards.length + (cards.length === 1 ? ' case added.' : ' cases added.');
			cards[0].querySelector('a').focus();
		} catch {
			window.location.assign(url);
		} finally {
			loading = false;
			list.removeAttribute('aria-busy');
		}
	});
});
