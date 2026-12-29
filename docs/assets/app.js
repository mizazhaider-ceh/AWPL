/* One deliberate motion moment: the hero terminal reveals its lines in sequence,
   as if the exploit is running. Anything else stays still. Reduced-motion users
   get the finished terminal immediately (handled in CSS + the guard below). */
(function () {
  var term = document.getElementById('term');
  if (!term) return;

  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var lines = Array.prototype.slice.call(term.querySelectorAll('.l'));
  if (reduce || !('IntersectionObserver' in window)) return; // CSS shows all lines

  term.classList.add('term-reveal');

  function run() {
    var i = 0;
    (function step() {
      if (i >= lines.length) return;
      lines[i].classList.add('shown');
      // output/flag lines land a touch faster than typed command lines
      var isOutput = lines[i].classList.contains('o') || lines[i].classList.contains('flag');
      i++;
      setTimeout(step, isOutput ? 240 : 430);
    })();
  }

  var io = new IntersectionObserver(function (entries, obs) {
    entries.forEach(function (e) {
      if (e.isIntersecting) { run(); obs.disconnect(); }
    });
  }, { threshold: 0.4 });
  io.observe(term);
})();
