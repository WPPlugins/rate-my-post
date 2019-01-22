jQuery( document ).ready( function( $ ) {
  //remove cookies depending on the settings
  if( rmp_frontend.cookieDisable == 2 ) {
    Cookies.remove( 'rmp-rate' + rmp_frontend.postID );
  };

  //interaction is possible on page load
  $noInteract = false;

  //load results for each post via ajax
  $.ajax({
    type: 'POST',
    url: rmp_frontend.admin_ajax,
    data: {
        action:'load_results',
        postID : rmp_frontend.postID
    },
    success: function (result) {
      load_results(result);
    }
  });

  //hovering the stars - color on hover, decolor on mouseout
  $('#rmp-stars li').on('mouseover', function(){
    var onStar = parseInt($(this).data('value'), 10); // The star currently mouse on
    // Highlight hovered stars
    $(this).parent().children('li.star').each(function(e){
      if ( e < onStar ) {
        //highlight the stars on hover unless post has been already rated in this session
        if( $noInteract === false ) {
          $(this).addClass('hover');
        }
      }
      else {
        $(this).removeClass('hover');
      }
    });
  //stars mouse out
  }).on('mouseout', function(){
    $(this).parent().children('li.star').each(function(e){
      $(this).removeClass('hover');
    });
  });

  //descriptive ratings - mouseover injects descriptive rating
  $('#rmp-stars li').on('mouseover', function(){
    //check if device supports hover - to avoid double tap on ios
    var supportsHover = window.matchMedia('(hover: hover)');
    if( $noInteract === false && rmp_frontend.hoverTexts == 2 && supportsHover.matches ) { //not already voted within this session, hover texts enabled and device supports hover
      $descriptiveRating = $(this).attr('data-descriptive-rating');
      $('#descriptive-rating').show();
      $('#descriptive-rating').text($descriptiveRating);
    }
  });
  //mouseleave hides paragraph for descriptive rating
  $('#rmp-stars').on('mouseleave', function(){
    if( rmp_frontend.hoverTexts == 2 ) {
      $('#descriptive-rating').hide();
    }
  });

  // Action to perform on star click
  $('#rmp-stars li').on('click', function(){
    //check or push cookie
    $rmpCookie = Cookies.get('rmp-rate' + rmp_frontend.postID);

    if( $rmpCookie != 1 ) {
      Cookies.set('rmp-rate' + rmp_frontend.postID, 1, { expires: 60 });
      //don't allow interaction with the widget anymore
      $noInteract = true; //disables highlighting stars on hover
      $('.rating-stars ul > li.star > i.fa').css( 'cursor', 'default' );

      //hide descriptive rating if Show star hover texts is enabled
      if( rmp_frontend.hoverTexts == 2 ) {
        $('#descriptive-rating').hide();
      }

       var onStar = parseInt($(this).data('value'), 10); // The star currently selected
       var stars = $(this).parent().children('li.star');
       //color the stars after clicked
       for ( i = 0; i < stars.length; i++ ) {
         $(stars[i]).removeClass('selected');
       }
       for ( i = 0; i < onStar; i++ ) {
         $(stars[i]).addClass('selected');
       }

       var ratingValue = parseInt($('#rmp-stars li.selected').last().data('value'), 10);
       //add class to the main div if user wants to hide it after rating
       $(".rmp-main").addClass("rmp-rated");
        //process vote via ajax
        $.ajax({
          type: 'POST',
          url: rmp_frontend.admin_ajax,
          data: {
              action:'process_rating',
              star_rating : ratingValue,
              postID : rmp_frontend.postID
          },
          success: function (result) {
            //check if recalculate is enabled
            if( rmp_frontend.recalculate == 1 ) { //recalculate is enabled
              //remove highlight from stars in rating widget since we'll color them again
              $('#rmp-stars li').parent().children('li.star').each(function(e){
                if ( e < Math.round( avgRating ) ) {
                  $(this).removeClass('widget-stars-highlight');
                }
              });
              //remove highlight from stars in results widget since we'll color them again
              $('.rmp-results .star-result').children('.fa').each(function(e){
                $(this).removeClass('star-highlight');
              });
              //remove not rated text and show rated text - important if post is rated for the first time
              $('.rmp-main .rmp-rate-view #voting-results').show();
              $('.rmp-main .rmp-rate-view #no-vote').hide();
              //show thank you msg
              $('.rmp-main .rmp-rate-view #thank-you-msg').text(rmp_frontend.afterVote);
              //load new results
              load_results(result);
            } //end of recalculate is enabled
            //remove rated color of stars only if we are coloring the stars with avg rating
            if( rmp_frontend.ratingWidgetResult == 2 ) {
              $('.rating-stars #rmp-stars li').removeClass('selected');
            }
          } //end of ajax success
        }); //end of ajax
        //google analytics tracking
        if( rmp_frontend.analytics == 2 ) {
          if ( typeof ga !== 'undefined' ) {
            console.log('Running Analytics - ga');
            ga('send', 'event', 'Rate my Post', 'Post Rated ' + ratingValue + '/5');
          } else if ( typeof __gaTracker !== 'undefined' ) { //compatibiltiy with MonsterInsights
            console.log('Running Analytics - MonsterInsights');
            __gaTracker('send', 'event', 'Rate my Post', 'Post Rated ' + ratingValue + '/5');
          };
        }
        //change view after article is rated
        if ( ratingValue > rmp_frontend.positiveNegative && rmp_frontend.social == 2 ) {
          $(".rmp-rate-view").fadeOut(200, function(){
              $(".rmp-social-view").fadeIn(500);
          });
          } else if( ratingValue <= rmp_frontend.positiveNegative && rmp_frontend.feedback == 2 ) {
            $(".rmp-rate-view").fadeOut(200, function(){
              $(".rmp-feedback-view").fadeIn(500);
            });
          } else if( ratingValue > rmp_frontend.positiveNegative && rmp_frontend.social == 1 ) {
            //if we are not recalculating we show the thank you msg instead
            if( rmp_frontend.recalculate != 1 ) {
              //we inject thank you msg over the rating since it's not being recalculated
              $('.rmp-main .rmp-rate-view #voting-results').text(rmp_frontend.afterVote);
            }
          } else if ( ratingValue <= rmp_frontend.positiveNegative && rmp_frontend.feedback == 1 ) {
            //if we are not recalculating we show the thank you msg instead
            if( rmp_frontend.recalculate != 1 ) {
              //we inject thank you msg over the rating since it's not being recalculated
              $('.rmp-main .rmp-rate-view #voting-results').text(rmp_frontend.afterVote);
            }
          }

    } else { //cookie - he/she already rated this post
        //if noInteracts is true, user already voted during this session
        if (  $noInteract !== true  ) {
          $('.rmp-main .rmp-rate-view #vote-alert ').text(rmp_frontend.cookie);
          setTimeout(function(){ $('.rmp-main .rmp-rate-view #vote-alert').text('');  }, 2000);
        }
    }
  }); //end of action to perform on star click

  // Action to perform on send feedback click
  $('#feedback-button').click(function() {
    var feedbackText = $('#feedback-text').val();
    if (feedbackText.length) {
      $(".feedback-subview").fadeOut(200, function(){
        $(".feedback-sent").fadeIn(500);
      });
      //send feedback via ajax
      $.ajax({
        type: 'POST',
        url: rmp_frontend.admin_ajax,
        data: {
            action:'process_feedback',
            feedback : feedbackText,
            postID : rmp_frontend.postID
        },
        success: function (result) {
          //alert(result); here goes rating success msg at some point
        }
      });
    } else {
      $(' .rmp-main .rmp-feedback-view #feedback-alert ').text(rmp_frontend.emptyFeedback);
      setTimeout(function(){ $(' .rmp-main .rmp-feedback-view #feedback-alert ').text('');  }, 2000);
    }
  });

  //FUNCTIONS
  //loads results function
  function load_results(result) {
    $ratingResponse = result.split("||");
    votesNumber = $ratingResponse[0];
    avgRating = $ratingResponse[1];
    //article has been already rated
    if( votesNumber != 0 ) {
      //show results in the rating widget
      $('.rmp-main .rmp-rate-view #voting-results #votes ').text(votesNumber);
      $('.rmp-main .rmp-rate-view #voting-results #rating').text(avgRating);
      //color the rating widget according to the rating with disabled half stars
      if( rmp_frontend.ratingWidgetResult == 2 && rmp_frontend.halfStars != 2 ) {
        $('#rmp-stars li').parent().children('li.star').each(function(e){
          if ( e < Math.round( avgRating ) ) {
            $(this).addClass('widget-stars-highlight');
          }
        });
      };
      //color the rating widget according to the rating with enabled half stars
      if( rmp_frontend.ratingWidgetResult == 2 && rmp_frontend.halfStars == 2 ) {
          //check if half star is required
          $halfstar = halfstar_required(avgRating);

          //loop thorugh stars in rating template
          $('#rmp-stars li').parent().children('li.star').each(function(e){
            //remove half star class - maybe we are updating live and half star is not required anymore
            $(this).removeClass('half-icon-highlight');
            if( !$halfstar ) { //half stars not required - just color them as with half stars disabled
              if ( e < Math.round( avgRating ) ) {
                  $(this).addClass('widget-stars-highlight');
                }
            } else { //half stars are required - decimals are between .3 and .8
                if ( e === Math.ceil(avgRating) - 1 ) { //last element - half star
                  $(this).addClass('half-icon-highlight');
                }
                if(e < Math.ceil(avgRating) - 1) { //these are elements before the last one - therefore full stars
                  $(this).addClass('widget-stars-highlight');
                }
            } //end of half stars required
          }); //end of each
      }; //end if half stars enabled

      //populate the result widget
      if ($(".rmp-results")[0]){ //check if results widget is there
        //show stars in results widget
        $('.rmp-results .star-result').removeClass('rmp-no-display');
        //color the stars in results widget - half stars enabled
        if ( rmp_frontend.halfStars == 2 ) {
          $halfstar = halfstar_required(avgRating);
          $('.rmp-results .star-result').children('.fa').each(function(e){
            //remove star highlight - maybe we are updating live and star is not required anymore
            $(this).removeClass('star-half-highlight');
            $(this).removeClass('star-highlight');
            if( !$halfstar ) { //half stars not required - just color them as with half stars disabled
              if ( e < Math.round( avgRating ) ) {
                  $(this).addClass('star-highlight');
                }
            } else { //half stars are required - decimals are between .3 and .8
                if ( e === Math.ceil(avgRating) - 1 ) { //last element - half star
                  $(this).addClass('star-half-highlight');
                }
                if(e < Math.ceil(avgRating) - 1) { //these are elements before the last one - therefore full stars
                  $(this).addClass('star-highlight');
                }
            } //end of half stars required
          }); //end of each
        } else {//color the stars in results widget - half stars disabled
          $('.rmp-results .star-result').children('.fa').each(function(e){
            $(this).removeClass('star-highlight');
            if ( e < Math.round( avgRating ) ) {
              $(this).addClass('star-highlight');
            }
          });
        }
        //rating number in results widget
        $('.rmp-results .number-result #avg-rating').text(avgRating);
        //number of votes in results widget
        $('.rmp-results .total-votes #num-votes').text('(' + votesNumber + ')');
      }
    } else { //this post has not been rated yet
        if( rmp_frontend.recalculate != 1 ) { //recalculate is disabled - we inject not rated text over the results
          $('.rmp-main .rmp-rate-view #voting-results').text(rmp_frontend.noVotes);
        } else { //recalculate is enabled we hide results instead of overwriting them as we'll have to show them after the first vote
          $('.rmp-main .rmp-rate-view #voting-results').hide();
          $('.rmp-main .rmp-rate-view #no-vote').show();
          $('.rmp-main .rmp-rate-view #no-vote').text(rmp_frontend.noVotes);
        }
    }
  } //end of load results

  //check if half star is required
  function halfstar_required(avgRating) {
    if( avgRating.length > 1) { //we are dealing with decimals and posibly half stars
      //get the decimals
      $decimals = avgRating.substring(avgRating.indexOf('.') + 1);
      //check if half stars are really required
      if ($decimals > 2 && $decimals < 8) { //half star is required
        return true;
      } else { //half star is not required - we round up or down
        return false;
      }
    } else { //half star is not required since there are no decimals
      return false;
    }
  }

});
