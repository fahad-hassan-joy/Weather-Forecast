(function () {
    'use strict';

    var body  = document.body;
    var theme = body.dataset.theme;
    var tz    = body.dataset.tz;
    var unit  = body.dataset.unit || 'c';

    /* ---------- Live clock (city er local time) ---------- */
    var clock = document.getElementById('clock');
    function tick() {
        try {
            clock.textContent = new Intl.DateTimeFormat('en-GB', {
                timeZone: tz, hour: '2-digit', minute: '2-digit', hour12: false
            }).format(new Date());
        } catch (e) { /* timezone support na thakle server er time thakbe */ }
    }
    if (clock) {
        tick();
        setInterval(tick, 15000);
    }

    /* ---------- "My location" button ---------- */
    var geoBtn = document.getElementById('geoBtn');
    if (geoBtn) {
        geoBtn.addEventListener('click', function () {
            if (!navigator.geolocation) {
                alert('Ei browser e location support nei.');
                return;
            }
            geoBtn.disabled = true;
            navigator.geolocation.getCurrentPosition(function (pos) {
                var q = new URLSearchParams({
                    lat: pos.coords.latitude.toFixed(4),
                    lon: pos.coords.longitude.toFixed(4),
                    name: 'Your location',
                    unit: unit
                });
                window.location.search = q.toString();
            }, function () {
                geoBtn.disabled = false;
                alert('Location not found. Please check your browser permissions.');
            }, { timeout: 10000 });
        });
    }

    /* ---------- Rain / snow animation ---------- */
    var canvas = document.getElementById('fx');
    if (!canvas) return;

    var mode = (theme === 'rain' || theme === 'storm') ? 'rain' : (theme === 'snow' ? 'snow' : null);
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!mode || reduce) return;

    var ctx = canvas.getContext('2d');
    var dpr = Math.min(window.devicePixelRatio || 1, 2);
    var W = 0, H = 0;
    var streaks = [], drops = [], flakes = [];

    function rand(a, b) { return a + Math.random() * (b - a); }

    function resize() {
        W = window.innerWidth;
        H = window.innerHeight;
        canvas.width  = W * dpr;
        canvas.height = H * dpr;
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        init();
    }

    function init() {
        streaks = []; drops = []; flakes = [];
        if (mode === 'rain') {
            var n = Math.round(W / 9) * (theme === 'storm' ? 1.6 : 1);
            for (var i = 0; i < n; i++) {
                streaks.push({ x: rand(0, W), y: rand(0, H), l: rand(12, 28), v: rand(11, 20) });
            }
            // Glass er opor pani er phota
            for (var j = 0; j < 70; j++) {
                drops.push({ x: rand(0, W), y: rand(0, H), r: rand(2, 6), v: rand(0.02, 0.18) });
            }
        } else {
            for (var k = 0; k < Math.round(W / 10); k++) {
                flakes.push({ x: rand(0, W), y: rand(0, H), r: rand(1, 3.6), v: rand(0.5, 1.6), s: rand(0, Math.PI * 2) });
            }
        }
    }

    function drawRain() {
        ctx.clearRect(0, 0, W, H);

        // glass drops
        for (var i = 0; i < drops.length; i++) {
            var d = drops[i];
            d.y += d.v;
            if (d.y > H + 10) { d.y = -10; d.x = rand(0, W); }
            var g = ctx.createRadialGradient(d.x - d.r * .3, d.y - d.r * .3, 0, d.x, d.y, d.r);
            g.addColorStop(0, 'rgba(255,255,255,.55)');
            g.addColorStop(1, 'rgba(255,255,255,.06)');
            ctx.fillStyle = g;
            ctx.beginPath();
            ctx.arc(d.x, d.y, d.r, 0, Math.PI * 2);
            ctx.fill();
        }

        // falling streaks
        ctx.strokeStyle = 'rgba(255,255,255,.32)';
        ctx.lineWidth = 1.2;
        ctx.beginPath();
        for (var j = 0; j < streaks.length; j++) {
            var s = streaks[j];
            ctx.moveTo(s.x, s.y);
            ctx.lineTo(s.x - s.l * .15, s.y + s.l);
            s.y += s.v;
            s.x -= s.v * .15;
            if (s.y > H) { s.y = -s.l; s.x = rand(0, W + 60); }
        }
        ctx.stroke();
    }

    function drawSnow(t) {
        ctx.clearRect(0, 0, W, H);
        ctx.fillStyle = 'rgba(255,255,255,.85)';
        for (var i = 0; i < flakes.length; i++) {
            var f = flakes[i];
            f.y += f.v;
            f.x += Math.sin(t / 900 + f.s) * .5;
            if (f.y > H + 5) { f.y = -5; f.x = rand(0, W); }
            ctx.beginPath();
            ctx.arc(f.x, f.y, f.r, 0, Math.PI * 2);
            ctx.fill();
        }
    }

    function loop(t) {
        if (mode === 'rain') drawRain(); else drawSnow(t);
        requestAnimationFrame(loop);
    }

    window.addEventListener('resize', resize);
    resize();
    requestAnimationFrame(loop);

    /* ---------- Lightning (storm only) ---------- */
    if (theme === 'storm') {
        (function flash() {
            setTimeout(function () {
                body.classList.add('flash');
                setTimeout(function () { body.classList.remove('flash'); }, 130);
                setTimeout(function () {
                    body.classList.add('flash');
                    setTimeout(function () { body.classList.remove('flash'); }, 90);
                }, 230);
                flash();
            }, rand(4000, 9000));
        })();
    }
})();
