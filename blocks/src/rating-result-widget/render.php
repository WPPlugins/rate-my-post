<?php
$rmp_block_post_id = ! empty($attributes['id']) ? absint($attributes['id']) : 0;
?>
<div <?php echo get_block_wrapper_attributes(); ?>>
    <?php echo do_shortcode(sprintf('[ratemypost-result%s]', $rmp_block_post_id ? ' id="' . $rmp_block_post_id . '"' : '')) ?>
</div>
