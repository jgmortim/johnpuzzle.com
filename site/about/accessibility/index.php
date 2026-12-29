<?php
include('../../includes/header.php');
include('../../includes/footer.php');
include('../../includes/assets.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>John Puzzle - Accessibility</title>
    <meta charset="UTF-8">
    <meta name="keywords" content="John Puzzle, Accessibility">
    <meta name="description" content="Accessibility of johnpuzzle.com">
    <meta name="author" content="John Mortimore">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="../../images/trilobyte.svg">
    <link rel="canonical" href="https://johnpuzzle.com/about/accessibility/">
    <link rel="stylesheet" href="<?= asset('/css/index.css') ?>">
</head>
<body>
<?php renderHeader('MISC'); ?>
<nav id="breadcrumbs">
    <a href="/">Home</a> > About > Accessibility
</nav>
<main id="main-content" tabindex="-1">
    <section class="main-section">
        <h2>Accessibility</h2>
        <p>
            This website is still in development, but I will do my best to ensure johnpuzzle.com adheres to accessibility standards
            to the best of my ability.
        </p>
    </section>
    <hr>
    <section class="main-section">
        <h2>Web Content Accessibility Guidelines (WCAG) 2.2 Conformance</h2>
        <p>
            See the <a href="/about/accessibility/wcag/">WCAG 2.2 page</a> for conformance claims and tracking.
        </p>
    </section>
    <hr>
    <section class="main-section">
        <h2>Light Weight</h2>
        <p>
            Over time, many companies seemed to have forgotten that not everyone has a fast internet connection. High resolution
            images and bloated frameworks have become the norm. But here at johnpuzzle.com, I recognize that all data comes with a
            cost.
        </p>
        <p>
            For that reason, I have made the decision to adopt what I'm calling the 5-1mb limit. Meaning every page on this site
            must have a page weight that fits into one of two categories. For pages that are primarily text, the limit is 1mb. This
            limit would be lower, but these pages can contain an image or two. And for pages that are primarily focused on image,
            audio, or video media, the limit is 5mb. Which is to say that each page can be loaded by your browser with 5mb or less
            of data transfer.
        </p>
    </section>
    <hr>
    <section class="main-section">
        <h2>Input Agnostic</h2>
        <p>
            You don't need a mouse to use this website. Every single page, button, and link is keyboard accessible. Likewise, you can
            also navigate with just a mouse, or just a touch display. You are free to use whichever input devices you want, but
            you'll never be required to use more than one.
        </p>
        <p>
            However, there are a few hidden pages on this site. And exceptions apply to those. You may not be able to find all of
            those with each input device.
        </p>
    </section>
    <hr>
    <section class="main-section">
        <h2>Clean URL<span style="text-transform: lowercase">s</span> and Permalinks</h2>
        <p>
            URLs are a type of UI. Which is why this website makes use of short, consistent, human-readable URLs. They also don't
            change. There's nothing worse than a deadlink. So I've made a commitment to ensure that the URLs used on johnpuzzle.com
            are permanent. If a page ever needs to be moved to a new URL, the original URL will be maintained as a redirect.
        </p>
        <p>
            Further Reading:
        </p>
        <ul>
            <li>Berners-Lee, Tim (1998). <a href="https://www.w3.org/Provider/Style/URI.html" target="_blank">"Cool URIs don't change"</a>. <i>w3.org</i>.</li>
            <li>Jakob, Nielsen (20 March 1999). <a href="https://www.nngroup.com/articles/url-as-ui/" target="_blank">"URL as UI"</a>. <i>nngroup.com</i>.</li>
        </ul>
    </section>
</main>
<?php renderFooter(); ?>
<script src="<?= asset('/js/index.js') ?>" defer></script>
</body>
</html>