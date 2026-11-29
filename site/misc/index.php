<?php
include('../includes/header.php');
include('../includes/footer.php');
include('../includes/images.php');
include('../includes/assets.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>John Puzzle - Misc</title>
    <meta charset="UTF-8">
    <meta name="keywords" content="John Puzzle, Misc, Secret, Cursors, Folding@Home, eWaste, distributed computing">
    <meta name="description" content="Misc content">
    <meta name="author" content="John Mortimore">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="../images/trilobyte.svg">
    <link rel="canonical" href="https://johnpuzzle.com/misc/">
    <link rel="stylesheet" href="<?= asset('/css/index.css') ?>">
    <link rel="stylesheet" href="<?= asset('/css/gallery.css') ?>">
    <link rel="stylesheet" href="<?= asset('/css/cursor.css') ?>">
</head>
<body>
<?php renderHeader('MISC'); ?>
<nav id="breadcrumbs">
    <a href="/">Home</a> > Misc
</nav>
<main id="main-content" tabindex="-1">
    <section class="main-section">
        <h2>Misc</h2>
        <p>
            Welcome to the miscellaneous page. Anything that doesn't fit somewhere else can be found here.
        </p>
    </section>
    <hr>
    <section class="main-section">
        <h2>Secret Pages & Easter Eggs</h2>
        <p>
            Being a puzzle maker, it should come as no surprise that I have hidden secret pages and Easter eggs on this site. And
            I'll be adding more as time goes on. You'll know when you found one because the page will usually say "You found a
            secret page" and the site header will update in a special way. However, this won't always be the case and not all
            Easter eggs lead to secret pages. Happy hunting!
        </p>
        <p>Hints:</p>
        <ol>
            <li>Double click</li>
            <li>Not Found, it shouldn't go this high</li>
            <li>Not Found</li>
            <li>Method Not Allowed</li>
            <li>RFC 2324 section-2.3.2</li>
            <li>Image with steganography, no password</li>
            <li>A suspicious QR code</li>
        </ol>
    </section>
    <hr>
    <section class="main-section">
        <h2>Other Projects</h2>
        <section>
            <h3>Kheel Mouse Cursors</h3>
            <div class="cursor-showcase-block">
                <figure class="cursor-showcase">
                    <img src="/images/cursors/arrow48.png" alt="arrow 48px">
                    <img src="/images/cursors/working48.png" alt="working 48px">
                    <img src="/images/cursors/busy48.png" alt="busy 48px">
                    <figcaption>Left-to-right:<br>Normal Select<br>Working in Background<br>Busy</figcaption>
                </figure>
            </div>
            <p>
                "Kheel" is the name of a custom set of mouse cursors I've slowly been designing. This project is far from finished,
                but the core of it is more or less done and available for review.
            </p>
            <p class="indent-1">
                <span class="blink">&gt;</span>
                <a href="/misc/kheel/">View Project</a>
            </p>
        </section>
        <section>
            <h3>Distributed Computing on eWaste</h3>
            <div class="float-image-block-m">
                <?php renderExpandableImage(
                    '../images/folding-at-home-400wu.jpg',
                    'Folding@Home certificate showing that I have completed 400 work units',
                    '')
                ?>
            </div>
            <p>
                <a href="https://foldingathome.org/" target="_blank">Folding@home</a> is a distributed computing project wherein
                volunteers donate compute to perform protein folding simulations. The results of these simulations are used to develop
                new therapeutics for a variety of diseases including certain cancers. Anyone can participate by allowing the F@H client
                to run on their PC or laptop when not otherwise in use.
            </p>
            <p>
                I have instead opted for a different approach. As someone who does metal and eWaste recycling as a hobby, I often find
                myself in the possession of older (and often damaged) desktops and laptops with little to no value as personal
                computers. Instead of sending these devices to the scrapyard, I give the functional ones a second life in my F@H cluster.
            </p>
            <p>
                These machines are far from energy efficient, but their CPUs (and sometimes GPUs) can still do meaningful work for the
                good of humanity. The machines in my cluster run F@H 24/7 until the day they die or when they are no longer able to
                complete work units within their assigned deadlines. At which point, functional components like RAM, CPUs, GPUs, HDDs
                and SSDs are pulled for use in other machines. And the broken/unusable components are taken to the scrapyard where they
                are broken down to be used in the next generation of electronics.
            </p>
        </section>
    </section>
    <hr>
    <section class="main-section">
        <h2>About</h2>
        <ul>
            <li><a href="/about/ai/">Made Without AI</a></li>
            <li><a href="/about/privacy-policy/">Privacy Policy</a></li>
            <li><a href="/about/accessibility/">Accessibility</a>
                <ul>
                    <li><a href="/about/accessibility/wcag">WCAG 2.2 Conformance</a></li>
                </ul>
            </li>
        </ul>
    </section>
</main>
<?php renderFooter(); ?>
<script src="<?= asset('/js/index.js') ?>" defer></script>
</body>
</html>