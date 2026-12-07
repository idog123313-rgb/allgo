<?php
/**
 * Title: ספר ראשי (מסך פתיחה)
 * Slug: lior-oz/hero-book
 * Categories: lior-oz, featured
 * Description: הספר החדש כדבר הראשון שרואים: שם, תקציר, כפתור וכריכה.
 */
?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|70"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">הנסיך</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color">כאן יבוא תקציר הספר: שלוש או ארבע שורות על העלילה, על הדמות ועל מה שמחכה לקוראים.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size">זמין עכשיו בדיגיטל</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/the-prince/">לקריאת הפרק הראשון</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"small","fontFamily":"sans"} -->
<p class="has-muted-color has-text-color has-sans-font-family has-small-font-size">לרכישה: <a href="https://www.amazon.com/">קינדל</a> · <a href="https://www.amazon.com/">אמזון</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:image {"width":"400px","sizeSlug":"full","linkDestination":"none","align":"center","className":"is-style-book-cover"} -->
<figure class="wp-block-image aligncenter size-full is-resized is-style-book-cover"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder-cover.jpg' ) ); ?>" alt="כריכת הספר הנסיך" style="width:400px"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
