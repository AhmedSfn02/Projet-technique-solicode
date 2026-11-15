<?php

$menuLinks = [
    [
        "id" => "home",
        "title" => "Home"
    ],
    [
        "id" => "about",
        "title" => "About"
    ],
    [
        "id" => "skills",
        "title" => "Skills"
    ],
    [
        "id" => "projects",
        "title" => "Projects"
    ],
    [
        "id" => "contact",
        "title" => "Contact"
    ]
];

$socialLinks = [
    [
        "id" => 1,
        "title" => "GitHub",
        "link" => "https://github.com/AhmedSfn02",
        "icon" => "fa-github"
    ],
    [
        "id" => 2,
        "title" => "LinkedIn",
        "link" => "https://www.linkedin.com/in/ahmed-soufaini/",
        "icon" => "fa-linkedin"
    ],
    [
        "id" => 3,
        "title" => "Email",
        "link" => "#contact",
        "icon" => "fa-envelope"
    ]
];

$hero = [
    "status" => "Web Development Student",
    "title" => "Hi, I'm Ahmed.",
    "highlight" => "web experiences.",
    "description" => "I'm learning to create clean, responsive and user-friendly websites. I enjoy turning ideas into real projects and improving my skills with every line of code.",
    "projects_button" => "View my projects",
    "projects_link" => "#projects",
    "cv_button" => "Download CV",
    "cv_link" => "cv/Ahmed_Soufaini.pdf",
    "image" => "images/Ahmed_hero.png",
    "image_alt" => "Ahmed Soufaini"
];

$skills = [
    [
        "id" => 1,
        "title" => "Front-end",
        "description" => "Building clean pages and layouts that look good on any screen.",
        "icon" => "fa-laptop-code",
        "tags" => ["HTML", "CSS", "Flexbox"]
    ],
    [
        "id" => 2,
        "title" => "Programming",
        "description" => "Learning the logic: loops, arrays and data filtering.",
        "icon" => "fa-code",
        "tags" => ["JavaScript", "PHP (learning)"]
    ],
    [
        "id" => 3,
        "title" => "Tools & Design",
        "description" => "Working with version control and thinking about the user first.",
        "icon" => "fa-code-branch",
        "tags" => ["Git", "GitHub", "UI/UX basics"]
    ]
];

$projects = [
    [
        "id" => 1,
        "title" => "E-commerce Website",
        "description" => "An online shopping website project with a clean layout and product presentation.",
        "image" => "images/projects/E-commerce.webp",
        "image_alt" => "E-commerce project preview",
        "tags" => ["HTML", "CSS", "JavaScript"],
        "link" => "#contact"
    ],
    [
        "id" => 2,
        "title" => "Star Events",
        "description" => "A website project for an event planning and decoration service.",
        "image" => "images/projects/Star-event.png",
        "image_alt" => "Star Events project preview",
        "tags" => ["HTML", "CSS", "JavaScript"],
        "link" => "#contact"
    ],
    [
        "id" => 3,
        "title" => "Student Management",
        "description" => "A student management interface for organizing and displaying student information.",
        "image" => "images/projects/student-management.png",
        "image_alt" => "Student management project preview",
        "tags" => ["HTML", "CSS", "JavaScript"],
        "link" => "#contact"
    ]
];

$contactLinks = [
    [
        "id" => 1,
        "title" => "Email Me",
        "link" => "mailto:ahmedsoufaini02@gmail.com",
        "class" => "btn-pro"
    ],
    [
        "id" => 2,
        "title" => "Visit my GitHub",
        "link" => "https://github.com/AhmedSfn02",
        "class" => "btn-pro2"
    ]
];

$footerLink = [
    "id" => "home",
    "title" => "Back to top ↑"
];


require "portfolio.php";

?>