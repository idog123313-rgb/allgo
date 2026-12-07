<?php
/**
 * Title: אודות (פתיחה)
 * Slug: lior-oz/about-intro
 * Categories: lior-oz, about
 * Description: החלק הראשון באתר: היכרות קצרה בגוף ראשון לצד תמונה.
 */
?>
<!-- wp:group {"align":"full","className":"about-intro","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"margin":{"top":"0"}}},"backgroundColor":"linen","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull about-intro has-linen-background-color has-background" style="margin-top:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"55%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%"><!-- wp:heading {"level":1,"fontSize":"xx-large"} -->
<h1 class="wp-block-heading has-xx-large-font-size">שלום, אני ליאור.</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"large","className":"about-lede"} -->
<p class="about-lede has-large-font-size">אני כותבת ספרים ותסריטים על הדמויות שאנחנו לא אמורים לאהוב, ועל מה שהן מגלות עלינו.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>למדתי פסיכולוגיה, ומשם הגעתי לכתיבה: לשאלה מה קורה בראש של דמות לפני שהיא עושה את הדבר הנורא. אחר כך למדתי בימוי קולנוע, וגיליתי שאותן דמויות רוצות לצאת גם אל המסך.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>כאן תמצאו את הספרים שלי, פרקים ראשונים לקריאה, ובלוג על דמויות רעות בספרות ובקולנוע. כדאי להתחיל מ״הנסיך״.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"creds"} -->
<ul class="wp-block-list creds"><!-- wp:list-item -->
<li>תואר בפסיכולוגיה</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>תעודה בבימוי קולנוע</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>תסריטאית</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--50)"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/books/">לספרים שלי</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/about/">עוד עליי</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"45%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%"><!-- wp:image {"aspectRatio":"4/5","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"portrait"} -->
<figure class="wp-block-image size-full portrait"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder-portrait.jpg' ) ); ?>" alt="ליאור עוז" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
