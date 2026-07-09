// HistoMedic - Main Javascript Interactivity

// 0. Preloader and Page Transition Controller (Run immediately to catch load event)
(function() {
    const preloader = document.getElementById('preloader');
    if (preloader) {
        const hidePreloader = () => {
            setTimeout(() => {
                preloader.classList.add('preloader-hidden');
                document.body.classList.remove('loading-active');
            }, 300);
        };

        // Hide preloader when page is loaded
        if (document.readyState === 'complete') {
            hidePreloader();
        } else {
            window.addEventListener('load', hidePreloader);
        }

        // Prevent stuck loader on back/forward cache restore
        window.addEventListener('pageshow', (event) => {
            if (event.persisted) {
                preloader.classList.add('preloader-hidden');
                preloader.classList.remove('preloader-visible');
                document.body.classList.remove('loading-active');
            }
        });
    }
})();

document.addEventListener('DOMContentLoaded', () => {
    
    // Page transition link interception
    document.body.addEventListener('click', (e) => {
        const link = e.target.closest('a');
        if (!link) return;

        const href = link.getAttribute('href');
        const target = link.getAttribute('target');
        
        // Intercept internal page navigation links (exclude hash, empty, or external links)
        if (href && 
            (href.startsWith('index.php?route=') || href === 'index.php' || href.startsWith('index.php?')) && 
            (!target || target === '_self') && 
            !href.includes('#') &&
            !link.classList.contains('no-loader')) {
            
            // Left click only, with no modifier keys
            if (e.button === 0 && !e.ctrlKey && !e.shiftKey && !e.metaKey && !e.altKey) {
                e.preventDefault();
                
                const preloader = document.getElementById('preloader');
                if (preloader) {
                    document.body.classList.add('loading-active');
                    preloader.classList.remove('preloader-hidden');
                    preloader.classList.add('preloader-visible');
                }
                
                setTimeout(() => {
                    window.location.href = href;
                }, 250);
            }
        }
    });
    
    // 1. Mobile Menu Navigation Toggle
    const navToggle = document.getElementById('navToggle');
    const navMenu = document.getElementById('navMenu');

    if (navToggle && navMenu) {
        navToggle.addEventListener('click', () => {
            navMenu.classList.toggle('open');
            const icon = navToggle.querySelector('i');
            if (navMenu.classList.contains('open')) {
                icon.className = 'fa-solid fa-xmark';
            } else {
                icon.className = 'fa-solid fa-bars';
            }
        });

        // Close menu when clicking outside or on a link
        document.addEventListener('click', (e) => {
            if (!navToggle.contains(e.target) && !navMenu.contains(e.target)) {
                navMenu.classList.remove('open');
                navToggle.querySelector('i').className = 'fa-solid fa-bars';
            }
        });

        navMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                navMenu.classList.remove('open');
                navToggle.querySelector('i').className = 'fa-solid fa-bars';
            });
        });
    }

    // 2. Sticky Header and Back to Top scroll behavior
    const mainHeader = document.querySelector('.main-header');
    const backToTop = document.getElementById('backToTop');

    window.addEventListener('scroll', () => {
        const scrollPos = window.scrollY;
        
        // Sticky Header effect
        if (scrollPos > 50) {
            mainHeader.style.padding = '10px 0';
            mainHeader.style.boxShadow = '0 4px 20px rgba(15, 23, 42, 0.08)';
        } else {
            mainHeader.style.padding = '16px 0';
            mainHeader.style.boxShadow = 'none';
        }

        // Back to Top button show/hide
        if (scrollPos > 500) {
            backToTop.classList.add('show');
        } else {
            backToTop.classList.remove('show');
        }
    });

    // 3. Scroll Reveal Animation (Intersection Observer)
    const revealElements = document.querySelectorAll('.reveal');
    
    if ('IntersectionObserver' in window && revealElements.length > 0) {
        const observerOptions = {
            root: null,
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                    // Stop observing once triggered
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        revealElements.forEach(el => observer.observe(el));
    } else {
        // Fallback for older browsers
        revealElements.forEach(el => el.classList.add('active'));
    }

    // 4. Module Tabs Switching System
    const tabButtons = document.querySelectorAll('#modulesTabs .tab-btn');
    const tabPanes = document.querySelectorAll('.tabs-content .tab-pane');

    if (tabButtons.length > 0) {
        tabButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                const target = btn.dataset.target;

                // Remove active classes
                tabButtons.forEach(b => b.classList.remove('active'));
                tabPanes.forEach(pane => pane.classList.remove('active'));

                // Add active class to clicked button and target pane
                btn.classList.add('active');
                const activePane = document.getElementById(target);
                if (activePane) {
                    activePane.classList.add('active');
                }
            });
        });
    }

    // 5. FAQ Accordion Toggle
    const faqQuestions = document.querySelectorAll('.faq-question');

    if (faqQuestions.length > 0) {
        faqQuestions.forEach(question => {
            question.addEventListener('click', () => {
                const faqItem = question.parentElement;
                const answer = faqItem.querySelector('.faq-answer');
                
                // Toggle active class on item
                faqItem.classList.toggle('active');

                if (faqItem.classList.contains('active')) {
                    answer.style.maxHeight = answer.scrollHeight + 'px';
                } else {
                    answer.style.maxHeight = '0';
                }

                // Close other FAQ items
                faqQuestions.forEach(otherQuestion => {
                    const otherItem = otherQuestion.parentElement;
                    if (otherItem !== faqItem && otherItem.classList.contains('active')) {
                        otherItem.classList.remove('active');
                        otherItem.querySelector('.faq-answer').style.maxHeight = '0';
                    }
                });
            });
        });
    }

    // 6. Smooth anchor scrolling offset
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href === '#') return;
            
            const targetElement = document.querySelector(href);
            if (targetElement) {
                e.preventDefault();
                const headerOffset = 80;
                const elementPosition = targetElement.getBoundingClientRect().top;
                const offsetPosition = elementPosition + window.scrollY - headerOffset;

                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });

    // 7. Video Button / Demo modal simulation
    const playVideoBtn = document.getElementById('playVideoBtn');
    if (playVideoBtn) {
        playVideoBtn.addEventListener('click', (e) => {
            e.preventDefault();
            // Show dynamic alert that explains video
            showToast('Mostrando video de HistoMedic (Demostración de 3 minutos).', 'success');
        });
    }
});

// 8. Interactive Dashboard Mockup Controller (Global Functions)
function toggleMockupData(period) {
    const kpiCamas = document.getElementById('kpiCamas');
    const kpiPacientes = document.getElementById('kpiPacientes');
    const kpiQuirofano = document.getElementById('kpiQuirofano');
    
    // Toggle active state in buttons
    const buttons = document.querySelectorAll('.chart-toggle-btn');
    buttons.forEach(btn => btn.classList.remove('active'));
    
    // Target button clicked
    const clickedBtn = event.currentTarget;
    if (clickedBtn) {
        clickedBtn.classList.add('active');
    }

    // Bar chart fill elements
    const bar1 = document.getElementById('bar1');
    const bar2 = document.getElementById('bar2');
    const bar3 = document.getElementById('bar3');
    const bar4 = document.getElementById('bar4');
    const bar5 = document.getElementById('bar5');
    const bar6 = document.getElementById('bar6');
    const bar7 = document.getElementById('bar7');

    if (period === 'semana') {
        kpiCamas.textContent = '38/50';
        kpiPacientes.textContent = '142';
        kpiQuirofano.textContent = '85%';

        bar1.style.height = '65%';
        bar2.style.height = '80%';
        bar3.style.height = '95%';
        bar4.style.height = '70%';
        bar5.style.height = '85%';
        bar6.style.height = '40%';
        bar7.style.height = '30%';
    } else {
        kpiCamas.textContent = '42/50';
        kpiPacientes.textContent = '198';
        kpiQuirofano.textContent = '92%';

        bar1.style.height = '90%';
        bar2.style.height = '75%';
        bar3.style.height = '85%';
        bar4.style.height = '92%';
        bar5.style.height = '98%';
        bar6.style.height = '60%';
        bar7.style.height = '50%';
    }
}

// Global Toast function for simple notifications
function showToast(message, type = 'success') {
    const toastContainer = document.getElementById('toastContainer');
    if (!toastContainer) return;

    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    
    const iconClass = type === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation';
    
    toast.innerHTML = `
        <i class="fa-solid ${iconClass} toast-icon"></i>
        <div class="toast-message">${message}</div>
    `;

    toastContainer.appendChild(toast);

    // Trigger reveal transition
    setTimeout(() => {
        toast.classList.add('show');
    }, 10);

    // Auto remove
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => {
            toast.remove();
        }, 400);
    }, 4000);
}
