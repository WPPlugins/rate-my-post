<?php

/**
 * The public-specific functionality of the plugin.
 *
 * @link       http://wordpress.org/plugins/rate-my-post/
 * @since      2.0.0
 *
 * @package    Rate_My_Post
 * @subpackage Rate_My_Post/public
 */
// require helper functions to avoid messy code
require_once plugin_dir_path( __FILE__ ) . 'inc/class-rate-my-post-public-helper.php';

// The public functionality of the plugin
class Rate_My_Post_Public {

	// Rate My Post - string
	private $rate_my_post;

	//Plugin current version - string
	private $version;

	// Initialize
	public function __construct( $rate_my_post, $version ) {
		$this->rate_my_post = $rate_my_post;
		$this->version = $version;
	}

	//---------------------------------------------------
	// REGISTER AND ENQUEUE PUBLIC CSS
	//---------------------------------------------------

	public function enqueue_styles() {
		//register style
		wp_register_style( $this->rate_my_post, plugin_dir_url( __FILE__ ) . 'css/rate-my-post-public.css', array(), $this->version, 'all' );
		//register font awesome
		wp_register_style( 'rmp-font-awesome', plugin_dir_url( __FILE__ ) . 'lib/font-awesome.min.css', array(), $this->version, 'all' );
		//enqueue styles
		//include rmp in every post is on
		$rmp_options = get_option( 'rmp_options' );
    if( $rmp_options['posts'] === 2 && is_singular('post') ) {
      wp_enqueue_style( $this->rate_my_post );
			wp_add_inline_style( $this->rate_my_post, Rate_My_Post_Public_Helper::internal_css() );
			//load fontawesome if not disabled
			if( $rmp_options['noFontawesome'] !== 2 ) {
				wp_enqueue_style( 'rmp-font-awesome' );
			}
    }
		//include rmp in custom post types is on
		if( !empty( $rmp_options['cptRating'] ) && is_singular( $rmp_options['cptRating'] ) ) {
      wp_enqueue_style( $this->rate_my_post );
			wp_add_inline_style( $this->rate_my_post, Rate_My_Post_Public_Helper::internal_css() );
			//load fontawesome if not disabled
			if( $rmp_options['noFontawesome'] !== 2 ) {
				wp_enqueue_style( 'rmp-font-awesome' );
			}
    }
    //include rmp in every page is on
    if( $rmp_options['pages'] === 2 && is_page() ) {
      wp_enqueue_style( $this->rate_my_post );
			wp_add_inline_style( $this->rate_my_post, Rate_My_Post_Public_Helper::internal_css() );
			//load fontawesome if not disabled
			if( $rmp_options['noFontawesome'] !== 2 ) {
				wp_enqueue_style( 'rmp-font-awesome' );
			}
    }
	}

	//---------------------------------------------------
	// REGISTER AND ENQUEUE PUBLIC JS
	//---------------------------------------------------

	public function enqueue_scripts() {
		wp_register_script( $this->rate_my_post, plugin_dir_url( __FILE__ ) . 'js/rate-my-post-public.js', array( 'jquery' ), $this->version, true );
		wp_register_script( 'rmp-cookie-js', plugin_dir_url( __FILE__ ) . 'lib/js.cookie.js', array( 'jquery' ), $this->version, true );
		wp_register_script( 'rmp-modernizr-js', plugin_dir_url( __FILE__ ) . 'lib/modernizr-custom.min.js', array( 'jquery' ), $this->version, true );

		//get plugin options
    $rmp_options = get_option( 'rmp_options' );
    //localize script
    wp_localize_script(
      $this->rate_my_post,
      'rmp_frontend',
       array(
         'admin_ajax'      => admin_url( 'admin-ajax.php' ),
         'postID'          => get_the_id(),
         'noVotes'         => ( esc_html__( Rate_My_Post_Public_Helper::custom_string('noRating') ) ),
         'cookie'          => ( esc_html__( Rate_My_Post_Public_Helper::custom_string('cookieNotice') ) ),
         'afterVote'       => ( esc_html__( Rate_My_Post_Public_Helper::custom_string('afterVote') ) ),
         'social'          => $rmp_options['social'],
         'feedback'        => $rmp_options['feedback'],
         'cookieDisable'   => $rmp_options['cookieDisable'],
         'emptyFeedback'   => ( esc_html__( Rate_My_Post_Public_Helper::custom_string('feedbackAlert') ) ),
				 'ratingWidgetResult' => $rmp_options['ratingWidgetResult'],
				 'positiveNegative' => intval( $rmp_options['positiveNegative'] ),
				 'recalculate' => intval( $rmp_options['recalculate'] ),
				 'halfStars' => intval( $rmp_options['halfStars'] ),
				 'hoverTexts' => intval( $rmp_options['hoverTexts'] ),
				 'analytics' => intval( $rmp_options['analytics'] ),
				 'limitedNegCount' => intval( $rmp_options['limitedNegCount'] ),
				 'preventAccidental' => intval( $rmp_options['preventAccidental'] ),
            )
      );
			//enqueue scripts
			//include rmp in every post is on
      if( $rmp_options['posts'] === 2 && is_singular('post') ) {
        wp_enqueue_script( $this->rate_my_post );
        wp_enqueue_script( 'rmp-cookie-js' );
				if ( $rmp_options['loadModernizr'] === 2 ) {
					wp_enqueue_script( 'rmp-modernizr-js' );
				}
      }
			//include rmp in custom post types is on
      if( !empty( $rmp_options['cptRating'] ) && is_singular( $rmp_options['cptRating'] ) ) {
        wp_enqueue_script( $this->rate_my_post );
        wp_enqueue_script( 'rmp-cookie-js' );
				if ( $rmp_options['loadModernizr'] === 2 ) {
					wp_enqueue_script( 'rmp-modernizr-js' );
				}
      }
      //include rmp in every page is on
      if( $rmp_options['pages'] === 2 && is_page() ) {
        wp_enqueue_script( $this->rate_my_post );
        wp_enqueue_script( 'rmp-cookie-js' );
				if ( $rmp_options['loadModernizr'] === 2 ) {
					wp_enqueue_script( 'rmp-modernizr-js' );
				}
      }
	}

	//---------------------------------------------------
	// PRINT JS IN HEAD - DISABLE FONTAWESOME AUTOREPLACE SVG
	//---------------------------------------------------

	//if the icons get replaced by svgs, css and js doesn't work well
	public function disable_fontawesome_translate() {
		echo '
			<script type="text/javascript">
				//Rate my Post compatibility with autoreplace SVG from FontAwesome
				window.FontAwesomeConfig = { autoReplaceSvg: false };
			</script>
		';
	}

	//---------------------------------------------------
	// SHORTCODES
	//---------------------------------------------------

	//register shortcodes
	public function register_shortcodes() {
		//rating widget
		add_shortcode( 'ratemypost', array( $this, 'rating_widget_shortcode' ) );
		//result widget
		add_shortcode( 'ratemypost-result', array( $this, 'result_widget_shortcode' ) );
	}

	//rating widget output
	public function rating_widget_shortcode(){
	  //scripts and styles
	  wp_enqueue_style( $this->rate_my_post );
	  wp_enqueue_script( $this->rate_my_post );
	  wp_enqueue_script( 'rmp-cookie-js' );
		wp_add_inline_style( $this->rate_my_post, Rate_My_Post_Public_Helper::internal_css() );
		//font awesome if required
		$rmp_options = get_option( 'rmp_options' );
		if( $rmp_options['noFontawesome'] !== 2 ) {
			wp_enqueue_style( 'rmp-font-awesome' );
		}
		//modernizr if enabled 
		if ( $rmp_options['loadModernizr'] === 2 ) {
			wp_enqueue_script( 'rmp-modernizr-js' );
		}
	  //output
		ob_start();
		include_once plugin_dir_path( __FILE__ ) . 'partials/rmp-star-rating-widget.php';
		return ob_get_clean();
	}

	//result widget output
	public function result_widget_shortcode() {
		ob_start();
		include_once plugin_dir_path( __FILE__ ) . 'partials/rmp-result-widget.php';
		return ob_get_clean();
	}

	//---------------------------------------------------
	// ADD RATING WIDGET TO EVERY POST OR PAGE + CUSTOM POST TYPES SINCE 2.2.0
	//---------------------------------------------------

	public function rating_widget_every_post_page( $content ) {
	  $rmp_options = get_option( 'rmp_options' );
	  //some posts/pages have to be exluded
	  if ( !empty( $rmp_options['exclude'] ) ) {
	    //add to every post but not to excluded ones
	    if ( $rmp_options['posts'] === 2 && is_singular('post') && !is_single( $rmp_options['exclude'] ) ) {
				ob_start();
				include plugin_dir_path( __FILE__ ) . 'partials/rmp-star-rating-widget.php';
				$rmp_content = ob_get_clean();
	      $content .= $rmp_content;
	      return $content;

	    } elseif ( $rmp_options['pages'] === 2 && is_page() && !is_page( $rmp_options['exclude'] ) ) {
	      //add to every page but not to excluded ones
				ob_start();
				include plugin_dir_path( __FILE__ ) . 'partials/rmp-star-rating-widget.php';
				$rmp_content = ob_get_clean();
	      $content .= $rmp_content;
	      return $content;

	    } elseif ( !empty( $rmp_options['cptRating'] ) && is_singular( $rmp_options['cptRating'] ) && !is_single( $rmp_options['exclude'] ) ) { //custom post types
				ob_start();
				include plugin_dir_path( __FILE__ ) . 'partials/rmp-star-rating-widget.php';
				$rmp_content = ob_get_clean();
	      $content .= $rmp_content;
	      return $content;

			} else {
	      //just return the content
	      return $content;
	    }
	  //nothing to exclude - the excluded array is empty
	  } else {
	    //add to every post
	    if ( $rmp_options['posts'] === 2 && is_singular('post') ) {
				ob_start();
				include plugin_dir_path( __FILE__ ) . 'partials/rmp-star-rating-widget.php';
				$rmp_content = ob_get_clean();
	      $content .= $rmp_content;
	      return $content;

	    } elseif ( $rmp_options['pages'] === 2 && is_page() ) {
	      //add to every page
				ob_start();
				include plugin_dir_path( __FILE__ ) . 'partials/rmp-star-rating-widget.php';
				$rmp_content = ob_get_clean();
	      $content .= $rmp_content;
	      return $content;

	    } elseif ( !empty( $rmp_options['cptRating'] ) && is_singular( $rmp_options['cptRating'] ) ) { //custom post types
				ob_start();
				include plugin_dir_path( __FILE__ ) . 'partials/rmp-star-rating-widget.php';
				$rmp_content = ob_get_clean();
	      $content .= $rmp_content;
	      return $content;

			} else {
	      //just return the content
	      return $content;
	    }
	  }
	}

	//---------------------------------------------------
	// ADD RESULT WIDGET TO EVERY POST OR PAGE
	//---------------------------------------------------

	public function result_widget_every_post_page( $content ) {
	  $rmp_options = get_option( 'rmp_options' );
	  //some posts/pages have to be exluded
	  if ( !empty( $rmp_options['exclude'] ) ) {
	    //add to every post but not to excluded ones
	    if ( $rmp_options['resultPost'] === 2 && is_singular('post') && !is_single( $rmp_options['exclude'] ) ) {
				ob_start();
				include plugin_dir_path( __FILE__ ) . 'partials/rmp-result-widget.php';
				$rmp_result_content = ob_get_clean();
	      $fullContent = $rmp_result_content . $content;
	      return $fullContent;

	    } elseif ( $rmp_options['resultPages'] === 2 && is_page() && !is_page( $rmp_options['exclude'] ) ) {
	      //add to every page but not to excluded ones
				ob_start();
				include plugin_dir_path( __FILE__ ) . 'partials/rmp-result-widget.php';
				$rmp_result_content = ob_get_clean();
	      $fullContent = $rmp_result_content . $content;
	      return $fullContent;

	    } elseif ( !empty( $rmp_options['cptResult'] ) && is_singular( $rmp_options['cptResult'] ) && !is_single( $rmp_options['exclude'] ) ) { //custom post types
				ob_start();
				include plugin_dir_path( __FILE__ ) . 'partials/rmp-result-widget.php';
				$rmp_result_content = ob_get_clean();
	      $fullContent = $rmp_result_content . $content;
	      return $fullContent;

			} else {
	      //just return the content
	      return $content;
	    }
	  //nothing to exclude - the excluded array is empty
	  } else {
	    //add to every post
	    if ( $rmp_options['resultPost'] === 2 && is_singular('post') ) {
				ob_start();
				include plugin_dir_path( __FILE__ ) . 'partials/rmp-result-widget.php';
				$rmp_result_content = ob_get_clean();
	      $fullContent = $rmp_result_content . $content;
	      return $fullContent;

	    } elseif ( $rmp_options['resultPages'] === 2 && is_page() ) {
	      //add to every page
				ob_start();
				include plugin_dir_path( __FILE__ ) . 'partials/rmp-result-widget.php';
				$rmp_result_content = ob_get_clean();
	      $fullContent = $rmp_result_content . $content;
	      return $fullContent;
	    } elseif ( !empty( $rmp_options['cptResult'] ) && is_singular( $rmp_options['cptResult'] ) ) { //custom post types
				ob_start();
				include plugin_dir_path( __FILE__ ) . 'partials/rmp-result-widget.php';
				$rmp_result_content = ob_get_clean();
	      $fullContent = $rmp_result_content . $content;
	      return $fullContent;

			} else {
	      //just return the content
	      return $content;
	    }
	  }
	}

	//---------------------------------------------------
	// LOAD RESULTS - FRONTEND AJAX
	//---------------------------------------------------

	public function load_results() {
		if ( wp_doing_ajax() ) {
			//get id of the actual post
	    $postID = intval( $_POST['postID'] );
			$votes = intval( get_post_meta( $postID, 'rmp_vote_count', true ) );
			$ratingSum = intval( get_post_meta( $postID, 'rmp_rating_val_sum', true ) );
			//if votes, calculate average rating
			if ($votes && $ratingSum) {
				$avgRating = round( ($ratingSum / $votes), 1 );
				//echo number of votes and average rating
				echo $votes . '||' . $avgRating;
			} else {
				//no votes
				echo '0||0';
			}
		};
		die();
	}

	//---------------------------------------------------
	// PROCESS POST RATING - FRONTEND AJAX
	//---------------------------------------------------

	public function process_rating() {
		if ( wp_doing_ajax() ) {
			//get id of the actual post
	    $postID = intval( $_POST['postID'] );
	    //get plugin options
	    $rmp_options = get_option( 'rmp_options' );
			//post rating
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
				//send email if enabled
				if( $rmp_options['rate_email'] == 2 ) {
				$to = get_bloginfo( 'admin_email' );
				$subject = '[RMP]Somebody rated ' . get_the_title( $postID );
				$message = get_the_title( $postID ) . ' was rated ' . $rating . ' and now has an average rating of ' . round( (get_post_meta( $postID, 'rmp_rating_val_sum', true ) / get_post_meta( $postID, 'rmp_vote_count', true ) ), 1 ) . ' based on ' . get_post_meta( $postID, 'rmp_vote_count', true ) . ' vote(s). See the post: ' . get_the_permalink( $postID );
				wp_mail( $to, $subject, $message );
				}
				//recalculate rating and echo it
				if ( isset($newVoteCount) && isset($newRating) ) { //this post has already been rated before
					$avgRating = round( ($newRating / $newVoteCount), 1 );
					//echo number of votes and average rating
					echo $newVoteCount . '||' . $avgRating;
				} else { //this post is rated for the first time
					echo '1||' . $rating;
				}
			} //end of rating submited
		};
		die();
	}

	//---------------------------------------------------
	// PROCESS FEEDBACK - FRONTEND AJAX
	//---------------------------------------------------

	public function process_feedback() {
		if ( wp_doing_ajax() ) {
			//get id of the actual post
	    $postID = intval( $_POST['postID'] );
	    //get plugin options
	    $rmp_options = get_option( 'rmp_options' );
			//sanitize feedback for security
			$feedback = sanitize_text_field( $_POST['feedback'] );
			//check that feedback is not empty
			if ( str_replace(' ', '', $feedback) ) {
			//insert feedback to database
				if ( ! add_post_meta( $postID, 'rmp_feedback_val', '<b>Feedback:</b> ' . $feedback . '<br />', true ) ) {
					$currentFeedback = get_post_meta( $postID, 'rmp_feedback_val', true );
					$newFeedback = $currentFeedback . ' ' . '<b>Feedback:</b> ' . $feedback;
					update_post_meta( $postID, 'rmp_feedback_val', $newFeedback . '<br />' );
				}
				//send email on feedback if enabled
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

} //end of class
