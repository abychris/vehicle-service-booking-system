// ============================================
// VehServ - Main JavaScript
// ============================================

document.addEventListener('DOMContentLoaded', function () {

    // ---- Auto-dismiss alerts ----
    setTimeout(() => {
        document.querySelectorAll('.alert-dismissible').forEach(alert => {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            bsAlert.close();
        });
    }, 4000);

    // ---- Navbar scroll effect ----
    const navbar = document.getElementById('mainNav');
    if (navbar) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    }

    // ---- Confirm delete ----
    document.querySelectorAll('.btn-delete').forEach(btn => {
        btn.addEventListener('click', function (e) {
            if (!confirm('Are you sure you want to delete this? This action cannot be undone.')) {
                e.preventDefault();
            }
        });
    });

    // ---- Service selection in booking ----
    const serviceCheckboxes = document.querySelectorAll('.service-checkbox');
    const totalAmountEl = document.getElementById('totalAmount');

    if (serviceCheckboxes.length && totalAmountEl) {
        function updateTotal() {
            let total = 0;
            serviceCheckboxes.forEach(cb => {
                if (cb.checked) total += parseFloat(cb.dataset.price);
            });
            totalAmountEl.textContent = '₹' + total.toFixed(2);
        }

        serviceCheckboxes.forEach(cb => {
            cb.addEventListener('change', updateTotal);
        });

        updateTotal();
    }

    // ---- Admin sidebar toggle ----
    const sidebarToggle = document.getElementById('sidebarToggle');
    const adminSidebar = document.querySelector('.admin-sidebar');

    if (sidebarToggle && adminSidebar) {
        sidebarToggle.addEventListener('click', () => {
            adminSidebar.classList.toggle('show');
        });
    }

    // ---- Star rating ----
    const stars = document.querySelectorAll('.star-rating i');
    const ratingInput = document.getElementById('ratingInput');

    if (stars.length && ratingInput) {
        stars.forEach((star, index) => {
            star.addEventListener('click', () => {
                ratingInput.value = index + 1;
                stars.forEach((s, i) => {
                    s.classList.toggle('fas', i <= index);
                    s.classList.toggle('far', i > index);
                    s.style.color = i <= index ? '#f4a020' : '#dee2e6';
                });
            });

            star.addEventListener('mouseenter', () => {
                stars.forEach((s, i) => {
                    s.style.color = i <= index ? '#f4a020' : '#dee2e6';
                });
            });

            star.addEventListener('mouseleave', () => {
                const val = parseInt(ratingInput.value || 0);
                stars.forEach((s, i) => {
                    s.style.color = i < val ? '#f4a020' : '#dee2e6';
                });
            });
        });
    }

    // ---- Counter animation ----
    const counters = document.querySelectorAll('.counter-num');
    const observerOptions = { threshold: 0.5 };

    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const target = parseInt(entry.target.dataset.target);
                let count = 0;
                const speed = target / 60;
                const timer = setInterval(() => {
                    count += Math.ceil(speed);
                    if (count >= target) {
                        count = target;
                        clearInterval(timer);
                    }
                    entry.target.textContent = count.toLocaleString();
                }, 30);
                counterObserver.unobserve(entry.target);
            }
        });
    }, observerOptions);

    counters.forEach(counter => counterObserver.observe(counter));

    // ---- Print booking ----
    document.getElementById('printBtn')?.addEventListener('click', () => window.print());

    // ---- Form validation ----
    const forms = document.querySelectorAll('.needs-validation');
    forms.forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });
});
