document.querySelectorAll('[data-case-wheel]').forEach(wheel => {
  if (wheel.getAttribute('role') === 'img') return;
  const tip = wheel.parentElement.querySelector('.case-wheel-tip');
  const compact = matchMedia('(max-width: 767px), (hover: none), (pointer: coarse)');
  let active = null, pinned = null, dismissed = null;
  function hideTip() {
    if (active) {
      active.classList.remove('active');
      active.removeAttribute('aria-describedby');
      active.setAttribute('aria-pressed', 'false');
    }
    if (tip) tip.hidden = true;
    active = null;
    pinned = null;
  }
  function showTip(el, energy, x, y, inline = false) {
    if (active !== el) {
      hideTip();
      active = el;
      el.classList.add('active');
      el.setAttribute('aria-pressed', 'true');
      if (!tip) return;
      el.setAttribute('aria-describedby', tip.id);
      tip.style.setProperty('--dot', energy.colour);
      tip.querySelector('strong').textContent = energy.name;
      tip.querySelector('p').textContent = energy.text;
      tip.hidden = false;
    }
    if (!tip) return;
    tip.classList.toggle('is-inline', inline);
    tip.setAttribute('role', inline ? 'note' : 'tooltip');
    if (inline) {
      tip.style.removeProperty('transform');
      return;
    }
    const box = tip.getBoundingClientRect();
    const pad = 12, offset = 14;
    const left = x + box.width + offset <= innerWidth-pad ? x+offset : x-box.width-offset;
    const top = y-box.height-offset >= pad ? y-box.height-offset : y+offset;
    tip.style.transform = 'translate(' + Math.round(Math.max(pad,Math.min(left,innerWidth-box.width-pad))) + 'px,' + Math.round(Math.max(pad,Math.min(top,innerHeight-box.height-pad))) + 'px)';
  }
  function bindTip(group, energy, label) {
    let directPointer = false;
    const atCentre = () => {
      const b = label.getBoundingClientRect();
      showTip(group,energy,b.left+b.width/2,b.top+b.height/2);
    };
    const hover = event => {
      if (event.pointerType !== 'mouse' || (tip && compact.matches) || dismissed === group) return;
      pinned = null;
      showTip(group, energy, event.clientX, event.clientY);
    };
    function toggleSelection() {
      if (pinned === group) { hideTip(); return; }
      showTip(group, energy, 0, 0, true);
      pinned = group;
    }
    group.addEventListener('pointerenter', hover);
    group.addEventListener('pointermove', hover);
    group.addEventListener('pointerleave', () => {
      dismissed = null;
      if (active === group && !pinned && !group.matches(':focus-visible')) hideTip();
    });
    group.addEventListener('pointerdown', event => { directPointer = event.pointerType !== 'mouse'; });
    group.addEventListener('click', event => {
      if (directPointer || (tip && compact.matches) || event.detail === 0) toggleSelection();
      directPointer = false;
    });
    group.addEventListener('focus', () => { if (!(tip && compact.matches) && group.matches(':focus-visible')) atCentre(); });
    group.addEventListener('blur', () => { if (active === group && !pinned) hideTip(); });
    group.addEventListener('keydown', event => {
      if (event.key !== 'Enter' && event.key !== ' ') return;
      event.preventDefault();
      dismissed = null;
      if (tip && compact.matches) toggleSelection();
      else atCentre();
    });
  }
  wheel.querySelectorAll('.slice').forEach(group => {
    group.setAttribute('aria-pressed', 'false');
    bindTip(group, group.dataset, group.querySelector('.stat'));
  });
  document.addEventListener('pointerdown', event => {
    if (pinned && tip) return; // Keep the inline description available while the reader scrolls.
    if (!wheel.contains(event.target)) hideTip();
  });
  document.addEventListener('keydown', event => { if (active && event.key === 'Escape') { dismissed=active; hideTip(); } });
  function onScroll() {
    if (pinned && tip) return;
    if (!active || !active.matches(':focus-visible')) { hideTip(); return; }
    const box = active.querySelector('.stat').getBoundingClientRect();
    if (box.bottom <= 0 || box.top >= innerHeight) { hideTip(); return; }
    showTip(active, active.dataset, box.left + box.width / 2, box.top + box.height / 2);
  }
  window.addEventListener('scroll', onScroll, {passive:true});
  window.addEventListener('resize', () => { if (!(pinned && tip)) hideTip(); });

  // Keep final figures in the markup for assistive technology and non-animated views.
  function animateFiguresOnEntry() {
    const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
    if (motion.matches || !('IntersectionObserver' in window)) return;

    const figures = Array.from(wheel.querySelectorAll('.slice[data-percent]'), slice => ({
      percent: Number(slice.dataset.percent),
      people: Number(slice.dataset.count),
      value: slice.querySelector('.value'),
      count: slice.querySelector('.count')
    }));
    if (!figures.length) return;
    const draw = progress => {
      for (const figure of figures) {
        const people = Math.round(figure.people * progress);
        const percentText = String(Math.round(figure.percent * progress));
        const peopleText = people + (people === 1 ? ' person' : ' people');
        if (figure.value.textContent !== percentText) figure.value.textContent = percentText;
        if (figure.count.textContent !== peopleText) figure.count.textContent = peopleText;
      }
    };

    let frame = 0;
    let started = false;
    const observer = new IntersectionObserver(entries => {
      if (started || !entries.some(entry => entry.isIntersecting && entry.intersectionRatio >= .25)) return;
      started = true;
      observer.disconnect();
      const start = performance.now();
      function tick(now) {
        const t = Math.min(1, (now - start) / 1000);
        draw(1 - Math.pow(1 - t, 2.5));
        if (t < 1) frame = requestAnimationFrame(tick);
        else finish();
      }
      frame = requestAnimationFrame(tick);
    }, {threshold: .25});

    function finish() {
      if (frame) cancelAnimationFrame(frame);
      observer.disconnect();
      draw(1);
      motion.removeEventListener('change', finish);
      window.removeEventListener('pagehide', finish);
    }
    draw(0);
    motion.addEventListener('change', finish);
    window.addEventListener('pagehide', finish);
    observer.observe(wheel);
  }
  animateFiguresOnEntry();
});

function animateCaseGauges() {
  const gauges = document.querySelectorAll('.case-gauges svg');
  const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
  if (!gauges.length || motion.matches || !('IntersectionObserver' in window)) return;

  const observer = new IntersectionObserver(entries => {
    for (const entry of entries) {
      if (!entry.isIntersecting) continue;
      const gauge = entry.target;
      gauge.classList.replace('gauge-pending', 'gauge-drawing');
      observer.unobserve(gauge);
    }
  }, {threshold: 0.2});

  for (const gauge of gauges) {
    gauge.classList.add('gauge-pending');
    observer.observe(gauge);
  }
  motion.addEventListener('change', () => {
    observer.disconnect();
    for (const gauge of gauges) gauge.classList.remove('gauge-pending', 'gauge-drawing');
  }, {once: true});
}
animateCaseGauges();
