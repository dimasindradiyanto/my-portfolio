```php
<?php
// =====================================
// PERSONAL PORTFOLIO CONFIGURATION
// =====================================

$name       = "Dimas";
$role       = "Web Developer";
$location   = "Jakarta, Indonesia";
$email      = "dimasindra1316@gmail.com";
$whatsapp   = "6282111415851";

$about = "Saya seorang Web Developer yang memiliki ketertarikan dalam membangun website modern, responsif, dan fungsional. Saya senang mengubah ide menjadi pengalaman digital melalui kombinasi desain, teknologi, dan kreativitas.";

$skills = [
    "HTML5", "CSS3", "JavaScript", "PHP",
    "WordPress", "MySQL", "Bootstrap",
    "Responsive Design", "SEO Basics", "Git"
];

$projects = [
    [
        "number" => "01",
        "name" => "SamMarie Healthcare",
        "category" => "Healthcare Website",
        "description" => "Pengembangan dan maintenance website healthcare dengan WordPress, custom landing page, serta optimasi tampilan responsive.",
        "tech" => "WordPress · PHP · CSS · JavaScript",
        "url" => "https://sammarie.com"
    ],
    [
        "number" => "02",
        "name" => "SamMarie Clinic",
        "category" => "Clinic Website",
        "description" => "Pengembangan website klinik dengan informasi layanan, profil dokter, jadwal praktik, dan integrasi CTA WhatsApp.",
        "tech" => "HTML · CSS · JavaScript · Bootstrap",
        "url" => "#"
    ],
    [
        "number" => "03",
        "name" => "Menanti Anak",
        "category" => "Healthcare Platform",
        "description" => "Pengembangan landing page layanan konsultasi fertilitas dengan fokus pada user experience dan persiapan integrasi payment gateway.",
        "tech" => "WordPress · PHP · CSS · Payment Gateway",
        "url" => "https://menantianak.co.id"
    ]
];

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?= htmlspecialchars($name) ?> | Web Developer</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>

/* ================================
   GLOBAL
================================ */

:root {
    --bg: #0b0b12;
    --surface: #13131d;
    --surface-light: #1b1b29;
    --primary: #a855f7;
    --secondary: #c03192;
    --text: #ffffff;
    --muted: #9999aa;
    --border: rgba(255,255,255,0.08);
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    scroll-behavior: smooth;
}

body {
    font-family: 'Poppins', sans-serif;
    background: var(--bg);
    color: var(--text);
    line-height: 1.7;
}

a {
    text-decoration: none;
    color: inherit;
}

.container {
    width: 90%;
    max-width: 1150px;
    margin: auto;
}

section {
    padding: 100px 0;
}

.section-label {
    color: var(--primary);
    font-size: 13px;
    font-weight: 600;
    letter-spacing: 3px;
    text-transform: uppercase;
    margin-bottom: 12px;
}

.section-title {
    font-size: clamp(28px, 4vw, 40px);
    font-weight: 700;
    margin-bottom: 18px;
}

.section-desc {
    color: var(--muted);
    max-width: 600px;
    font-size: 14px;
}

/* ================================
   NAVBAR
================================ */

.navbar {
    position: fixed;
    width: 100%;
    top: 0;
    z-index: 999;
    background: rgba(11,11,18,0.85);
    backdrop-filter: blur(15px);
    border-bottom: 1px solid var(--border);
}

.nav-inner {
    height: 75px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logo {
    font-size: 23px;
    font-weight: 800;
    letter-spacing: -1px;
}

.logo span {
    color: var(--primary);
}

.nav-menu {
    display: flex;
    align-items: center;
    gap: 32px;
}

.nav-menu a {
    font-size: 13px;
    color: var(--muted);
    transition: .3s;
}

.nav-menu a:hover {
    color: var(--primary);
}

.nav-contact {
    padding: 10px 20px;
    border: 1px solid var(--primary);
    border-radius: 30px;
    color: white !important;
}

.nav-contact:hover {
    background: var(--primary);
}

.menu-toggle {
    display: none;
    font-size: 26px;
    cursor: pointer;
}

/* ================================
   HERO
================================ */

.hero {
    min-height: 100vh;
    display: flex;
    align-items: center;
    padding-top: 100px;
    position: relative;
    overflow: hidden;
}

.hero::before {
    content: "";
    position: absolute;
    width: 450px;
    height: 450px;
    background: var(--primary);
    filter: blur(180px);
    opacity: .18;
    top: 10%;
    right: -10%;
    pointer-events: none;
}

.hero-content {
    max-width: 800px;
    position: relative;
    z-index: 2;
}

.availability {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: rgba(168,85,247,.1);
    border: 1px solid rgba(168,85,247,.3);
    padding: 8px 16px;
    border-radius: 30px;
    font-size: 12px;
    color: #d8b4fe;
    margin-bottom: 30px;
}

.status-dot {
    width: 8px;
    height: 8px;
    background: #4ade80;
    border-radius: 50%;
    box-shadow: 0 0 10px #4ade80;
}

.hero h1 {
    font-size: clamp(42px, 7vw, 76px);
    line-height: 1.2;
    font-weight: 800;
    letter-spacing: -3px;
    margin-bottom: 20px;
}

.gradient-text {
    background: linear-gradient(90deg, #a855f7, #ec4899);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.hero-description {
    color: var(--muted);
    font-size: 15px;
    max-width: 600px;
    margin-bottom: 35px;
}

.hero-buttons {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

.btn {
    padding: 14px 25px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    transition: .3s;
    display: inline-block;
}

.btn-primary {
    background: linear-gradient(90deg, #9333ea, #c026d3);
    color: white;
}

.btn-primary:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 30px rgba(168,85,247,.3);
}

.btn-outline {
    border: 1px solid var(--border);
    color: white;
}

.btn-outline:hover {
    border-color: var(--primary);
    color: #d8b4fe;
}

.hero-bottom {
    display: flex;
    gap: 45px;
    margin-top: 75px;
}

.hero-stat h3 {
    font-size: 28px;
    font-weight: 700;
}

.hero-stat p {
    color: var(--muted);
    font-size: 12px;
}

/* ================================
   ABOUT
================================ */

.about {
    background: #101019;
}

.about-grid {
    display: grid;
    grid-template-columns: 1.2fr .8fr;
    gap: 70px;
    align-items: center;
}

.about-text {
    color: var(--muted);
    font-size: 14px;
    margin-top: 20px;
    line-height: 2;
}

.about-card {
    background: var(--surface);
    padding: 35px;
    border-radius: 15px;
    border: 1px solid var(--border);
}

.about-card h3 {
    font-size: 18px;
    margin-bottom: 20px;
}

.info-item {
    display: flex;
    justify-content: space-between;
    padding: 13px 0;
    border-bottom: 1px solid var(--border);
    font-size: 12px;
}

.info-item span:first-child {
    color: var(--muted);
}

.info-item span:last-child {
    color: #d8b4fe;
}

/* ================================
   SKILLS
================================ */

.skills-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 35px;
}

.skill-item {
    padding: 13px 22px;
    border-radius: 8px;
    background: var(--surface);
    border: 1px solid var(--border);
    color: #ddd;
    font-size: 13px;
    transition: .3s;
}

.skill-item:hover {
    border-color: var(--primary);
    color: #d8b4fe;
    transform: translateY(-3px);
}

/* ================================
   PROJECTS
================================ */

.projects {
    background: #101019;
}

.project-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    margin-top: 45px;
}

.project-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 30px;
    transition: .3s;
}

.project-card:hover {
    transform: translateY(-7px);
    border-color: rgba(168,85,247,.5);
}

.project-number {
    font-size: 13px;
    color: var(--primary);
    font-weight: 600;
}

.project-category {
    color: var(--muted);
    font-size: 11px;
    margin: 20px 0 5px;
}

.project-card h3 {
    font-size: 22px;
    margin-bottom: 12px;
}

.project-description {
    font-size: 13px;
    color: var(--muted);
    min-height: 75px;
}

.project-tech {
    font-size: 11px;
    color: #d8b4fe;
    margin-top: 20px;
}

.project-link {
    display: inline-block;
    margin-top: 25px;
    font-size: 12px;
    font-weight: 600;
    color: white;
}

.project-link:hover {
    color: var(--primary);
}

/* ================================
   CONTACT
================================ */

.contact-box {
    text-align: center;
    padding: 65px 30px;
    background: linear-gradient(135deg, #251438, #191324);
    border: 1px solid rgba(168,85,247,.2);
    border-radius: 20px;
}

.contact-box h2 {
    font-size: clamp(28px, 5vw, 42px);
    margin-bottom: 15px;
}

.contact-box p {
    color: var(--muted);
    font-size: 13px;
    margin-bottom: 30px;
}

/* ================================
   FOOTER
================================ */

footer {
    padding: 25px 0;
    border-top: 1px solid var(--border);
}

.footer-inner {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    flex-wrap: wrap;
}

footer p {
    color: var(--muted);
    font-size: 11px;
}

/* ================================
   RESPONSIVE
================================ */

@media(max-width: 768px) {

    section {
        padding: 75px 0;
    }

    .menu-toggle {
        display: block;
    }

    .nav-menu {
        display: none;
        position: absolute;
        top: 75px;
        left: 0;
        width: 100%;
        background: #13131d;
        flex-direction: column;
        padding: 25px;
        gap: 20px;
        border-bottom: 1px solid var(--border);
    }

    .nav-menu.active {
        display: flex;
    }

    .hero h1 {
        letter-spacing: -2px;
    }

    .hero-bottom {
        gap: 25px;
        flex-wrap: wrap;
    }

    .about-grid {
        grid-template-columns: 1fr;
        gap: 35px;
    }

    .project-grid {
        grid-template-columns: 1fr;
    }

    .project-description {
        min-height: auto;
    }

    .footer-inner {
        justify-content: center;
        text-align: center;
    }
}

</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="container nav-inner">

        <a href="#home" class="logo">
            dim<span>.</span>
        </a>

        <div class="menu-toggle" onclick="toggleMenu()">☰</div>

        <div class="nav-menu" id="navMenu">
            <a href="#home">Home</a>
            <a href="#about">About</a>
            <a href="#skills">Skills</a>
            <a href="#projects">Projects</a>
            <a href="#contact" class="nav-contact">Let's Talk ↗</a>
        </div>

    </div>
</nav>


<!-- HERO -->
<section class="hero" id="home">
    <div class="container">

        <div class="hero-content">

            <div class="availability">
                <span class="status-dot"></span>
                Web Developer
            </div>

            <h1>
                Building Digital<br>
                Experiences with<br>
                <span class="gradient-text">Code & Creativity.</span>
            </h1>

            <p class="hero-description">
                Halo, saya <?= htmlspecialchars($name) ?>.
                Seorang <?= htmlspecialchars($role) ?> yang berfokus
                pada pengembangan website modern, responsive,
                dan functional digital experiences.
            </p>

            <div class="hero-buttons">
                <a href="#projects" class="btn btn-primary">
                    Explore My Work ↗
                </a>

                <a href="#contact" class="btn btn-outline">
                    Contact Me
                </a>
            </div>

            <div class="hero-bottom">

                <div class="hero-stat">
                    <h3>03+</h3>
                    <p>Featured Projects</p>
                </div>

                <div class="hero-stat">
                    <h3>10+</h3>
                    <p>Technical Skills</p>
                </div>

                <div class="hero-stat">
                    <h3>100%</h3>
                    <p>Passion to Build</p>
                </div>

            </div>

        </div>

    </div>
</section>


<!-- ABOUT -->
<section class="about" id="about">
    <div class="container">

        <div class="about-grid">

            <div>
                <p class="section-label">About Me</p>

                <h2 class="section-title">
                    Turning Ideas Into<br>
                    Digital Solutions.
                </h2>

                <p class="about-text">
                    <?= htmlspecialchars($about) ?>
                </p>

                <p class="about-text">
                    Saya terbiasa mengembangkan dan mengelola website,
                    melakukan customization pada WordPress,
                    membangun landing page, serta memastikan
                    website berjalan dengan baik di berbagai perangkat.
                </p>
            </div>

            <div class="about-card">

                <h3>Personal Information</h3>

                <div class="info-item">
                    <span>Name</span>
                    <span><?= htmlspecialchars($name) ?></span>
                </div>

                <div class="info-item">
                    <span>Profession</span>
                    <span>Web Developer</span>
                </div>

                <div class="info-item">
                    <span>Location</span>
                    <span><?= htmlspecialchars($location) ?></span>
                </div>

                <div class="info-item">
                    <span>Specialization</span>
                    <span>Web Development</span>
                </div>

                <div class="info-item">
                    <span>Email</span>
                    <span><?= htmlspecialchars($email) ?></span>
                </div>

            </div>

        </div>

    </div>
</section>


<!-- SKILLS -->
<section id="skills">
    <div class="container">

        <p class="section-label">My Expertise</p>

        <h2 class="section-title">Technologies & Skills</h2>

        <p class="section-desc">
            Tools and technologies I use to build
            modern and functional websites.
        </p>

        <div class="skills-grid">

            <?php foreach ($skills as $skill): ?>

                <div class="skill-item">
                    <?= htmlspecialchars($skill) ?>
                </div>

            <?php endforeach; ?>

        </div>

    </div>
</section>


<!-- PROJECTS -->
<section class="projects" id="projects">
    <div class="container">

        <p class="section-label">Portfolio</p>

        <h2 class="section-title">Selected Projects</h2>

        <p class="section-desc">
            A selection of projects and digital experiences
            I've been involved in developing.
        </p>

        <div class="project-grid">

            <?php foreach ($projects as $project): ?>

                <div class="project-card">

                    <span class="project-number">
                        <?= htmlspecialchars($project['number']) ?>
                    </span>

                    <p class="project-category">
                        <?= htmlspecialchars($project['category']) ?>
                    </p>

                    <h3>
                        <?= htmlspecialchars($project['name']) ?>
                    </h3>

                    <p class="project-description">
                        <?= htmlspecialchars($project['description']) ?>
                    </p>

                    <p class="project-tech">
                        <?= htmlspecialchars($project['tech']) ?>
                    </p>

                    <a
                        href="<?= htmlspecialchars($project['url']) ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="project-link"
                    >
                        View Project ↗
                    </a>

                </div>

            <?php endforeach; ?>

        </div>

    </div>
</section>


<!-- CONTACT -->
<section id="contact">
    <div class="container">

        <div class="contact-box">

            <p class="section-label">Get In Touch</p>

            <h2>Have a Project in Mind?</h2>

            <p>
                Let's collaborate and build something meaningful together.
            </p>

            <a
                href="https://wa.me/<?= htmlspecialchars($whatsapp) ?>"
                target="_blank"
                rel="noopener noreferrer"
                class="btn btn-primary"
            >
                Let's Work Together ↗
            </a>

        </div>

    </div>
</section>


<!-- FOOTER -->
<footer>
    <div class="container footer-inner">

        <p>
            © <?= date("Y") ?> <?= htmlspecialchars($name) ?>.
            All Rights Reserved.
        </p>

        <p>
            Designed & Developed with ♥
        </p>

    </div>
</footer>


<!-- JAVASCRIPT -->
<script>

function toggleMenu() {
    document.getElementById("navMenu").classList.toggle("active");
}

document.querySelectorAll(".nav-menu a").forEach(link => {
    link.addEventListener("click", function() {
        document.getElementById("navMenu").classList.remove("active");
    });
});

</script>

</body>
</html>
```