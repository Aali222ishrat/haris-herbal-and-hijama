// Haris Herbal - frontend JS
document.addEventListener('DOMContentLoaded', () => {
  // animate on scroll (lightweight)
  const io = new IntersectionObserver((entries) => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('fade-up'); io.unobserve(e.target); } });
  }, { threshold: 0.12 });
  document.querySelectorAll('[data-animate]').forEach(el => io.observe(el));

  // wishlist toggle
  document.querySelectorAll('.wishlist').forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      btn.classList.toggle('active');
      const i = btn.querySelector('i');
      if (i) i.className = btn.classList.contains('active') ? 'fa-solid fa-heart' : 'fa-regular fa-heart';
    });
  });

  // simple newsletter handler
  const nf = document.getElementById('newsletterForm');
  if (nf) nf.addEventListener('submit', e => { e.preventDefault(); alert('Thank you for subscribing!'); nf.reset(); });
});
