jQuery( document ).ready( function( $ ) {
  //update customization options
  $('#rmp-save-customization').click(function() {
    $('#rmp-customization-update-alert').text(rmp_customize.save);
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

    $.ajax({
      type: 'POST',
      url: rmp_customize.admin_ajax,
      data: {
          action:                'rmp_customize',
          save:                  1,
          rateTitle:             $rateTitle,
          rateSubtitle:          $rateSubtitle,
          rateResultText:        $rateResultText,
          rateResultText2:       $rateResultText2,
          rateCookie:            $rateCookie,
          rateNoVotes:           $rateNoVotes,
          rateAfterVote:         $rateAfterVote,
          rateOneStar:           $rateOneStar,
          rateTwoStar:           $rateTwoStar,
          rateThreeStar:         $rateThreeStar,
          rateFourStar:          $rateFourStar,
          rateFiveStar:          $rateFiveStar,
          socialTitle:           $socialTitle,
          socialSubtitle:        $socialSubtitle,
          feedbackTitle:         $feedbackTitle,
          feedbackSubtitle:      $feedbackSubtitle,
          feedbackText:          $feedbackText,
          feedbackAfter:         $feedbackAfter,
          feedbackButton:        $feedbackButton,
          titleFontSize:         $titleFontSize,
          subtitleFontSize:      $subtitleFontSize,
          textFontSize:          $textFontSize,
          titleMarginBottom:     $titleMarginBottom,
          subtitleMarginBottom:  $subtitleMarginBottom,
          socialFontSize:        $socialFontSize,
          feedbackEmpty:         $feedbackEmpty
      },
      success: function (result) {
        $('#rmp-customization-update-alert').text(result);
        setTimeout(function(){ $('#rmp-customization-update-alert').text('');  }, 3000);
      }
    });
  });
  //reset customization options
  $('#rmp-reset-customization').click(function() {
    if ( confirm( rmp_customize.resetConfirm ) ) {
      $.ajax({
        type: 'POST',
        url: rmp_customize.admin_ajax,
        data: {
            action:         'rmp_customize',
            save:           0,
        },
        success: function (result) {
          $('#rmp-customization-update-alert').text(result);
          location.reload();
        }
      });
  }
  });
});
