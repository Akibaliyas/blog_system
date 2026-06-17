// ====================
// MOBILE MENU TOGGLE
// ====================

document.addEventListener('DOMContentLoaded', function() {
    // Add hamburger menu button to navbar
    const navbar = document.querySelector('.navbar');
    const navLinks = document.querySelector('.nav-links');
    
    if (navbar && navLinks && window.innerWidth <= 768) {
        // Check if menu button already exists
        if (!document.querySelector('.menu-btn')) {
            const menuBtn = document.createElement('div');
            menuBtn.className = 'menu-btn';
            menuBtn.innerHTML = '☰';
            menuBtn.setAttribute('aria-label', 'Toggle menu');
            menuBtn.setAttribute('role', 'button');
            
            // Insert menu button before nav-links
            navbar.insertBefore(menuBtn, navLinks);
            
            // Toggle menu
            menuBtn.addEventListener('click', function() {
                navLinks.classList.toggle('active');
                menuBtn.innerHTML = navLinks.classList.contains('active') ? '✕' : '☰';
            });
            
            // Close menu when clicking outside
            document.addEventListener('click', function(event) {
                if (!navbar.contains(event.target) && navLinks.classList.contains('active')) {
                    navLinks.classList.remove('active');
                    menuBtn.innerHTML = '☰';
                }
            });
        }
    }
    
    // Close menu when window is resized to desktop size
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
            if (navLinks) {
                navLinks.classList.remove('active');
                navLinks.style.display = 'flex';
            }
            const menuBtn = document.querySelector('.menu-btn');
            if (menuBtn) {
                menuBtn.style.display = 'none';
            }
        } else {
            const menuBtn = document.querySelector('.menu-btn');
            if (menuBtn) {
                menuBtn.style.display = 'block';
            }
            if (navLinks && !navLinks.classList.contains('active')) {
                navLinks.style.display = 'none';
            } else if (navLinks && navLinks.classList.contains('active')) {
                navLinks.style.display = 'flex';
            }
        }
    });
    
    // Trigger resize event on load
    window.dispatchEvent(new Event('resize'));
});

// ====================
// FORM VALIDATION
// ====================

// Add real-time validation to forms
const forms = document.querySelectorAll('form');
forms.forEach(form => {
    const inputs = form.querySelectorAll('input[required], textarea[required], select[required]');
    
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            validateField(this);
        });
        
        input.addEventListener('input', function() {
            if (this.classList.contains('error')) {
                validateField(this);
            }
        });
    });
    
    form.addEventListener('submit', function(e) {
        let isValid = true;
        
        inputs.forEach(input => {
            if (!validateField(input)) {
                isValid = false;
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            showAlert('Please fix all errors before submitting', 'error');
        }
    });
});

function validateField(field) {
    const value = field.value.trim();
    let isValid = true;
    let errorMessage = '';
    
    if (field.hasAttribute('required') && value === '') {
        isValid = false;
        errorMessage = 'This field is required';
    }
    
    if (field.type === 'email' && value !== '' && !isValidEmail(value)) {
        isValid = false;
        errorMessage = 'Please enter a valid email address';
    }
    
    if (field.type === 'password' && field.hasAttribute('minlength')) {
        const minLength = parseInt(field.getAttribute('minlength'));
        if (value !== '' && value.length < minLength) {
            isValid = false;
            errorMessage = `Password must be at least ${minLength} characters`;
        }
    }
    
    if (isValid) {
        field.classList.remove('error');
        field.style.borderColor = '#c6f6d5';
        removeErrorMessage(field);
    } else {
        field.classList.add('error');
        field.style.borderColor = '#f56565';
        showErrorMessage(field, errorMessage);
    }
    
    return isValid;
}

function isValidEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function showErrorMessage(field, message) {
    let errorDiv = field.parentElement.querySelector('.field-error');
    
    if (!errorDiv) {
        errorDiv = document.createElement('div');
        errorDiv.className = 'field-error';
        errorDiv.style.cssText = 'color: #f56565; font-size: 0.85rem; margin-top: 0.25rem;';
        field.parentElement.appendChild(errorDiv);
    }
    
    errorDiv.textContent = message;
}

function removeErrorMessage(field) {
    const errorDiv = field.parentElement.querySelector('.field-error');
    if (errorDiv) {
        errorDiv.remove();
    }
}

function showAlert(message, type = 'info') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.textContent = message;
    alertDiv.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        animation: slideIn 0.3s ease;
    `;
    
    document.body.appendChild(alertDiv);
    
    setTimeout(() => {
        alertDiv.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => alertDiv.remove(), 300);
    }, 3000);
}

// Add animation styles
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
    
    .field-error {
        font-size: 0.8rem;
        margin-top: 0.25rem;
    }
    
    input.error, textarea.error, select.error {
        border-color: #f56565 !important;
    }
`;
document.head.appendChild(style);

// ====================
// IMAGE LAZY LOADING
// ====================

// Lazy load images for better performance on mobile
const images = document.querySelectorAll('img[data-src]');

const imageObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            const img = entry.target;
            img.src = img.dataset.src;
            img.classList.add('loaded');
            observer.unobserve(img);
        }
    });
});

images.forEach(img => imageObserver.observe(img));

// ====================
// TOUCH FRIENDLY INTERACTIONS
// ====================

// Add active state for touch devices
const touchButtons = document.querySelectorAll('.btn, .card, .nav-links a');

touchButtons.forEach(button => {
    button.addEventListener('touchstart', function() {
        this.classList.add('touch-active');
    });
    
    button.addEventListener('touchend', function() {
        this.classList.remove('touch-active');
    });
});

// ====================
// RESPONSIVE TABLE WRAPPER
// ====================

// Wrap all tables in responsive container
const tables = document.querySelectorAll('table');
tables.forEach(table => {
    if (!table.parentElement.classList.contains('table-container')) {
        const wrapper = document.createElement('div');
        wrapper.className = 'table-container';
        table.parentNode.insertBefore(wrapper, table);
        wrapper.appendChild(table);
    }
});

// ====================
// SMOOTH SCROLL
// ====================

// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            e.preventDefault();
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// ====================
// BACK TO TOP BUTTON
// ====================

// Add back to top button for mobile
const backToTop = document.createElement('button');
backToTop.innerHTML = '↑';
backToTop.className = 'back-to-top';
backToTop.style.cssText = `
    position: fixed;
    bottom: 20px;
    right: 20px;
    width: 45px;
    height: 45px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    border: none;
    cursor: pointer;
    display: none;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.2);
    z-index: 999;
    transition: all 0.3s ease;
`;

document.body.appendChild(backToTop);

window.addEventListener('scroll', () => {
    if (window.scrollY > 300) {
        backToTop.style.display = 'flex';
    } else {
        backToTop.style.display = 'none';
    }
});

backToTop.addEventListener('click', () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
});

// ====================
// VIEWPORT HEIGHT FIX FOR MOBILE
// ====================

// Fix for 100vh on mobile browsers
function setVH() {
    let vh = window.innerHeight * 0.01;
    document.documentElement.style.setProperty('--vh', `${vh}px`);
}

setVH();
window.addEventListener('resize', setVH);

console.log('BlogSphere fully responsive system loaded!');