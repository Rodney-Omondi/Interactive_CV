
<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$full_name = htmlspecialchars($_SESSION["full_name"]);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Portfolio | <?php echo $full_name; ?></title>

    <link rel="stylesheet" href="css/landing.css">
</head>

<body>

    <!-- NAVIGATION -->
    <header>
        <nav class="navbar">
            <div class="logo">MyPortfolio</div>

            <ul class="nav-links">
                <button class="menu-toggle" id="menu-toggle" aria-label="Open navigation menu">
    ☰
                </button>
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#education">Education</a></li>
                <li><a href="#skills">Skills</a></li>
                <li><a href="#projects">Projects</a></li>
                <li><a href="#contact">Contact</a></li>
                <li><a href="logout.php">Logout</a></li>
             </ul>
        </nav>
    </header>


    <!-- HERO SECTION -->
    <section id="home" class="hero">

        <div class="hero-content">

            <p class="welcome-text">
                Welcome, <?php echo $full_name; ?>
            </p>

            <p class="intro-text">HELLO, I'M</p>

            <h1>Rodney Omondi</h1>

            <h2>
                I'm a <span id="typing"></span>
            </h2>

            <p class="hero-description">
                An aspiring software developer passionate about
                technology, software development and building
                innovative solutions to real-world problems.
            </p>

            <div class="hero-buttons">

                <a href="#projects" class="primary-btn">
                    Explore My Work
                </a>

                
                <a href="documents/CV.pdf"
                    class="btn"
                    download="Rodney_Omondi_CV.pdf">
                     Download My CV
                </a>


            </div>

        </div>

        <div class="hero-image">

            <div class="image-circle">
                <img src="images/profile.jpg"
                     alt="Rodney's profile photo">
            </div>

        </div>

    </section>


    <!-- ABOUT SECTION -->
    
<section id="about" class="section">
    <h2 class="section-title">About Me</h2>

    <div class="about-content">
        <h3>Hello, I'm Rodney Omondi</h3>

        <p>
            I am an aspiring software developer with a strong
            interest in software development, programming and
            emerging technologies.
        </p>

        <p>
            I enjoy developing practical technology solutions
            that address real-world challenges. Through my
            academic work and personal projects, I have gained
            experience in programming, application development,
            database management and web technologies.
        </p>

        <p>
            I am continuously developing my technical skills,
            exploring new technologies and looking for
            opportunities to apply my knowledge in practical
            software development environments.
        </p>
    </div>
</section>



    <!-- EDUCATION SECTION -->
    
<section id="education" class="section">
    <h2 class="section-title">Education</h2>

    <div class="education-container">

        <div class="education-card">
            <h3>Bachelor of Business Information Technology (BBIT)</h3>

            <h4>Strathmore University</h4>

            <p>
                Currently pursuing a degree in Business
                Information Technology, developing knowledge
                and practical skills in information technology,
                software development, programming and business
                information systems.
            </p>

            <span class="education-status">Currently Enrolled</span>
        </div>

    </div>
</section>


    </section>


    <!-- SKILLS SECTION -->
    <section id="skills" class="section">

        <h2 class="section-title">Technical Skills</h2>

        
<section id="skills" class="section">
    <h2 class="section-title">My Technical Skills</h2>

    <div class="skills-container">

        <div class="skill-card">
            <div class="skill-info">
                <span>HTML</span>
                <span>85%</span>
            </div>
            <div class="skill-bar">
                <div class="skill-progress" data-width="85%"></div>
            </div>
        </div>

        <div class="skill-card">
            <div class="skill-info">
                <span>CSS</span>
                <span>80%</span>
            </div>
            <div class="skill-bar">
                <div class="skill-progress" data-width="80%"></div>
            </div>
        </div>

        <div class="skill-card">
            <div class="skill-info">
                <span>JavaScript</span>
                <span>65%</span>
            </div>
            <div class="skill-bar">
                <div class="skill-progress" data-width="65%"></div>
            </div>
        </div>

        <div class="skill-card">
            <div class="skill-info">
                <span>Python</span>
                <span>80%</span>
            </div>
            <div class="skill-bar">
                <div class="skill-progress" data-width="80%"></div>
            </div>
        </div>

        <div class="skill-card">
            <div class="skill-info">
                <span>Java</span>
                <span>65%</span>
            </div>
            <div class="skill-bar">
                <div class="skill-progress" data-width="65%"></div>
            </div>
        </div>

        <div class="skill-card">
            <div class="skill-info">
                <span>PHP</span>
                <span>70%</span>
            </div>
            <div class="skill-bar">
                <div class="skill-progress" data-width="70%"></div>
            </div>
        </div>

        <div class="skill-card">
            <div class="skill-info">
                <span>MySQL</span>
                <span>75%</span>
            </div>
            <div class="skill-bar">
                <div class="skill-progress" data-width="75%"></div>
            </div>
        </div>

        <div class="skill-card">
            <div class="skill-info">
                <span>Git & GitHub</span>
                <span>65%</span>
            </div>
            <div class="skill-bar">
                <div class="skill-progress" data-width="65%"></div>
            </div>
        </div>

    </div>
</section>


    </section>


    <!-- PROJECTS SECTION -->
    

<section id="projects" class="section">
    <h2 class="section-title">My Projects</h2>

    <div class="projects-container">

        <!-- Airline Application System -->
        <div class="project-card">
            <div class="project-content">
                <h3>Airline Application System</h3>

                <p>
                    A Python-based application demonstrating
                    models, views, serializers and URL routing
                    to manage airline application functionality.
                </p>

                <div class="project-tech">
                    <span>Python</span>
                    <span>Django REST Framework</span>
                </div>

                <a href="https://github.com/Rodney-Omondi/Airline_Application_system_95308"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="project-link">View on GitHub →</a>
            </div>
        </div>

        <!-- AI and M-Pesa -->
        <div class="project-card">
            <div class="project-content">
                <h3>AI Integration with M-Pesa</h3>

                <p>
                    A proposed system for analysing M-Pesa
                    transactions, generating spending summaries,
                    answering financial queries and identifying
                    potentially unusual transaction patterns.
                </p>

                <div class="project-tech">
                    <span>Python</span>
                    <span>Machine Learning</span>
                    <span>MySQL</span>
                </div>

                <span class="project-status">Proposed Project</span>
            </div>
        </div>

        <!-- Interactive CV -->
        <div class="project-card">
            <div class="project-content">
                <h3>Interactive CV Website</h3>

                <p>
                    A responsive professional portfolio featuring
                    user registration, authentication, interactive
                    sections and animated visual elements.
                </p>

                <div class="project-tech">
                    <span>PHP</span>
                    <span>MySQL</span>
                    <span>JavaScript</span>
                    <span>CSS</span>
                </div>

                <span class="project-status">In Progress</span>
            </div>
        </div>

    </div>
</section>



    <!-- CONTACT SECTION -->
    <section id="contact" class="section">

        <h2 class="section-title">Get In Touch</h2>

        <p>
            Interested in working together or discussing a project?
            Feel free to contact me.
        </p>

        <div class="contact-links">

            
<a href="mailto:rodneyngaa96@gmail.com">rodneyngaa96@gmail.com</a>


           <a href="https://github.com/Rodney-Omondi"
                    target="_blank"
                    rel="noopener noreferrer">
                                GitHub Profile
            </a>
            <a href="https://linkedin.com/"
               target="_blank">LinkedIn</a>

        </div>

    </section>


    <!-- FOOTER -->
    <footer>

        <p>
            &copy; <?php echo date("Y"); ?>
            Rodney Omondi. All Rights Reserved.
        </p>

    </footer>


    <script src="js/landing.js"></script>

</body>
</html>

