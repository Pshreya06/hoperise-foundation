document.addEventListener('DOMContentLoaded', () => {
    if (window.lucide) lucide.createIcons();

    // Mobile navigation
    const header = document.querySelector('.navbar');
    const nav = header?.querySelector('nav');
    if (header && nav) {
        const toggle = document.createElement('button');
        toggle.className = 'menu-toggle';
        toggle.type = 'button';
        toggle.setAttribute('aria-label', 'Open navigation');
        toggle.innerHTML = '<i data-lucide="menu"></i>';
        header.insertBefore(toggle, nav);
        toggle.addEventListener('click', () => {
            nav.classList.toggle('nav-open');
            toggle.innerHTML = nav.classList.contains('nav-open')
                ? '<i data-lucide="x"></i>'
                : '<i data-lucide="menu"></i>';
            lucide.createIcons();
        });
        nav.querySelectorAll('a').forEach(link => link.addEventListener('click', () => nav.classList.remove('nav-open')));
    }

    // Highlight current page.
    const current = location.pathname.split('/').pop() || 'index.html';
    document.querySelectorAll('.navbar nav a').forEach(link => {
        const target = link.getAttribute('href');
        if (target && target.split('#')[0] === current) link.classList.add('active');
    });

    // Small reveal animation for sections.
    const revealItems = document.querySelectorAll('.section, .program-card, .event-large-card, .past-event-card, .benefit-card, .value-card, .donation-impact-card, .transparency-card, .gallery-card, .contact-detail');
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08 });
        revealItems.forEach(item => item.classList.add('reveal'));
        revealItems.forEach(item => observer.observe(item));
    }

    // Donation amount buttons.
    const amountButtons = document.querySelectorAll('.amount-button');
    const amountInput = document.querySelector('input[placeholder*="Enter amount"]');
    amountButtons.forEach(button => {
        button.addEventListener('click', () => {
            amountButtons.forEach(b => b.classList.remove('selected'));
            button.classList.add('selected');
            if (amountInput) amountInput.value = button.textContent.replace(/[^0-9]/g, '');
        });
    });

    // Frontend-only form feedback. No data is sent anywhere.
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', event => {
            event.preventDefault();
            let message = form.querySelector('.form-success');
            if (!message) {
                message = document.createElement('p');
                message.className = 'form-success';
                form.appendChild(message);
            }
            if (form.classList.contains('volunteer-form')) {
                message.textContent = 'Thank you! Your volunteer application has been recorded for this demo.';
            } else if (form.closest('.donation-card')) {
                message.textContent = 'Thank you! This donation flow is a demo and no payment has been processed.';
            } else {
                message.textContent = 'Thank you! Your message has been recorded for this demo.';
            }
            message.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        });
    });
});
