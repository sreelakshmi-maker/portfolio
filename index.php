
<?php
$name = "Sreelakshmi Sunil";
$role = "Aspiring Software Developer";
$email = "s99150597@gmail.com";
$github = "https://github.com/sreelakshmi-maker";
$linkedin = "https://linkedin.com/in/sreelakshmi-sunil0216";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo $name; ?> | Portfolio</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <!-- Matrix Background -->
    <canvas id="matrix"></canvas>

    <!-- Navigation -->
    <header>
        <nav class="navbar">

            <a href="#home" class="logo">
                SREE<span>.</span>
            </a>
            <ul class="nav-links">
    <li><a href="#home">Home</a></li>
    <li><a href="#about">About</a></li>
    <li><a href="#skills">Skills</a></li>
    <li><a href="#projects">Projects</a></li>
    <li><a href="#experience">Experience</a></li>
    <li><a href="#education">Education</a></li>
    <li><a href="#certifications">Certificates</a></li>
    <li><a href="#contact">Contact</a></li>
</ul>
            <a href="#contact" class="nav-btn">Let's Talk</a>

        </nav>
    </header>

    <!-- Home Section -->
    <section class="hero" id="home">

        <div class="hero-content">

            <p class="welcome">WELCOME TO MY DIGITAL WORLD</p>

            <h1>
                Hi, I'm <span><?php echo $name; ?></span>
            </h1>

            <h2>
                I'm a <span id="typing"></span>
            </h2>

            <p class="description">
                A BCA student passionate about technology,
                software development, Artificial Intelligence
                and creating meaningful digital experiences.
            </p>

            <div class="hero-buttons">
                <a href="#projects" class="primary-btn">
                    Explore My Work
                </a>

                <a href="#about" class="secondary-btn">
                    About Me
                </a>
            </div>

            <div class="social-links">

                <a href="<?php echo $github; ?>" target="_blank">
                    GitHub
                </a>

                <a href="<?php echo $linkedin; ?>" target="_blank">
                    LinkedIn
                </a>

                <a href="mailto:<?php echo $email; ?>">
                    Email
                </a>

            </div>

        </div>


    </section>

    
<!-- About Me Section -->
<section class="about-section" id="about">

    <div class="section-heading">
        <p>GET TO KNOW ME</p>
        <h2>ABOUT <span>ME</span></h2>
    </div>

    <div class="about-container">

        <!-- Profile Photo -->
        <div class="about-image">
            <img src="assets/images/profile.jpeg"
                 alt="Sreelakshmi Sunil">
            <div class="image-border"></div>
        </div>

        <!-- About Content -->
        <div class="about-content">

            <h3>Hello! I'm Sreelakshmi</h3>

            <h4>BCA Student & Technology Enthusiast</h4>

            <p>
                I am a Bachelor of Computer Applications (BCA)
                student at Marian College Kuttikkanam (Autonomous),
                affiliated with Mahatma Gandhi University.
            </p>

            <p>
                I am passionate about software development,
                Artificial Intelligence, Machine Learning and
                Data Science. I enjoy exploring new technologies
                and developing practical solutions through
                academic projects.
            </p>

            <p>
                Through my internship at IPSR Solutions Limited,
                I gained practical exposure to data analysis,
                Power BI, machine learning and data preprocessing.
            </p>

            <p>
                My goal is to continuously improve my technical
                knowledge, gain industry experience and build
                useful technology solutions.
            </p>

            <div class="about-details">

                <div>
                    <strong>Name:</strong>
                    <span>Sreelakshmi Sunil</span>
                </div>

                <div>
                    <strong>Degree:</strong>
                    <span>Bachelor of Computer Applications</span>
                </div>

                <div>
                    <strong>College:</strong>
                    <span>Marian College Kuttikkanam</span>
                </div>

                <div>
                    <strong>Interests:</strong>
                    <span>AI, Data Science, Software Development</span>
                </div>

            </div>

            <a href="assets/SreelakshmiSunil.pdf"
               class="primary-btn"
               download>
                Download My Resume
            </a>

        </div>

    </div>

</section>


    
<!-- Technical Skills Section -->
<section class="skills-section" id="skills">

    <div class="section-heading">
        <p>MY TECHNICAL EXPERTISE</p>
        <h2>MY <span>SKILLS</span></h2>
        <p class="skills-intro">
            Technologies and tools I explore and use
            to develop practical solutions.
        </p>
    </div>

    <div class="skills-container">

        <!-- Programming -->
        <div class="skill-card">
            <div class="skill-icon">01</div>
            <h3>Programming</h3>
            <p>Programming languages and database querying.</p>

            <div class="skill-tags">
                <span>Python</span>
                <span>Java</span>
                <span>C++</span>
                <span>SQL</span>
                <span>JavaScript</span>
            </div>
        </div>

        <!-- Data Science -->
        <div class="skill-card">
            <div class="skill-icon">02</div>
            <h3>Data Science & Analytics</h3>
            <p>Data analysis, visualization and machine learning.</p>

            <div class="skill-tags">
                <span>Power BI</span>
                <span>NumPy</span>
                <span>Pandas</span>
                <span>Scikit-learn</span>
            </div>
        </div>

        <!-- AI and Deep Learning -->
        <div class="skill-card">
            <div class="skill-icon">03</div>
            <h3>AI & Deep Learning</h3>
            <p>Exploring artificial intelligence and neural networks.</p>

            <div class="skill-tags">
                <span>TensorFlow</span>
                <span>Keras</span>
                <span>PyTorch</span>
                <span>CNN</span>
            </div>
        </div>

        <!-- Web Development -->
        <div class="skill-card">
            <div class="skill-icon">04</div>
            <h3>Web Development</h3>
            <p>Building websites and web applications.</p>

            <div class="skill-tags">
                <span>HTML</span>
                <span>CSS</span>
                <span>Django</span>
                <span>PHP - Learning</span>
            </div>
        </div>

        <!-- Tools -->
        <div class="skill-card">
            <div class="skill-icon">05</div>
            <h3>Tools & Technologies</h3>
            <p>Tools used in development and data projects.</p>

            <div class="skill-tags">
                <span>OpenCV</span>
                <span>NLTK</span>
                <span>MySQL</span>
                <span>JDBC</span>
            </div>
        </div>

    </div>

</section>


    
<!-- PROJECTS SECTION -->

<section class="projects-section" id="projects">

    <div class="section-heading">
        <p>MY RECENT WORK</p>
        <h2>MY <span>PROJECTS</span></h2>
        <p class="projects-intro">
            Academic projects and practical solutions
            developed using different technologies.
        </p>
    </div>

    <div class="projects-container">

        <!-- Project 1 -->
        <div class="project-card">

            <div class="project-number">PROJECT 01</div>

            <div class="project-icon">💊</div>

            <h3>MediTrack</h3>

            <p>
                A Java-based medicine reminder application
                designed to manage medicine schedules and
                maintain medicine records. Includes
                add, view, update and delete operations.
            </p>

            <div class="project-tags">
                <span>Java</span>
                <span>Swing</span>
                <span>MySQL</span>
                <span>JDBC</span>
            </div>

            <a href="#" class="project-link"
               onclick="return false;">
                Academic Project
            </a>

        </div>


        <!-- Project 2 -->
        <div class="project-card">

            <div class="project-number">PROJECT 02</div>

            <div class="project-icon">🌍</div>

            <h3>Landslide Segmentation</h3>

            <p>
                An image processing project that identifies
                landslide regions using Otsu thresholding,
                adaptive thresholding and morphological
                processing techniques.
            </p>

            <div class="project-tags">
                <span>Python</span>
                <span>OpenCV</span>
                <span>DIP</span>
                <span>Image Processing</span>
            </div>

            <a href="#" class="project-link"
               onclick="return false;">
                Academic Project
            </a>

        </div>


        <!-- Project 3 -->
        <div class="project-card">

            <div class="project-number">PROJECT 03</div>

            <div class="project-icon">🔥</div>

            <h3>Fire & Smoke Detection</h3>

            <p>
                A CNN-based image classification project
                that classifies images into three categories:
                Fire, Smoke and Neutral using deep learning.
            </p>

            <div class="project-tags">
                <span>Python</span>
                <span>CNN</span>
                <span>TensorFlow</span>
                <span>Keras</span>
            </div>

            <a href="#" class="project-link"
               onclick="return false;">
                Academic Project
            </a>

        </div>


        <!-- Project 4 -->
        <div class="project-card">

            <div class="project-number">PROJECT 04</div>

            <div class="project-icon">🏡</div>

            <h3>Kozhimala Mozilla</h3>

            <p>
                A collaborative group project focused on
                documenting and presenting the lifestyle
                and culture of Kozhimala village in
                Kattappana, Idukki.
            </p>

            <div class="project-tags">
                <span>HTML</span>
                <span>CSS</span>
                <span>Java</span>
                <span>Teamwork</span>
            </div>

            <a href="#" class="project-link"
               onclick="return false;">
                Group Project
            </a>

        </div>


<!-- Project 5 -->
<div class="project-card">

    <div class="project-number">PROJECT 05</div>

    <div class="project-icon">📚</div>

    <h3>NLP-Based Intelligent Academic Document Analyzer</h3>

    <p>
        A Python-based NLP application that analyzes
        academic documents using TF-IDF, TextRank, and
        Named Entity Recognition. It extracts keywords,
        summarizes text, identifies important entities,
        and supports document search.
    </p>

    <div class="project-tags">
        <span>Python</span>
        <span>NLP</span>
        <span>TF-IDF</span>
        <span>TextRank</span>
        <span>NER</span>
    </div>

    <a href="#" class="project-link"
               onclick="return false;">
                Academic Project
    </a>

</div>
</div>

</section>

<!-- INTERNSHIP SECTION -->

<section class="experience-section" id="experience">

    <div class="section-heading">
        <p>MY PROFESSIONAL JOURNEY</p>
        <h2>INTERNSHIP <span>EXPERIENCE</span></h2>
    </div>

    <div class="timeline">

        <div class="timeline-item">

            <div class="timeline-dot"></div>

            <div class="timeline-card">

                <span class="timeline-date">JUNE 2026</span>

                <h3>Data Science & Artificial Intelligence Intern</h3>

                <h4>IPSR Solutions Limited</h4>

                <p>
                    Completed an internship focused on Data Science
                    and Artificial Intelligence, gaining practical
                    exposure to data analysis, machine learning
                    and visualization.
                </p>

                <ul>
                    <li>Created interactive dashboards using Power BI.</li>
                    <li>Performed data analysis using NumPy and Pandas.</li>
                    <li>Implemented machine learning models using KNN and SVM.</li>
                    <li>Explored data preprocessing and feature selection.</li>
                    <li>Learned dimensionality reduction techniques.</li>
                </ul>

                <div class="project-tags">
                    <span>Python</span>
                    <span>Power BI</span>
                    <span>Machine Learning</span>
                    <span>NumPy</span>
                    <span>Pandas</span>
                </div>

            </div>

        </div>

    </div>

</section>

<!-- EDUCATION SECTION -->

<section class="education-section" id="education">

    <div class="section-heading">
        <p>MY ACADEMIC BACKGROUND</p>
        <h2>MY <span>EDUCATION</span></h2>
    </div>

    <div class="education-container">

        <div class="education-card">

            <span class="education-year">2024 – Present</span>

            <h3>Bachelor of Computer Applications (BCA)</h3>

            <h4>Marian College Kuttikkanam (Autonomous)</h4>

            <p>Mahatma Gandhi University</p>

            <p>Idukki, Kerala</p>

        </div>


        <div class="education-card">

            <span class="education-year">Higher Secondary</span>

            <h3>Higher Secondary Education</h3>

            <h4>Fathima Matha Girls Higher Secondary School</h4>

            <p>Koompanpara, Kerala</p>

        </div>


        <div class="education-card">

            <span class="education-year">SSLC</span>

            <h3>Secondary School Education</h3>

            <h4>Carmel Matha High School</h4>

            <p>Mankadavu, Kerala</p>

        </div>

    </div>

</section>



<!-- CERTIFICATIONS SECTION -->
<section id="certifications" class="certifications-section">

    <div class="section-heading">
        <h2>My Certifications</h2>
        <p>My learning achievements and professional certifications</p>
    </div>

    <div class="certifications-container">

        <div class="certificate-card">
            <div class="certificate-icon">✦</div>
            <h3>Artificial Intelligence Beginners Guide</h3>
            <p>Artificial Intelligence</p>
        </div>

        <div class="certificate-card">
            <div class="certificate-icon">✦</div>
            <h3>GitHub Basics</h3>
            <p>Version Control</p>
        </div>

        <div class="certificate-card">
            <div class="certificate-icon">✦</div>
            <h3>Introduction to Generative AI</h3>
            <p>Generative AI</p>
        </div>

        <div class="certificate-card">
            <div class="certificate-icon">✦</div>
            <h3>Introduction to Digital Marketing Course</h3>
            <p>Digital Marketing</p>
        </div>

        <div class="certificate-card">
            <div class="certificate-icon">✦</div>
            <h3>Responsible AI</h3>
            <p>Responsible Artificial Intelligence</p>
        </div>

    </div>
                </section>

        
<!-- CONTACT SECTION -->
<section id="contact" class="contact-section">

    <div class="section-heading">
        <h2>Contact Me</h2>
        <p>Feel free to connect with me for opportunities or collaborations.</p>
    </div>

    <div class="contact-container">

        <div class="contact-card">
            <span>✉</span>
            <h3>Email</h3>
            <a href="mailto:s99150597@gmail.com">
                s99150597@gmail.com
            </a>
        </div>

        <div class="contact-card">
            <span>⌘</span>
            <h3>GitHub</h3>
            <a href="https://github.com/sreelakshmi-maker"
               target="_blank">
                Visit My GitHub
            </a>
        </div>

        <div class="contact-card">
            <span>in</span>
            <h3>LinkedIn</h3>
            <a href="https://linkedin.com/in/sreelakshmi-sunil0216"
               target="_blank">
                Visit My LinkedIn
            </a>
        </div>

    </div>

</section>


    <footer>
        <p>© 2026 Sreelakshmi Sunil. All Rights Reserved.</p>
    </footer>

    <script src="js/script.js"></script>

</body>
</html>
