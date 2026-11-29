<?php
/**
 * Title: Terminal post list
 * Slug: cue-terminal/post-list
 * Categories: query, posts
 * Block Types: core/query
 * Inserter: true
 */
?>
<!-- wp:query {"queryId":1,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"ck-list"} -->
<div class="wp-block-query ck-list"><!-- wp:post-template -->
<!-- wp:group {"className":"ck-row","layout":{"type":"default"}} -->
<div class="wp-block-group ck-row"><!-- wp:post-date {"format":"Y-m-d"} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.2rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:post-title {"level":2,"isLink":true} /-->

<!-- wp:post-terms {"term":"category","className":"ck-tags"} /-->

<!-- wp:post-excerpt {"excerptLength":28} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"paginationArrow":"arrow","style":{"spacing":{"margin":{"top":"2rem"}}},"layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:query-pagination-previous {"label":"Newer"} /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next {"label":"Older"} /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:paragraph {"className":"ck-cmd"} -->
<p class="ck-cmd">0 results. Try another search or category.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->
