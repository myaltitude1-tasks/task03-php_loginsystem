/* ==========================================================
   script.js
   Small touches that go with style.css. Loaded at the bottom of
   every page: <script src="js/script.js"></script>

   1. Marks the navigation link of the page you are on.
   2. Adds a shadow under the sticky nav once you scroll.
   3. Marks the message under the form as an error or a success,
      and shakes the card once when there is an error.
   4. Shows a spinner on the submit button while the form is sent.

   Nothing here changes what the form sends to PHP.
   ========================================================== */

(function () {
  'use strict';

  /* ---------- 1. Current page in the nav ---------- */
  // File name of the current page, e.g. "signup.php".
  // An empty name (site root) is treated as index.php.
  var currentPage = window.location.pathname.split('/').pop() || 'index.php';

  document.querySelectorAll('nav ul li a').forEach(function (link) {
    var href = link.getAttribute('href') || '';
    var linkPage = href.split('?')[0].split('#')[0].split('/').pop();

    if (linkPage === currentPage) {
      link.classList.add('active');
      link.setAttribute('aria-current', 'page');
    }
  });

  /* ---------- 2. Nav shadow on scroll ---------- */
  var nav = document.querySelector('nav');

  if (nav) {
    var updateNav = function () {
      nav.classList.toggle('is-scrolled', window.scrollY > 4);
    };
    updateNav();
    window.addEventListener('scroll', updateNav, { passive: true });
  }

  /* ---------- 3 + 4. Sign up / Log in card ---------- */
  var card = document.querySelector('.signup-form');
  if (!card) return;

  // PHP redirects back with ?error=something. "none" is the success case
  // used by signup.inc.php. Values can carry a trailing space, so trim.
  var errorParam = new URLSearchParams(window.location.search).get('error');
  var hasError = false;

  card.querySelectorAll(':scope > p').forEach(function (message) {
    var isSuccess;

    if (errorParam !== null) {
      isSuccess = errorParam.trim() === 'none';
    } else {
      // Fallback: look at the words in the message.
      isSuccess = /\bsuc+ess/i.test(message.textContent || '');
    }

    message.classList.add(isSuccess ? 'is-success' : 'is-error');
    message.setAttribute('role', isSuccess ? 'status' : 'alert');
    if (!isSuccess) hasError = true;
  });

  if (hasError) {
    card.classList.add('shake');
    card.addEventListener('animationend', function () {
      card.classList.remove('shake');
    }, { once: true });
  }

  var form = card.querySelector('form');
  var button = form && form.querySelector('button[type="submit"], button');

  if (form && button) {
    // Only a class: the button must NOT be disabled here, because PHP
    // checks isset($_POST["submit"]) and a disabled button is not sent.
    form.addEventListener('submit', function () {
      button.classList.add('is-loading');
    });

    // Coming back with the browser's Back button should not show a spinner.
    window.addEventListener('pageshow', function () {
      button.classList.remove('is-loading');
    });
  }
})();
