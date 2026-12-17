<?php
/**
 * Moodvie — shared helpers.
 *
 * Data access, input validation and the rule-based recommendation engine live
 * here, completely separated from the HTML views.
 */

declare(strict_types=1);

const MOODVIE_DATA_FILE = __DIR__ . '/../data/movies.json';
const MOODVIE_PLACEHOLDER = 'assets/images/placeholder.svg';
const MOODVIE_MAX_RECOMMENDATIONS = 6;
const MOODVIE_MIN_DURATION = 10;
const MOODVIE_MAX_DURATION = 180;
const MOODVIE_DURATION_ERROR = 'Please enter a whole number between 10 and 180 minutes.';

/**
 * The six supported moods, in display order.
 *
 * Every entry owns its own icon markup so the view only has to loop over this
 * array. Keeping the list in one place is what makes validation and rendering
 * agree with each other.
 *
 * @return array<string, array{label: string, tagline: string, description: string, icon: string}>
 */
function mood_categories(): array
{
    return [
        'happy' => [
            'label'       => 'Happy',
            'tagline'     => 'Feeling Good',
            'description' => 'Bright, funny films that leave you smiling.',
            'icon'        => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M8.5 14.5c.9 1.2 2.1 1.8 3.5 1.8s2.6-.6 3.5-1.8"/><path d="M9 9.5h.01M15 9.5h.01"/></svg>',
        ],
        'sad' => [
            'label'       => 'Sad',
            'tagline'     => 'Need a Cry',
            'description' => 'Emotional stories for a good, honest sob.',
            'icon'        => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 3.5c3.4 4.2 5.5 7 5.5 9.6a5.5 5.5 0 0 1-11 0C6.5 10.5 8.6 7.7 12 3.5Z"/><path d="M9.5 14.8h.01M14.5 14.8h.01"/><path d="M9.8 17.2c.7.7 1.4 1 2.2 1s1.5-.3 2.2-1"/></svg>',
        ],
        'relaxed' => [
            'label'       => 'Relaxed',
            'tagline'     => 'Just Chilling',
            'description' => 'Slow, gentle films for an easy evening.',
            'icon'        => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 15.5h16"/><path d="M6 15.5V9.8A2.8 2.8 0 0 1 8.8 7h6.4A2.8 2.8 0 0 1 18 9.8v5.7"/><path d="M9.5 11.5c.8-.7 1.6-1 2.5-1s1.7.3 2.5 1"/><path d="M8 19h8"/></svg>',
        ],
        'romantic' => [
            'label'       => 'Romantic',
            'tagline'     => 'Hopeless Romantic',
            'description' => 'Love stories worth swooning over.',
            'icon'        => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 20s-7.5-4.6-7.5-9.4A4.1 4.1 0 0 1 12 7.9a4.1 4.1 0 0 1 7.5 2.7C19.5 15.4 12 20 12 20Z"/></svg>',
        ],
        'excited' => [
            'label'       => 'Excited',
            'tagline'     => 'Need a Thrill',
            'description' => 'Fast, tense films that grab you and do not let go.',
            'icon'        => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M13.5 3 6 13.5h5L10.5 21 18 10.5h-5L13.5 3Z"/></svg>',
        ],
        'stressed' => [
            'label'       => 'Stressed',
            'tagline'     => 'Need a Break',
            'description' => 'Soft, comforting watches to unwind with.',
            'icon'        => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M20 14.5A8 8 0 0 1 9.5 4a8 8 0 1 0 10.5 10.5Z"/><path d="M17 5.5 18 4M20.5 8.5 22 8M15.5 3v1.5"/></svg>',
        ],
    ];
}

/**
 * Escape a value for safe HTML output (XSS protection).
 */
function esc(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Normalise raw mood input coming from the request.
 *
 * Anything that is not a plain string (arrays, missing keys, numbers) becomes
 * an empty string so the caller can treat it as "no valid mood".
 */
function normalize_mood(mixed $raw): string
{
    if (!is_string($raw)) {
        return '';
    }

    return strtolower(trim($raw));
}

/**
 * Server-side whitelist validation: is this one of the six mood slugs?
 */
function is_valid_mood(string $mood): bool
{
    return $mood !== '' && array_key_exists($mood, mood_categories());
}

/**
 * Load and normalise the movie dataset.
 *
 * @throws RuntimeException when the file is missing, unreadable, not valid
 *                          JSON, or has no usable movie entries.
 * @return list<array<string, mixed>>
 */
function load_movie_data(string $path = MOODVIE_DATA_FILE): array
{
    if (!is_file($path) || !is_readable($path)) {
        throw new RuntimeException('Movie data file is missing or unreadable.');
    }

    $json = file_get_contents($path);

    if ($json === false) {
        throw new RuntimeException('Movie data file could not be read.');
    }

    $decoded = json_decode($json, true);

    if (!is_array($decoded) || !isset($decoded['movies']) || !is_array($decoded['movies'])) {
        throw new RuntimeException('Movie data file is corrupted (invalid JSON structure).');
    }

    $movies = [];

    foreach ($decoded['movies'] as $movie) {
        if (!is_array($movie) || !isset($movie['title'], $movie['moods']) || !is_array($movie['moods'])) {
            continue;
        }
        $movies[] = $movie;
    }

    if ($movies === []) {
        throw new RuntimeException('Movie data file contains no usable movie entries.');
    }

    return $movies;
}

/**
 * Rule-based recommendation engine.
 *
 * A movie is recommended when its "moods" list contains the requested mood.
 * The optional limit keeps the watchlist between three and six cards while the
 * dataset keeps growing.
 *
 * @param list<array<string, mixed>> $movies
 * @throws InvalidArgumentException when $mood is not a known category.
 * @return list<array<string, mixed>> Matching movies with a match_reason key.
 */
function find_recommendations(array $movies, string $mood, int $limit = MOODVIE_MAX_RECOMMENDATIONS): array
{
    if (!is_valid_mood($mood)) {
        throw new InvalidArgumentException('Unknown mood category: ' . $mood);
    }

    if ($limit < 1) {
        return [];
    }

    $recommendations = [];

    foreach ($movies as $movie) {
        if (!in_array($mood, $movie['moods'], true)) {
            continue;
        }

        $reasons = isset($movie['reasons']) && is_array($movie['reasons']) ? $movie['reasons'] : [];
        $movie['match_reason'] = isset($reasons[$mood]) && is_string($reasons[$mood])
            ? $reasons[$mood]
            : 'A film we think belongs on your list tonight.';

        $recommendations[] = $movie;

        if (count($recommendations) >= $limit) {
            break;
        }
    }

    return $recommendations;
}

/**
 * Validate the optional "maximum movie duration" form input.
 *
 * The form sends a string. Empty input (null or whitespace) means the filter
 * is not used. Anything else must be a whole number written with digits only,
 * between 10 and 180 minutes inclusive; decimals, negative numbers, text and
 * non-string values are rejected with the same friendly message so the server
 * never trusts browser-side validation.
 *
 * Branches are kept explicit so this function can be used later for white box
 * testing (control flow graph, cyclomatic complexity, independent paths).
 *
 * @return array{valid: bool, applied: bool, value: ?int, error: ?string}
 */
function validate_duration(mixed $raw): array
{
    $invalid = [
        'valid'   => false,
        'applied' => false,
        'value'   => null,
        'error'   => MOODVIE_DURATION_ERROR,
    ];

    /* Missing field: the duration filter is optional. */
    if ($raw === null) {
        return ['valid' => true, 'applied' => false, 'value' => null, 'error' => null];
    }

    if (!is_string($raw)) {
        return $invalid;
    }

    $text = trim($raw);

    /* Empty input: the duration filter is not used. */
    if ($text === '') {
        return ['valid' => true, 'applied' => false, 'value' => null, 'error' => null];
    }

    /* Digits only: rejects decimals (120.5), signs (+120), spaces inside and text. */
    if (preg_match('/^\d+$/', $text) !== 1) {
        return $invalid;
    }

    $minutes = (int) $text;

    if ($minutes < MOODVIE_MIN_DURATION) {
        return $invalid;
    }

    if ($minutes > MOODVIE_MAX_DURATION) {
        return $invalid;
    }

    return ['valid' => true, 'applied' => true, 'value' => $minutes, 'error' => null];
}

/**
 * Keep only movies whose runtime is less than or equal to the maximum.
 *
 * A null maximum means the optional duration filter is not active, so the
 * list is returned unchanged.
 *
 * @param list<array<string, mixed>> $movies
 * @return list<array<string, mixed>>
 */
function filter_by_duration(array $movies, ?int $maxMinutes): array
{
    if ($maxMinutes === null) {
        return $movies;
    }

    $filtered = [];

    foreach ($movies as $movie) {
        if (!isset($movie['runtime_minutes']) || !is_numeric($movie['runtime_minutes'])) {
            continue;
        }

        if ((int) $movie['runtime_minutes'] <= $maxMinutes) {
            $filtered[] = $movie;
        }
    }

    return $filtered;
}

/**
 * Build the final watchlist: match the mood, apply the optional duration
 * filter, then keep at most $limit films.
 *
 * @param list<array<string, mixed>> $movies
 * @throws InvalidArgumentException when $mood is not a known category.
 * @return list<array<string, mixed>>
 */
function recommend_movies(array $movies, string $mood, ?int $maxMinutes = null, int $limit = MOODVIE_MAX_RECOMMENDATIONS): array
{
    $moodMatches = find_recommendations($movies, $mood, count($movies));
    $eligible    = filter_by_duration($moodMatches, $maxMinutes);

    if ($limit < 1) {
        return [];
    }

    return array_slice($eligible, 0, $limit);
}

/**
 * Pick one movie at random from a list of already validated recommendations.
 *
 * Returns null when the list is empty; a single movie is returned as-is.
 * random_int() is used instead of rand() for an unbiased choice.
 *
 * @param list<array<string, mixed>> $movies
 * @return array<string, mixed>|null
 */
function pick_random_movie(array $movies): ?array
{
    $count = count($movies);

    if ($count === 0) {
        return null;
    }

    if ($count === 1) {
        return $movies[0];
    }

    return $movies[random_int(0, $count - 1)];
}

/**
 * Resolve the poster path for a movie, falling back to the placeholder when
 * the artwork is missing on disk.
 *
 * @param array<string, mixed> $movie
 */
function movie_poster(array $movie): string
{
    $poster = isset($movie['poster']) && is_string($movie['poster']) ? $movie['poster'] : '';

    if ($poster === '' || !is_file(__DIR__ . '/../' . ltrim($poster, '/'))) {
        return MOODVIE_PLACEHOLDER;
    }

    return $poster;
}

/**
 * Human friendly runtime, e.g. 103 -> "1h 43m".
 */
function format_runtime(int $minutes): string
{
    if ($minutes < 60) {
        return $minutes . 'm';
    }

    $hours = intdiv($minutes, 60);
    $rest  = $minutes % 60;

    return $rest === 0 ? $hours . 'h' : $hours . 'h ' . $rest . 'm';
}

/**
 * Comma separated, escaped genre list.
 *
 * @param array<string, mixed> $movie
 */
function movie_genres(array $movie): string
{
    if (!isset($movie['genres']) || !is_array($movie['genres'])) {
        return '—';
    }

    return esc(implode(', ', array_map(static fn ($genre): string => (string) $genre, $movie['genres'])));
}
