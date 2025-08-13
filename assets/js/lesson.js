// Lesson-specific JavaScript functionality

// Code execution functionality
document.addEventListener('DOMContentLoaded', function() {
    const runCodeBtn = document.querySelector('.run-code-btn');
    const codeEditor = document.getElementById('code-editor');
    const codeOutput = document.getElementById('code-output');

    if (runCodeBtn && codeEditor && codeOutput) {
        runCodeBtn.addEventListener('click', function() {
            const code = codeEditor.value;
            
            // Simulate PHP execution (in a real environment, this would be sent to a server)
            const result = simulatePHPExecution(code);
            
            codeOutput.innerHTML = `<span style="color: #10b981;">✓ Code executed successfully!</span><br><br>${result}`;
        });
    }
});

// Simulate PHP execution for demonstration purposes
function simulatePHPExecution(code) {
    // This is a simplified simulation - in a real environment, you'd need a PHP interpreter
    let output = '';
    
    // Check for common PHP patterns and simulate output
    if (code.includes('display_current_time')) {
        const now = new Date();
        output = `Current time: ${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-${String(now.getDate()).padStart(2, '0')} ${String(now.getHours()).padStart(2, '0')}:${String(now.getMinutes()).padStart(2, '0')}:${String(now.getSeconds()).padStart(2, '0')}`;
    } else if (code.includes('echo')) {
        // Extract text from echo statements
        const echoMatches = code.match(/echo\s+["']([^"']+)["']/g);
        if (echoMatches) {
            output = echoMatches.map(match => {
                const text = match.match(/echo\s+["']([^"']+)["']/)[1];
                return text;
            }).join('\n');
        }
    } else if (code.includes('function')) {
        output = 'Function defined successfully. Call the function to see output.';
    } else {
        output = 'Code parsed successfully. No output generated.';
    }
    
    return output || 'No output generated';
}

// Solution toggle functionality
document.addEventListener('DOMContentLoaded', function() {
    const showSolutionBtn = document.querySelector('.show-solution-btn');
    const solution = document.querySelector('.solution');

    if (showSolutionBtn && solution) {
        showSolutionBtn.addEventListener('click', function() {
            if (solution.style.display === 'none') {
                solution.style.display = 'block';
                showSolutionBtn.textContent = 'Hide Solution';
                showSolutionBtn.style.background = '#6b7280';
            } else {
                solution.style.display = 'none';
                showSolutionBtn.textContent = 'Show Solution';
                showSolutionBtn.style.background = '#7c3aed';
            }
        });
    }
});

// Progress tracking for lesson completion
document.addEventListener('DOMContentLoaded', function() {
    const currentLesson = getCurrentLessonNumber();
    if (currentLesson) {
        markLessonAsComplete(currentLesson);
    }
});

function getCurrentLessonNumber() {
    const path = window.location.pathname;
    const match = path.match(/lesson(\d+)\.html/);
    return match ? parseInt(match[1]) : null;
}

function markLessonAsComplete(lessonNumber) {
    let completedLessons = JSON.parse(localStorage.getItem('completedLessons')) || [];
    
    if (!completedLessons.includes(lessonNumber)) {
        completedLessons.push(lessonNumber);
        localStorage.setItem('completedLessons', JSON.stringify(completedLessons));
    }
    
    updateLessonProgress();
}

function updateLessonProgress() {
    const progressFill = document.querySelector('.progress-fill');
    if (progressFill) {
        progressFill.style.width = '100%';
    }
}

// Smooth scrolling for sidebar navigation
document.addEventListener('DOMContentLoaded', function() {
    const sidebarLinks = document.querySelectorAll('.sidebar-nav a');
    
    sidebarLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href').substring(1);
            const targetElement = document.getElementById(targetId);
            
            if (targetElement) {
                const offsetTop = targetElement.offsetTop - 100;
                window.scrollTo({
                    top: offsetTop,
                    behavior: 'smooth'
                });
            }
        });
    });
});

// Code syntax highlighting for dynamic content
function highlightCode() {
    if (typeof Prism !== 'undefined') {
        Prism.highlightAll();
    }
}

// Auto-save code editor content
document.addEventListener('DOMContentLoaded', function() {
    const codeEditor = document.getElementById('code-editor');
    if (codeEditor) {
        // Load saved content
        const savedCode = localStorage.getItem('lesson1_code');
        if (savedCode) {
            codeEditor.value = savedCode;
        }
        
        // Auto-save on input
        codeEditor.addEventListener('input', function() {
            localStorage.setItem('lesson1_code', this.value);
        });
    }
});

// Keyboard shortcuts for lesson navigation
document.addEventListener('keydown', function(e) {
    // Ctrl/Cmd + Enter to run code
    if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') {
        e.preventDefault();
        const runCodeBtn = document.querySelector('.run-code-btn');
        if (runCodeBtn) {
            runCodeBtn.click();
        }
    }
    
    // Ctrl/Cmd + S to show/hide solution
    if ((e.ctrlKey || e.metaKey) && e.key === 's') {
        e.preventDefault();
        const showSolutionBtn = document.querySelector('.show-solution-btn');
        if (showSolutionBtn) {
            showSolutionBtn.click();
        }
    }
});

// Copy code functionality
document.addEventListener('DOMContentLoaded', function() {
    const codeBlocks = document.querySelectorAll('.code-example pre');
    
    codeBlocks.forEach(block => {
        const copyBtn = document.createElement('button');
        copyBtn.className = 'copy-code-btn';
        copyBtn.innerHTML = '<i class="fas fa-copy"></i>';
        copyBtn.title = 'Copy code';
        
        block.style.position = 'relative';
        block.appendChild(copyBtn);
        
        copyBtn.addEventListener('click', function() {
            const code = block.textContent;
            navigator.clipboard.writeText(code).then(() => {
                copyBtn.innerHTML = '<i class="fas fa-check"></i>';
                copyBtn.style.background = '#10b981';
                setTimeout(() => {
                    copyBtn.innerHTML = '<i class="fas fa-copy"></i>';
                    copyBtn.style.background = '#6b7280';
                }, 2000);
            });
        });
    });
});

// Add copy button styles
const copyButtonStyles = `
    .copy-code-btn {
        position: absolute;
        top: 10px;
        right: 10px;
        background: #6b7280;
        color: white;
        border: none;
        padding: 5px 8px;
        border-radius: 4px;
        cursor: pointer;
        font-size: 0.8rem;
        transition: background-color 0.3s ease;
    }
    
    .copy-code-btn:hover {
        background: #4b5563;
    }
    
    .code-example pre {
        position: relative;
    }
`;

// Inject copy button styles
const copyStyleSheet = document.createElement('style');
copyStyleSheet.textContent = copyButtonStyles;
document.head.appendChild(copyStyleSheet);

// Reading progress indicator
document.addEventListener('DOMContentLoaded', function() {
    const progressBar = document.createElement('div');
    progressBar.className = 'reading-progress';
    progressBar.innerHTML = '<div class="reading-progress-fill"></div>';
    document.body.appendChild(progressBar);
    
    window.addEventListener('scroll', function() {
        const scrollTop = window.pageYOffset;
        const docHeight = document.body.offsetHeight - window.innerHeight;
        const scrollPercent = (scrollTop / docHeight) * 100;
        
        const progressFill = document.querySelector('.reading-progress-fill');
        if (progressFill) {
            progressFill.style.width = scrollPercent + '%';
        }
    });
});

// Add reading progress styles
const readingProgressStyles = `
    .reading-progress {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 3px;
        background: rgba(0, 0, 0, 0.1);
        z-index: 10000;
    }
    
    .reading-progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #2563eb, #7c3aed);
        width: 0%;
        transition: width 0.3s ease;
    }
`;

// Inject reading progress styles
const readingProgressStyleSheet = document.createElement('style');
readingProgressStyleSheet.textContent = readingProgressStyles;
document.head.appendChild(readingProgressStyleSheet);

// Lesson completion notification
function showCompletionNotification() {
    const notification = document.createElement('div');
    notification.className = 'completion-notification';
    notification.innerHTML = `
        <div class="notification-content">
            <i class="fas fa-check-circle"></i>
            <span>Lesson completed! Great job!</span>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.classList.add('show');
    }, 100);
    
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => {
            document.body.removeChild(notification);
        }, 300);
    }, 3000);
}

// Add completion notification styles
const notificationStyles = `
    .completion-notification {
        position: fixed;
        top: 20px;
        right: 20px;
        background: #10b981;
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 8px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        transform: translateX(100%);
        transition: transform 0.3s ease;
        z-index: 10000;
    }
    
    .completion-notification.show {
        transform: translateX(0);
    }
    
    .notification-content {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .notification-content i {
        font-size: 1.2rem;
    }
`;

// Inject notification styles
const notificationStyleSheet = document.createElement('style');
notificationStyleSheet.textContent = notificationStyles;
document.head.appendChild(notificationStyleSheet);

// Auto-complete for common WordPress functions
document.addEventListener('DOMContentLoaded', function() {
    const codeEditor = document.getElementById('code-editor');
    if (codeEditor) {
        const wordPressFunctions = [
            'get_bloginfo',
            'get_the_title',
            'get_the_content',
            'wp_get_current_user',
            'is_user_logged_in',
            'get_posts',
            'get_pages',
            'get_categories',
            'add_action',
            'add_filter'
        ];
        
        codeEditor.addEventListener('input', function(e) {
            const cursorPos = this.selectionStart;
            const text = this.value;
            const beforeCursor = text.substring(0, cursorPos);
            
            // Simple auto-complete for WordPress functions
            wordPressFunctions.forEach(func => {
                if (beforeCursor.endsWith(func.substring(0, func.length - 1))) {
                    // Could implement auto-complete here
                }
            });
        });
    }
});

// Initialize all lesson functionality
document.addEventListener('DOMContentLoaded', function() {
    highlightCode();
    
    // Show completion notification when reaching the end
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting && entry.target.classList.contains('lesson-navigation')) {
                showCompletionNotification();
                observer.unobserve(entry.target);
            }
        });
    });
    
    const lessonNavigation = document.querySelector('.lesson-navigation');
    if (lessonNavigation) {
        observer.observe(lessonNavigation);
    }
});
