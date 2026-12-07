<?php
/**
 * Title: ספר ראשי (מסך פתיחה)
 * Slug: lior-oz/hero-book
 * Categories: lior-oz, featured
 * Description: הספר החדש כדבר הראשון שרואים: שם, משפט הפתיחה, תקציר, כפתורים וכריכה.
 */
?>
<!-- wp:columns {"align":"full","className":"hero-split","style":{"spacing":{"blockGap":{"left":"0"},"margin":{"top":"0","bottom":"0"}}}} -->
<div class="wp-block-columns alignfull hero-split" style="margin-top:0;margin-bottom:0"><!-- wp:column {"verticalAlignment":"center","width":"54%","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}}}} -->
<div class="wp-block-column is-vertically-aligned-center" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--60);flex-basis:54%"><!-- wp:group {"className":"hero-copy","layout":{"type":"default"}} -->
<div class="wp-block-group hero-copy"><!-- wp:heading {"fontSize":"xx-large"} -->
<h2 class="wp-block-heading has-xx-large-font-size">הנסיך</h2>
<!-- /wp:heading -->

<!-- wp:quote {"className":"is-style-opening-line"} -->
<blockquote class="wp-block-quote is-style-opening-line"><!-- wp:paragraph -->
<p>כאן יופיע המשפט הראשון של הספר, זה שגורם לקרוא את המשפט השני.</p>
<!-- /wp:paragraph --></blockquote>
<!-- /wp:quote -->

<!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color">כאן יבוא תקציר הספר: שלוש או ארבע שורות על העלילה, על הדמות ועל מה שמחכה לקוראים.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--50)"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/the-prince/">לקריאת הפרק הראשון</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="https://www.amazon.com/">לרכישה בקינדל</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"46%","backgroundColor":"linen","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}}}} -->
<div class="wp-block-column is-vertically-aligned-center has-linen-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--60);flex-basis:46%"><!-- wp:image {"width":"360px","aspectRatio":"2/3","scale":"cover","sizeSlug":"full","linkDestination":"none","align":"center","className":"is-style-book-cover"} -->
<figure class="wp-block-image aligncenter size-full is-resized is-style-book-cover"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/covers/prince.jpg' ) ); ?>" alt="כריכת הספר הנסיך מאת ליאור עוז" style="aspect-ratio:2/3;object-fit:cover;width:360px"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
