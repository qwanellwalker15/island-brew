/* main.js - interactivity for Island Brew Cafe (jQuery) */
$(function () {

  // 1. Bootstrap tooltips
  $('[data-bs-toggle="tooltip"]').each(function () { new bootstrap.Tooltip(this); });

  // 2. Dark / light mode, remembered in localStorage
  var saved = localStorage.getItem('theme');
  if (saved) { document.documentElement.setAttribute('data-theme', saved); }
  $('#themeToggle').on('click', function () {
    var next = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    document.documentElement.setAttribute('data-theme', next);
    localStorage.setItem('theme', next);
  });

  // 3. Menu category filter with fade animation
  $('.filter-btn').on('click', function () {
    var f = $(this).data('filter');
    $('.filter-btn').removeClass('active btn-ib').addClass('btn-outline-secondary');
    $(this).addClass('active btn-ib').removeClass('btn-outline-secondary');
    $('.menu-item').each(function () {
      var show = (f === 'all' || $(this).data('cat') === f);
      if (show) { $(this).removeClass('hide').hide().fadeIn(300); } else { $(this).addClass('hide'); }
    });
  });

  // 4. Live character counter on contact form
  $('#body').on('input', function () { $('#charCount').text(this.value.length); });

  // 5. Password strength bar on register form
  $('#registerForm #password').on('input', function () {
    var v = this.value, score = 0;
    if (v.length >= 8) score++;
    if (/[A-Z]/.test(v)) score++;
    if (/[0-9]/.test(v)) score++;
    if (/[^A-Za-z0-9]/.test(v)) score++;
    var colors = ['#dc3545', '#dc3545', '#ffc107', '#20c997', '#198754'];
    $('#pwBar').css({ width: (score * 25) + '%', background: colors[score] });
  });

  // 6. Client-side validation for all forms (PHP validates again on the server)
  function showError($f, msg) {
    $f.next('.is-invalid-msg').remove();
    $f.addClass('is-invalid').after('<div class="is-invalid-msg">' + msg + '</div>');
  }
  $('#loginForm, #registerForm, #contactForm').on('submit', function (ev) {
    var ok = true;
    $(this).find('.is-invalid-msg').remove();
    $(this).find('.is-invalid').removeClass('is-invalid');
    $(this).find('[required]').each(function () {
      var v = $.trim($(this).val());
      if (!v) { showError($(this), 'This field is required.'); ok = false; }
      else if (this.type === 'email' && !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(v)) { showError($(this), 'Enter a valid email.'); ok = false; }
      else if (this.type === 'password' && $(this).closest('#registerForm').length && v.length < 8) { showError($(this), 'At least 8 characters.'); ok = false; }
      else if (this.id === 'body' && v.length < 10) { showError($(this), 'At least 10 characters.'); ok = false; }
    });
    if (!ok) { ev.preventDefault(); }
  });

  // 7. Fade cards in as they scroll into view
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('fade-in'); io.unobserve(en.target); } });
    });
    document.querySelectorAll('.ib-card').forEach(function (c) { io.observe(c); });
  }
});
