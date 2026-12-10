/**
 * Slideshow: changes the slide every 5 seconds.
 *
 * Markup it understands (all parts except [data-slide] are optional):
 *   <div data-slideshow data-interval="5000">
 *     <div data-slide> ... </div> <div data-slide> ... </div>
 *     <button data-prev> <button data-next> <button data-toggle> (pause / play)
 *     <div data-dots></div>  (dot buttons are created here)
 *     <span data-progress></span>  (thin bar that fills during each slide)
 *   </div>
 *
 * Good-practice behaviour: pauses while the pointer or keyboard focus is inside, while the browser tab is hidden,
 * has a visible pause button, and does not auto-play when the user asked for reduced motion.
 */
(function () {
  var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function Slideshow(root, options) {
    var self = this;
    var interval = parseInt((options && options.interval) || root.getAttribute('data-interval') || '5000', 10);
    var slides = Array.prototype.slice.call(root.querySelectorAll('[data-slide]'));
    var dotsBox = root.querySelector('[data-dots]');
    var prevBtn = root.querySelector('[data-prev]');
    var nextBtn = root.querySelector('[data-next]');
    var toggleBtn = root.querySelector('[data-toggle]');
    var progress = root.querySelector('[data-progress]');
    var dots = [];
    var index = 0, timer = null, userPaused = reducedMotion, hovering = false, destroyed = false;

    // dots
    if (dotsBox) {
      dotsBox.textContent = '';
      slides.forEach(function (_, i) {
        var d = document.createElement('button');
        d.type = 'button';
        d.className = 'dot';
        d.setAttribute('aria-label', 'Show slide ' + (i + 1));
        d.addEventListener('click', function () { go(i); });
        dotsBox.appendChild(d);
        dots.push(d);
      });
    }
    var several = slides.length > 1;
    [prevBtn, nextBtn, toggleBtn, dotsBox].forEach(function (el) { if (el) el.hidden = !several; });

    function restartProgress() {
      if (!progress) return;
      progress.classList.remove('run');
      progress.style.animationDuration = interval + 'ms';
      void progress.offsetWidth;                         // restart the CSS animation
      if (timer) progress.classList.add('run');
    }

    function show(i) {
      index = (i + slides.length) % slides.length;
      slides.forEach(function (s, k) {
        var active = k === index;
        s.classList.toggle('active', active);
        s.setAttribute('aria-hidden', active ? 'false' : 'true');
      });
      dots.forEach(function (d, k) { d.setAttribute('aria-current', k === index ? 'true' : 'false'); });
    }

    function stop() {
      if (timer) { clearInterval(timer); timer = null; }
      if (progress) progress.classList.remove('run');
    }

    function start() {
      stop();
      if (destroyed || !several || userPaused || hovering || document.hidden) return;
      timer = setInterval(function () { show(index + 1); restartProgress(); }, interval);
      restartProgress();
    }

    function go(i) { show(i); start(); }

    function updateToggle() {
      if (!toggleBtn) return;
      toggleBtn.textContent = userPaused ? '▶' : '❚❚';
      toggleBtn.setAttribute('aria-label', userPaused ? 'Play slideshow' : 'Pause slideshow');
    }

    if (prevBtn) prevBtn.addEventListener('click', function () { go(index - 1); });
    if (nextBtn) nextBtn.addEventListener('click', function () { go(index + 1); });
    if (toggleBtn) toggleBtn.addEventListener('click', function () { userPaused = !userPaused; updateToggle(); start(); });

    root.addEventListener('mouseenter', function () { hovering = true; stop(); });
    root.addEventListener('mouseleave', function () { hovering = false; start(); });
    root.addEventListener('focusin', function () { hovering = true; stop(); });
    root.addEventListener('focusout', function () { hovering = false; start(); });
    root.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowLeft') go(index - 1);
      if (e.key === 'ArrowRight') go(index + 1);
    });
    function onVisibility() { document.hidden ? stop() : start(); }
    document.addEventListener('visibilitychange', onVisibility);

    this.destroy = function () {
      destroyed = true;
      stop();
      document.removeEventListener('visibilitychange', onVisibility);
    };
    this.go = go;

    updateToggle();
    show(0);
    start();
  }

  window.Slideshow = Slideshow;
  document.querySelectorAll('[data-slideshow]').forEach(function (el) { new Slideshow(el); });
})();
