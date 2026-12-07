<?php
/**
 * Title: מהבלוג (תוכן עניינים)
 * Slug: lior-oz/latest-posts
 * Categories: lior-oz, posts
 * Description: שם הבלוג ושלושת הפוסטים האחרונים, מסודרים כמו תוכן עניינים של ספר.
 */
?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:heading {"className":"blog-title","fontSize":"xx-large"} -->
<h2 class="wp-block-heading blog-title has-xx-large-font-size">למה אנחנו נמשכים לדמויות רעות?</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"blog-lede","textColor":"muted","fontSize":"large"} -->
<p class="blog-lede has-muted-color has-text-color has-large-font-size">ניתוח דמויות מהספרות והקולנוע דרך הפסיכולוגיה.</p>
<!-- /wp:paragraph -->

<!-- wp:query {"queryId":11,"query":{"perPage":4,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}}} -->
<div class="wp-block-query" style="margin-top:var(--wp--preset--spacing--60)"><!-- wp:post-template {"className":"is-style-toc"} -->
<!-- wp:group {"className":"toc-row","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"bottom"}} -->
<div class="wp-block-group toc-row"><!-- wp:post-title {"level":3,"isLink":true} /-->

<!-- wp:group {"className":"toc-leader","layout":{"type":"default"}} -->
<div class="wp-block-group toc-leader"></div>
<!-- /wp:group -->

<!-- wp:post-terms {"term":"category"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color">הפוסטים הראשונים יופיעו כאן ברגע שיתפרסמו.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->

<!-- wp:paragraph {"className":"is-style-text-link","textColor":"olive"} -->
<p class="is-style-text-link has-olive-color has-text-color"><a href="/blog/">לכל המאמרים</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
