<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ahmed Soufaini | Web Developer</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="css/portfolio.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body>

    <!-- Header -->
    <header class="header">
        <div class="navbar">
            <a href="#home" class="logo">AS<span class="logo-dot"></span></a>

            <nav class="pill">

                <ul class="menu">

                    <?php foreach ($menuLinks as $menuLink) { ?>

                        <li>
                            <a href="#<?= $menuLink["id"] ?>">
                                <?= $menuLink["title"] ?>
                            </a>
                        </li>

                    <?php } ?>

                </ul>

                <div class="pill-social">

                    <?php foreach ($socialLinks as $socialLink) { ?>

                        <a href="<?= $socialLink["link"] ?>" title="<?= $socialLink["title"] ?>">

                            <?php if ($socialLink["title"] == "Email") { ?>
                                <i class="fa-solid <?= $socialLink["icon"] ?>"></i>
                            <?php } else { ?>
                                <i class="fa-brands <?= $socialLink["icon"] ?>"></i>
                            <?php } ?>

                        </a>

                    <?php } ?>

                </div>

            </nav>

            <div class="header-space"></div>
        </div>
    </header>

    <main>
        <!-- Hero section -->
        <section id="home" class="hero-section">
            <div class="container-hero">

                <div class="hero-text">
                    <p class="dot-dev">
                        <span class="blue-dot"></span>
                        <?= $hero["status"] ?>
                    </p>

                    <h1>
                        <?= $hero["title"] ?><br>
                        I build <span><?= $hero["highlight"] ?></span>
                    </h1>

                    <p class="description-dev">
                        <?= $hero["description"] ?>
                    </p>

                    <div class="btn-dev">
                        <a class="btn-pro" href="<?= $hero["projects_link"] ?>">
                            <?= $hero["projects_button"] ?> <span>→</span>
                        </a>

                        <a class="btn-pro2" href="<?= $hero["cv_link"] ?>" download>
                            <i class="fa-solid fa-download"></i>
                            <?= $hero["cv_button"] ?>
                        </a>
                    </div>
                </div>

                <div class="img-hero">
                    <div class="photo-background"></div>
                    <img src="<?= $hero["image"] ?>" alt="<?= $hero["image_alt"] ?>">
                </div>

            </div>
        </section>

        <!-- About section -->
        <section id="about" class="about-section">
            <div class="about-container">
                <div class="about-heading">
                    <p class="section-label">ABOUT ME</p>
                    <h2>Learning today.<br><span>Building for tomorrow.</span></h2>
                </div>

                <div class="about-text">
                    <p>Hi, I'm Ahmed Soufaini, a web development student at Solicode.</p>
                    <p>I'm discovering how websites are built and improving my skills through practice. I enjoy working
                        with HTML and CSS, and I'm learning JavaScript to make my projects more interactive.</p>
                    <p>I'm focused on learning step by step, trying new ideas and turning what I learn into real
                        projects.</p>
                </div>
            </div>
        </section>

        <!-- Skills section -->
        <section id="skills" class="skills-section">
            <div class="skills-container">
                <p class="section-label">MY SKILLS</p>
                <h2>What I'm learning and using</h2>
                <p class="section-description">The tools and technologies I practice every day at Solicode.</p>


                <div class="skills-list">

                    <?php foreach ($skills as $skill) { ?>

                        <div class="skill-card">

                            <div class="skill-icon">
                                <i class="fa-solid <?= $skill["icon"] ?>"></i>
                            </div>

                            <h3><?= $skill["title"] ?></h3>

                            <p><?= $skill["description"] ?></p>

                            <div class="tags">
                                <?php foreach ($skill["tags"] as $tag) { ?>
                                    <span><?= $tag ?></span>
                                <?php } ?>
                            </div>

                        </div>

                    <?php } ?>

                </div>

            </div>
        </section>

        <!-- Projects section -->
        <section id="projects" class="projects-section">
            <div class="projects-container">
                <div class="projects-heading">
                    <div>
                        <p class="section-label">MY PROJECTS</p>
                        <h2>Featured Projects</h2>
                        <p class="section-description">A few projects I've worked on while learning and improving my web
                            development skills.</p>
                    </div>
                    <a class="all-projects" href="https://github.com/AhmedSfn02">View GitHub →</a>
                </div>


                <div class="project-list">

                    <?php foreach ($projects as $project) { ?>

                        <article class="project-card">

                            <img class="project-image"
                                src="<?= $project["image"] ?>"
                                alt="<?= $project["image_alt"] ?>">

                            <div class="project-info">

                                <h3><?= $project["title"] ?></h3>

                                <p><?= $project["description"] ?></p>

                                <div class="tags">
                                    <?php foreach ($project["tags"] as $tag) { ?>
                                        <span><?= $tag ?></span>
                                    <?php } ?>
                                </div>

                                <a href="<?= $project["link"] ?>">View project →</a>

                            </div>

                        </article>

                    <?php } ?>

                </div>

            </div>
        </section>

        <!-- Contact section -->
        <section id="contact" class="contact-section">
            <p class="section-label">CONTACT</p>
            <h2>Let's work together.</h2>
            <p>Have a project, an idea or an opportunity? Send me an email and I'll get back to you as soon as
                possible.</p>


            <div class="contact-buttons">

                <?php foreach ($contactLinks as $contactLink) { ?>

                    <a class="<?= $contactLink["class"] ?>"
                        href="<?= $contactLink["link"] ?>">

                        <?= $contactLink["title"] ?>

                        <?php if ($contactLink["id"] == 1) { ?>
                            <span>→</span>
                        <?php } ?>

                    </a>

                <?php } ?>

            </div>

        </section>
    </main>

    <footer class="footer">
        <p>© 2026 Ahmed Soufaini</p>
        <a href="#<?= $footerLink["id"] ?>">
            <?= $footerLink["title"] ?>
        </a>
    </footer>

</body>

</html>