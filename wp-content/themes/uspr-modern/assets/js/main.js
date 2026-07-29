/**
 * USPR Modern - Navigation
 */
(function () {
    'use strict';

    var menuToggle = document.querySelector('.menu-toggle');
    var navigation = document.getElementById('site-navigation');

    if (!menuToggle || !navigation) {
        return;
    }

    menuToggle.addEventListener('click', function () {
        var expanded = menuToggle.getAttribute('aria-expanded') === 'true' ? false : true;
        menuToggle.setAttribute('aria-expanded', expanded);
        navigation.classList.toggle('toggled');
    });

    // Close menu on Escape key
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && navigation.classList.contains('toggled')) {
            menuToggle.setAttribute('aria-expanded', 'false');
            navigation.classList.remove('toggled');
            menuToggle.focus();
        }
    });

    // Close menu on click outside
    document.addEventListener('click', function (e) {
        if (!navigation.contains(e.target) && !menuToggle.contains(e.target)) {
            if (navigation.classList.contains('toggled')) {
                menuToggle.setAttribute('aria-expanded', 'false');
                navigation.classList.remove('toggled');
            }
        }
    });
})();
