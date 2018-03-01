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
      url: update_rating.admin_ajax,
      data: {
          action:'update_rating',
          sum : $sum,
          votes : $votes,
          avg : $avg,
          postID : update_rating.postID
      },
      success: function (result) {
        $('#update-result').text(result);
        setTimeout(function(){ $('#update-result').text('');  }, 2000);
      }
    });
  });

});
