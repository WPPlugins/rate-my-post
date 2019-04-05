<?php

/**
 * Rating Widget for AMP
 *
 * @link       http://wordpress.org/plugins/rate-my-post/
 * @since      2.3.0
 *
 * @package    Rate_My_Post
 * @subpackage Rate_My_Post/public/partials
 */
?>

<!-- Rate my Post AMP template -->
<!-- This template was biilt on top of AMP by Example showcase -  https://ampbyexample.com/advanced/star_rating/ -->
<?php $rmp_options = get_option( 'rmp_options' ); ?>

<div class="rmp-amp-rating-widget">
  <h2 id="rmp-amp-rating-widget-title">
    <?php echo ( esc_html__( Rate_My_Post_Public_Helper::custom_string( 'rateTitle' ) ) ); ?>
  </h2>

  <form
    id="rmp-amp-rating-form"
    class="p2"
    method="post"
    action-xhr="<?php echo admin_url( 'admin-ajax.php' ); ?>"
    target="_top">

    <p id="rmp-amp-rating-widget-subtitle">
      <?php echo ( esc_html__( Rate_My_Post_Public_Helper::custom_string( 'rateSubtitle' ) ) ); ?>
    </p>
    <div class="rmp-amp-centered-fieldset">

      <fieldset id="rmp-amp-rating-fieldset" class="rmp-amp-rating">

        <label id="rmp-amp-action" style="display: none;">
          <span>Action:</span>
          <input type="text"
            name="action"
            required value="process_rating_amp">
        </label>

        <label id="rmp-amp-post-id" style="display: none;">
          <span>Post ID:</span>
          <input type="text"
            name="postID"
            required value="<?php echo get_the_id() ?>">
        </label>

        <input name="star_rating"
         type="radio"
         id="rating5"
         value="5"
         on="change:rmp-amp-rating-form.submit,rmp-amp-rating-fieldset.hide,rmp-amp-rating-widget-subtitle.hide,rmp-amp-rating-widget-results.hide" />
       <label for="rating5"
         title="5 stars">☆</label>

       <input name="star_rating"
         type="radio"
         id="rating4"
         value="4"
         on="change:rmp-amp-rating-form.submit,rmp-amp-rating-fieldset.hide,rmp-amp-rating-widget-subtitle.hide,rmp-amp-rating-widget-results.hide" />
       <label for="rating4"
         title="4 stars">☆</label>

       <input name="star_rating"
         type="radio"
         id="rating3"
         value="3"
         on="change:rmp-amp-rating-form.submit,rmp-amp-rating-fieldset.hide,rmp-amp-rating-widget-subtitle.hide,rmp-amp-rating-widget-results.hide" />
       <label for="rating3"
         title="3 stars">☆</label>

       <input name="star_rating"
         type="radio"
         id="rating2"
         value="2"
         on="change:rmp-amp-rating-form.submit,rmp-amp-rating-fieldset.hide,rmp-amp-rating-widget-subtitle.hide,rmp-amp-rating-widget-results.hide" />
       <label for="rating2"
         title="2 stars">☆</label>

       <input name="star_rating"
         type="radio"
         id="rating1"
         value="1"
         on="change:rmp-amp-rating-form.submit,rmp-amp-rating-fieldset.hide,rmp-amp-rating-widget-subtitle.hide,rmp-amp-rating-widget-results.hide" />
       <label for="rating1"
         title="1 stars">☆</label>

       </fieldset>

    </div>

    <div submitting>
    <template type="amp-mustache">
      <?php echo esc_html__( 'Processing your rating...', 'rate-my-post' ); ?>
    </template>
    </div>

    <div submit-success>
      <template type="amp-mustache">
        <?php echo ( esc_html__( Rate_My_Post_Public_Helper::custom_string( 'rateResult' ) ) ); ?>
        {{rating}} / 5.
        <?php echo ( esc_html__( Rate_My_Post_Public_Helper::custom_string( 'rateResult2' ) ) ); ?>
        {{votes}}
        <br />
        <?php echo ( esc_html__( Rate_My_Post_Public_Helper::custom_string('afterVote') ) ); ?>
      </template>
    </div>

    <div submit-error>
      <template type="amp-mustache">
        <?php echo esc_html__( 'There was an error rating this post!', 'rate-my-post' ); ?>
      </template>
    </div>

    <div id="rmp-amp-rating-widget-results">
      <?php echo ( esc_html__( Rate_My_Post_Public_Helper::amp_results_output('amp-rating') ) ); ?>
    </div>

  </form>

  <?php if ($rmp_options['richSnippet'] === 2 && intval( get_post_meta( get_the_ID(), 'rmp_vote_count', true ) )): ?>
    <script type="application/ld+json">
    {
      "@context": "http://schema.org",
      "@type": "CreativeWork",
      "aggregateRating": {
        "@type": "AggregateRating",
        "bestRating": "5",
        "ratingCount": "<?php echo intval( get_post_meta( get_the_ID(), 'rmp_vote_count', true ) ); ?>",
        "ratingValue": "<?php echo Rate_My_Post_Public_Helper::average_rating( intval( get_post_meta( get_the_ID(), 'rmp_rating_val_sum', true ) ), intval( get_post_meta( get_the_ID(), 'rmp_vote_count', true ) ) ); ?>"
      },
      "image": "<?php echo get_the_post_thumbnail_url(); ?>",
      "name": "<?php echo get_the_title(); ?>"
    }
    </script>
  <?php endif; ?>

</div>
