(() => {
    const revealItems = document.querySelectorAll('.reveal');

    if ('IntersectionObserver' in window) {
        document.documentElement.classList.add('js-ready');
        const observer = new IntersectionObserver((entries, activeObserver) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    activeObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        revealItems.forEach((item) => observer.observe(item));
    } else {
        revealItems.forEach((item) => item.classList.add('is-visible'));
    }

    const toggle = document.querySelector('[data-menu-toggle]');
    const navigation = document.querySelector('#primary-nav');

    if (toggle && navigation) {
        toggle.addEventListener('click', () => {
            const isOpen = navigation.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            document.body.classList.toggle('menu-open', isOpen);
        });

        navigation.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                navigation.classList.remove('is-open');
                toggle.setAttribute('aria-expanded', 'false');
                document.body.classList.remove('menu-open');
            });
        });
    }

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.getAttribute('data-confirm'))) {
                event.preventDefault();
            }
        });
    });

    const coverInput = document.querySelector('[data-cover-input]');
    const coverPreview = document.querySelector('[data-cover-preview]');

    if (coverInput && coverPreview) {
        coverInput.addEventListener('change', () => {
            const [file] = coverInput.files || [];

            if (file && file.type.startsWith('image/')) {
                coverPreview.src = URL.createObjectURL(file);
            }
        });
    }
})();
