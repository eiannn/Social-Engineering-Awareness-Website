<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SecureMind - Social Engineering Awareness</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">    
    <script src="Script.js" defer></script>
    <link rel="stylesheet" href="Style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="fas fa-shield-alt"></i> SecureMind</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#phishing-demo">Phishing Demo</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#awareness">Awareness</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#quiz">Quiz</a>
                    </li>
                </ul>
                <button class="mode-toggle" id="modeToggle">
                    <i class="fas fa-moon"></i>
                </button>
            </div>
        </div>
    </nav>

    <!-- Homepage -->
    <section id="home" class="fixed-height">
        <div class="hero-section">
            <div class="container">
                <h1>Protect Yourself from Social Engineering</h1>
                <p>Learn how to identify and defend against manipulation tactics used by cybercriminals to access your personal information.</p>
                <a href="#phishing-demo" class="btn btn-primary btn-lg">Try Our Phishing Demo</a>
            </div>
        </div>

        <div class="container home-content">
            <div class="section">
                <h2 class="section-title">What is Social Engineering?</h2>
                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Understanding the Threat</h5>
                                <p class="card-text">Social engineering is the psychological manipulation of people into performing actions or divulging confidential information. It's a non-technical intrusion that relies heavily on human interaction and often involves tricking people into breaking normal security procedures.</p>
                                <p class="card-text">Unlike traditional hacking that exploits technical vulnerabilities, social engineering targets the human element - the weakest link in any security system.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Why It Works</h5>
                                <p class="card-text">Attackers use principles of human psychology such as:</p>
                                <ul>
                                    <li><strong>Authority:</strong> Impersonating someone in power</li>
                                    <li><strong>Urgency:</strong> Creating a false sense of emergency</li>
                                    <li><strong>Familiarity:</strong> Pretending to be someone you know</li>
                                    <li><strong>Reciprocity:</strong> Offering something to get something in return</li>
                                    <li><strong>Consensus:</strong> Claiming "everyone else is doing it"</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="section">
                <h2 class="section-title">Social Engineering by the Numbers</h2>
                <div class="row">
                    <div class="col-md-3 col-sm-6">
                        <div class="stat-card">
                            <div class="stat-number">98%</div>
                            <div class="stat-label">of cyber attacks involve social engineering</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="stat-card">
                            <div class="stat-number">43%</div>
                            <div class="stat-label">of employees have made mistakes leading to security breaches</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="stat-card">
                            <div class="stat-number">$4.35M</div>
                            <div class="stat-label">average cost of a data breach in 2022</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="stat-card">
                            <div class="stat-number">85%</div>
                            <div class="stat-label">of organizations experienced phishing attacks in 2021</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="section">
                <h2 class="section-title">Common Social Engineering Techniques</h2>
                <div class="row">
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title"><i class="fas fa-fish"></i> Phishing</h5>
                                <p class="card-text">Fraudulent attempts to obtain sensitive information by disguising as a trustworthy entity in electronic communication.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title"><i class="fas fa-phone-alt"></i> Vishing</h5>
                                <p class="card-text">Phone-based social engineering where attackers use voice communication to trick victims into revealing sensitive information.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title"><i class="fas fa-user-secret"></i> Pretexting</h5>
                                <p class="card-text">Creating a fabricated scenario to engage a targeted victim in a manner that increases the chance of divulging information.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title"><i class="fas fa-bait"></i> Baiting</h5>
                                <p class="card-text">Offering something enticing to lure victims into a trap that steals their personal information or infects their systems.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title"><i class="fas fa-door-open"></i> Tailgating</h5>
                                <p class="card-text">Gaining physical access to restricted areas by following an authorized person through secured entrances.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title"><i class="fas fa-quid"></i> Quid Pro Quo</h5>
                                <p class="card-text">Offering a service or benefit in exchange for information or access, similar to baiting but typically involves a service.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Phishing Demo -->
    <section id="phishing-demo" class="non-scrollable d-none">
        <div class="container page-content">
            <div class="section">
                <h2 class="section-title">Phishing Demonstration</h2>
                <p class="text-center mb-4">This is an educational simulation to help you recognize phishing attempts. No real data is collected.</p>
                
                <div class="demo-warning">
                    <i class="fas fa-exclamation-triangle"></i> This is a demonstration only. Do not enter real credentials.
                </div>
                
                <div class="phishing-demo">
                    <div class="text-center mb-4">
                        <h3><i class="fas fa-university"></i> Global Trust Bank</h3>
                        <p>Secure Online Banking Login</p>
                    </div>
                    
                    <form id="phishingForm">
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" placeholder="Enter your username">
                            <div class="form-text text-danger d-none" id="usernameError">Please enter a valid username</div>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" placeholder="Enter your password">
                            <div class="form-text text-danger d-none" id="passwordError">Please enter your password</div>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="rememberMe">
                            <label class="form-check-label" for="rememberMe">Remember me on this device</label>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Sign In</button>
                    </form>
                    
                    <div class="mt-3 text-center">
                        <a href="#" class="text-decoration-none">Forgot username or password?</a>
                    </div>
                    
                    <div class="mt-4 p-3 bg-light rounded">
                        <h5><i class="fas fa-lightbulb"></i> Security Tips</h5>
                        <ul class="small">
                            <li>Check the URL carefully - phishing sites often use slight misspellings</li>
                            <li>Look for HTTPS and a padlock icon in the address bar</li>
                            <li>Be wary of urgent requests for personal information</li>
                            <li>Never enter credentials after clicking links in emails</li>
                        </ul>
                    </div>
                </div>
                
                <div class="row mt-5">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">How to Spot Phishing Attempts</h5>
                                <ul>
                                    <li>Generic greetings instead of your name</li>
                                    <li>Urgent or threatening language</li>
                                    <li>Suspicious sender email addresses</li>
                                    <li>Requests for sensitive information</li>
                                    <li>Spelling and grammar mistakes</li>
                                    <li>Mismatched URLs</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">What to Do If You Suspect Phishing</h5>
                                <ul>
                                    <li>Do not click any links or download attachments</li>
                                    <li>Verify the request through a different channel</li>
                                    <li>Report the attempt to your IT department</li>
                                    <li>Delete the suspicious message</li>
                                    <li>If you entered information, change passwords immediately</li>
                                    <li>Monitor your accounts for suspicious activity</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Awareness Content -->
    <section id="awareness" class="non-scrollable d-none">
        <div class="container page-content">
            <div class="section">
                <h2 class="section-title">Social Engineering Awareness</h2>
                
                <div class="row">
                    <div class="col-lg-8">
                        <div class="card mb-4">
                            <div class="card-body">
                                <h4 class="card-title">Protecting Yourself from Social Engineering</h4>
                                <p>Social engineering attacks can be sophisticated and difficult to detect. Here are essential strategies to protect yourself:</p>
                                
                                <h5>1. Verify Identities</h5>
                                <p>Always verify the identity of anyone requesting sensitive information, especially if the request comes unexpectedly.</p>
                                
                                <h5>2. Be Skeptical of Urgency</h5>
                                <p>Attackers often create a false sense of urgency to bypass your critical thinking. Take your time to evaluate requests.</p>
                                
                                <h5>3. Protect Personal Information</h5>
                                <p>Be cautious about what personal information you share online and who you share it with.</p>
                                
                                <h5>4. Use Multi-Factor Authentication</h5>
                                <p>MFA adds an extra layer of security that can prevent unauthorized access even if credentials are compromised.</p>
                                
                                <h5>5. Keep Software Updated</h5>
                                <p>Regular updates patch security vulnerabilities that attackers might exploit.</p>
                                
                                <h5>6. Educate Yourself and Others</h5>
                                <p>Stay informed about the latest social engineering tactics and share this knowledge with colleagues and family.</p>
                            </div>
                        </div>
                        
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Real-World Case Studies</h4>
                                
                                <h5>CEO Fraud (Business Email Compromise)</h5>
                                <p><strong>Scenario:</strong> An employee receives an email that appears to be from the CEO requesting an urgent wire transfer to a new vendor. The email uses the CEO's correct name and seems to come from a legitimate email address.</p>
                                <p><strong>Red Flags:</strong> The request is unusual, the email address has a slight variation from the CEO's actual address, and the request emphasizes urgency and secrecy.</p>
                                <p><strong>Outcome:</strong> The employee follows protocol by calling the CEO's known number to verify, discovering it's a scam and preventing a significant financial loss.</p>
                                
                                <h5>Tech Support Scam</h5>
                                <p><strong>Scenario:</strong> A user receives a pop-up message claiming their computer is infected with viruses. The message provides a phone number to call for immediate technical support.</p>
                                <p><strong>Red Flags:</strong> Unsolicited tech support offers, pressure to act immediately, and requests for remote access to the computer.</p>
                                <p><strong>Outcome:</strong> The user recognizes the scam, closes the browser tab, and runs a legitimate antivirus scan for peace of mind.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4">
                        <div class="card mb-4">
                            <div class="card-body">
                                <h5 class="card-title">Quick Security Checklist</h5>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="check1">
                                    <label class="form-check-label" for="check1">I verify unexpected requests through a separate channel</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="check2">
                                    <label class="form-check-label" for="check2">I use unique passwords for different accounts</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="check3">
                                    <label class="form-check-label" for="check3">I enable multi-factor authentication where available</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="check4">
                                    <label class="form-check-label" for="check4">I'm cautious about sharing personal information online</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="check5">
                                    <label class="form-check-label" for="check5">I keep my software and devices updated</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="check6">
                                    <label class="form-check-label" for="check6">I know how to report suspicious activity</label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Additional Resources</h5>
                                <ul>
                                    <li><a href="#" class="text-decoration-none">CISA Social Engineering Overview</a></li>
                                    <li><a href="#" class="text-decoration-none">FBI Common Scams and Crimes</a></li>
                                    <li><a href="#" class="text-decoration-none">Anti-Phishing Working Group</a></li>
                                    <li><a href="#" class="text-decoration-none">StaySafeOnline.org</a></li>
                                    <li><a href="#" class="text-decoration-none">Cybersecurity & Infrastructure Security Agency</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Quiz Section -->
    <section id="quiz" class="non-scrollable d-none">
        <div class="container page-content">
            <div class="section">
                <h2 class="section-title">Social Engineering Awareness Quiz</h2>
                <p class="text-center mb-5">Test your ability to identify social engineering attempts with this interactive quiz.</p>
                
                <div class="quiz-container">
                    <div class="quiz-question">
                        <h4>Question 1: You receive an email from your "CEO" asking you to purchase gift cards for employee rewards. The email says it's urgent and to keep it confidential. What should you do?</h4>
                        <div class="quiz-options">
                            <div class="quiz-option" data-correct="false">Follow the instructions immediately since it's from the CEO</div>
                            <div class="quiz-option" data-correct="true">Verify the request through a known contact method before taking action</div>
                            <div class="quiz-option" data-correct="false">Forward the email to coworkers to see if they received similar requests</div>
                            <div class="quiz-option" data-correct="false">Reply to the email asking for more details</div>
                        </div>
                        <div class="quiz-feedback mt-3 d-none">
                            <div class="alert alert-success d-none">Correct! Always verify unusual requests, especially those emphasizing urgency and secrecy, through a separate communication channel.</div>
                            <div class="alert alert-danger d-none">Incorrect. CEO fraud is a common social engineering tactic. Always verify such requests through a known contact method before taking action.</div>
                        </div>
                    </div>
                    
                    <div class="quiz-question">
                        <h4>Question 2: You get a call from "IT Support" saying your computer has been flagged for malicious activity. They ask for remote access to "fix" the issue. What is the best response?</h4>
                        <div class="quiz-options">
                            <div class="quiz-option" data-correct="false">Provide remote access since they're from IT</div>
                            <div class="quiz-option" data-correct="false">Give them your username and password so they can check</div>
                            <div class="quiz-option" data-correct="true">Hang up and contact your IT department directly using a known phone number</div>
                            <div class="quiz-option" data-correct="false">Ask them to send an email with more details</div>
                        </div>
                        <div class="quiz-feedback mt-3 d-none">
                            <div class="alert alert-success d-none">Correct! Unsolicited tech support calls are often scams. Always contact your IT department directly using a verified phone number.</div>
                            <div class="alert alert-danger d-none">Incorrect. Never grant remote access or share credentials with unsolicited callers. Contact your IT department directly using a known number.</div>
                        </div>
                    </div>
                    
                    <div class="quiz-question">
                        <h4>Question 3: An email from your "bank" asks you to click a link to verify suspicious activity on your account. The email looks legitimate with proper logos. What should you do?</h4>
                        <div class="quiz-options">
                            <div class="quiz-option" data-correct="false">Click the link and log in to verify your account</div>
                            <div class="quiz-option" data-correct="true">Open a new browser tab and go directly to your bank's website</div>
                            <div class="quiz-option" data-correct="false">Reply to the email asking if it's legitimate</div>
                            <div class="quiz-option" data-correct="false">Forward the email to a friend for a second opinion</div>
                        </div>
                        <div class="quiz-feedback mt-3 d-none">
                            <div class="alert alert-success d-none">Correct! Never click links in suspicious emails. Instead, navigate directly to the organization's website through your browser.</div>
                            <div class="alert alert-danger d-none">Incorrect. Phishing emails often use legitimate-looking logos. Always navigate directly to the website instead of clicking provided links.</div>
                        </div>
                    </div>
                    
                    <div class="text-center mt-4">
                        <button class="btn btn-primary" id="checkAnswers">Check Answers</button>
                        <button class="btn btn-outline-secondary" id="resetQuiz">Reset Quiz</button>
                    </div>
                    
                    <div class="mt-4 text-center">
                        <div id="quizScore" class="d-none">
                            <h4>Your Score: <span id="scoreValue">0</span>/3</h4>
                            <p id="scoreFeedback"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>
</html>