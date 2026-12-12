<?php
/**
 * Shared page header and navigation bar.
 *
 * Expects $pageTitle (string) to be set before inclusion.
 */
declare(strict_types=1);

$pageTitle = $pageTitle ?? 'Moodvie — Less Scrolling. More Watching.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Moodvie is a mood-based movie recommendation club. Pick how you feel, get a handful of films, and get on with movie night.">
    <meta name="theme-color" content="#1834A6">
    <title><?= esc($pageTitle) ?></title>
    <link rel="icon" href="assets/images/favicon.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=DM+Serif+Display:ital@0;1&family=Karla:ital,wght@0,400;0,500;0,700;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body data-scroll-target="<?= esc($scrollTarget ?? '') ?>">
<a class="skip-link" href="#mood">Skip to mood selection</a>

<header class="site-header">
    <div class="wrap header-inner">
        <a class="wordmark" href="#home" aria-label="Moodvie home">
            <svg class="wordmark-star" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                <path d="M12 1.8l3.1 6.4 7 1-5.1 5 1.2 7-6.2-3.3-6.2 3.3 1.2-7-5.1-5 7-1L12 1.8z"/>
            </svg>
            <span>Moodvie</span>
        </a>

        <nav class="site-nav" aria-label="Main navigation">
            <a href="#home">Home</a>
            <a href="#discover">Discover</a>
            <a href="#about">About</a>
        </nav>

        <p class="header-stamp" aria-hidden="true">
            <span>Est. 2026</span>
            <span>Open nightly</span>
        </p>
    </div>
</header>
