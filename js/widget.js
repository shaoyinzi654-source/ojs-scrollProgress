/* ojs-plugin-suite: scrollProgress */
(function () {
    'use strict';
    var cfg = window.OjsScrollProgress || {};
    var bar = document.querySelector('#otkScrollProgress .otk-sp-bar');
    var box = document.getElementById('otkScrollProgress');
    var pct = document.querySelector('#otkScrollProgress .otk-sp-pct');
    if (!box || !bar) { return; }
    if (cfg.color) { bar.style.background = cfg.color; }
    if (cfg.thickness) { box.style.height = parseInt(cfg.thickness, 10) + 'px'; }
    if (cfg.showPercentage) { box.classList.add('otk-sp-show-pct'); }

    function update() {
        var doc = document.documentElement;
        var max = doc.scrollHeight - window.innerHeight;
        var ratio = max > 0 ? Math.min(1, Math.max(0, window.scrollY / max)) : 0;
        bar.style.width = (ratio * 100) + '%';
        if (pct) { pct.textContent = Math.round(ratio * 100) + '%'; }
    }
    window.addEventListener('scroll', update, { passive: true });
    window.addEventListener('resize', update);
    update();
})();
