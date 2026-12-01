<?php

require_once "functions.php";

$menuLinks = readJsonFile("menu.json");

$socialLinks = readJsonFile("social-links.json");

$hero = readJsonFile("hero.json");

$skills = readJsonFile("skills.json");

$projects = readJsonFile("projects.json");

$contactLinks = readJsonFile("contact-links.json");

$footerLink = readJsonFile("footer.json");

require "portfolio.php";

?>
