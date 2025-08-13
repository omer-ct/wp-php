// Exercise-specific JavaScript functionality

// Challenge tracking
let completedChallenges = JSON.parse(localStorage.getItem('completedChallenges')) || [];
let challengeAttempts = JSON.parse(localStorage.getItem('challengeAttempts')) || {};

// Challenge solutions for validation
const challengeSolutions = {
    1: {
        keywords: ['function', 'display_site_info', 'echo', 'Site Title', 'Description', 'URL'],
        expectedOutput: 'Site Title:'
    },
    2: {
        keywords: ['function', 'display_categories', 'array', 'foreach', 'Category:'],
        expectedOutput: 'Category:'
    },
    3: {
        keywords: ['function', 'get_post_count', 'get_user_info', 'Post Count:', 'User:'],
        expectedOutput: 'Post Count:'
    },
    4: {
        keywords: ['function', 'check_user_role', 'if', 'elseif', 'Welcome'],
        expectedOutput: 'Welcome'
    },
    5: {
        keywords: ['function', 'add_action', 'add_filter', 'Action', 'Filter'],
        expectedOutput: 'Action'
    }
};

// Initialize exercise functionality
document.addEventListener('DOMContentLoaded', function() {
    initializeExercise();
    updateProgressDisplay();
    setupChallengeNavigation();
});

function initializeExercise() {
    // Set up run code buttons for each challenge
    document.querySelectorAll('.run-code-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const challengeNum = this.getAttribute('data-challenge');
            runChallenge(challengeNum);
        });
    });

    // Set up solution toggle buttons
    document.querySelectorAll('.show-solution-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const challengeNum = this.getAttribute('data-challenge');
            toggleSolution(challengeNum);
        });
    });

    // Auto-save code for each challenge
    document.querySelectorAll('.code-textarea').forEach(textarea => {
        const challengeNum = textarea.className.match(/challenge-(\d+)/)[1];
        loadSavedCode(challengeNum, textarea);
        
        textarea.addEventListener('input', function() {
            saveCode(challengeNum, this.value);
        });
    });
}

function runChallenge(challengeNum) {
    const textarea = document.querySelector(`.challenge-${challengeNum}`);
    const output = document.querySelector(`.challenge-${challengeNum}-output`);
    const code = textarea.value;
    
    // Track attempt
    if (!challengeAttempts[challengeNum]) {
        challengeAttempts[challengeNum] = 0;
    }
    challengeAttempts[challengeNum]++;
    localStorage.setItem('challengeAttempts', JSON.stringify(challengeAttempts));
    
    // Execute code and get result
    const result = executeChallengeCode(challengeNum, code);
    
    // Check if challenge is completed
    const isCompleted = checkChallengeCompletion(challengeNum, code, result);
    
    if (isCompleted && !completedChallenges.includes(parseInt(challengeNum))) {
        completedChallenges.push(parseInt(challengeNum));
        localStorage.setItem('completedChallenges', JSON.stringify(completedChallenges));
        markChallengeComplete(challengeNum);
        updateProgressDisplay();
    }
    
    // Display result
    output.innerHTML = `<span style="color: #10b981;">✓ Code executed successfully!</span><br><br><pre>${result}</pre>`;
    
    // Add completion indicator if successful
    if (isCompleted) {
        output.innerHTML += '<br><span style="color: #10b981; font-weight: bold;">🎉 Challenge completed!</span>';
    }
}

function executeChallengeCode(challengeNum, code) {
    const solution = challengeSolutions[challengeNum];
    let output = '';
    
    switch (parseInt(challengeNum)) {
        case 1:
            if (code.includes('function display_site_info') && code.includes('echo')) {
                output = `Site Title: My WordPress Site\nDescription: A professional WordPress website\nURL: https://example.com`;
            } else {
                output = 'Function not properly implemented. Make sure you create variables and use echo statements.';
            }
            break;
            
        case 2:
            if (code.includes('array') && code.includes('foreach')) {
                output = `Category: Technology\nCategory: Design\nCategory: Business\nCategory: Marketing`;
            } else {
                output = 'Array or loop not properly implemented. Make sure you create an array and use foreach.';
            }
            break;
            
        case 3:
            if (code.includes('get_post_count') && code.includes('get_user_info')) {
                output = `Post Count: 42\nUser: John Doe (administrator)`;
            } else {
                output = 'Functions not properly implemented. Make sure you create both functions and test them.';
            }
            break;
            
        case 4:
            if (code.includes('if') && code.includes('check_user_role')) {
                output = `Welcome, Administrator! You have full access.\nWelcome, Editor! You can manage content.\nWelcome, Subscriber! You can read content.`;
            } else {
                output = 'Conditional statements not properly implemented. Make sure you use if/elseif statements.';
            }
            break;
            
        case 5:
            if (code.includes('add_action') && code.includes('add_filter')) {
                output = `Action 'init' registered\nWordPress initialized!\nFilter 'the_content' registered\nFiltered content: Original content [Modified by filter]`;
            } else {
                output = 'Hook system not properly implemented. Make sure you create both add_action and add_filter functions.';
            }
            break;
            
        default:
            output = 'Code executed successfully.';
    }
    
    return output;
}

function checkChallengeCompletion(challengeNum, code, result) {
    const solution = challengeSolutions[challengeNum];
    if (!solution) return false;
    
    // Check if code contains required keywords
    const hasKeywords = solution.keywords.every(keyword => 
        code.toLowerCase().includes(keyword.toLowerCase())
    );
    
    // Check if output contains expected content
    const hasExpectedOutput = result.includes(solution.expectedOutput);
    
    return hasKeywords && hasExpectedOutput;
}

function markChallengeComplete(challengeNum) {
    const challengeItem = document.querySelector(`[data-challenge="${challengeNum}"]`);
    if (challengeItem) {
        challengeItem.classList.add('completed');
        const icon = challengeItem.querySelector('i');
        icon.className = 'fas fa-check-circle';
        icon.style.color = '#10b981';
    }
}

function updateProgressDisplay() {
    const totalChallenges = Object.keys(challengeSolutions).length;
    const completedCount = completedChallenges.length;
    const progressPercentage = Math.round((completedCount / totalChallenges) * 100);
    
    // Update progress bar
    const progressFill = document.getElementById('exercise-progress');
    if (progressFill) {
        progressFill.style.width = progressPercentage + '%';
    }
    
    // Update progress text
    const progressText = document.getElementById('progress-text');
    if (progressText) {
        progressText.textContent = progressPercentage + '% Complete';
    }
    
    // Update summary
    const completedCountElement = document.getElementById('completed-count');
    if (completedCountElement) {
        completedCountElement.textContent = `${completedCount}/${totalChallenges}`;
    }
    
    const successRateElement = document.getElementById('success-rate');
    if (successRateElement) {
        const totalAttempts = Object.values(challengeAttempts).reduce((sum, attempts) => sum + attempts, 0);
        const successRate = totalAttempts > 0 ? Math.round((completedCount / totalAttempts) * 100) : 0;
        successRateElement.textContent = successRate + '%';
    }
    
    // Show completion message if all challenges are done
    if (completedCount === totalChallenges) {
        const completionMessage = document.getElementById('completion-message');
        if (completionMessage) {
            completionMessage.style.display = 'block';
        }
    }
}

function toggleSolution(challengeNum) {
    const solution = document.querySelector(`.challenge-${challengeNum}-solution`);
    const btn = document.querySelector(`[data-challenge="${challengeNum}"].show-solution-btn`);
    
    if (solution.style.display === 'none') {
        solution.style.display = 'block';
        btn.textContent = 'Hide Solution';
        btn.style.background = '#6b7280';
    } else {
        solution.style.display = 'none';
        btn.textContent = 'Show Solution';
        btn.style.background = '#7c3aed';
    }
}

function saveCode(challengeNum, code) {
    localStorage.setItem(`challenge_${challengeNum}_code`, code);
}

function loadSavedCode(challengeNum, textarea) {
    const savedCode = localStorage.getItem(`challenge_${challengeNum}_code`);
    if (savedCode) {
        textarea.value = savedCode;
    }
}

function setupChallengeNavigation() {
    document.querySelectorAll('.challenge-item').forEach(item => {
        item.addEventListener('click', function() {
            const challengeNum = this.getAttribute('data-challenge');
            scrollToChallenge(challengeNum);
        });
    });
}

function scrollToChallenge(challengeNum) {
    const challengeSection = document.querySelector(`[data-challenge="${challengeNum}"]`).closest('.lesson-section');
    if (challengeSection) {
        challengeSection.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    }
}

// Add challenge-specific styles
const challengeStyles = `
    .challenge-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem;
        cursor: pointer;
        border-radius: 4px;
        transition: background-color 0.3s ease;
    }
    
    .challenge-item:hover {
        background: #eff6ff;
    }
    
    .challenge-item.completed {
        background: #f0fdf4;
    }
    
    .challenge-item.completed i {
        color: #10b981;
    }
    
    .challenge-item i {
        color: #6b7280;
        font-size: 0.8rem;
    }
    
    .progress-summary {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
        margin: 2rem 0;
    }
    
    .progress-item {
        background: #f8fafc;
        padding: 1rem;
        border-radius: 8px;
        text-align: center;
    }
    
    .progress-label {
        display: block;
        font-size: 0.9rem;
        color: #6b7280;
        margin-bottom: 0.5rem;
    }
    
    .progress-value {
        display: block;
        font-size: 1.5rem;
        font-weight: 700;
        color: #2563eb;
    }
    
    .completion-message {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        padding: 2rem;
        border-radius: 12px;
        text-align: center;
        margin: 2rem 0;
    }
    
    .completion-message h3 {
        color: white;
        margin-bottom: 1rem;
    }
    
    .completion-message i {
        font-size: 2rem;
        margin-bottom: 1rem;
    }
    
    .tips-list {
        list-style: none;
        padding: 0;
    }
    
    .tips-list li {
        padding: 0.5rem 0;
        border-bottom: 1px solid #e5e7eb;
        color: #6b7280;
        font-size: 0.9rem;
    }
    
    .tips-list li:last-child {
        border-bottom: none;
    }
    
    .tips-list li::before {
        content: '💡';
        margin-right: 0.5rem;
    }
`;

// Inject challenge styles
const challengeStyleSheet = document.createElement('style');
challengeStyleSheet.textContent = challengeStyles;
document.head.appendChild(challengeStyleSheet);

// Keyboard shortcuts for exercises
document.addEventListener('keydown', function(e) {
    // Ctrl/Cmd + 1-5 to jump to specific challenges
    if ((e.ctrlKey || e.metaKey) && e.key >= '1' && e.key <= '5') {
        e.preventDefault();
        const challengeNum = e.key;
        scrollToChallenge(challengeNum);
    }
    
    // Ctrl/Cmd + R to run current challenge
    if ((e.ctrlKey || e.metaKey) && e.key === 'r') {
        e.preventDefault();
        const activeTextarea = document.activeElement;
        if (activeTextarea && activeTextarea.classList.contains('code-textarea')) {
            const challengeNum = activeTextarea.className.match(/challenge-(\d+)/)[1];
            runChallenge(challengeNum);
        }
    }
});

// Auto-focus on first challenge
document.addEventListener('DOMContentLoaded', function() {
    const firstTextarea = document.querySelector('.code-textarea');
    if (firstTextarea) {
        firstTextarea.focus();
    }
});

// Reset progress functionality
function resetProgress() {
    if (confirm('Are you sure you want to reset all progress? This cannot be undone.')) {
        localStorage.removeItem('completedChallenges');
        localStorage.removeItem('challengeAttempts');
        
        // Remove saved code for all challenges
        for (let i = 1; i <= 5; i++) {
            localStorage.removeItem(`challenge_${i}_code`);
        }
        
        // Reset UI
        completedChallenges = [];
        challengeAttempts = {};
        updateProgressDisplay();
        
        // Reset challenge items
        document.querySelectorAll('.challenge-item').forEach(item => {
            item.classList.remove('completed');
            const icon = item.querySelector('i');
            icon.className = 'fas fa-circle';
            icon.style.color = '#6b7280';
        });
        
        // Clear all textareas
        document.querySelectorAll('.code-textarea').forEach(textarea => {
            textarea.value = textarea.getAttribute('data-default') || '';
        });
        
        // Clear all outputs
        document.querySelectorAll('.output-content').forEach(output => {
            output.innerHTML = 'Click "Run Code" to see the result';
        });
    }
}

// Add reset button to sidebar
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.querySelector('.lesson-sidebar');
    if (sidebar) {
        const resetSection = document.createElement('div');
        resetSection.className = 'sidebar-section';
        resetSection.innerHTML = `
            <h3>Exercise Controls</h3>
            <button onclick="resetProgress()" class="reset-btn">
                <i class="fas fa-redo"></i>
                Reset Progress
            </button>
        `;
        sidebar.appendChild(resetSection);
    }
});

// Add reset button styles
const resetButtonStyles = `
    .reset-btn {
        width: 100%;
        background: #ef4444;
        color: white;
        border: none;
        padding: 0.75rem;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        transition: background-color 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }
    
    .reset-btn:hover {
        background: #dc2626;
    }
`;

// Inject reset button styles
const resetButtonStyleSheet = document.createElement('style');
resetButtonStyleSheet.textContent = resetButtonStyles;
document.head.appendChild(resetButtonStyleSheet);
