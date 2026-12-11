// Runs before the page paints: picks the saved or system theme and marks JS as on.
  // Set the theme before paint so the page never flashes the wrong colours.
  (function () {
    try {
      var saved = localStorage.getItem('theme');
      var dark = saved ? saved === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;
      document.documentElement.setAttribute('data-theme', dark ? 'dark' : 'light');
    } catch (e) {}
    document.documentElement.classList.add('js');
    try {
      var calm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      if (!calm && !sessionStorage.getItem('intro')) document.documentElement.classList.add('intro');
    } catch (e) {}
  })();
