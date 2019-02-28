jQuery( document ).ready( function( $ ) {
  //BACKEND RATING UPDATE
  //keep the average rating updated
  $( ".rmp-rate-line #votes" ).keyup(function() {
    $votes = $(this).val();
    $sum = $( "#sum" ).val();
    $avg = Math.round($sum / $votes * 10) / 10;
    $( "#avg" ).val($avg);
  });
  $( ".rmp-rate-line #sum" ).keyup(function() {
    $sum = $(this).val();
    $votes = $( "#votes" ).val();
    $avg = Math.round($sum / $votes * 10) / 10;
    $( "#avg" ).val($avg);
  });
  //update via AJAX
  $( ".rmp-rate-box #update-rating" ).click(function() {
    $sum = $( "#sum" ).val();
    $votes = $( "#votes" ).val();
    $avg = $( "#avg" ).val();
    //update post meta via ajax
    $.ajax({
      type: 'POST',
      url: rmp_backend_update.admin_ajax,
      data: {
          action:'update_results',
          sum : $sum,
          votes : $votes,
          avg : $avg,
          postID : rmp_backend_update.postID
      },
      success: function (result) {
        $('#update-result').text(result);
        setTimeout(function(){ $('#update-result').text('');  }, 2000);
      }
    });
  });

  //DELETE FEEDBACK LEFT BY USERS
  $( ".rmp-rate-box #delete-feedback" ).click(function() {
    //delete feedback via ajax
    $.ajax({
      type: 'POST',
      url: rmp_backend_update.admin_ajax,
      data: {
          action:'delete_feedback',
          postID : rmp_backend_update.postID
      },
      success: function (result) {
        $('#update-result').text(result);
        setTimeout(function(){ $('#update-result').text('');  }, 2000);
        $('#rmp-feedback-values').hide();
      }
    });
  });

	//PLUGIN OPTIONS UPDATE
	//tabs in option page
	$('.rmp-tablinks').click(function(){
		var tab_id = $(this).attr('data-tab');

		$('.rmp-tablinks').removeClass('rmp-tabcontent-current');
		$('.rmp-tabcontent').removeClass('rmp-tabcontent-current');

		$(this).addClass('rmp-tabcontent-current');
		$("#"+tab_id).addClass('rmp-tabcontent-current');
	})
  //datatables - sorting in stats
  $( "#rmp-stats-button" ).click(function() {
    $('#rmp-table').DataTable();
  });
	//Show notice in settings
	$('#show-rmp-notice').click(function() {
		$('#rmp-notice-hidden').toggle();
	});
	$('#show-rmp-checkbox-notice').click(function() {
		$('#rmp-checkbox-notice-hidden').toggle();
	});
	//About plugin section
	$('#rmp-about-show').click(function() {
		$('#rmp-about').toggle();
	});
  //CPT auto-insert
  $('#rmp-cpt-rating').click(function() {
    $('#rmp-custom-post-types-rating').val( $(this).text() );
  });
  $('#rmp-cpt-result').click(function() {
    $('#rmp-custom-post-types-result').val( $(this).text() );
  });
	//Update settings
	$('#rmp-save-settings').click(function() {
		$('#rmp-options-update-alert').text(rmp_backend_update.save);
		//check which checkboxes are checked
		if ( $('input#rmp-posts').is(':checked') ) {
			$optionPosts = 2;
		} else {
			$optionPosts = 1;
		};
		if ( $('input#rmp-pages').is(':checked') ) {
			$optionPages = 2;
		} else {
			$optionPages = 1;
		};

		if ( $('input#rmp-post-results').is(':checked') ) {
			$optionPostsResult = 2;
		} else {
			$optionPostsResult = 1;
		};

		if ( $('input#rmp-page-results').is(':checked') ) {
			$optionPagesResult = 2;
		} else {
			$optionPagesResult = 1;
		};

		if ( $('input#rmp-rate-email').is(':checked') ) {
			$optionRateEmail = 2;
		} else {
			$optionRateEmail = 1;
		};
		if ( $('input#rmp-feedback-email').is(':checked') ) {
			$optionFeedbackEmail = 2;
		} else {
			$optionFeedbackEmail = 1;
		};
		if ( $('input#rmp-feedback').is(':checked') ) {
			$optionFeedback = 2;
		} else {
			$optionFeedback = 1;
		};
		if ( $('input#rmp-social').is(':checked') ) {
			$optionSocial = 2;
		} else {
			$optionSocial = 1;
		};
		if ( $('input#rmp-cookie-disable').is(':checked') ) {
			$optionCookieDisabled = 2;
		} else {
			$optionCookieDisabled = 1;
		};
		if ( $('input#rmp-rich-snippet').is(':checked') ) {
			$optionRichSnippet = 2;
		} else {
			$optionRichSnippet = 1;
		};
    if ( $('input#rmp-rating-widget-result').is(':checked') ) {
			$ratingWidgetResult = 2;
		} else {
			$ratingWidgetResult = 1;
		};
    if ( $('input#rmp-not-show-rating').is(':checked') ) {
			$notShowRating = 2;
		} else {
			$notShowRating = 1;
		};
    if ( $('input#rmp-recalculate').is(':checked') ) {
			$recalculate = 2;
		} else {
			$recalculate = 1;
		};
    if ( $('input#rmp-half-stars').is(':checked') ) {
			$halfStars = 2;
		} else {
			$halfStars = 1;
		};
    if ( $('input#rmp-hover-texts').is(':checked') ) {
			$hoverTexts = 2;
		} else {
			$hoverTexts = 1;
		};
    if ( $('input#rmp-no-headings').is(':checked') ) {
			$noHeadings = 2;
		} else {
			$noHeadings = 1;
		};
    if ( $('input#rmp-multilingual').is(':checked') ) {
			$multiLingual = 2;
		} else {
			$multiLingual = 1;
		};
    if ( $('input#rmp-no-fontawesome').is(':checked') ) {
			$noFontawesome = 2;
		} else {
			$noFontawesome = 1;
		};
    if ( $('input#rmp-analytics').is(':checked') ) {
			$analytics = 2;
		} else {
			$analytics = 1;
		};
    if ( $('input#rmp-limited-negative-count').is(':checked') ) {
			$limitedNegCount = 2;
		} else {
			$limitedNegCount = 1;
		};
    if ( $('input#rmp-prevent-accidental').is(':checked') ) {
			$preventAccidental = 2;
		} else {
			$preventAccidental = 1;
		};
    if ( $('input#rmp-uninstall-wipe').is(':checked') ) {
			$wipeOnUninstall = 2;
		} else {
			$wipeOnUninstall = 1;
		};

    if ( $('input#rmp-load-modernizr').is(':checked') ) {
			$loadModernizr = 2;
		} else {
			$loadModernizr = 1;
		};

    $icontype = $('select#rmp-icon-type').val();
    $positiveNegative = $('input#rmp-negative-positive').val();
		//get values of text fields
		$exclude = $('input#rmp-exclude').val();
    $cptRating = $('input#rmp-custom-post-types-rating').val();
    $cptResult = $('input#rmp-custom-post-types-result').val();
		$facebook = $('input#rmp-facebook').val();
		$pinterest = $('input#rmp-pinterest').val();
		$youtube = $('input#rmp-youtube').val();
		$flickr = $('input#rmp-flickr').val();
		$instagram = $('input#rmp-instagram').val();
		$twitter = $('input#rmp-twitter').val();
		$linkedin = $('input#rmp-linkedin').val();

		$.ajax({
			type: 'POST',
			url: rmp_backend_update.admin_ajax,
			data: {
					action:              'update_options',
					posts:               $optionPosts,
					pages:               $optionPages,
					rate_email:          $optionRateEmail,
					feedback_email:      $optionFeedbackEmail,
					feedback:            $optionFeedback,
					social:              $optionSocial,
					exclude:             $exclude,
					cookieDisable:       $optionCookieDisabled,
					fb:                  $facebook,
					pinterest:           $pinterest,
					youtube:             $youtube,
					flickr:              $flickr,
					instagram:           $instagram,
					twitter:             $twitter,
					linkedin:            $linkedin,
					resultPost:          $optionPostsResult,
					resultPages:         $optionPagesResult,
					richSnippet:         $optionRichSnippet,
          ratingWidgetResult:  $ratingWidgetResult,
          icon_type:           $icontype,
          notShowRating:       $notShowRating,
          positiveNegative:    $positiveNegative,
          recalculate:         $recalculate,
          halfStars:           $halfStars,
          hoverTexts:          $hoverTexts,
          noHeadings:          $noHeadings,
          multiLingual:        $multiLingual,
          noFontawesome:       $noFontawesome,
          analytics:           $analytics,
          cptRating:           $cptRating,
          cptResult:           $cptResult,
          limitedNegCount:     $limitedNegCount,
          preventAccidental:   $preventAccidental,
          wipeOnUninstall:     $wipeOnUninstall,
          loadModernizr:       $loadModernizr,
			},
			success: function (result) {
				$('#rmp-options-update-alert').text(result);
				setTimeout(function(){ $('#rmp-options-update-alert').text('');  }, 3000);
			}
		});
	});
	//Reset settings
	$('#rmp-reset-settings').click(function() {
		if ( confirm( rmp_backend_update.resetConfirm ) ) {
			$.ajax({
				type: 'POST',
				url: rmp_backend_update.admin_ajax,
				data: {
						action:         'reset_options',
				},
				success: function (result) {
					$('#rmp-options-update-alert').text(result);
					location.reload();
				}
			});
	}
	});

	//PLUGIN CUSTOMIZE UPDATE
	//update customization options
	$('#rmp-save-customization').click(function() {
		$('#rmp-customization-update-alert').text(rmp_backend_update.save);
		//store data in variables
		$rateTitle = $('input#rmp-rate-title').val();
		$rateSubtitle = $('input#rmp-rate-subtitle').val();
		$rateResultText = $('input#rmp-rate-result').val();
		$rateResultText2 = $('input#rmp-rate-result2').val();
		$rateCookie = $('input#rmp-rate-cookie').val();
		$rateNoVotes = $('input#rmp-rate-norate').val();
		$rateAfterVote = $('input#rmp-rate-aftervote').val();
		$rateOneStar = $('input#rmp-rate-star1').val();
		$rateTwoStar = $('input#rmp-rate-star2').val();
		$rateThreeStar = $('input#rmp-rate-star3').val();
		$rateFourStar = $('input#rmp-rate-star4').val();
		$rateFiveStar = $('input#rmp-rate-star5').val();
		$socialTitle = $('input#rmp-social-title').val();
		$socialSubtitle = $('input#rmp-social-subtitle').val();
		$feedbackTitle = $('input#rmp-feedback-title').val();
		$feedbackSubtitle = $('input#rmp-feedback-subtitle').val();
		$feedbackText = $('input#rmp-feedback-text').val();
		$feedbackAfter = $('input#rmp-feedback-notice').val();
		$feedbackButton = $('input#rmp-feedback-button').val();
		$titleFontSize = $('input#rmp-title-font').val();
		$subtitleFontSize = $('input#rmp-subtitle-font').val();
		$textFontSize = $('input#rmp-text-font').val();
		$titleMarginBottom = $('input#rmp-title-margin').val();
		$subtitleMarginBottom = $('input#rmp-subtitle-margin').val();
		$socialFontSize = $('input#rmp-social-font').val();
		$feedbackEmpty = $('input#rmp-feedback-empty').val();
    $iconSize = $('input#rmp-icon-size').val();
    $iconColorResults = $('input#rmp-icon-color-results-widget').val();
    $iconColorHover = $('input#rmp-icon-color-hover').val();
    $iconColorRated = $('input#rmp-icon-color-rated').val();
    $iconColorAvg = $('input#rmp-icon-color-avg').val();
    $borderWidth = $('input#rmp-border-width').val();
    $borderRadius = $('input#rmp-border-radius').val();
    $borderColor = $('input#rmp-border-color').val();
    $backgroundColor = $('input#rmp-background-color').val();
    $iconMargin = $('input#rmp-icon-margin').val();
    $customResultsText = $('input#rmp-custom-results-text').val();
    $submitButtonText = $('input#rmp-submit-rating-button').val();

		$.ajax({
			type: 'POST',
			url: rmp_backend_update.admin_ajax,
			data: {
					action:                'update_customization',
					rateTitle:             $rateTitle,
					rateSubtitle:          $rateSubtitle,
					rateResult:            $rateResultText,
					rateResult2:           $rateResultText2,
					cookieNotice:          $rateCookie,
					noRating:              $rateNoVotes,
					afterVote:             $rateAfterVote,
					star1:                 $rateOneStar,
					star2:                 $rateTwoStar,
					star3:                 $rateThreeStar,
					star4:                 $rateFourStar,
					star5:                 $rateFiveStar,
					socialTitle:           $socialTitle,
					socialSubtitle:        $socialSubtitle,
					feedbackTitle:         $feedbackTitle,
					feedbackSubtitle:      $feedbackSubtitle,
					feedbackText:          $feedbackText,
					feedbackNotice:        $feedbackAfter,
					feedbackButton:        $feedbackButton,
					titleFontSize:         $titleFontSize,
					subtitleFontSize:      $subtitleFontSize,
					textFontSize:          $textFontSize,
					titleMarginBottom:     $titleMarginBottom,
					subtitleMarginBottom:  $subtitleMarginBottom,
					socialFontSize:        $socialFontSize,
					feedbackAlert:         $feedbackEmpty,
          iconSize:              $iconSize,
          iconColorResults:      $iconColorResults,
          iconColorHover:        $iconColorHover,
          iconColorRated:        $iconColorRated,
          iconColorAvg:          $iconColorAvg,
          borderWidth:           $borderWidth,
          borderRadius:          $borderRadius,
          borderColor:           $borderColor,
          backgroundColor:       $backgroundColor,
          iconMargin:            $iconMargin,
          customResultsText:     $customResultsText,
          submitButtonText:      $submitButtonText,
			},
			success: function (result) {
        console.log(result);
				$('#rmp-customization-update-alert').text(result);
				setTimeout(function(){ $('#rmp-customization-update-alert').text('');  }, 3000);
			}
		});
	});
	//reset customization options
	$('#rmp-reset-customization').click(function() {
		if ( confirm( rmp_backend_update.resetConfirm ) ) {
			$.ajax({
				type: 'POST',
				url: rmp_backend_update.admin_ajax,
				data: {
						action:         'reset_customization',
				},
				success: function (result) {
					$('#rmp-customization-update-alert').text(result);
					location.reload();
				}
			});
	}
	});

});
