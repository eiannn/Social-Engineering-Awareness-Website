// Dark/Light Mode Toggle
document.addEventListener('DOMContentLoaded', function() {
    const modeToggle = document.getElementById('modeToggle');
    const body = document.body;
    
    // Check for saved theme preference or default to light
    const currentTheme = localStorage.getItem('theme') || 'light';
    
    // Apply the saved theme
    if (currentTheme === 'dark') {
        body.classList.add('dark-mode');
        modeToggle.innerHTML = '<i class="fas fa-sun"></i>';
    } else {
        body.classList.remove('dark-mode');
        modeToggle.innerHTML = '<i class="fas fa-moon"></i>';
    }
    
    // Toggle theme on button click
    modeToggle.addEventListener('click', function() {
        body.classList.toggle('dark-mode');
        
        if (body.classList.contains('dark-mode')) {
            localStorage.setItem('theme', 'dark');
            modeToggle.innerHTML = '<i class="fas fa-sun"></i>';
        } else {
            localStorage.setItem('theme', 'light');
            modeToggle.innerHTML = '<i class="fas fa-moon"></i>';
        }
    });
    
    // Navigation
    const navLinks = document.querySelectorAll('.nav-link');
    const sections = document.querySelectorAll('section');
    
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href').substring(1);
            
            // Hide all sections
            sections.forEach(section => {
                section.classList.add('d-none');
            });
            
            // Show target section
            document.getElementById(targetId).classList.remove('d-none');
            
            // Update active nav link
            navLinks.forEach(navLink => {
                navLink.classList.remove('active');
            });
            this.classList.add('active');
        });
    });
    
    // Phishing Demo Form
    const phishingForm = document.getElementById('phishingForm');
    if (phishingForm) {
        phishingForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            
            // Simple validation for demonstration
            let hasError = false;
            
            if (!username) {
                document.getElementById('usernameError').classList.remove('d-none');
                hasError = true;
            } else {
                document.getElementById('usernameError').classList.add('d-none');
            }
            
            if (!password) {
                document.getElementById('passwordError').classList.remove('d-none');
                hasError = true;
            } else {
                document.getElementById('passwordError').classList.add('d-none');
            }
            
            if (!hasError) {
                // In a real educational demo, you would show what happens in a phishing attack
                alert('This is a demonstration. In a real phishing attack, your credentials would now be stolen. Always verify the legitimacy of login pages before entering information.');
                
                // Reset form
                phishingForm.reset();
            }
        });
    }
    
    // Quiz Functionality
    const quizOptions = document.querySelectorAll('.quiz-option');
    const checkAnswersBtn = document.getElementById('checkAnswers');
    const resetQuizBtn = document.getElementById('resetQuiz');
    const quizScore = document.getElementById('quizScore');
    const scoreValue = document.getElementById('scoreValue');
    const scoreFeedback = document.getElementById('scoreFeedback');
    
    if (quizOptions.length > 0) {
        quizOptions.forEach(option => {
            option.addEventListener('click', function() {
                // Remove selected class from all options in this question
                const parentOptions = this.parentElement.querySelectorAll('.quiz-option');
                parentOptions.forEach(opt => {
                    opt.classList.remove('selected');
                });
                
                // Add selected class to clicked option
                this.classList.add('selected');
            });
        });
        
        checkAnswersBtn.addEventListener('click', function() {
            let correctAnswers = 0;
            const questions = document.querySelectorAll('.quiz-question');
            
            questions.forEach(question => {
                const selectedOption = question.querySelector('.quiz-option.selected');
                const feedback = question.querySelector('.quiz-feedback');
                
                if (selectedOption) {
                    const isCorrect = selectedOption.getAttribute('data-correct') === 'true';
                    
                    // Show feedback
                    feedback.classList.remove('d-none');
                    
                    if (isCorrect) {
                        selectedOption.classList.add('correct');
                        feedback.querySelector('.alert-success').classList.remove('d-none');
                        feedback.querySelector('.alert-danger').classList.add('d-none');
                        correctAnswers++;
                    } else {
                        selectedOption.classList.add('incorrect');
                        feedback.querySelector('.alert-success').classList.add('d-none');
                        feedback.querySelector('.alert-danger').classList.remove('d-none');
                        
                        // Highlight correct answer
                        const correctOption = question.querySelector('.quiz-option[data-correct="true"]');
                        correctOption.classList.add('correct');
                    }
                }
            });
            
            // Show score
            scoreValue.textContent = correctAnswers;
            quizScore.classList.remove('d-none');
            
            // Provide feedback based on score
            if (correctAnswers === 3) {
                scoreFeedback.textContent = "Excellent! You have a strong understanding of social engineering threats.";
                scoreFeedback.className = "text-success";
            } else if (correctAnswers === 2) {
                scoreFeedback.textContent = "Good job! You're aware of most social engineering tactics but there's room for improvement.";
                scoreFeedback.className = "text-warning";
            } else {
                scoreFeedback.textContent = "It's important to learn more about social engineering. Review the awareness section and try again.";
                scoreFeedback.className = "text-danger";
            }
        });
        
        resetQuizBtn.addEventListener('click', function() {
            // Reset all quiz options
            quizOptions.forEach(option => {
                option.classList.remove('selected', 'correct', 'incorrect');
            });
            
            // Hide all feedback
            document.querySelectorAll('.quiz-feedback').forEach(feedback => {
                feedback.classList.add('d-none');
            });
            
            // Hide score
            quizScore.classList.add('d-none');
        });
    }
});