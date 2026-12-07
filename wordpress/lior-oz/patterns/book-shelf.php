<?php
/**
 * Title: מדף הספרים
 * Slug: lior-oz/book-shelf
 * Categories: lior-oz, featured
 * Description: כל הספרים בשורה אחת: כריכה, שם, תיאור קצר וקישור לפרק הראשון.
 */
?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|60"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group"><!-- wp:heading {"fontSize":"xx-large"} -->
<h2 class="wp-block-heading has-xx-large-font-size">הספרים</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-text-link","textColor":"olive"} -->
<p class="is-style-text-link has-olive-color has-text-color"><a href="/books/">לכל הספרים ולפרקים לדוגמה</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:columns {"className":"shelf","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns shelf">
<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"aspectRatio":"2/3","scale":"cover","sizeSlug":"full","linkDestination":"custom","className":"is-style-book-cover"} -->
<figure class="wp-block-image size-full is-style-book-cover"><a href="/the-prince/"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/covers/prince.jpg' ) ); ?>" alt="כריכת הספר הנסיך מאת ליאור עוז" style="aspect-ratio:2/3;object-fit:cover"/></a></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
<h3 class="wp-block-heading" style="margin-top:var(--wp--preset--spacing--40)"><a href="/the-prince/">הנסיך</a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"small","fontFamily":"sans"} -->
<p class="has-muted-color has-text-color has-sans-font-family has-small-font-size">ספר דיגיטלי, בעברית</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-text-link","textColor":"olive"} -->
<p class="is-style-text-link has-olive-color has-text-color"><a href="/the-prince/">לפרק הראשון</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"aspectRatio":"2/3","scale":"cover","sizeSlug":"full","linkDestination":"custom","className":"is-style-book-cover"} -->
<figure class="wp-block-image size-full is-style-book-cover"><a href="/books/"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/covers/geppetto.jpg' ) ); ?>" alt="כריכת הספר השדים של ג׳פטו מאת ליאור עוז" style="aspect-ratio:2/3;object-fit:cover"/></a></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
<h3 class="wp-block-heading" style="margin-top:var(--wp--preset--spacing--40)"><a href="/books/">השדים של ג׳פטו</a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"small","fontFamily":"sans"} -->
<p class="has-muted-color has-text-color has-sans-font-family has-small-font-size">ספרות מקור, בעברית</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-text-link","textColor":"olive"} -->
<p class="is-style-text-link has-olive-color has-text-color"><a href="/books/">לפרק הראשון</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"aspectRatio":"2/3","scale":"cover","sizeSlug":"full","linkDestination":"custom","className":"is-style-book-cover"} -->
<figure class="wp-block-image size-full is-style-book-cover"><a href="/books/"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/covers/kelua.jpg' ) ); ?>" alt="כריכת הספר כלואה מאת ליאור עוז" style="aspect-ratio:2/3;object-fit:cover"/></a></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
<h3 class="wp-block-heading" style="margin-top:var(--wp--preset--spacing--40)"><a href="/books/">כלואה</a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"small","fontFamily":"sans"} -->
<p class="has-muted-color has-text-color has-sans-font-family has-small-font-size">ספרות מקור, בעברית</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-text-link","textColor":"olive"} -->
<p class="is-style-text-link has-olive-color has-text-color"><a href="/books/">לפרק הראשון</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->
</div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
