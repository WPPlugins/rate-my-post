<?php
/*
Plugin Name: Rate my Post
Plugin URI: https://wordpress.org/plugins/rate-my-post/
Description: Allows visitors to rate your posts/pages and send you private feedback about each post or page.
Version: 1.0
Author: Blaz K.
License: GPL2
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Text Domain: rate-my-post
*/

//======================================================================
// TABLE OF CONTENTS
//	1. SCRIPTS AND STYLES
//		1.1. FRONTEND CSS
//		1.2. FRONTEND JAVASCRIPT
//		1.3. BACKEND CSS
//		1.4. BACKEND JAVASCRIPT
//	2. MULTI-LANGUAGE SUPPORT
//	3. SHORTCODES SUPPORT
//	4. ADD RMP TO EVERY POST OR PAGE
//	5. FRONTEND AJAX  - RATING, FEEDBACK AND ASYNC LOAD OF RESULTS
//		5.1. PROCESS ASYNC LOAD
//		5.2. PROCESS RATING
//		5.3. PROCESS FEEDBACK
//	6. BACKEND AJAX  - UPDATE RESULTS IN BACKEND
//	7. META BOX - ALLOWS RESULTS UPDATE IN BACKEND
//	8. PLUGIN SETTINGS AND STATS - MENU ITEM
//	9. HELPER FUNCTIONS
//		9.1. FRONTEND HTML
//		9.2. META BOX HTML
//		9.3. OPTIONS HTML
//======================================================================

//======================================================================
// 1. SCRIPTS AND STYLES
//======================================================================

//1.1. FRONTEND CSS
function rmp_enqueue_css() {
    wp_register_style( 'rmp_rate_css', plugins_url('css/rmp-rate.css', __FILE__) );
    wp_register_style( 'rmp_font_awesome', plugins_url( 'css/font-awesome.min.css', __FILE__ ) );
    //include rmp in every post is on
    $rmp_options = get_option( 'rmp_options' );
    if( $rmp_options['posts'] === 2 && is_singular('post') ) {
      wp_enqueue_style( 'rmp_rate_css' );
      wp_enqueue_style( 'rmp_font_awesome' );
    }
    //include rmp in every page is on
    if( $rmp_options['pages'] === 2 && is_page() ) {
      wp_enqueue_style( 'rmp_rate_css' );
      wp_enqueue_style( 'rmp_font_awesome' );
    }
}

add_action( 'wp_enqueue_scripts', 'rmp_enqueue_css' );

//1.2. FRONTEND JAVASCRIPT
function rmp_enqueue_js() {
    wp_register_script( 'rmp_rate_js', plugins_url( 'js/rmp-rate.js', __FILE__ ), array ('jquery'),  '1.0', true );
    wp_register_script( 'rmp_cookie_js', plugins_url( 'js/js.cookie.js', __FILE__ ), array ('jquery'),  '1.0', true );
    //get plugin options
    $rmp_options = get_option( 'rmp_options' );
    //localize script
    wp_localize_script(
      'rmp_rate_js',
      'article_rating',
       array(
         'admin_ajax' => admin_url( 'admin-ajax.php' ),
         'postID'     => get_the_id(),
         'noVotes'    => ( esc_html__( 'No votes so far! Be the first to rate this post.', 'rate-my-post' ) ),
         'cookie'     => ( esc_html__( 'You already voted! This vote will not be counted!', 'rate-my-post' ) ),
         'afterVote'  => ( esc_html__( 'Thank you for rating this post!', 'rate-my-post' ) ),
         'social'     => $rmp_options['social'],
         'feedback'   => $rmp_options['feedback']
            )
      );
      //include rmp in every post is on
      if( $rmp_options['posts'] === 2 && is_singular('post') ) {
        wp_enqueue_script( 'rmp_rate_js' );
        wp_enqueue_script( 'rmp_cookie_js' );
      }
      //include rmp in every page is on
      if( $rmp_options['pages'] === 2 && is_page() ) {
        wp_enqueue_script( 'rmp_rate_js' );
        wp_enqueue_script( 'rmp_cookie_js' );
      }
}

add_action( 'wp_enqueue_scripts', 'rmp_enqueue_js' );

//1.3. BACKEND CSS
function rmp_enqueue_admin_css() {
    wp_enqueue_style( 'rmp_rate_admin_css', plugins_url('css/rmp-rate-admin.css', __FILE__) );
}
add_action( 'admin_enqueue_scripts', 'rmp_enqueue_admin_css' );

//1.4. BACKEND JAVASCRIPT
//admin js - backend update
function rmp_enqueue_admin_rate_js() {
    wp_register_script( 'rmp_rate_admin_js', plugins_url( 'js/rmp-rate-admin.js', __FILE__ ), array ('jquery'),  '1.0', true );
    wp_enqueue_script( 'rmp_rate_admin_js' );
    //ajax ready
    wp_localize_script(
      'rmp_rate_admin_js',
      'update_rating',
       array(
         'admin_ajax' => admin_url( 'admin-ajax.php' ),
         'postID'     => get_the_id(),
            )
      );
}

add_action( 'admin_enqueue_scripts', 'rmp_enqueue_admin_rate_js' );

//admin js - plugin options

function rmp_enqueue_options_js() {
    wp_register_script( 'rmp_options_js', plugins_url( 'js/rmp-options-admin.js', __FILE__ ), array ('jquery'),  '1.0', true );
    wp_enqueue_script( 'rmp_options_js' );
    //ajax ready
    wp_localize_script(
      'rmp_options_js',
      'rmp_options',
       array(
         'admin_ajax' => admin_url( 'admin-ajax.php' ),
         'save'       => ( esc_html__( 'Saving', 'rate-my-post' ) ),
            )
      );
}

add_action( 'admin_enqueue_scripts', 'rmp_enqueue_options_js' );

//======================================================================
// 2. MULTI-LANGUAGE SUPPORT
//======================================================================

function rmp_load_textdomain() {
	load_plugin_textdomain( 'rate-my-post', false, dirname( plugin_basename(__FILE__) ) . '/lang/' );
}

add_action( 'plugins_loaded', 'rmp_load_textdomain' );

//======================================================================
// 3. SHORTCODES SUPPORT
//======================================================================

function rmp_shortcode(){
  //scripts and styles
  wp_enqueue_style( 'rmp_rate_css' );
  wp_enqueue_style( 'rmp_font_awesome' );
  wp_enqueue_script( 'rmp_rate_js' );
  wp_enqueue_script( 'rmp_cookie_js' );
  //print html
  return rmp_print_frontend_html();
}

add_shortcode( 'ratemypost', 'rmp_shortcode' );

//======================================================================
// 4. ADD RMP TO EVERY POST OR PAGE
//======================================================================

function rmp_every_post_page( $content ) {
  $rmp_options = get_option( 'rmp_options' );
  if( $rmp_options['posts'] === 2 && is_singular('post') ) {
    //add to every post
    $rmp_content = rmp_print_frontend_html();
    $content .= $rmp_content;
    return $content;

  } elseif ( $rmp_options['pages'] === 2 && is_page() ) {
    //add to every page
    $rmp_content = rmp_print_frontend_html();
    $content .= $rmp_content;
    return $content;
  } else {
    //just return the content
    return $content;
  }
}
add_filter( 'the_content', 'rmp_every_post_page' );

//======================================================================
// 5. FRONTEND AJAX  - RATING, FEEDBACK AND ASYNC LOAD OF RESULTS
//======================================================================

function rmp_process_rating() {
  if ( wp_doing_ajax() ) {
    //get id of the actual post
    $postID = intval( $_POST['postID'] );
    //get plugin options
    $rmp_options = get_option( 'rmp_options' );

    //5.1. PROCESS ASYNC LOAD
    if ( ! $_POST['star_rating'] && ! $_POST['feedback'] ) {
      $votes = intval( get_post_meta( $postID, 'rmp_vote_count', true ) );
      $ratingSum = intval( get_post_meta( $postID, 'rmp_rating_val_sum', true ) );
      $avgRating = round( ($ratingSum / $votes), 1 );
      echo $votes . '||' . $avgRating;
    }

    //5.2. PROCESS RATING
    if ( ! $_POST['feedback'] && ! $_POST['loadResults'] ) {
      $rating = intval( $_POST['star_rating'] );
      if ( ! $rating ) {
        //do nothing
      } else {
        //insert vote count to the database as post meta
        if ( ! add_post_meta( $postID, 'rmp_vote_count', 1, true ) ) {
          $currentVoteCount = intval( get_post_meta( $postID, 'rmp_vote_count', true ) );
          $newVoteCount = intval( $currentVoteCount + 1 );
          update_post_meta( $postID, 'rmp_vote_count', $newVoteCount );
        }
        //insert rating sum to the database as post meta
        if ( ! add_post_meta( $postID, 'rmp_rating_val_sum', $rating, true ) ) {
          $currentRating = intval( get_post_meta( $postID, 'rmp_rating_val_sum', true ) );
          $newRating = intval( $currentRating + $rating );
          update_post_meta( $postID, 'rmp_rating_val_sum', $newRating );
        }
        //send email on votes
        if( $rmp_options['rate_email'] == 2 ) {
        $to = get_bloginfo( 'admin_email' );
        $subject = '[RMP]Somebody rated ' . get_the_title( $postID );
        $message = get_the_title( $postID ) . ' was rated ' . $rating . ' and now has an average rating of ' . round( (get_post_meta( $postID, 'rmp_rating_val_sum', true ) / get_post_meta( $postID, 'rmp_vote_count', true ) ), 1 ) . '.';
        wp_mail( $to, $subject, $message );
        }
      }
    }

    //5.3. PROCESS FEEDBACK
    if ( ! $_POST['star_rating'] && ! $_POST['loadResults'] ) {
      $feedback = sanitize_text_field( $_POST['feedback'] );
      //insert it to database
      if ( ! add_post_meta( $postID, 'rmp_feedback_val', '<b>Feedback:</b> ' . $feedback . '<br />', true ) ) {
        $currentFeedback = get_post_meta( $postID, 'rmp_feedback_val', true );
        $newFeedback = $currentFeedback . ' ' . '<b>Feedback:</b> ' . $feedback;
        update_post_meta( $postID, 'rmp_feedback_val', $newFeedback . '<br />' );
      }
      //send email on feedback
      if( $rmp_options['feedback_email'] == 2 ) {
      $to = get_bloginfo( 'admin_email' );
      $subject = '[RMP]Somebody left feedback on ' . get_the_title( $postID );
      $message = 'Feedback on ' . get_the_title( $postID ) . ': ' . $feedback;
      wp_mail( $to, $subject, $message);
      }
    }
  };
  die();
}

add_action( 'wp_ajax_process_rating', 'rmp_process_rating' );
add_action( 'wp_ajax_nopriv_process_rating', 'rmp_process_rating' );

//======================================================================
// 6. BACKEND AJAX  - UPDATE RESULTS IN BACKEND
//======================================================================

function rmp_backend_rating_update() {
  if ( wp_doing_ajax() && current_user_can('edit_posts') ) {
    $newVotes = intval( $_POST['votes'] );
    $newSum = intval( $_POST['sum'] );
    $newAvg = intval( ceil( $_POST['avg'] ) );
    $postID = intval( $_POST['postID'] );
    //update votes
    if( $newVotes > 0 && $newSum > 0 && $newAvg < 6 ) {
      if ( ! add_post_meta( $postID, 'rmp_vote_count', $newVotes, true ) ) {
        update_post_meta( $postID, 'rmp_vote_count', $newVotes );
      }
      if ( ! add_post_meta( $postID, 'rmp_rating_val_sum', $newSum, true ) ) {
        update_post_meta( $postID, 'rmp_rating_val_sum', $newSum );
      }
      echo esc_html__( 'Number of votes and sum of ratings successfully updated!');
    } else {
      echo esc_html__( 'Update failed - please try again!');
    }
  };
  die();
}

add_action( 'wp_ajax_update_rating', 'rmp_backend_rating_update' );

//======================================================================
// 7. META BOX - ALLOWS RESULTS UPDATE IN BACKEND
//======================================================================

//register meta box
function rmp_meta_boxes() {
    add_meta_box( 'rmp-rate-id', 'Rate my Post', 'rmp_display_metabox', 'post' );
}
add_action( 'add_meta_boxes', 'rmp_meta_boxes' );

//display meta box
function rmp_display_metabox ( $post ) {
    $postID = $post->ID;
    //number of votes
    $votes = intval( get_post_meta( $postID, 'rmp_vote_count', true ) );
    //sum of ratings
    $ratingSum = intval( get_post_meta( $postID, 'rmp_rating_val_sum', true ) );
    //feedback
    $feedback = get_post_meta( $postID, 'rmp_feedback_val', true );
    if($feedback === '') {
      $feedback = esc_html__( 'No feedback so far!', 'rate-my-post' );
    }
    //average rating
    if( intval($votes) ) {
      $avgRating = round( $ratingSum / $votes, 1 );
    } else {
      $avgRating = 'n/a';
    }

    echo rmp_metabox_html( $votes, $ratingSum, $avgRating, $feedback );
}

//======================================================================
// 8. PLUGIN SETTINGS AND STATS - MENU ITEM
//======================================================================

//add options

$rmp_options = array(
  'posts'           => 1,
  'pages'           => 1,
  'rate_email'      => 1,
  'feedback_email'  => 1,
  'feedback'        => 1,
  'social'          => 1,
  'fb'              => '',
  'pinterest'       => '',
  'flickr'          => '',
  'youtube'         => ''
);

add_option( 'rmp_options', $rmp_options );

//update options via ajax

function rmp_options_update() {
  //only admin can update options
  if ( wp_doing_ajax() && current_user_can( 'manage_options' ) ) {
      //update options
      $rmp_options_update = array();
      $rmp_options_update['posts'] = intval( $_POST['posts'] );
      $rmp_options_update['pages'] = intval( $_POST['pages'] );
      $rmp_options_update['rate_email'] = intval( $_POST['rateEmail'] );
      $rmp_options_update['feedback_email'] = intval( $_POST['feedbackEmail'] );
      $rmp_options_update['feedback'] = intval( $_POST['feedback'] );
      $rmp_options_update['social'] = intval( $_POST['social'] );
      $rmp_options_update['fb'] = esc_url( $_POST['facebook'] );
      $rmp_options_update['pinterest'] = esc_url( $_POST['pinterest'] );
      $rmp_options_update['flickr'] = esc_url( $_POST['flickr'] );
      $rmp_options_update['youtube'] = esc_url( $_POST['youtube'] );

      update_option( 'rmp_options', $rmp_options_update );

      echo esc_html__( 'Settings Saved', 'rate-my-post' );

    } else {
      echo esc_html__( 'You do not have permission to update settings for this plugin!', 'rate-my-post' );
    }
  die();
}

add_action( 'wp_ajax_rmp_options', 'rmp_options_update' );


//section in admin menu

function rmp_options_page() {
    add_menu_page( 'Rate my Post', 'Rate my Post', 'edit_posts', 'rate-my-post', 'rmp_options_display', 'dashicons-thumbs-up', 24 );
}

add_action( 'admin_menu', 'rmp_options_page' );

//callback function - display rmp setings page

function rmp_options_display(){
  echo rmp_options_html();
}

//======================================================================
// 9. HELPER FUNCTIONS
//======================================================================

//9.1. FRONTEND HTML
function rmp_print_frontend_html() {

  //get options
  $rmp_options = get_option( 'rmp_options' );
  $rmp_frontend_html =
  '
  <div class="rmp-main">

    <!-- Star rating container -->
    <div class="rmp-rate-view">
      <h2 class="rmp-main-title">' . ( esc_html__( 'How useful was this post?', 'rate-my-post' ) ) . '</h2>
      <p class="rmp-main-subtitle">' . ( esc_html__( 'Click on a star to rate it!', 'rate-my-post' ) ) . '</p>
      <div class="rating-stars">
        <ul id="rmp-stars">
          <li class="star" data-toggle="tooltip" data-placement="top" title="' . ( esc_html__( 'Not at all useful', 'rate-my-post' ) ) . '" data-value="1">
            <i class="fa fa-star fa-fw"></i>
          </li>
          <li class="star" data-toggle="tooltip" data-placement="top" title="' . ( esc_html__( 'Somewhat useful', 'rate-my-post' ) ) . '" data-value="2">
            <i class="fa fa-star fa-fw"></i>
          </li>
          <li class="star" data-toggle="tooltip" data-placement="top" title="' . ( esc_html__( 'Useful', 'rate-my-post' ) ) . '" data-value="3">
            <i class="fa fa-star fa-fw"></i>
          </li>
          <li class="star" data-toggle="tooltip" data-placement="top" title="' . ( esc_html__( 'Fairly useful', 'rate-my-post' ) ) . '" data-value="4">
            <i class="fa fa-star fa-fw"></i>
          </li>
          <li class="star" data-toggle="tooltip" data-placement="top" title="' . ( esc_html__( 'Very useful', 'rate-my-post' ) ) . '" data-value="5">
            <i class="fa fa-star fa-fw"></i>
          </li>
        </ul>
      </div>
      <p id="voting-results">' . ( esc_html__( 'Average rating', 'rate-my-post' ) ) . ' <span id="rating"></span> ' . ( esc_html__( 'out of 5. Based on', 'rate-my-post' ) ) . ' <span id="votes"></span> ' . ( esc_html__( 'vote(s)', 'rate-my-post' ) ) . '. </p>
      <p id="vote-alert"></p>
    </div>

    <!-- Social follow container -->
    <div class="rmp-social-view">
      <h2 class="rmp-main-title">' . ( esc_html__( 'As you found this post useful', 'rate-my-post' ) ) . '...</h2>
      <p class="rmp-main-subtitle">' . ( esc_html__( 'Follow us on social media!', 'rate-my-post' ) ) . '</p>
      <div class="social-icons">';
      //check if social media links are present
      if( $rmp_options['fb'] !== '' ) {
        $rmp_frontend_html .= '<a target="_blank" href="' . esc_url($rmp_options['fb']) . '" class="fa fa-facebook rmp-social-icon"></a>';
      };
      if( $rmp_options['pinterest'] !== '' ) {
        $rmp_frontend_html .= '<a target="_blank" href="' . esc_url($rmp_options['pinterest']) . '" class="fa fa-pinterest rmp-social-icon"></a>';
      };
      if( $rmp_options['youtube'] !== '' ) {
        $rmp_frontend_html .= '<a target="_blank" href="' . esc_url($rmp_options['youtube']) . '" class="fa fa-youtube rmp-social-icon"></a>';
      };
      if( $rmp_options['flickr'] !== '' ) {
        $rmp_frontend_html .= '<a target="_blank" href="' . esc_url($rmp_options['flickr']) . '" class="fa fa-flickr rmp-social-icon"></a>';
      };

    $rmp_frontend_html .=
        '
      </div>
    </div>

    <!-- Feedback container -->
    <div class="rmp-feedback-view">
      <h2 class="rmp-main-title">' . ( esc_html__( 'We are sorry that this post was not useful for you!', 'rate-my-post' ) ) . '</h2>
      <p class="rmp-main-subtitle">' . ( esc_html__( 'Let us improve this post!', 'rate-my-post' ) ) . '</p>
      <div class="form-group feedback-subview">
        <label for="feedback-text">' . ( esc_html__( 'Tell us how we can improve this post?', 'rate-my-post' ) ) . '</label>
        <textarea class="form-control rmp-text-area" rows="5" id="feedback-text"></textarea>
        <div class="rmp-feedback-button-div">
          <button type="button" class="btn btn-primary" id="feedback-button">' . ( esc_html__( 'Submit Feedback', 'rate-my-post' ) ) . '</button>
        </div>
      </div>
      <div class="feedback-sent">
        <p>' . ( esc_html__( 'Thanks for your feedback!', 'rate-my-post' ) ) . '</p>
      </div>
    </div>

  </div>
  ';
  return $rmp_frontend_html;
}

//9.2. META BOX HTML
function rmp_metabox_html( $votes, $ratingSum, $avgRating, $feedback ) {
  $rmpMetaBox = '
    <div class="rmp-rate-box">
      <div class="form-group rmp-rate-line">
        <label for="votes">' . ( esc_html__( 'Number of Votes', 'rate-my-post' ) ) . ':</label>
        <input type="text" class="form-control" id="votes" value="' . $votes . '">
      </div>
      <hr />
      <div class="form-group rmp-rate-line">
        <label for="sum">' . ( esc_html__( 'Sum of Ratings', 'rate-my-post' ) ) . '</label>
        <input type="text" class="form-control" id="sum" value="' . $ratingSum . '">
      </div>
      <hr />
      <div class="form-group rmp-rate-line">
        <label for="avg">' . ( esc_html__( 'Average Rating', 'rate-my-post' ) ) . ':</label>
        <input type="text" class="form-control" id="avg" disabled value="' . $avgRating . '">
      </div>
      <button type="button" class="btn btn-primary" id="update-rating">' . ( esc_html__( 'Update', 'rate-my-post' ) ) . '</button>
      <p id="update-result"></p>
      <hr />
    <div class="form-group rmp-rate-line">
      <p class="rmp-rate-bold">' . ( esc_html__( 'Feedback', 'rate-my-post' ) ) . ':</p>
      '. $feedback . '
      </div>
    </div>
  ';
  return $rmpMetaBox;
}

//9.3. OPTIONS HTML

function rmp_options_html() {
  $rmp_options = get_option( 'rmp_options' );
  //settings page
  $rmpSettingsPage = '
      <h1>Rate my Post</h1>
      <div class="rmp-tab">
        <button class="rmp-tablinks rmp-tabcontent-current" data-tab="rmp-tab-1">' . ( esc_html__( 'Settings', 'rate-my-post' ) ) . '</button>
        <button class="rmp-tablinks" data-tab="rmp-tab-2">' . ( esc_html__( 'Stats', 'rate-my-post' ) ) . '</button>
      </div>
        <div class="rmp-options rmp-tabcontent rmp-tabcontent-current" id="rmp-tab-1">
          <h2>' . ( esc_html__( 'Plugin Settings', 'rate-my-post' ) ) . '</h2>
          <div class="rmp-options-first">
            <div class="rmp-option-group">
              <label class="switch">
                <input id="rmp-posts" type="checkbox" ' . (($rmp_options['posts'] === 2) ? 'checked':"") . '>
                <span class="slider round"></span>
              </label>
              <p class="rmp-option">' . ( esc_html__( 'Include Rate my Article in every post - alternatively you can use shortcode: [ratemypost]', 'rate-my-post' ) ) . '</p>
            </div>
            <div class="rmp-option-group">
              <label class="switch">
                <input id="rmp-pages" type="checkbox" ' . (($rmp_options['pages'] === 2) ? 'checked':"") . '>
                <span class="slider round"></span>
              </label>
                <p class="rmp-option">' . ( esc_html__( 'Include Rate my Article in every page - alternatively you can use shortcode: [ratemypost]', 'rate-my-post' ) ) . '</p>
            </div>
            <div class="rmp-option-group">
              <label class="switch">
                <input id="rmp-rate-email" type="checkbox" ' . (($rmp_options['rate_email'] === 2) ? 'checked':"") . '>
                <span class="slider round"></span>
              </label>
              <p class="rmp-option">' . ( esc_html__( 'Send me email for every vote', 'rate-my-post' ) ) . '</p>
            </div>
            <div class="rmp-option-group">
              <label class="switch">
                <input id="rmp-feedback-email" type="checkbox" ' . (($rmp_options['feedback_email'] === 2) ? 'checked':"") . '>
                <span class="slider round"></span>
              </label>
              <p class="rmp-option">' . ( esc_html__( 'Send me email for every feedback - you need to enable show "give us feedback" below', 'rate-my-post' ) ) . '</p>
            </div>
            <div class="rmp-option-group">
              <label class="switch">
                <input id="rmp-feedback" type="checkbox" ' . (($rmp_options['feedback'] === 2) ? 'checked':"") . '>
                <span class="slider round"></span>
              </label>
              <p class="rmp-option">' . ( esc_html__( 'If voted 2 stars or less, show "give us feedback"', 'rate-my-post' ) ) . '</p>
            </div>
            <div class="rmp-option-group">
              <label class="switch">
                <input id="rmp-social" type="checkbox" ' . (($rmp_options['social'] === 2) ? 'checked':"") . '>
                <span class="slider round"></span>
              </label>
              <p class="rmp-option">' . ( esc_html__( 'If voted 3 stars or more, show "follow us on social media" - insert links below', 'rate-my-post' ) ) . '</p>
            </div>
          </div>
          <div class="rmp-options-second">
            <div class="form-group rmp-rate-line">
              <label for="rmp-facebook">' . ( esc_html__( 'Your Facebook Page URL', 'rate-my-post' ) ) . ':</label>
              <input type="text" class="form-control rmp-social-input" id="rmp-facebook" value="' . esc_html($rmp_options['fb']) . '">
            </div>
            <div class="form-group rmp-rate-line">
              <label for="rmp-pinterest">' . ( esc_html__( 'Your Pinterest Page URL', 'rate-my-post' ) ) . ':</label>
              <input type="text" class="form-control rmp-social-input" id="rmp-pinterest" value="' . esc_html($rmp_options['pinterest']) . '">
            </div>
            <div class="form-group rmp-rate-line">
              <label for="rmp-youtube">' . ( esc_html__( 'Your Youtube Page URL', 'rate-my-post' ) ) . ':</label>
              <input type="text" class="form-control rmp-social-input" id="rmp-youtube" value="' . esc_html($rmp_options['flickr']) . '">
            </div>
            <div class="form-group rmp-rate-line">
              <label for="rmp-flickr">' . ( esc_html__( 'Your Flickr Page URL', 'rate-my-post' ) ) . ':</label>
              <input type="text" class="form-control rmp-social-input" id="rmp-flickr" value="' . esc_html($rmp_options['youtube']) . '">
            </div>
          </div>
          <button type="button" class="btn btn-primary" id="rmp-save-settings">' . ( esc_html__( 'Save Settings', 'rate-my-post' ) ) . '</button>
          <p id="rmp-options-update-alert"></p>
        </div>
    ';

    //get info for the stats page
    $rmpPostsArray = array();
    //args for the loop
    $args = array(
	     'post_type'       => array( 'post','page' ),
       'posts_per_page'  => -1
    );
    $the_query = new WP_Query( $args );
    // The Loop
    if ( $the_query->have_posts() ) {
    	while ( $the_query->have_posts() ) {
    		$the_query->the_post();
        //data we'll need
        $postID = get_the_ID();
        $title = get_the_title();
        $votes = intval( get_post_meta( get_the_ID(), 'rmp_vote_count', true ) );
        $sum = intval( get_post_meta( get_the_ID(), 'rmp_rating_val_sum', true ) );
        $feedback = get_post_meta( get_the_ID(), 'rmp_feedback_val', true );
        //pust to array
        $rmpPostsArray[$postID]['title'] = $title;
        $rmpPostsArray[$postID]['votes'] = $votes;
        $rmpPostsArray[$postID]['sum'] = $sum;
        //calculate feedback count
        if($feedback !== '') {
          $feedbackArray = explode( '<br />', $feedback );
          $feedbackNumber = count( $feedbackArray ) - 1;
        } else {
          $feedbackNumber = 0;
        }
        $rmpPostsArray[$postID]['feedback'] = $feedbackNumber;
        //calculate the average rating
        if( $sum !== 0 && $votes !== 0 ) {
          $avgRating = round( ($sum / $votes), 1 );
        } else {
          $avgRating = 0;
        }
        $rmpPostsArray[$postID]['avg'] = $avgRating;
    	}
    	// Restore original Post Data
    	wp_reset_postdata();
    } else {
    	// no posts found
    }
    //generate dynamic data for table
    $tableRows = '';
    foreach( $rmpPostsArray as $rmpPost ) {
      if( $rmpPost["votes"] !== 0 ) {
        $tableRows .=
        '<tr>
          <td>' . $rmpPost["title"] . '</td>
          <td>' . $rmpPost["votes"] . '</td>
          <td>' . $rmpPost["avg"] . '</td>
          <td>' . $rmpPost["feedback"] . '</td>
        </tr>';
      }
    }
    //create the table
    $statsPage = '
    <div class="rmp-stats rmp-tabcontent" id="rmp-tab-2">
      <h2>' . ( esc_html__( 'Rate my Post Stats', 'rate-my-post' ) ) . '</h2>
      <p><i>*' . ( esc_html__( 'Displaying only rated posts and pages!', 'rate-my-post' ) ) . '</i></p>
      <table id="rmp-table">
        <tr>
          <th>' . ( esc_html__( 'Title', 'rate-my-post' ) ) . '</th>
          <th>' . ( esc_html__( 'Votes', 'rate-my-post' ) ) . '</th>
          <th>' . ( esc_html__( 'Average Rating', 'rate-my-post' ) ) . '</th>
          <th>' . ( esc_html__( 'Feedback', 'rate-my-post' ) ) . '</th>
        </tr>' . $tableRows . '
      </table>
    </div>
    ';

    return $rmpSettingsPage . $statsPage;
}
