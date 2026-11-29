<?php
include('./includes/header.php');
include('./includes/footer.php');
include('./includes/assets.php');
include('./includes/blogs.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<title>John Puzzle</title>
    <meta charset="UTF-8">
    <meta name="keywords" content="John Puzzle, ARG, Software, Puzzle, Blog, Cicada, Cicada Detroit, Cicada Challenge, ARGHouse">
    <meta name="description" content="Personal Website of John Puzzle">
    <meta name="author" content="John Mortimore">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="images/trilobyte.svg">
	<link rel="canonical" href="https://johnpuzzle.com">
    <link rel="stylesheet" href="<?= asset('/css/index.css') ?>">
</head>
<body>
    <?php renderHeader('HOME'); ?>
    <nav id="breadcrumbs">
        Home
    </nav>
	<main id="main-content" tabindex="-1">
        <section class="main-section">
            <h2><span class="flavor-text-desktop-only">0 // </span>WELCOME</h2>
            <p>My name is John, I'm a puzzle maker and software engineer, and this is my personal website.</p>
            <p>
                I design and build interactive web infrastructure and puzzle systems at <a href="https://arghouse.com/" target="_blank">ARGHouse</a>,
                supporting the development of live Alternate Reality Games (ARGs) and immersive interactive experiences. My work bridges narrative design,
                cryptographic puzzle development, and full-stack web engineering to create dynamic campaigns that engage players across digital platforms.
            </p>
            <p>
                Outside ARGHouse, I also have nine years of professional experience with software engineering. Including 6 years of experience with
                full-stack web development. Some of my independent software projects are listed below.
            </p>
        </section>
        <hr>
        <section class="main-section">
            <?php $blog = latestBlog(); ?>
            <h2><span class="flavor-text-desktop-only">1 // </span>LATEST BLOG POST</h2>
            <h3><span class="flavor-text-desktop-only">1.0 // </span><?= $blog["title"] ?></h3>
            <p>Published: <?= $blog["published"] ?></p>
            <p>
                <?= $blog["summary"] ?>
            </p>
            <p>
                <span class="blink">&gt;</span>
                <a href="<?= $blog["link"] ?>">Continue Reading</a>
            </p>
            <p>
                <span class="blink">&gt;</span>
                <a href="/blog/">See All Blog Posts</a>
            </p>
        </section>
        <hr>
        <section class="main-section">
            <h2><span class="flavor-text-desktop-only">2 // </span>SOFTWARE PROJECTS</h2>
            <h3><span class="flavor-text-desktop-only">2.0 // </span>Mornary</h3>
            <div class="software-project-container">
                <div class="software-project-img">
                    <img src="images/mornary-icon.webp" alt="Mornay app icon and logo"/>
                </div>
                <div class="software-project-description">
                    <p>Page: <a href="https://mornary.com/" target="_blank">mornary.com</a></p>
                    <p>
                        Mornary is an application I am building to explore generative steganography. It converts binary data into Morse code that decodes to
                        plausible English text, hiding the true payload in plain sight. The app is carrier-agnostic and robust enough to survive human relay,
                        making it a unique generative steganography tool.
                    </p>
                </div>
            </div>
            <h3><span class="flavor-text-desktop-only">2.1 // </span>Codon64</h3>
            <div class="software-project-container">
                <div class="software-project-img">
                    <img src="images/codon64-icon.svg" alt="Codon64 logo"/>
                </div>
                <div class="software-project-description">
                    <p>Page: <a href="https://codon64.com/" target="_blank">codon64.com</a></p>
                    <p>
                        Codon64 is a novelty encryption algorithm I created which uses DNA nucleotides (A, G, C, and T) as the only characters of the ciphertext.
                        It is implemented with JavaScript on its own website.
                    </p>
                </div>
            </div>
        </section>
        <hr>
        <section class="main-section">
            <h2><span class="flavor-text-desktop-only">3 // </span> ARG Walkthroughs</h2>
            <section>
                <h3><span class="flavor-text-desktop-only">3.0 // </span> Cicada Detroit</h3>
                <p>
                    <span class="no-wrap">Videos: 18</span> &nbsp; <span class="no-wrap">Runtime: 5h 01m 20s</span>
                </p>
                <p>
                    An in-depth walkthrough of all 42 puzzles in the Cicada Detroit ARG. In addition to explaining every puzzle solution step-by-step,
                    I also detail my personal experience in the five in-person puzzles that rounded-out the game. Coverage of the final five puzzles is
                    supplemented with photos and audio captured during the event.
                </p>
                <p>
                    <span class="blink">&gt;</span>
                    <a href="https://www.youtube.com/playlist?list=PLkW0VtWWrk_R6FoL9G_b0aI1VeE3L_Lxw" target="_blank">View Full Playlist</a>
                    (YouTube)
                </p>
            </section>
            <section>
                <h3><span class="flavor-text-desktop-only">3.1 // </span> QLEDecode</h3>
                <p>
                    <span class="no-wrap">Videos: 4</span> &nbsp; <span class="no-wrap">Runtime: 1h 16m 48s</span>
                </p>
                <p>
                    An in-depth walkthrough of the first ARG I ever participated in — a joint collaboration between Samsung, XBox, and CD Projekt Red
                    to promote the then-upcoming release of Cyberpunk 2077. This playlist covers the trailhead up through all 15 possible puzzles that
                    players could have solved to become a semi-finalist. The actual finals were livestreamed and, as a result, I hadn't felt the need
                    to cover it. Unfortunately, Samsung eventually took down the recording of the livestream so it is now lost.
                </p>
                <p>
                    <span class="blink">&gt;</span>
                    <a href="https://www.youtube.com/playlist?list=PLkW0VtWWrk_TmW0_YtMjgxerBoXyMlyxA" target="_blank">View Full Playlist</a>
                    (YouTube)
                </p>
            </section>
        </section>
	</main>
    <?php renderFooter(); ?>
    <script src="<?= asset('/js/index.js') ?>" defer></script>
</body>
</html>