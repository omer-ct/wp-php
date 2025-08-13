// Mobile Navigation Toggle
const hamburger = document.querySelector('.hamburger');
const navMenu = document.querySelector('.nav-menu');

hamburger.addEventListener('click', () => {
    hamburger.classList.toggle('active');
    navMenu.classList.toggle('active');
});

// Close mobile menu when clicking on a link
document.querySelectorAll('.nav-link').forEach(n => n.addEventListener('click', () => {
    hamburger.classList.remove('active');
    navMenu.classList.remove('active');
}));

// Smooth scrolling for navigation links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Navbar background change on scroll
window.addEventListener('scroll', () => {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 100) {
        navbar.style.background = 'rgba(255, 255, 255, 0.98)';
        navbar.style.boxShadow = '0 2px 20px rgba(0, 0, 0, 0.15)';
    } else {
        navbar.style.background = 'rgba(255, 255, 255, 0.95)';
        navbar.style.boxShadow = '0 2px 20px rgba(0, 0, 0, 0.1)';
    }
});

// Intersection Observer for animations
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

// Observe all lesson cards, exercise cards, and resource cards
document.addEventListener('DOMContentLoaded', () => {
    const animatedElements = document.querySelectorAll('.lesson-card, .exercise-card, .resource-card');
    animatedElements.forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
    });
});

// Progress tracking for lessons
let completedLessons = JSON.parse(localStorage.getItem('completedLessons')) || [];

function markLessonComplete(lessonId) {
    if (!completedLessons.includes(lessonId)) {
        completedLessons.push(lessonId);
        localStorage.setItem('completedLessons', JSON.stringify(completedLessons));
        updateProgressUI();
    }
}

function updateProgressUI() {
    const totalLessons = document.querySelectorAll('.lesson-card').length;
    const progressPercentage = (completedLessons.length / totalLessons) * 100;
    
    // Update progress in hero stats
    const progressStat = document.querySelector('.stat-number');
    if (progressStat) {
        progressStat.textContent = Math.round(progressPercentage) + '%';
    }
    
    // Add completion indicators to lesson cards
    document.querySelectorAll('.lesson-card').forEach((card, index) => {
        const lessonId = index + 1;
        if (completedLessons.includes(lessonId)) {
            card.classList.add('completed');
            const checkmark = document.createElement('div');
            checkmark.className = 'completion-checkmark';
            checkmark.innerHTML = '<i class="fas fa-check"></i>';
            card.appendChild(checkmark);
        }
    });
}

// Initialize progress UI
document.addEventListener('DOMContentLoaded', () => {
    updateProgressUI();
});

// Add click handlers to lesson cards
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.lesson-card').forEach((card, index) => {
        card.addEventListener('click', (e) => {
            if (!e.target.closest('.lesson-link')) {
                const lessonId = index + 1;
                markLessonComplete(lessonId);
            }
        });
    });
});

// Search functionality for lessons
function createSearchFunctionality() {
    const searchInput = document.createElement('input');
    searchInput.type = 'text';
    searchInput.placeholder = 'Search lessons...';
    searchInput.className = 'lesson-search';
    
    const lessonsSection = document.querySelector('.lessons .container');
    const lessonsTitle = lessonsSection.querySelector('h2');
    
    // Insert search input after the title
    lessonsTitle.insertAdjacentElement('afterend', searchInput);
    
    searchInput.addEventListener('input', (e) => {
        const searchTerm = e.target.value.toLowerCase();
        const lessonCards = document.querySelectorAll('.lesson-card');
        
        lessonCards.forEach(card => {
            const title = card.querySelector('h3').textContent.toLowerCase();
            const description = card.querySelector('p').textContent.toLowerCase();
            
            if (title.includes(searchTerm) || description.includes(searchTerm)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });
}

// Initialize search functionality
document.addEventListener('DOMContentLoaded', () => {
    createSearchFunctionality();
});

// Add CSS for search input and completion indicators
const additionalStyles = `
    .lesson-search {
        width: 100%;
        max-width: 400px;
        padding: 12px 16px;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        font-size: 1rem;
        margin-bottom: 2rem;
        transition: border-color 0.3s ease;
    }
    
    .lesson-search:focus {
        outline: none;
        border-color: #2563eb;
    }
    
    .lesson-card.completed {
        border-color: #10b981;
    }
    
    .completion-checkmark {
        position: absolute;
        top: 1rem;
        right: 1rem;
        background: #10b981;
        color: white;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
    }
    
    .lesson-card.completed::before {
        background: linear-gradient(90deg, #10b981, #059669);
    }
`;

// Inject additional styles
const styleSheet = document.createElement('style');
styleSheet.textContent = additionalStyles;
document.head.appendChild(styleSheet);

// Keyboard shortcuts
document.addEventListener('keydown', (e) => {
    // Ctrl/Cmd + K to focus search
    if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
        e.preventDefault();
        const searchInput = document.querySelector('.lesson-search');
        if (searchInput) {
            searchInput.focus();
        }
    }
    
    // Escape to clear search
    if (e.key === 'Escape') {
        const searchInput = document.querySelector('.lesson-search');
        if (searchInput) {
            searchInput.value = '';
            searchInput.dispatchEvent(new Event('input'));
        }
    }
});

// Add loading animation for lesson cards
function addLoadingAnimation() {
    const lessonCards = document.querySelectorAll('.lesson-card');
    lessonCards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
    });
}

// Initialize loading animation
document.addEventListener('DOMContentLoaded', () => {
    addLoadingAnimation();
});

// Add tooltip functionality
function createTooltips() {
    const tooltipElements = document.querySelectorAll('[data-tooltip]');
    
    tooltipElements.forEach(element => {
        const tooltip = document.createElement('div');
        tooltip.className = 'tooltip';
        tooltip.textContent = element.getAttribute('data-tooltip');
        document.body.appendChild(tooltip);
        
        element.addEventListener('mouseenter', (e) => {
            const rect = element.getBoundingClientRect();
            tooltip.style.left = rect.left + (rect.width / 2) - (tooltip.offsetWidth / 2) + 'px';
            tooltip.style.top = rect.top - tooltip.offsetHeight - 10 + 'px';
            tooltip.style.opacity = '1';
        });
        
        element.addEventListener('mouseleave', () => {
            tooltip.style.opacity = '0';
        });
    });
}

// Add tooltip styles
const tooltipStyles = `
    .tooltip {
        position: fixed;
        background: #1f2937;
        color: white;
        padding: 8px 12px;
        border-radius: 6px;
        font-size: 0.875rem;
        pointer-events: none;
        opacity: 0;
        transition: opacity 0.3s ease;
        z-index: 10000;
        white-space: nowrap;
    }
    
    .tooltip::after {
        content: '';
        position: absolute;
        top: 100%;
        left: 50%;
        transform: translateX(-50%);
        border: 5px solid transparent;
        border-top-color: #1f2937;
    }
`;

// Inject tooltip styles
const tooltipStyleSheet = document.createElement('style');
tooltipStyleSheet.textContent = tooltipStyles;
document.head.appendChild(tooltipStyleSheet);

// Initialize tooltips
document.addEventListener('DOMContentLoaded', () => {
    createTooltips();
});

// Add scroll to top functionality
function createScrollToTop() {
    const scrollButton = document.createElement('button');
    scrollButton.innerHTML = '<i class="fas fa-arrow-up"></i>';
    scrollButton.className = 'scroll-to-top';
    document.body.appendChild(scrollButton);
    
    window.addEventListener('scroll', () => {
        if (window.scrollY > 500) {
            scrollButton.style.opacity = '1';
            scrollButton.style.pointerEvents = 'auto';
        } else {
            scrollButton.style.opacity = '0';
            scrollButton.style.pointerEvents = 'none';
        }
    });
    
    scrollButton.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
}

// Add scroll to top styles
const scrollToTopStyles = `
    .scroll-to-top {
        position: fixed;
        bottom: 2rem;
        right: 2rem;
        background: #2563eb;
        color: white;
        border: none;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        cursor: pointer;
        opacity: 0;
        pointer-events: none;
        transition: all 0.3s ease;
        z-index: 1000;
        box-shadow: 0 4px 20px rgba(37, 99, 235, 0.3);
    }
    
    .scroll-to-top:hover {
        background: #1d4ed8;
        transform: translateY(-2px);
    }
`;

// Inject scroll to top styles
const scrollToTopStyleSheet = document.createElement('style');
scrollToTopStyleSheet.textContent = scrollToTopStyles;
document.head.appendChild(scrollToTopStyleSheet);

// Initialize scroll to top
document.addEventListener('DOMContentLoaded', () => {
    createScrollToTop();
});
