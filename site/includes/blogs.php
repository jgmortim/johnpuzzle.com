<?php
$blogs = [
    [
        'title' => 'Kerning Cipher Puzzle Highlight',
        'published' => '2026-12-27',
        'modified' => '',
        'link' => '/blog/kerning-cipher/',
        'summary' => 'Kerning is the process of the adjusting the spacing between characters in a font. When done poorly, 
            adjacent letters can appear to merge and, in some case, appear as a different character entirely. For example, if the r
            and n in "morn" are too close together, the word could be read as "mom" instead. Or the word "kerning" can turn into 
            "keming". This article highlights my use of kerning as a puzzle mechanic.'
    ],
    [
        'title' => 'Index Color Case Study',
        'published' => '2026-11-23',
        'modified' => '',
        'link' => '/blog/index-color/',
        'summary' => 'Index color is the digital equivalent of a paint-by-number canvas. It has interesting real-world applications, 
            but it can also be used to create seemingly invisible images. This article is a case study of my exploration of index 
            color images as a puzzle medium.'
    ],
    [
        'title' => 'Project Highlights: Find Buzzy',
        'published' => '2026-10-31',
        'modified' => '',
        'link' => '/blog/find-buzzy/',
        'summary' => '"Find Buzzy" was an ARG that promoted, and released alongside of, the Stolen Kingdom documentary. The film\'s
            theatrical release included many official tour stops which featured a post-show Q&A panel with the filmmakers and
            producers, as well as distribution of physical "trailheads" for the 25 puzzles of the ARG. These trailheads took many
            forms including postcards, pins, and even cassette tapes. My role in bringing this ARG to life was primarily in puzzle design.
            In this role, I had the opportunity to create numerous puzzles spanning a wide range of disciplines and difficulties.
            Including the final, and most difficult, puzzle of the game.'
    ],
    [
        'title' => 'Project Highlight: Weekend at the End of the World',
        'published' => '2026-10-03',
        'modified' => '',
        'link' => '/blog/weekend/',
        'summary' => 'Weekend at the End of the World is a horror-comedy film directed by Gille Klabin. In which, the primary setting
            is a hunted cabin. Through my job at ARGHouse, I helped players experience that cabin for themselves via an interactive
            point-and-click puzzle game. Players who completed the game were eligible to win props from the movie and limited-run
            VHS copies. In addition to doing the programming for the point-and-click environment, I also designed a number of the
            game\'s puzzles. Most significantly, the final puzzle of the game.'
    ],
    [
        'title' => 'Spectrograms Case Study',
        'published' => '2026-08-30',
        'modified' => '',
        'link' => '/blog/spectrograms/',
        'summary' => 'A spectrogram is a visual representation of the spectrum of frequencies of a signal over time. Spectrograms, especially in audio signals,
            are an extremely common technique used in ARGs and puzzle hunts. They are so common that, on their own, they present virtually no challenge
            to those with a modicum of ARG experience. This article serve as a case study of my exploration of the medium of spectrograms and dives into
            ways to increase variety and difficulty in spectrogram-based puzzles.'
    ],
];

function renderBlogs(): void {
    global $blogs;
    $count = count($blogs);
    $i = 1;
    foreach ($blogs as $blog) : ?>
        <section class="main-section">
            <h2>
                <span class="article-date"><?= $blog["published"] ?></span> // <span class="article-title"><?= $blog["title"] ?></span>
            </h2>
            <p class="article-summary indent-1">
                <?= $blog["summary"] ?>
            </p>
            <p class="indent-1">
                <span class="blink">&gt;</span>
                <a href="<?= $blog["link"] ?>" class="article-link">Continue Reading</a>
            </p>
        </section>
        <?php if ($i < $count) : ?>
            <hr>
        <?php endif;
        $i++;
    endforeach;
}

function latestBlog(): array
{
    global $blogs;
    return $blogs[0];
}