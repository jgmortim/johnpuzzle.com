<?php
include('../includes/header.php');
include('../includes/footer.php');
include('../includes/images.php');
include('../includes/assets.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>John Puzzle - History</title>
    <meta charset="UTF-8">
    <meta name="keywords" content="John Puzzle, ARG, Puzzle, History, Cicada, Cicada Detroit, Cicada Challenge, ARGHouse, LEDecode, Break the Code, ECGO, HISAC, KFC, Colonel's Secret, ER Champs, XIXMAS, Cell Operations, Weekend at the End of the World, Find Buzzy">
    <meta name="description" content="John Puzzle's ARG history">
    <meta name="author" content="John Mortimore">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="../images/trilobyte.svg">
    <link rel="canonical" href="https://johnpuzzle.com/history/">
    <link rel="stylesheet" href="<?= asset('/css/index.css') ?>">
    <link rel="stylesheet" href="<?= asset('/css/gallery.css') ?>">
</head>
<body>
<?php renderHeader('HISTORY'); ?>
<nav id="breadcrumbs">
    <a href="/">Home</a> > History
</nav>
<main id="main-content" tabindex="-1">
    <section class="main-section">
        <h2><span class="flavor-text-desktop-only">0 // </span>Puzzle Solver</h2>
        <div class="float-image-block-s">
            <?php renderExpandableImage(
                    '../images/gallery/cicada-detroit-win.webp',
                    'From left-to-right: Shelby (2nd), Carl (host), and me (1st) at the closing celebration for Cicada Detroit.',
                    'Closing celebration for <i>Cicada Detroit</i>.')
            ?>
        </div>
        <p>
            The first ARG I ever participated in was the
            <a href="https://news.samsung.com/us/samsung-qledecode-unlock-ultimate-cyberpunk-2077-next-gen-gaming-setup-twitch" target="_blank">QLEDecode ARG</a>
            in 2020. A joint collaboration between Samsung, XBox, and CD Projekt Red to promote the then-upcoming release of Cyberpunk 2077. While I narrowly missed
            out on qualifying for the finals, it was a lot of fun and I made many new friends over the course of the game. To this day, I remain good friends with
            the winner.
        </p>
        <p>
            Over the next few years I would participate in many more ARGs, mostly with friends I made in QLEDecode. The most notable of which would be
            <a href="https://s1.breakthecode.tech/" target="_blank">Break the Code</a> and <a href="https://breakthecode.tech/" target="_blank">Break the Code 2</a>,
            where I finished top 20 in North America. I'd also like to shoutout two ARGs I played in this time that were never finished but which I found to be a lot
            of fun. Those being <a href="https://www.nightmind.info/puzzleproj/ecgo" target="_blank">ECGO</a> and <i>HISAC</i> (Hookland Institude of Science
            Automatic Computer).
        </p>
        <p>
            After a couple year lull, I got heavily involved in ARGs again in early 2025 when I discovered
            <a href="https://www.cicadadetroit.com/" target="_blank">Cicada Detroit</a> — a 42 puzzle challenge taking place online and in-person in metro Detroit.
            Which I ultimately took first place in later that year. Over the course of 2025, I made many new friends through <i>Cicada Detroit</i>, and together we
            claimed 5 of the 11 prizes in KFC's
            <a href="https://www.argn.com/2025/07/kfc_launches_special_blend_of_11_secret_codes_and_puzzles/" target="_blank">The Colonel’s Secret</a> ARG.
        </p>
        <p>
            In 2026, I was Team Captain of the <a href="https://erchamp.com/team/9844" target="_blank">Cicada Conclave</a> team competing in the qualifiers for
            the <a href="https://erchamp.com/championship/2026" target="_blank">2026 Escape Room World Championships</a>. Together we finished 100th out of over
            700 teams. We will be competing again next year and hope to qualify for the finals.
        </p>
    </section>
    <hr>
    <section class="main-section">
        <h2><span class="flavor-text-desktop-only">1 // </span>Puzzle Maker</h2>
        <p>
            After winning <i>Cicada Detroit</i>, I was recruited to the team at <a href="https://arghouse.com/" target="_blank">ARGHouse</a> — the company behind
            it. Thus beginning my professional career in ARGs as both a puzzle designer and software engineer. The first project I worked on was the 2025
            <a href="https://www.cicadadetroit.com/xixmas" target="_blank">XIXMAS Challenge</a>, which was a <i>Cicada Detroit</i> side mission.
        </p>
        <p>
            Since then, I have worked on numerous ARGHouse project as detailed in the table below. For a more detailed look at my work,
            see the <a href="/work/">work</a> section of this website.
        </p>
        <div class="table-wrapper">
            <table>
                <tr>
                    <th>Year</th>
                    <th>ARG</th>
                    <th>Role(s)</th>
                </tr>
                <tr>
                    <td rowspan="2">2025</td>
                    <td><span class="tooltip-dotted" title="Cicada Detroit">CD</span>: <a href="https://www.cicadadetroit.com/xixmas" target="_blank">XIXMAS 2025</a></td>
                    <td>Puzzle design</td>
                </tr>
                <tr>
                    <td><span class="tooltip-dotted" title="Cicada Detroit">CD</span>: Puzzle 43</td>
                    <td>Puzzle design</td>
                </tr>
                <tr>
                    <td rowspan="10">2026</td>
                    <td><a href="https://celloperations.com/" target="_blank">Cell Operations</a></td>
                    <td>Web infrastructure, puzzle consultation</td>
                </tr>
                <tr>
                    <td><a href="https://www.weekendattheendoftheworld.com/" target="_blank">Weekend At the End Of the World</a></td>
                    <td>Puzzle design, web design</td>
                </tr>
                <tr>
                    <td><span class="tooltip-dotted" title="Cicada Detroit">CD</span>: <a href="https://www.cicadadetroit.com/cicadahilaria" target="_blank">Cicada Hilaria</a></td>
                    <td>Puzzle design</td>
                </tr>
                <tr>
                    <td><a href="https://findbuzzy.com/" target="_blank">Find Buzzy</a></td>
                    <td>Puzzle design</td>
                </tr>
                <tr>
                    <td><span class="tooltip-dotted" title="Cicada Challenge">CC</span>: <a href="https://www.cicadachallenge.com/vault/" target="_blank">RUNE</a></td>
                    <td>Puzzle design, web design, story editing</td>
                </tr>
                <tr>
                    <td><a href="https://plushyplayground.org/" target="_blank">Plushy's Playground</a></td>
                    <td>Puzzle design, web design</td>
                </tr>
                <tr>
                    <td><span class="tooltip-dotted" title="Cicada Challenge">CC</span>: <a href="https://www.cicadachallenge.com/vault/" target="_blank">Cicada Foods</a></td>
                    <td>Puzzle design, web design</td>
                </tr>
                <tr>
                    <td><span class="tooltip-dotted" title="Cicada Challenge">CC</span>: <a href="https://www.cicadachallenge.com/vault/" target="_blank">Mothcada</a></td>
                    <td>Puzzle consultation</td>
                </tr>
                <tr>
                    <td><span class="tooltip-dotted" title="Cicada Challenge">CC</span>: <a href="https://www.cicadachallenge.com/vault/" target="_blank">Community Days</a></td>
                    <td>Project coordinator</td>
                </tr>
                <tr>
                    <td><span class="tooltip-dotted" title="Cicada Challenge">CC</span>: <a href="https://www.cicadachallenge.com/vault/" target="_blank">XIXMAS 2026</a></td>
                    <td>Puzzle design</td>
                </tr>
                <tr>
                    <td rowspan="1">2027</td>
                    <td><a href="https://www.sparrowslockpicks.com/blogs/news/r-a-t-games" target="_blank">ARGHouse x Sparrows Lock Picks: RAT Games</a></td>
                    <td>Project lead, puzzle design, illustrator</td>
                </tr>
            </table>
        </div>
    </section>
</main>
<?php renderFooter(); ?>
<script src="<?= asset('/js/index.js') ?>" defer></script>
</body>
</html>