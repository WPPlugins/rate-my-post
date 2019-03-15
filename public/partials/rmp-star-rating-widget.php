<?php

/**
 * Public template
 *
 * @link       http://wordpress.org/plugins/rate-my-post/
 * @since      2.0.0
 *
 * @package    Rate_My_Post
 * @subpackage Rate_My_Post/public/partials
 */
?>
<?php $rmp_options = get_option( 'rmp_options' ); ?>

<!-- Rate my Post Rating Template -->
<div class="rmp-main">
  <!-- Star rating widget -->
  <div class="rmp-rate-view">
    <?php if ( $rmp_options['noHeadings'] !== 2 ): ?>
      <h2 class="rmp-main-title" style="<?php echo Rate_My_Post_Public_Helper::custom_font( 'titleFontSize' ) . Rate_My_Post_Public_Helper::custom_margin( 'titleMarginBottom' ); ?>">
        <?php echo ( esc_html__( Rate_My_Post_Public_Helper::custom_string( 'rateTitle' ) ) ); ?>
      </h2>
    <?php else: ?>
      <p class="rmp-main-title" style="<?php echo Rate_My_Post_Public_Helper::custom_font( 'titleFontSize' ) . Rate_My_Post_Public_Helper::custom_margin( 'titleMarginBottom' ); ?>">
        <?php echo ( esc_html__( Rate_My_Post_Public_Helper::custom_string( 'rateTitle' ) ) ); ?>
      </p>
    <?php endif; ?>
    <p class="rmp-main-subtitle" style="<?php echo Rate_My_Post_Public_Helper::custom_font( 'subtitleFontSize' ) . Rate_My_Post_Public_Helper::custom_margin( 'subtitleMarginBottom' ); ?>">
      <?php echo ( esc_html__( Rate_My_Post_Public_Helper::custom_string( 'rateSubtitle' ) ) ); ?>
    </p>
    <div class="rating-stars">
      <ul id="rmp-stars">
        <li class="star" data-descriptive-rating="<?php echo ( esc_html__( Rate_My_Post_Public_Helper::custom_string( 'star1' ) ) ); ?>" data-value="1">
          <i <?php echo Rate_My_Post_Public_Helper::icon_size(); ?> class="<?php echo Rate_My_Post_Public_Helper::icon_type(); ?>"></i>
        </li>
        <li class="star" data-descriptive-rating="<?php echo ( esc_html__( Rate_My_Post_Public_Helper::custom_string( 'star2' ) ) ); ?>" data-value="2">
          <i <?php echo Rate_My_Post_Public_Helper::icon_size(); ?> class="<?php echo Rate_My_Post_Public_Helper::icon_type(); ?>"></i>
        </li>
        <li class="star" data-descriptive-rating="<?php echo ( esc_html__( Rate_My_Post_Public_Helper::custom_string( 'star3' ) ) ); ?>" data-value="3">
          <i <?php echo Rate_My_Post_Public_Helper::icon_size(); ?>  class="<?php echo Rate_My_Post_Public_Helper::icon_type(); ?>"></i>
        </li>
        <li class="star" data-descriptive-rating="<?php echo ( esc_html__( Rate_My_Post_Public_Helper::custom_string( 'star4' ) ) ); ?>" data-value="4">
          <i <?php echo Rate_My_Post_Public_Helper::icon_size(); ?>  class="<?php echo Rate_My_Post_Public_Helper::icon_type(); ?>"></i>
        </li>
        <li class="star" data-descriptive-rating="<?php echo ( esc_html__( Rate_My_Post_Public_Helper::custom_string( 'star5' ) ) ); ?>" data-value="5">
          <i <?php echo Rate_My_Post_Public_Helper::icon_size(); ?>  class="<?php echo Rate_My_Post_Public_Helper::icon_type(); ?>"></i>
        </li>
      </ul>
    </div>
    <p id="descriptive-rating" style="<?php echo Rate_My_Post_Public_Helper::custom_font( 'textFontSize' ); ?>"></p>
    <button id="prevent-accidental-button"><?php echo ( esc_html__( Rate_My_Post_Public_Helper::custom_string( 'submitButtonText' ) ) ); ?></button>
    <p id="voting-results" style="<?php echo Rate_My_Post_Public_Helper::custom_font( 'textFontSize' ); ?>">
    <?php if ( $rmp_options['notShowRating'] !== 2 && !Rate_My_Post_Public_Helper::custom_results_text() ): ?>
      <?php echo ( esc_html__( Rate_My_Post_Public_Helper::custom_string( 'rateResult' ) ) ); ?> <span id="rating"></span>
      / 5. <?php echo ( esc_html__( Rate_My_Post_Public_Helper::custom_string( 'rateResult2' ) ) ); ?> <span id="votes"></span>
      <?php elseif( $rmp_options['notShowRating'] !== 2 && Rate_My_Post_Public_Helper::custom_results_text() ): ?>
      <?php echo Rate_My_Post_Public_Helper::custom_results_text(); ?>
    <?php endif; ?>
    </p>
    <p id="no-vote" style="<?php echo Rate_My_Post_Public_Helper::custom_font( 'textFontSize' ); ?>"></p>
    <p id="thank-you-msg" style="<?php echo Rate_My_Post_Public_Helper::custom_font( 'textFontSize' ); ?>"></p>
    <p id="vote-alert" style="<?php echo Rate_My_Post_Public_Helper::custom_font( 'textFontSize' ); ?>"></p>
  </div>

  <!--Structured data, if enabled -->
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

  <?php if ( $rmp_options['social'] === 2 ): ?>
    <!-- Social follow widget -->
    <div class="rmp-social-view">
      <?php if ( $rmp_options['noHeadings'] !== 2 ): ?>
        <h2 class="rmp-main-title" style="<?php echo Rate_My_Post_Public_Helper::custom_font( 'titleFontSize' ) . Rate_My_Post_Public_Helper::custom_margin( 'titleMarginBottom' ); ?>">
        <?php echo ( esc_html__( Rate_My_Post_Public_Helper::custom_string( 'socialTitle' ) ) ); ?>
        </h2>
      <?php else: ?>
        <p class="rmp-main-title" style="<?php echo Rate_My_Post_Public_Helper::custom_font( 'titleFontSize' ) . Rate_My_Post_Public_Helper::custom_margin( 'titleMarginBottom' ); ?>">
          <?php echo ( esc_html__( Rate_My_Post_Public_Helper::custom_string( 'socialTitle' ) ) ); ?>
        </p>
      <?php endif; ?>
      <p class="rmp-main-subtitle" style="<?php echo Rate_My_Post_Public_Helper::custom_font( 'subtitleFontSize' ) . Rate_My_Post_Public_Helper::custom_margin( 'subtitleMarginBottom' ); ?>">
        <?php echo ( esc_html__( Rate_My_Post_Public_Helper::custom_string( 'socialSubtitle' ) ) ); ?>
      </p>
      <div class="social-icons">
        <?php if ( $rmp_options['fb'] !== '' ): ?>
          <a target="_blank" href="<?php echo esc_url($rmp_options['fb']); ?>" class="fa fa-facebook rmp-social-icon"<?php echo Rate_My_Post_Public_Helper::custom_social_icon(); ?>></a>
        <?php endif; ?>

        <?php if ( $rmp_options['pinterest'] !== '' ): ?>
          <a target="_blank" href="<?php echo esc_url($rmp_options['pinterest']); ?>" class="fa fa-pinterest rmp-social-icon"<?php echo Rate_My_Post_Public_Helper::custom_social_icon(); ?>></a>
        <?php endif; ?>

        <?php if ( $rmp_options['youtube'] !== '' ): ?>
          <a target="_blank" href="<?php echo esc_url($rmp_options['youtube']); ?>" class="fa fa-youtube rmp-social-icon"<?php echo Rate_My_Post_Public_Helper::custom_social_icon(); ?>></a>
        <?php endif; ?>

        <?php if ( $rmp_options['flickr'] !== '' ): ?>
          <a target="_blank" href="<?php echo esc_url($rmp_options['flickr']); ?>" class="fa fa-flickr rmp-social-icon"<?php echo Rate_My_Post_Public_Helper::custom_social_icon(); ?>></a>
        <?php endif; ?>

        <?php if ( $rmp_options['instagram'] !== '' ): ?>
          <a target="_blank" href="<?php echo esc_url($rmp_options['instagram']); ?>" class="fa fa-instagram rmp-social-icon"<?php echo Rate_My_Post_Public_Helper::custom_social_icon(); ?>></a>
        <?php endif; ?>

        <?php if ( $rmp_options['twitter'] !== '' ): ?>
          <a target="_blank" href="<?php echo esc_url($rmp_options['twitter']); ?>" class="fa fa-twitter rmp-social-icon"<?php echo Rate_My_Post_Public_Helper::custom_social_icon(); ?>></a>
        <?php endif; ?>

        <?php if ( $rmp_options['linkedin'] !== '' ): ?>
          <a target="_blank" href="<?php echo esc_url($rmp_options['linkedin']); ?>" class="fa fa-linkedin rmp-social-icon"<?php echo Rate_My_Post_Public_Helper::custom_social_icon(); ?>></a>
        <?php endif; ?>
      </div>
    </div>
  <?php endif; ?>

  <?php if ( $rmp_options['feedback'] === 2 ): ?>
  <!-- Feedback widget -->
    <div class="rmp-feedback-view">
      <?php if ( $rmp_options['noHeadings'] !== 2 ): ?>
        <h2 class="rmp-main-title" style="<?php echo Rate_My_Post_Public_Helper::custom_font( 'titleFontSize' ) . Rate_My_Post_Public_Helper::custom_margin( 'titleMarginBottom' ); ?>">
          <?php echo ( esc_html__( Rate_My_Post_Public_Helper::custom_string( 'feedbackTitle' ) ) ); ?>
        </h2>
      <?php else: ?>
        <p class="rmp-main-title" style="<?php echo Rate_My_Post_Public_Helper::custom_font( 'titleFontSize' ) . Rate_My_Post_Public_Helper::custom_margin( 'titleMarginBottom' ); ?>">
          <?php echo ( esc_html__( Rate_My_Post_Public_Helper::custom_string( 'feedbackTitle' ) ) ); ?>
        </p>
      <?php endif; ?>
      <p class="rmp-main-subtitle" style="<?php echo Rate_My_Post_Public_Helper::custom_font( 'subtitleFontSize' ) . Rate_My_Post_Public_Helper::custom_margin( 'subtitleMarginBottom' ); ?>">
        <?php echo ( esc_html__( Rate_My_Post_Public_Helper::custom_string( 'feedbackSubtitle' ) ) ); ?>
      </p>
      <div class="form-group feedback-subview">
        <label for="feedback-text" style="<?php echo Rate_My_Post_Public_Helper::custom_font( 'textFontSize' ); ?>">
          <?php echo ( esc_html__( Rate_My_Post_Public_Helper::custom_string( 'feedbackText' ) ) ); ?>
        </label>
        <textarea class="form-control rmp-text-area" rows="5" id="feedback-text"></textarea>
        <div class="rmp-feedback-button-div">
          <button type="button" class="btn btn-primary" id="feedback-button"><?php echo ( esc_html__( Rate_My_Post_Public_Helper::custom_string( 'feedbackButton' ) ) ); ?></button>
        </div>
        <p id="feedback-alert" style="<?php echo Rate_My_Post_Public_Helper::custom_font( 'textFontSize' ); ?>"></p>
      </div>
      <div class="feedback-sent">
        <p style="<?php echo Rate_My_Post_Public_Helper::custom_font( 'textFontSize' ); ?>"><?php echo ( esc_html__( Rate_My_Post_Public_Helper::custom_string( 'feedbackNotice' ) ) ); ?></p>
      </div>
    </div>
  <?php endif; ?>

</div>
