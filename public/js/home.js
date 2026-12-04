(function () {
    var loader = document.getElementById('loader');
    var percentEl = document.getElementById('percent');
    var barEl = document.getElementById('loaderBar');
    var ringEl = document.getElementById('ringBar');
    var textEl = document.getElementById('loaderText');

    var circumference = 2 * Math.PI * 86;

    ringEl.style.strokeDasharray = circumference;
    ringEl.style.strokeDashoffset = circumference;

    var reduceMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    ).matches;

    var duration = reduceMotion ? 300 : 2400;
    var pageLoaded = document.readyState === 'complete';
    var start = null;
    var shown = -1;

    window.addEventListener('load', function () {
        pageLoaded = true;
    });

    function ease(t) {
        return t < 0.5
            ? 4 * t * t * t
            : 1 - Math.pow(-2 * t + 2, 3) / 2;
    }

    function render(value) {
        if (value === shown) return;

        shown = value;

        percentEl.textContent = value;
        barEl.style.width = value + '%';

        ringEl.style.strokeDashoffset =
            circumference * (1 - value / 100);

        loader.setAttribute('aria-valuenow', value);

        if (value >= 100) {
            textEl.textContent = 'Ready';
        } else if (value >= 70) {
            textEl.textContent = 'Almost there';
        } else if (value >= 35) {
            textEl.textContent = 'Loading modules';
        }
    }

    function finish() {
        setTimeout(function () {
            loader.classList.add('is-done');

            document.body.classList.remove('is-loading');
            document.body.classList.add('is-ready');
        }, reduceMotion ? 0 : 350);
    }

    function tick(now) {
        if (start === null) {
            start = now;
        }

        var progress = Math.min(
            (now - start) / duration,
            1
        );

        var value = Math.round(ease(progress) * 100);

        // Hold at 99% until assets have finished loading
        if (value >= 100 && !pageLoaded) {
            render(99);
            requestAnimationFrame(tick);
            return;
        }

        render(value);

        if (value < 100) {
            requestAnimationFrame(tick);
        } else {
            finish();
        }
    }

    requestAnimationFrame(tick);
})();
