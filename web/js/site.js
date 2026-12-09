document.addEventListener('DOMContentLoaded', function () {
    var toggle = document.querySelector('.menu-toggle');
    var menu = document.querySelector('#main-navigation');

    if (!toggle || !menu) {
        return;
    }

    toggle.addEventListener('click', function () {
        var isExpanded = toggle.getAttribute('aria-expanded') === 'true';
        toggle.setAttribute('aria-expanded', String(!isExpanded));
        menu.classList.toggle('is-open', !isExpanded);
    });

    document.addEventListener('click', function (event) {
        if (!menu.contains(event.target) && !toggle.contains(event.target)) {
            toggle.setAttribute('aria-expanded', 'false');
            menu.classList.remove('is-open');
        }
    });
});
