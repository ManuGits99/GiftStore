document.addEventListener('DOMContentLoaded', function () {
    const menuButton = document.querySelector('.gift-header__menu-toggle');
    const navigation = document.querySelector('.gift-header__navigation');
    const searchButton = document.querySelector('.search-toggle');
    const searchDrawer = document.querySelector('#header-search');
    const searchClose = document.querySelector('.search-drawer__close');
    const cartButton = document.querySelector('.gift-header__cart');
    const cartDrawer = document.querySelector('#cart-drawer');
    const cartClose = document.querySelector('.cart-drawer__close');
    const scrollToTopButton = document.querySelector('.floating-button--top');

    function closeDrawer(drawer) {
        if (!drawer.open || drawer.classList.contains('is-closing')) {
            return;
        }

        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            drawer.close();
            return;
        }

        drawer.classList.add('is-closing');
        let closed = false;
        const finish = function () {
            if (closed) return;
            closed = true;
            drawer.classList.remove('is-closing');
            if (drawer.open) drawer.close();
        };
        drawer.addEventListener('animationend', function (event) {
            if (event.target === drawer && (event.animationName === 'drawer-slide-out' || event.animationName === 'filter-slide-out')) finish();
        }, { once: true });
        window.setTimeout(finish, 450);
    }

    if (scrollToTopButton) {
        scrollToTopButton.addEventListener('click', function () {
            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            window.scrollTo({ top: 0, behavior: reduceMotion ? 'instant' : 'smooth' });
        });
    }

    const dropdowns = document.querySelectorAll('.nav-dropdown, .nav-submenu');
    const hoverDevice = window.matchMedia('(hover: hover) and (min-width: 821px)');

    dropdowns.forEach(function (dropdown) {
        dropdown.addEventListener('mouseenter', function () {
            if (hoverDevice.matches) {
                dropdown.open = true;
            }
        });

        dropdown.addEventListener('mouseleave', function () {
            if (hoverDevice.matches && !dropdown.contains(document.activeElement)) {
                dropdown.open = false;
            }
        });

        dropdown.addEventListener('toggle', function () {
            if (dropdown.open) {
                const siblings = dropdown.parentElement.children;
                Array.from(siblings).forEach(function (sibling) {
                    if (sibling !== dropdown && sibling.tagName === 'DETAILS') {
                        sibling.open = false;
                    }
                });
            }
        });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            dropdowns.forEach(function (dropdown) {
                dropdown.open = false;
            });
        }
    });

    if (menuButton && navigation) {
        menuButton.addEventListener('click', function () {
            const isOpen = navigation.classList.toggle('is-open');
            menuButton.setAttribute('aria-expanded', String(isOpen));
        });
    }

    if (searchButton && searchDrawer && searchClose) {
        searchButton.addEventListener('click', function () {
            searchDrawer.showModal();
            searchButton.setAttribute('aria-expanded', 'true');
            document.body.classList.add('search-open');
            searchDrawer.querySelector('input').focus();
        });

        searchClose.addEventListener('click', function () {
            closeDrawer(searchDrawer);
        });

        searchDrawer.addEventListener('cancel', function (event) {
            event.preventDefault();
            closeDrawer(searchDrawer);
        });

        searchDrawer.addEventListener('click', function (event) {
            const bounds = searchDrawer.getBoundingClientRect();
            const outside = event.clientX < bounds.left || event.clientX > bounds.right ||
                event.clientY < bounds.top || event.clientY > bounds.bottom;

            if (outside) {
                closeDrawer(searchDrawer);
            }
        });

        searchDrawer.addEventListener('close', function () {
            document.body.classList.remove('search-open');
            searchButton.setAttribute('aria-expanded', 'false');
            searchButton.focus();
        });
    }

    if (cartButton && cartDrawer && cartClose) {
        cartButton.addEventListener('click', function () {
            cartDrawer.showModal();
            cartButton.setAttribute('aria-expanded', 'true');
            document.body.classList.add('search-open');
            cartClose.focus();
        });

        cartClose.addEventListener('click', function () {
            closeDrawer(cartDrawer);
        });

        cartDrawer.addEventListener('cancel', function (event) {
            event.preventDefault();
            closeDrawer(cartDrawer);
        });

        cartDrawer.addEventListener('click', function (event) {
            const bounds = cartDrawer.getBoundingClientRect();
            const outside = event.clientX < bounds.left || event.clientX > bounds.right ||
                event.clientY < bounds.top || event.clientY > bounds.bottom;

            if (outside) {
                closeDrawer(cartDrawer);
            }
        });

        cartDrawer.addEventListener('close', function () {
            document.body.classList.remove('search-open');
            cartButton.setAttribute('aria-expanded', 'false');
            cartButton.focus();
        });
    }

    const filterButton = document.querySelector('.catalog-filter-toggle');
    const filterDrawer = document.querySelector('#filter-drawer');
    const filterClose = document.querySelector('.filter-drawer__close');

    if (filterButton && filterDrawer && filterClose) {
        filterButton.addEventListener('click', function () {
            filterDrawer.showModal();
            filterButton.setAttribute('aria-expanded', 'true');
            document.body.classList.add('search-open');
            filterClose.focus();
        });

        filterClose.addEventListener('click', function () {
            closeDrawer(filterDrawer);
        });

        filterDrawer.addEventListener('cancel', function (event) {
            event.preventDefault();
            closeDrawer(filterDrawer);
        });

        filterDrawer.addEventListener('click', function (event) {
            const bounds = filterDrawer.getBoundingClientRect();
            if (event.clientX < bounds.left || event.clientX > bounds.right ||
                event.clientY < bounds.top || event.clientY > bounds.bottom) {
                closeDrawer(filterDrawer);
            }
        });

        filterDrawer.addEventListener('close', function () {
            document.body.classList.remove('search-open');
            filterButton.setAttribute('aria-expanded', 'false');
            filterButton.focus();
        });

        const minRange = document.querySelector('#price-min-range');
        const maxRange = document.querySelector('#price-max-range');
        const minInput = document.querySelector('#price-min');
        const maxInput = document.querySelector('#price-max');

        function validatePrices() {
            const invalid = minInput.value !== '' && maxInput.value !== '' && Number(minInput.value) > Number(maxInput.value);
            maxInput.setCustomValidity(invalid ? 'Maximum price must be at least the minimum price.' : '');
        }

        minRange.addEventListener('input', function () {
            if (Number(minRange.value) > Number(maxRange.value)) maxRange.value = minRange.value;
            minInput.value = minRange.value;
            if (maxInput.value !== '' && Number(maxInput.value) < Number(minRange.value)) maxInput.value = maxRange.value;
            validatePrices();
        });

        maxRange.addEventListener('input', function () {
            if (Number(maxRange.value) < Number(minRange.value)) minRange.value = maxRange.value;
            maxInput.value = maxRange.value;
            if (minInput.value !== '' && Number(minInput.value) > Number(maxRange.value)) minInput.value = minRange.value;
            validatePrices();
        });

        minInput.addEventListener('input', function () {
            minRange.value = minInput.value || 0;
            validatePrices();
        });

        maxInput.addEventListener('input', function () {
            maxRange.value = maxInput.value || maxRange.max;
            validatePrices();
        });
    }
});
