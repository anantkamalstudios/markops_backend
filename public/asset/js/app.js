document.addEventListener('DOMContentLoaded', () => {
    // Handle form submissions with loading spinners
    const forms = document.querySelectorAll('#competitorForm, #adsFilterForm, #benchmarkForm, #reportForm, #loginForm, #registerForm');
    forms.forEach(form => {
        form.addEventListener('submit', (e) => {
            const submitBtn = form.querySelector('button[type="submit"]');
            const spinner = submitBtn.querySelector('.spinner-border');
            if (submitBtn && spinner) {
                submitBtn.disabled = true;
                spinner.classList.remove('d-none');
                setTimeout(() => {
                    submitBtn.disabled = false;
                    spinner.classList.add('d-none');
                }, 1000);
            }
        });
    });

    // Client-side validation
    const inputs = document.querySelectorAll('input[required]');
    inputs.forEach(input => {
        input.addEventListener('input', () => {
            if (input.value.trim() === '') {
                input.classList.add('is-invalid');
            } else {
                input.classList.remove('is-invalid');
            }
        });
    });

    // Handle connect buttons
    const connectButtons = document.querySelectorAll('.connect-btn');
    connectButtons.forEach(btn => {
        btn.addEventListener('click', (e) => {
            if (!btn.classList.contains('disabled')) {
                const spinner = btn.querySelector('.spinner-border');
                if (spinner) {
                    spinner.classList.remove('d-none');
                    btn.classList.add('disabled');
                    setTimeout(() => {
                        spinner.classList.add('d-none');
                    }, 2000);
                }
            }
        });
    });

    // Animate elements on scroll
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate__animated', 'animate__fadeInUp');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.animate__animated').forEach(el => observer.observe(el));
});

