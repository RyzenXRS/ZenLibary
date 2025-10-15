// Basic using jQuery
$(function() {
  $(document).on('click', '.btn-delete', function(e) {
    if (!confirm('Yakin ingin menghapus data ini?')) {
      e.preventDefault();
    }
  });

  $('form').on('submit', function() {
    $(this).find('[required]').each(function() {
      if (!$(this).val()) {
        $(this).addClass('is-invalid');
      } else {
        $(this).removeClass('is-invalid');
      }
    });
  });

  const revealEls = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && revealEls.length) {
    const io = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('active');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15 });
    revealEls.forEach(el => io.observe(el));
  } else {
    revealEls.forEach(el => el.classList.add('active'));
  }

  document.body.classList.add('page-fade');
  document.body.classList.add('active');

  const navbar = document.querySelector('.navbar');
  const setNavShadow = () => {
    if (!navbar) return;
    if (window.scrollY > 8) navbar.classList.add('navbar-scrolled');
    else navbar.classList.remove('navbar-scrolled');
  };
  setNavShadow();
  window.addEventListener('scroll', setNavShadow);

  window.addEventListener('keydown', (e) => {
    const canMatch = e.target && typeof e.target.matches === 'function';
    const isTyping = canMatch ? e.target.matches('input, textarea') : false;
    if (e.key === '/' && !isTyping) {
      const input = document.querySelector('.search-input');
      if (input) { e.preventDefault(); input.focus(); }
    }
  });

  document.addEventListener('click', function(e) {
    const card = e.target.closest('.book-card');
    if (!card) return;
    const title = card.getAttribute('data-title') || '';
    const author = card.getAttribute('data-author') || '';
    const year = card.getAttribute('data-year') || '';
    const pages = card.getAttribute('data-pages') || '';
    const img = card.getAttribute('data-img') || '';
    const desc = card.getAttribute('data-desc') || '';
    const synopsis = card.getAttribute('data-synopsis') || '';

    const mTitle = document.getElementById('bookModalTitle');
    const mAuthor = document.getElementById('bookModalAuthor');
    const mYear = document.getElementById('bookModalYear');
    const mPages = document.getElementById('bookModalPages');
    const mImg = document.getElementById('bookModalImg');
    const mDesc = document.getElementById('bookModalDesc');

    if (mTitle) mTitle.textContent = title;
    if (mAuthor) mAuthor.textContent = author ? author : '—';
    if (mYear) mYear.textContent = year ? ` — ${year}` : '';
    if (mPages) mPages.textContent = pages ? ` — ${pages} halaman` : '';
    if (mImg) mImg.src = img;
    if (mDesc) mDesc.textContent = synopsis ? synopsis : desc;
  }, { passive: true });
});