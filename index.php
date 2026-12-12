<?php
/**
 * Moodvie — mood-based movie recommendation.
 *
 * The request is processed on the server: the mood is validated against the
 * whitelist, movies are matched against the JSON dataset, and the resulting
 * watchlist is rendered. JavaScript only handles presentation.
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$moods      = mood_categories();
$movies     = [];
$dataError  = null;
$formError  = null;
$noResults  = false;
$submitted  = false;
$selectedMood = '';
$recommendations = [];

try {
    $movies = load_movie_data();
} catch (RuntimeException $exception) {
    $dataError = 'The movie library is unavailable right now: ' . $exception->getMessage();
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $submitted = true;
    $moodInput = normalize_mood($_POST['mood'] ?? null);

    if ($moodInput === '') {
        $formError = 'Pick a mood first — it is the only thing we need from you.';
    } elseif (!is_valid_mood($moodInput)) {
        $formError = 'That is not one of our six moods. Choose Happy, Sad, Relaxed, Romantic, Excited or Stressed.';
    } elseif ($dataError !== null) {
        $formError = 'We could not build a watchlist because the movie library failed to load.';
    } else {
        $selectedMood    = $moodInput;
        $recommendations = find_recommendations($movies, $selectedMood);

        if ($recommendations === []) {
            $noResults = true;
        }
    }
}

$activeMood   = $selectedMood !== '' ? $moods[$selectedMood] : null;
$movieCount   = $movies !== [] ? count($movies) : 36;
$scrollTarget = '';

if ($recommendations !== []) {
    $scrollTarget = '#discover';
} elseif ($submitted) {
    $scrollTarget = '#mood';
}

$pageTitle = $activeMood !== null
    ? $activeMood['tagline'] . ' — Moodvie'
    : 'Moodvie — Less Scrolling. More Watching.';

require __DIR__ . '/includes/header.php';
?>

<main id="main">
    <!-- ============================== HERO ============================== -->
    <section class="hero" id="home">
        <div class="wrap hero-inner">
            <div class="hero-copy">
                <p class="eyebrow">
                    <span class="eyebrow-star" aria-hidden="true">&#9733;</span>
                    The art of choosing
                </p>

                <h1 class="hero-title">
                    <span class="hero-title-line">Less scrolling.</span>
                    <span class="hero-title-line hero-title-line--serif">More watching.</span>
                </h1>

                <p class="hero-lede">
                    Not sure what to watch? Find a movie that matches your mood and make your
                    movie time a little better.
                </p>

                <div class="hero-actions">
                    <a class="btn btn--gold" href="#mood">
                        Find my movie
                        <span class="btn-arrow" aria-hidden="true">&rarr;</span>
                    </a>
                    <p class="hero-caption">Six moods. Up to six films. No account required.</p>
                </div>
            </div>

            <div class="hero-art" aria-hidden="true">
                <div class="ticket ticket--back">
                    <span class="ticket-small">Moodvie Pictures</span>
                    <span class="ticket-mid">Admit one</span>
                    <span class="ticket-small">Row M &middot; Seat 06</span>
                </div>

                <div class="ticket ticket--front">
                    <div class="ticket-head">
                        <span>Feature presentation</span>
                        <span>No. 006</span>
                    </div>
                    <p class="ticket-title">Pick a mood.<br>We pick the film.</p>
                    <div class="ticket-dash"></div>
                    <div class="ticket-foot">
                        <div class="ticket-barcode"></div>
                        <span class="ticket-small">All moods &middot; All nights</span>
                    </div>
                    <svg class="ticket-star" viewBox="0 0 24 24">
                        <path d="M12 1.8l3.1 6.4 7 1-5.1 5 1.2 7-6.2-3.3-6.2 3.3 1.2-7-5.1-5 7-1L12 1.8z"/>
                    </svg>
                </div>

                <div class="hero-stamp">
                    <span>Mood based</span>
                    <strong>Certified</strong>
                    <span>Good night</span>
                </div>

                <div class="hero-filmstrip"></div>
            </div>
        </div>

        <div class="wrap hero-meta">
            <span>Mood-based picks</span>
            <span><?= esc($movieCount) ?> films in the archive</span>
            <span>Open nightly</span>
            <span>No login, ever</span>
        </div>
    </section>

    <div class="marquee" aria-hidden="true">
        <div class="marquee-track">
            <span>Now showing &mdash; mood-based recommendations</span>
            <span>&#9733;</span>
            <span>Less scrolling, more watching</span>
            <span>&#9733;</span>
            <span>Your mood is the only ticket</span>
            <span>&#9733;</span>
            <span>Now showing &mdash; mood-based recommendations</span>
            <span>&#9733;</span>
            <span>Less scrolling, more watching</span>
            <span>&#9733;</span>
            <span>Your mood is the only ticket</span>
            <span>&#9733;</span>
        </div>
    </div>

    <!-- =========================== MOOD PICKER =========================== -->
    <section class="section mood-section" id="mood">
        <div class="wrap">
            <div class="section-head">
                <div>
                    <p class="section-label"><span>01</span> / Select your mood</p>
                    <h2 class="section-title">How are you feeling <em>today?</em></h2>
                </div>
                <p class="section-note">
                    Choose the one that sounds like your evening. We will keep the list short,
                    because deciding is supposed to be the easy part.
                </p>
            </div>

            <?php if ($formError !== null): ?>
                <div class="alert" role="alert">
                    <span class="alert-mark" aria-hidden="true">!</span>
                    <p><?= esc($formError) ?></p>
                </div>
            <?php endif; ?>

            <form class="mood-form" action="index.php#mood" method="post" novalidate>
                <fieldset class="mood-fieldset">
                    <legend class="sr-only">Select one mood</legend>

                    <div class="mood-grid">
                        <?php $position = 0; ?>
                        <?php foreach ($moods as $slug => $mood): ?>
                            <?php
                            $position++;
                            $inputId = 'mood-' . $slug;
                            ?>
                            <div class="mood-option">
                                <input
                                    class="mood-input"
                                    type="radio"
                                    name="mood"
                                    id="<?= esc($inputId) ?>"
                                    value="<?= esc($slug) ?>"
                                    <?= $selectedMood === $slug ? 'checked' : '' ?>
                                >
                                <label class="mood-card" for="<?= esc($inputId) ?>">
                                    <span class="mood-card-top">
                                        <span class="mood-icon"><?= $mood['icon'] ?></span>
                                        <span class="mood-index"><?= esc(str_pad((string) $position, 2, '0', STR_PAD_LEFT)) ?></span>
                                    </span>
                                    <span class="mood-name"><?= esc($mood['label']) ?></span>
                                    <span class="mood-tagline"><?= esc($mood['tagline']) ?></span>
                                    <span class="mood-desc"><?= esc($mood['description']) ?></span>
                                    <span class="mood-check" aria-hidden="true">
                                        <svg viewBox="0 0 24 24"><path d="M4.5 12.5l5 5 10-11"/></svg>
                                    </span>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </fieldset>

                <div class="mood-submit">
                    <button class="btn btn--blue" type="submit">
                        Find my movie
                        <span class="btn-arrow" aria-hidden="true">&rarr;</span>
                    </button>
                    <p class="mood-hint">
                        One mood is enough. Your pick is checked on the server before anything is recommended.
                    </p>
                </div>
            </form>
        </div>
    </section>

    <!-- ============================ WATCHLIST ============================ -->
    <section class="section watchlist-section" id="discover">
        <div class="wrap">
            <div class="section-head section-head--tight">
                <div>
                    <p class="section-label"><span>02</span> / Your watchlist</p>
                    <h2 class="section-title">Curated for <em>your mood.</em></h2>
                </div>
                <?php if ($recommendations !== []): ?>
                    <a class="link-reset" href="index.php#mood">Change mood &#8635;</a>
                <?php endif; ?>
            </div>

            <?php if ($dataError !== null): ?>
                <div class="alert" role="alert">
                    <span class="alert-mark" aria-hidden="true">!</span>
                    <p><?= esc($dataError) ?></p>
                </div>
            <?php endif; ?>

            <?php if ($recommendations !== [] && $activeMood !== null): ?>
                <div class="results-bar">
                    <p class="results-kicker">Now showing</p>
                    <p class="results-title">
                        <?= esc(count($recommendations)) ?> films for <em><?= esc($activeMood['tagline']) ?></em>
                    </p>
                    <p class="results-sub">Selected mood: <?= esc($activeMood['label']) ?></p>
                </div>

                <ul class="movie-grid">
                    <?php foreach ($recommendations as $index => $movie): ?>
                        <?php
                        $movieId    = (string) ($movie['id'] ?? 'movie-' . $index);
                        $movieTitle = (string) ($movie['title'] ?? 'Untitled');
                        $movieYear  = isset($movie['year']) ? (string) $movie['year'] : '—';
                        $runtime    = isset($movie['runtime_minutes']) ? (int) $movie['runtime_minutes'] : 0;
                        $modalId    = 'modal-' . $movieId;
                        ?>
                        <li class="movie-item">
                            <article class="movie-card">
                                <figure class="poster-frame">
                                    <img
                                        src="<?= esc(movie_poster($movie)) ?>"
                                        alt="Poster for <?= esc($movieTitle) ?> (<?= esc($movieYear) ?>)"
                                        width="600"
                                        height="900"
                                        loading="lazy"
                                        data-fallback="<?= esc(MOODVIE_PLACEHOLDER) ?>"
                                    >
                                    <span class="poster-tag"><?= esc($activeMood['tagline']) ?></span>
                                </figure>

                                <div class="movie-body">
                                    <h3 class="movie-title"><?= esc($movieTitle) ?></h3>
                                    <p class="movie-meta">
                                        <span><?= esc($movieYear) ?></span>
                                        <span aria-hidden="true">&middot;</span>
                                        <span><?= esc($runtime > 0 ? format_runtime($runtime) : 'Runtime n/a') ?></span>
                                    </p>
                                    <p class="movie-genres"><?= movie_genres($movie) ?></p>
                                    <p class="movie-synopsis"><?= esc($movie['synopsis'] ?? '') ?></p>

                                    <div class="match-box">
                                        <p class="match-label">Why it fits</p>
                                        <p class="match-text"><?= esc($movie['match_reason'] ?? '') ?></p>
                                    </div>

                                    <button class="text-btn" type="button" data-modal-target="<?= esc($modalId) ?>">
                                        Full details
                                        <span aria-hidden="true">&rarr;</span>
                                    </button>
                                </div>
                            </article>

                            <dialog class="movie-modal" id="<?= esc($modalId) ?>" aria-labelledby="<?= esc($modalId) ?>-title">
                                <div class="modal-inner">
                                    <button class="modal-close" type="button" data-modal-close aria-label="Close details">
                                        <span aria-hidden="true">&times;</span>
                                    </button>

                                    <img
                                        class="modal-poster"
                                        src="<?= esc(movie_poster($movie)) ?>"
                                        alt="Poster for <?= esc($movieTitle) ?>"
                                        width="600"
                                        height="900"
                                        data-fallback="<?= esc(MOODVIE_PLACEHOLDER) ?>"
                                    >

                                    <div class="modal-copy">
                                        <p class="modal-kicker">Moodvie pick &middot; <?= esc($activeMood['label']) ?></p>
                                        <h3 class="modal-title" id="<?= esc($modalId) ?>-title"><?= esc($movieTitle) ?></h3>
                                        <p class="movie-meta">
                                            <span><?= esc($movieYear) ?></span>
                                            <span aria-hidden="true">&middot;</span>
                                            <span><?= esc($runtime > 0 ? format_runtime($runtime) : 'Runtime n/a') ?></span>
                                        </p>
                                        <p class="modal-genres"><?= movie_genres($movie) ?></p>
                                        <p class="modal-synopsis"><?= esc($movie['synopsis'] ?? '') ?></p>

                                        <div class="match-box match-box--modal">
                                            <p class="match-label">Why we picked it</p>
                                            <p class="match-text"><?= esc($movie['match_reason'] ?? '') ?></p>
                                        </div>

                                        <p class="modal-footnote">
                                            Moodvie is a recommendation club, not a streaming service.
                                            Watch it wherever you normally do.
                                        </p>
                                    </div>
                                </div>
                            </dialog>
                        </li>
                    <?php endforeach; ?>
                </ul>

            <?php elseif ($noResults && $activeMood !== null): ?>
                <div class="empty-state empty-state--notice">
                    <span class="empty-star" aria-hidden="true">&#9733;</span>
                    <h3 class="empty-title">The reel came up empty.</h3>
                    <p class="empty-text">
                        No films are tagged for <strong><?= esc($activeMood['tagline']) ?></strong> yet.
                        Try another mood and we will find something for you.
                    </p>
                    <a class="btn btn--blue btn--small" href="index.php#mood">Pick another mood</a>
                </div>

            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-ticket" aria-hidden="true">
                        <span class="ticket-small">Moodvie Pictures</span>
                        <span class="empty-ticket-title">Your seat<br>is saved.</span>
                        <span class="ticket-small">Admit one</span>
                    </div>
                    <div class="empty-copy">
                        <span class="empty-star" aria-hidden="true">&#9733;</span>
                        <h3 class="empty-title">Your watchlist is waiting.</h3>
                        <p class="empty-text">
                            Pick a mood above, press <strong>Find my movie</strong>, and this space
                            will fill up with a small, hand-checked stack of films that fit your night.
                        </p>
                        <a class="text-btn" href="#mood">Choose your mood <span aria-hidden="true">&uarr;</span></a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- ============================== ABOUT ============================== -->
    <section class="section about-section" id="about">
        <div class="wrap about-grid">
            <div class="about-copy">
                <p class="section-label"><span>03</span> / About Moodvie</p>
                <h2 class="about-title">
                    Your personal movie <em>matchmaker.</em>
                </h2>
                <p class="about-lede">
                    Moodvie is your personal movie matchmaker. Built for those moments when you
                    want to watch something but have no idea what to choose.
                </p>
                <p class="about-text">
                    Less time searching. More time enjoying movies.
                </p>

                <div class="about-steps">
                    <div class="about-step">
                        <span class="step-number">01</span>
                        <p>Tell us how the day felt.</p>
                    </div>
                    <div class="about-step">
                        <span class="step-number">02</span>
                        <p>We match your mood to the club archive.</p>
                    </div>
                    <div class="about-step">
                        <span class="step-number">03</span>
                        <p>Take three to six films into the night.</p>
                    </div>
                </div>
            </div>

            <aside class="about-stats" aria-label="About the archive">
                <div class="stat">
                    <span class="stat-value"><?= esc($movieCount) ?></span>
                    <span class="stat-label">films in the archive</span>
                </div>
                <div class="stat">
                    <span class="stat-value">06</span>
                    <span class="stat-label">moods to choose from</span>
                </div>
                <div class="stat">
                    <span class="stat-value">00</span>
                    <span class="stat-label">accounts, passwords, paywalls</span>
                </div>
                <p class="stat-note">
                    A rule-based club. No tracking, no recommendations pulled from a black box —
                    just a small archive tagged by hand.
                </p>
            </aside>
        </div>
    </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
