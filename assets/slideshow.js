(() => {
  const slides = [...document.querySelectorAll('.slide')];
  if (!slides.length) return;
  let current = 0;
  const counter = document.getElementById('counter');
  function show(index) {
    current = (index + slides.length) % slides.length;
    slides.forEach((slide, i) => slide.classList.toggle('active', i === current));
    if (counter) counter.textContent = `${current + 1} / ${slides.length}`;
  }
  document.getElementById('previous')?.addEventListener('click', () => show(current - 1));
  document.getElementById('next')?.addEventListener('click', () => show(current + 1));
  show(0);
  setInterval(() => show(current + 1), 5000);
  // Reload periodically so newly uploaded photos enter the display.
  setInterval(() => location.reload(), 60000);
})();