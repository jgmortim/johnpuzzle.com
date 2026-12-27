<?php
include('../../includes/header.php');
include('../../includes/footer.php');
include('../../includes/images.php');
include('../../includes/assets.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>John Puzzle - Kerning Cipher</title>
    <meta charset="UTF-8">
    <meta name="keywords" content="John Puzzle, Kerning, Cipher, ARG, Blog, Cicada Challenge, XIXMAS">
    <meta name="description" content="kerning cipher puzzle highlight">
    <meta name="author" content="John Mortimore">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="../../images/trilobyte.svg">
    <link rel="canonical" href="https://johnpuzzle.com/blog/kerning-cipher/">
    <link rel="stylesheet" href="<?= asset('/css/index.css') ?>">
    <link rel="stylesheet" href="<?= asset('/css/gallery.css') ?>">
</head>
<body>
<?php renderHeader('BLOG'); ?>
<nav id="breadcrumbs">
    <a href="/">Home</a> > <a href="/blog/">Blog</a> > Kerning Cipher
</nav>
<main id="main-content" tabindex="-1">
    <article>
        <h2>Kerning Cipher Puzzle Highlight</h2>
        <span class="no-wrap">Published: 2026-12-27</span>
        <hr>
        <section class="main-section">
            <h2>Overview</h2>
            <p>
                Kerning is the process of the adjusting the spacing between characters in a font. When done poorly, adjacent letters
                can appear to merge and, in some case, appear as a different character entirely. For example, if the r and n in
                "morn" are too close together, the word could be read as "mom" instead. Or the word "kerning" can turn into "keming".
                This article highlights my use of kerning as a puzzle mechanic.
            </p>
        </section>
        <hr>
        <section class="main-section">
            <h2>Background: XIXMAS 2025</h2>
            <div class="float-image-block-m">
                <?php renderExpandableImage(
                    '../../images/blogs/kerning-cipher/rotational-symmetry.gif',
                    'A screenshot from XIXMAS 2025',
                    'The image "rotational-symmetry.gif" as it appeared in XIXMAS 2025.')
                ?>
            </div>
            <p>
                The kerning puzzle I devised was based on, and built on top of, a puzzle I designed for the previous years' XIXMAS
                Challenge. In 2025, the second XIXMAS puzzle featured an ASCII art snowflake with a cipher text worked in. The
                filename was "rotational-symmetry.gif" which was a hint at the cipher used on the text. Snowflakes have 6-fold
                rotational symmetry. Hence, ROT-6 being the cipher. Decoding the ROT-6, and extracting it from the snowflake
                produced:
            </p>
            <pre class="indent-1">
Whose<wbr>Woods<wbr>These<wbr>Are<wbr>I<wbr>Think<wbr>I<wbr>Know<wbr>His<wbr>House<wbr>Is<wbr>In<wbr>The<wbr>Village<wbr>Though<wbr>He<wbr>Will<wbr>Not<wbr>See<wbr>Me<wbr>Stoping<wbr>Here<wbr>To<wbr>Watch<wbr>His<wbr>Woods<wbr>Fill<wbr>Up<wbr>With<wbr>Snow
            </pre>
            <p>
                Which is the first stanza of Robert Frost's famous poem <i>Stopping by Woods on a Snowy Evening</i>. And "frost" was
                the answer to that puzzle.
            </p>
            <p>
                The last bit of background knowledge you need to know is that the players on Discord decided to name the snowflake
                with a vote and "Snowseph" was the winning name.
            </p>
        </section>
        <section class="main-section">
            <h2>Kerning Puzzle</h2>
            <div class="float-image-block-m">
                <?php renderExpandableImage(
                    '../../images/blogs/kerning-cipher/snowseph-2026.webp',
                    'A screenshot from XIXMAS 2026',
                    'Screenshot of the puzzle in XIXMAS 2026.')
                ?>
            </div>
            <p>
                In the 2026 XIXMAS Challenge, Snowseph returned as part of "Day 6" (the sixth puzzle). This time as a two-part
                puzzle. The first part was the same ASCII art snowflake with a different cipher text. And the second part is where
                kerning really came into play. To start, instead of being an image, the raw ASCII art was included on the page and
                the "&lt;pre&gt;" tag that contained it had an ID of "rotational-symmetry", thus providing players the same hint as
                the previous year. Decoding was once again done with ROT-6. And this year, it yielded:
            </p>
            <pre class="indent-1">
Snowseph returns with a <wbr>new puzzle this year To solve <wbr>this puzzle you must leave no <wbr>stone unkemed Happy hunting
            </pre>
            <p>
                "unkemed" was not a spelling mistake. One would have expected "unturned" since that's how the idiom typically ends.
                While intentional, "unkemed" is not a real word, however
                "<a href="https://en.wiktionary.org/wiki/unkerned" target="_blank">unkerned</a>" is. And not only is it a word, but
                it is a word that rhymes with "unturned". As discussed at the start of this article, with poor kerning, a lowercase r
                and n can easily be read as a lowercases m. Thus turning "unkerned" into "unkemed". This was the first of two clues
                that kerning was important in this puzzle.
            </p>
            <p>
                The next clue could be found in the cipher text itself. On the page, it was styled with inline CSS to have a
                negative letter spacing. Which produces bad kerning and makes certain letter pairs look like a single letter. This
                effect was further accentuated by changing the font of the ciphertext to Times New Roman instead of the default
                Figtree used elsewhere on the site. As presented, this merging of letters was intentional, just as "unkemed" was
                intentional in the first part. Some of the letter pairs really needed to be treated as single letters in order to
                decode the cipher. But which ones?
            </p>
            <p>
                At 330 characters (excluding spaces and line breaks), there were enough characters available to perform a frequency
                analysis. Doing so would reveal that there were a total of three letters with zero occurrences in the ciphertext.
                Those letters were m, w, and d. All letters which can be created by merging other letters together. At least in
                lowercase, which is how the ciphertext was presented.
            </p>
            <p>
                As previously described, the pair "rn" can become an "m"; this is the most common letter pair to get accidentally
                merged in the real world. As for the other two missing letters, "vv" becomes "w", and "cl" becomes "d". With those
                swaps applied, the cipher text changed to the following; which contains every letter in the English alphabet.
            </p>
            <pre class="indent-1">
hbvxf gly zbwibwfbdw b tbyhq mbrg wqbkxeoxim jxlv zmunqdxg
bj vrtokl eqq wl lsrqyq t mynqh gvsm humm oxulgc vucmer asn ox
mvrr dar sideiwvtnvq fb bhzxff iprks tecvgod pof e gnlnvetlrqw
ht qimvzh rah qb cfx rrwctg qrf iyrf jxdrenrw qyrr d fbgptyeer
fycgig gvsm rrwctg qrf jresnxf ysmg cojg xknh enqu fynnnp jev tcfx
kvxbbnn creyvby tbl vyphlu oikvbv gozi  vnvennvgf
            </pre>
            <p>
                If this cipher text was fed into a cipher identifier, such as on dcode or Boxentriq, it would produce Vigenère as
                the most likely cipher. At which point, players could either bruteforce the key, or use the context clues to
                determine that the Vigenère key was "nostoneunturned". With this key, the cipher decrypts to:
            </p>
            <pre class="indent-1">
under the microscope i found that snowflakes were miracles
of beauty and it seemed a shame that this beauty should not be
seen and appreciated by others every crystal was a masterpiece
of design and no one design was ever repeated when a snowflake
melted that design was forever lost just that much beauty was gone
without leaving any record behind  name backwards
            </pre>
            <p>
                Other than the last two words, this is a quote from Wilson A. Bentley, a meteorologist and photographer, who is
                famous for being the first person to take detailed photographs of snowflakes. So the “name backwards” makes the
                answer “yeltnebanosliw”.
            </p>
            <p>
                As a final note, there are two reasons that the puzzle was raw text and not an image like the previous year. The
                first reason was to make it easier for players to work with the ciphertext, both the ROT cipher in the ascii art and
                the Kerning-Vigenère that follows it.
                The second reason is the opposite of the first in that it was to make the puzzle harder. In the second cipher, the
                letter spacing is an important part of the puzzle. Should a player copy the text as-is and paste it into AI, that key
                piece of context would be missing and slow them down. Players needed to really look at it as it appeared on the page.
            </p>
        </section>
    </article>
</main>
<?php renderFooter(); ?>
<script src="<?= asset('/js/index.js') ?>" defer></script>
</body>
</html>