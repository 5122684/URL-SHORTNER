// ============================================
// LinkShort - Main JavaScript
// ============================================

// Smooth Scroll Behavior
document.addEventListener('DOMContentLoaded', () => {
    // Navbar Toggle
    const navToggle = document.getElementById('navToggle');
    const navLinks = document.getElementById('navLinks');
    
    if (navToggle) {
        navToggle.addEventListener('click', () => {
            navLinks.classList.toggle('active');
        });
    }

    // Copy to Clipboard
    const copyButtons = document.querySelectorAll('[data-copy]');
    copyButtons.forEach(button => {
        button.addEventListener('click', () => {
            const text = button.dataset.copy;
            navigator.clipboard.writeText(text).then(() => {
                const originalText = button.textContent;
                button.textContent = '✓ Copied!';
                button.style.background = 'linear-gradient(135deg, #10b981 0%, #059669 100%)';
                
                setTimeout(() => {
                    button.textContent = originalText;
                    button.style.background = '';
                }, 2000);
            }).catch(() => {
                alert('Failed to copy to clipboard');
            });
        });
    });

    // Form Validation Animation
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', (e) => {
            const inputs = form.querySelectorAll('input[required], textarea[required]');
            let isValid = true;

            inputs.forEach(input => {
                if (!input.value.trim()) {
                    input.style.animation = 'pulse 0.5s ease-in-out';
                    isValid = false;
                }
            });

            if (!isValid) {
                e.preventDefault();
            }
        });
    });

    // Animate elements on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -100px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.animation = entry.target.dataset.animation || 'slideUp 0.6s ease-out';
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    // Observe elements with animation-trigger class
    document.querySelectorAll('.animation-trigger').forEach(el => {
        observer.observe(el);
    });

    // Input Focus Effects
    const inputs = document.querySelectorAll('input, textarea');
    inputs.forEach(input => {
        input.addEventListener('focus', () => {
            input.parentElement.style.transform = 'scale(1.01)';
        });

        input.addEventListener('blur', () => {
            input.parentElement.style.transform = 'scale(1)';
        });
    });

    // Feature Icons Animation
    const featureIcons = document.querySelectorAll('.feature-icon');
    featureIcons.forEach((icon, index) => {
        icon.style.animationDelay = `${index * 0.2}s`;
    });

    // Stats Counter Animation
    const stats = document.querySelectorAll('.stat-value');
    stats.forEach(stat => {
        const finalValue = parseInt(stat.textContent);
        const element = stat;
        
        const observer = new IntersectionObserver((entries) => {
            if (entries[0].isIntersecting) {
                animateCounter(element, 0, finalValue, 1500);
                observer.unobserve(element);
            }
        });
        
        observer.observe(stat);
    });

    // Counter Animation Function
    function animateCounter(element, start, end, duration) {
        const range = end - start;
        const increment = range / (duration / 16);
        let current = start;

        const timer = setInterval(() => {
            current += increment;
            if (current >= end) {
                element.textContent = end;
                clearInterval(timer);
            } else {
                element.textContent = Math.floor(current);
            }
        }, 16);
    }

    // Link Item Hover Effect
    const linkItems = document.querySelectorAll('.link-item');
    linkItems.forEach(item => {
        item.addEventListener('mouseenter', () => {
            item.style.transform = 'translateX(4px)';
        });

        item.addEventListener('mouseleave', () => {
            item.style.transform = 'translateX(0)';
        });
    });

    // Button Ripple Effect
    const buttons = document.querySelectorAll('.btn-primary, .btn-copy, .btn-action');
    buttons.forEach(button => {
        button.addEventListener('click', (e) => {
            const ripple = document.createElement('span');
            const rect = button.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;

            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';
            ripple.classList.add('ripple');

            // Add ripple style if not already in CSS
            if (!document.querySelector('style[data-ripple]')) {
                const style = document.createElement('style');
                style.setAttribute('data-ripple', 'true');
                style.textContent = `
                    .ripple {
                        position: absolute;
                        border-radius: 50%;
                        background: rgba(255, 255, 255, 0.5);
                        transform: scale(0);
                        animation: rippleEffect 0.6s ease-out;
                        pointer-events: none;
                    }
                    @keyframes rippleEffect {
                        to {
                            transform: scale(4);
                            opacity: 0;
                        }
                    }
                `;
                document.head.appendChild(style);
            }

            button.appendChild(ripple);
            setTimeout(() => ripple.remove(), 600);
        });
    });

    // Add scroll spy for navbar
    const navItems = document.querySelectorAll('.navbar-links a');
    if (navItems.length > 0) {
        window.addEventListener('scroll', () => {
            navItems.forEach(item => {
                item.classList.remove('active');
            });
            
            const firstLink = navItems[0];
            if (firstLink) {
                firstLink.classList.add('active');
            }
        });
    }

    // Keyboard Shortcuts
    document.addEventListener('keydown', (e) => {
        // Ctrl/Cmd + K for focus on first input
        if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
            e.preventDefault();
            const firstInput = document.querySelector('input[type="url"], input[type="text"]');
            if (firstInput) {
                firstInput.focus();
                firstInput.select();
            }
        }
    });

    // Add Loading State Animation
    const copyResultInputs = document.querySelectorAll('.result-display input');
    copyResultInputs.forEach(input => {
        if (input.value) {
            input.select();
        }
    });
});

// Performance: Lazy Load Background Images
document.addEventListener('DOMContentLoaded', () => {
    if ('IntersectionObserver' in window) {
        const lazyElements = document.querySelectorAll('[data-lazy-bg]');
        
        const lazyObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.backgroundImage = `url(${entry.target.dataset.lazyBg})`;
                    observer.unobserve(entry.target);
                }
            });
        });
        
        lazyElements.forEach(el => lazyObserver.observe(el));
    }
});

// Add touch support for mobile
document.addEventListener('touchstart', () => {
    document.body.classList.add('touch-device');
}, {passive: true});

// Prevent Double Click
let lastClickTime = 0;
document.addEventListener('click', (e) => {
    const currentTime = new Date().time;
    if (currentTime - lastClickTime < 300) {
        e.preventDefault();
    }
    lastClickTime = currentTime;
}, true);

console.log('LinkShort - Frontend loaded successfully! 🚀');
