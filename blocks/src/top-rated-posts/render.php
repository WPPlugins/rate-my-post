<?php
$number              = isset($attributes['number']) ? '  number="' . absint($attributes['number']) . '"' : '';
$minimum_rating      = isset($attributes['minimum_rating']) ? '  minimum_rating="' . floatval($attributes['minimum_rating']) . '"' : '';
$minimum_votes       = isset($attributes['minimum_votes']) ? '  minimum_votes="' . absint($attributes['minimum_votes']) . '"' : '';
$show_featured_image = ! empty($attributes['show_featured_image']) ? '  show_featured_image="true"' : '';
$show_star_rating    = ! empty($attributes['show_star_rating']) ? '  show_star_rating="true"' : '';
?>
<div <?php echo get_block_wrapper_attributes(); ?>>
    <?php echo do_shortcode(sprintf('[ratemypost-top-rated%s]', $number . $minimum_rating . $minimum_votes . $show_featured_image . $show_star_rating)) ?>
</div>
