<?php
/**
 * One-off generator for Moodvie's original retro poster artwork.
 * Run: php tools/generate_posters.php
 */

declare(strict_types=1);

$data = json_decode(file_get_contents(__DIR__ . '/../data/movies.json'), true);
$outDir = __DIR__ . '/../assets/images/posters';

$cream = '#F5F0E6';
$paper = '#FBF7EE';
$blue = '#1834A6';
$softBlue = '#D7DFFF';
$gold = '#E9CF88';
$navy = '#0F172A';

$display = "'Arial Black', 'Helvetica Neue', Arial, sans-serif";
$serif = "Georgia, 'Times New Roman', serif";

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_XML1, 'UTF-8');
}

/** Wrap an uppercase title into lines that fit $maxWidth at $size (Arial Black approximation). */
function wrap_title(string $title, float $size, float $maxWidth): array
{
    $words = preg_split('/\s+/', trim(mb_strtoupper($title))) ?: [];
    $charWidth = $size * 0.66;
    $maxChars = max(6, (int) floor($maxWidth / $charWidth));
    $lines = [];
    $current = '';

    foreach ($words as $word) {
        $candidate = $current === '' ? $word : $current . ' ' . $word;

        if (mb_strlen($candidate) <= $maxChars || $current === '') {
            $current = $candidate;
            continue;
        }

        $lines[] = $current;
        $current = $word;
    }

    if ($current !== '') {
        $lines[] = $current;
    }

    return $lines;
}

/** Pick a font size (and wrapped lines) that fit a title box. */
function fit_title(string $title, float $startSize, float $maxWidth, int $maxLines): array
{
    $size = $startSize;

    while ($size > 28) {
        $lines = wrap_title($title, $size, $maxWidth);

        if (count($lines) <= $maxLines) {
            return [$size, $lines];
        }

        $size -= 6;
    }

    return [$size, wrap_title($title, $size, $maxWidth)];
}

function tspans(array $lines, float $x, float $startY, float $lineHeight, string $extra = ''): string
{
    $out = '';
    foreach ($lines as $index => $line) {
        $y = $startY + $index * $lineHeight;
        $out .= '<tspan x="' . $x . '" y="' . $y . '"' . $extra . '>' . e($line) . '</tspan>';
    }
    return $out;
}

function star(float $cx, float $cy, float $outer, string $fill, string $stroke = 'none', float $strokeWidth = 0): string
{
    $points = [];
    for ($i = 0; $i < 10; $i++) {
        $radius = $i % 2 === 0 ? $outer : $outer * 0.42;
        $angle = -M_PI / 2 + $i * M_PI / 5;
        $points[] = round($cx + cos($angle) * $radius, 2) . ',' . round($cy + sin($angle) * $radius, 2);
    }

    return '<polygon points="' . implode(' ', $points) . '" fill="' . $fill . '" stroke="' . $stroke . '" stroke-width="' . $strokeWidth . '"/>';
}

function filmHoles(float $x, float $y, float $width, float $height, string $color): string
{
    $out = '';
    for ($top = $y + 10; $top < $y + $height - 10; $top += 34) {
        $out .= '<rect x="' . $x . '" y="' . $top . '" width="' . ($width / 2 - 6) . '" height="16" rx="2" fill="' . $color . '" opacity="0.85"/>';
        $out .= '<rect x="' . ($x + $width / 2 + 6) . '" y="' . $top . '" width="' . ($width / 2 - 6) . '" height="16" rx="2" fill="' . $color . '" opacity="0.85"/>';
    }
    return $out;
}

foreach ($data['movies'] as $index => $movie) {
    $title = $movie['title'];
    $year = (string) $movie['year'];
    $variant = $index % 4;
    // Poster filenames are stored in the dataset; reuse that basename.
    $basename = basename($movie['poster']);
    $safeTitle = e(mb_strtoupper($title));

    $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 600 900" width="600" height="900">';
    $svg .= '<title>' . $safeTitle . ' (' . e($year) . ') — Moodvie poster</title>';
    $svg .= '<desc>Original retro poster artwork generated for Moodvie.</desc>';

    if ($variant === 0) {
        /* ---- Marquee: blue band on cream, oversized gold star ---- */
        [$size, $lines] = fit_title($title, 62, 470, 4);
        $lineHeight = $size * 1.03;
        $startY = 830 - (count($lines) - 1) * $lineHeight - 90;

        $svg .= '<rect width="600" height="900" fill="' . $paper . '"/>';
        $svg .= '<rect width="600" height="150" fill="' . $blue . '"/>';
        $svg .= '<text x="44" y="70" font-family="' . $display . '" font-size="26" letter-spacing="4" fill="' . $cream . '">MOODVIE</text>';
        $svg .= '<text x="44" y="102" font-family="' . $serif . '" font-style="italic" font-size="20" fill="' . $gold . '">Film Club presents</text>';
        $svg .= star(500, 76, 34, $gold, $navy, 2);
        $svg .= '<circle cx="470" cy="470" r="250" fill="' . $softBlue . '" opacity="0.55"/>';
        $svg .= '<circle cx="470" cy="470" r="250" fill="none" stroke="' . $blue . '" stroke-width="2"/>';
        $svg .= '<text x="44" y="330" font-family="' . $display . '" font-size="15" letter-spacing="5" fill="' . $blue . '">A MOODVIE SELECTION</text>';
        $svg .= '<text font-family="' . $display . '" font-size="' . $size . '" fill="' . $navy . '" letter-spacing="-1">' . tspans($lines, 44, $startY, $lineHeight) . '</text>';
        $svg .= '<rect x="44" y="' . ($startY + (count($lines) - 1) * $lineHeight + 34) . '" width="150" height="4" fill="' . $blue . '"/>';
        $svg .= '<rect y="812" width="600" height="88" fill="' . $gold . '"/>';
        $svg .= '<text x="44" y="866" font-family="' . $display . '" font-size="22" letter-spacing="2" fill="' . $navy . '">' . e($year) . '</text>';
        $svg .= '<text x="556" y="866" text-anchor="end" font-family="' . $display . '" font-size="13" letter-spacing="3" fill="' . $navy . '">ADMIT ONE</text>';
    } elseif ($variant === 1) {
        /* ---- Sunburst: radiating rays, cream circle, big serif accent ---- */
        [$size, $lines] = fit_title($title, 48, 360, 4);
        $lineHeight = $size * 1.05;
        $blockHeight = (count($lines) - 1) * $lineHeight;
        $startY = 560 - $blockHeight / 2;

        $svg .= '<rect width="600" height="900" fill="' . $blue . '"/>';
        for ($angle = 0; $angle < 360; $angle += 15) {
            $rad = deg2rad($angle);
            $x2 = 300 + cos($rad) * 900;
            $y2 = 700 + sin($rad) * 900;
            $svg .= '<line x1="300" y1="700" x2="' . round($x2, 1) . '" y2="' . round($y2, 1) . '" stroke="' . $gold . '" stroke-width="2" opacity="0.16"/>';
        }
        $svg .= '<text x="300" y="70" text-anchor="middle" font-family="' . $display . '" font-size="22" letter-spacing="6" fill="' . $cream . '">MOODVIE</text>';
        $svg .= '<text x="300" y="102" text-anchor="middle" font-family="' . $serif . '" font-style="italic" font-size="19" fill="' . $gold . '">picture club</text>';
        $svg .= '<circle cx="300" cy="560" r="235" fill="' . $cream . '"/>';
        $svg .= '<circle cx="300" cy="560" r="235" fill="none" stroke="' . $navy . '" stroke-width="2"/>';
        $svg .= '<text x="300" y="340" text-anchor="middle" font-family="' . $display . '" font-size="14" letter-spacing="5" fill="' . $blue . '">NOW SHOWING</text>';
        $svg .= '<text text-anchor="middle" font-family="' . $display . '" font-size="' . $size . '" fill="' . $navy . '" letter-spacing="-1">' . tspans($lines, 300, $startY, $lineHeight) . '</text>';
        $svg .= '<text x="300" y="' . ($startY + $blockHeight + 70) . '" text-anchor="middle" font-family="' . $serif . '" font-style="italic" font-size="26" fill="' . $blue . '">' . e($year) . '</text>';
        $svg .= '<rect y="812" width="600" height="88" fill="' . $navy . '"/>';
        $svg .= '<text x="300" y="863" text-anchor="middle" font-family="' . $display . '" font-size="12" letter-spacing="4" fill="' . $gold . '">A MOODVIE FILM CLUB PRESENTATION</text>';
    } elseif ($variant === 2) {
        /* ---- Split: film strip edge, blue title block, gold footer ---- */
        [$size, $lines] = fit_title($title, 54, 430, 4);
        $lineHeight = $size * 1.04;
        $startY = 770 - (count($lines) - 1) * $lineHeight;

        $svg .= '<rect width="600" height="900" fill="' . $cream . '"/>';
        $svg .= '<rect width="600" height="130" fill="' . $paper . '"/>';
        $svg .= '<text x="44" y="66" font-family="' . $display . '" font-size="24" letter-spacing="3" fill="' . $blue . '">MOODVIE FILM CLUB</text>';
        $svg .= '<rect x="44" y="88" width="512" height="2" fill="' . $navy . '"/>';
        $svg .= '<text x="44" y="118" font-family="' . $serif . '" font-style="italic" font-size="17" fill="' . $navy . '">A picture for every mood</text>';
        $svg .= '<circle cx="452" cy="330" r="150" fill="' . $softBlue . '"/>';
        $svg .= '<circle cx="452" cy="330" r="150" fill="none" stroke="' . $blue . '" stroke-width="2"/>';
        $svg .= star(452, 330, 58, $gold, $navy, 2);
        $svg .= '<text x="44" y="250" font-family="' . $display . '" font-size="14" letter-spacing="4" fill="' . $blue . '">MOODVIE PICTURES</text>';
        $svg .= '<text x="44" y="290" font-family="' . $serif . '" font-style="italic" font-size="30" fill="' . $navy . '">Certified</text>';
        $svg .= '<text x="44" y="326" font-family="' . $serif . '" font-style="italic" font-size="30" fill="' . $navy . '">good night</text>';
        $svg .= '<rect y="520" width="600" height="300" fill="' . $blue . '"/>';
        $svg .= '<text font-family="' . $display . '" font-size="' . $size . '" fill="' . $cream . '" letter-spacing="-1">' . tspans($lines, 44, $startY, $lineHeight) . '</text>';
        $svg .= '<rect y="820" width="600" height="80" fill="' . $gold . '"/>';
        $svg .= '<text x="44" y="868" font-family="' . $display . '" font-size="20" letter-spacing="2" fill="' . $navy . '">' . e($year) . '</text>';
        $svg .= star(540, 860, 12, $navy);
        $svg .= filmHoles(0, 130, 28, 690, $navy);
        $svg .= filmHoles(572, 130, 28, 690, $navy);
    } else {
        /* ---- Noir: navy poster, gold frame, centred type ---- */
        [$size, $lines] = fit_title($title, 56, 420, 4);
        $lineHeight = $size * 1.04;
        $blockHeight = (count($lines) - 1) * $lineHeight;
        $startY = 470 - $blockHeight / 2;

        $svg .= '<rect width="600" height="900" fill="' . $navy . '"/>';
        $svg .= '<rect x="28" y="28" width="544" height="844" fill="none" stroke="' . $gold . '" stroke-width="3"/>';
        $svg .= '<rect x="42" y="42" width="516" height="816" fill="none" stroke="' . $gold . '" stroke-width="1" opacity="0.5"/>';
        $svg .= '<text x="300" y="128" text-anchor="middle" font-family="' . $display . '" font-size="18" letter-spacing="6" fill="' . $gold . '">MOODVIE</text>';
        $svg .= star(300, 190, 30, $gold, 'none', 0);
        $svg .= '<text x="300" y="268" text-anchor="middle" font-family="' . $serif . '" font-style="italic" font-size="27" fill="' . $softBlue . '">A film for tonight</text>';
        $svg .= '<text text-anchor="middle" font-family="' . $display . '" font-size="' . $size . '" fill="' . $cream . '" letter-spacing="-1">' . tspans($lines, 300, $startY, $lineHeight) . '</text>';
        $svg .= '<rect x="230" y="' . ($startY + $blockHeight + 44) . '" width="140" height="2" fill="' . $gold . '"/>';
        $svg .= '<text x="300" y="' . ($startY + $blockHeight + 100) . '" text-anchor="middle" font-family="' . $display . '" font-size="30" letter-spacing="6" fill="' . $gold . '">' . e($year) . '</text>';
        $svg .= '<text x="300" y="812" text-anchor="middle" font-family="' . $display . '" font-size="11" letter-spacing="5" fill="' . $softBlue . '">MEMBERS ONLY &#183; MOODVIE FILM CLUB</text>';
    }

    $svg .= '</svg>';

    file_put_contents($outDir . '/' . $basename, $svg);
    echo "wrote {$basename}\n";
}

/* Placeholder used when a poster is missing or fails to load. */
$placeholder = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 600 900" width="600" height="900">
  <title>Poster not available</title>
  <rect width="600" height="900" fill="{$cream}"/>
  <rect x="26" y="26" width="548" height="848" fill="none" stroke="{$blue}" stroke-width="2" stroke-dasharray="10 8"/>
  <text x="300" y="120" text-anchor="middle" font-family="Arial Black, Arial, sans-serif" font-size="18" letter-spacing="5" fill="{$blue}">MOODVIE</text>
  <circle cx="300" cy="400" r="120" fill="{$softBlue}"/>
  <polygon points="300,300 322,364 390,364 335,404 355,470 300,430 245,470 265,404 210,364 278,364" fill="{$gold}" stroke="{$navy}" stroke-width="2"/>
  <text x="300" y="590" text-anchor="middle" font-family="Georgia, serif" font-style="italic" font-size="30" fill="{$navy}">Poster not available</text>
  <text x="300" y="632" text-anchor="middle" font-family="Arial, sans-serif" font-size="14" letter-spacing="2" fill="{$blue}">SORRY, THE ART IS STILL IN THE VAULT</text>
  <rect y="812" width="600" height="88" fill="{$gold}"/>
  <text x="300" y="864" text-anchor="middle" font-family="Arial Black, Arial, sans-serif" font-size="11" letter-spacing="4" fill="{$navy}">ADMIT ONE &#183; MOODVIE FILM CLUB</text>
</svg>
SVG;

file_put_contents(__DIR__ . '/../assets/images/placeholder.svg', $placeholder);
echo "wrote placeholder.svg\n";

/* Favicon: gold star on royal blue. */
$favicon = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" width="64" height="64">
  <rect width="64" height="64" rx="10" fill="{$blue}"/>
  <polygon points="32,11 37,26 53,26 40,35 45,50 32,41 19,50 24,35 11,26 27,26" fill="{$gold}" stroke="{$navy}" stroke-width="2" stroke-linejoin="round"/>
</svg>
SVG;

file_put_contents(__DIR__ . '/../assets/images/favicon.svg', $favicon);
echo "wrote favicon.svg\n";
