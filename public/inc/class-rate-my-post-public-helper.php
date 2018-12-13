<?php

/**
 * The public-specific functionality of the plugin.
 *
 * @link       http://wordpress.org/plugins/rate-my-post/
 * @since      2.0.0
 *
 * @package    Rate_My_Post
 * @subpackage Rate_My_Post/public/inc
 */
class Rate_My_Post_Public_Helper {
  //sanitize custom strings for widgets
  public static function custom_string( $type ) {
    $rmpCustomStrings = get_option( 'rmp_customize_strings' );
    $rmpCustomString = $rmpCustomStrings[$type];
    return sanitize_text_field( $rmpCustomString );
  }

  //sanitize custom fonts for widgets - inline css
  public static function custom_font( $type ) {
    $rmpCustomFont = get_option( 'rmp_customize_strings' );
    $rmpCustomFont = intval( $rmpCustomFont[$type] );
    if ( $rmpCustomFont !== 0 ) {
      return 'font-size:' . $rmpCustomFont . 'px;';
    } else {
      return '';
    }
  }

  //sanitize custom margin for widgets - incline css
  public static function custom_margin( $type ) {
    $rmpCustomMargin = get_option( 'rmp_customize_strings' );
    $rmpCustomMargin = intval( $rmpCustomMargin[$type] );
    if ( $rmpCustomMargin !== 0 ) {
      return 'margin-bottom:' . $rmpCustomMargin . 'px;';
    } else {
      return '';
    }
  }

  //calculate average rating
  public static function average_rating($sum, $votes) {
    if( $sum !== 0 && $votes !== 0 ) {
      return round( ($sum / $votes), 1 );
    } else {
      return 0;
    }
  }

//social icon size - inline css
  public static function custom_social_icon() {
    $rmpCustomSocial = get_option( 'rmp_customize_strings' );
    $rmpCustomSocial = intval( $rmpCustomSocial['socialFontSize'] );
    if ( $rmpCustomSocial !== 0 ) {
      $fontSize = $rmpCustomSocial;
      $padding = intval ($fontSize * 0.67 );
      $width = intval( $fontSize * 2.33 );;
      return 'style="font-size:' . $fontSize . 'px;padding:' . $padding . 'px;width:' . $width . 'px"';
    } else {
      return '';
    }
  }

  //icon type according to the options - stars, thumbs or hearts
  public static function icon_type() {
    $rmp_options = get_option( 'rmp_options' );
    if ( $rmp_options['icon_type'] == 3 ) {
      //hearts
      return 'fa fa-heart';
    } elseif ( $rmp_options['icon_type'] == 2 ) {
      //thumbs
      return 'fa fa-thumbs-up';
    } else {
      //stars default
      return 'fa fa-star fa-fw';
    }
  }

  //font size and color for stars tumbs or hearts - inline css
  public static function icon_size() {
    $rmp_customize = get_option( 'rmp_customize_strings' );
    $iconSize = intval( $rmp_customize['iconSize'] );

    if ( $iconSize ) {
      return 'style="font-size:' . $iconSize . 'px;"';
    } else {
      return '';
    }
  }

  //generates internal css for further customization
  public static function internal_css() {
    //get values for internal css from options
    $rmp_customize = get_option( 'rmp_customize_strings' );
    $iconColorResults = esc_html( str_replace( ' ', '',$rmp_customize['iconColorResults'] ) );
    $iconColorHover = esc_html( str_replace( ' ', '',$rmp_customize['iconColorHover'] ) );
    $iconColorRated = esc_html( str_replace( ' ', '',$rmp_customize['iconColorRated'] ) );
    $iconColorAvg = esc_html( str_replace( ' ', '',$rmp_customize['iconColorAvg'] ) );
    $borderWidth = esc_html( str_replace( ' ', '',$rmp_customize['borderWidth'] ) );
    $borderRadius = esc_html( str_replace( ' ', '',$rmp_customize['borderRadius'] ) );
    $borderColor = esc_html( str_replace( ' ', '',$rmp_customize['borderColor'] ) );
    $backgroundColor = esc_html( str_replace( ' ', '',$rmp_customize['backgroundColor'] ) );
    $iconMargin = esc_html( str_replace( ' ', '',$rmp_customize['iconMargin'] ) );

    //here we store internal css by plugin customization options
    $internalStyleArray = array();
    //check if values are inserted and create css if they are
    if( $iconColorResults !== '' ) {
      $iconColorResults = '.rmp-results .star-result .fa.star-highlight {color: ' . $iconColorResults . ';}.rmp-results .star-result .fa.star-half-highlight {background: linear-gradient(to right, ' . $iconColorResults . ' 50%,#ccc 50%);-webkit-background-clip: text;-webkit-text-fill-color: transparent;}';
      $internalStyleArray[] = $iconColorResults;
    }
    if( $iconColorHover !== '' ) {
      $iconColorHover = '.rating-stars ul > li.star.hover > i.fa {color: ' . $iconColorHover . ';}.rating-stars ul > li.star.widget-stars-highlight.hover > i.fa {color: ' . $iconColorHover . ';}.rating-stars ul > li.star.half-icon-highlight.hover > i.fa {background: ' . $iconColorHover . ';-webkit-background-clip: text;-webkit-text-fill-color: transparent;}';
      $internalStyleArray[] = $iconColorHover;
    }
    if( $iconColorRated !== '' ) {
      $iconColorRated = '.rating-stars ul > li.star.selected > i.fa {color: ' . $iconColorRated . ';}.rating-stars ul > li.star.widget-stars-highlight.selected > i.fa {color: '. $iconColorRated . ';}.rating-stars ul > li.star.half-icon-highlight.selected > i.fa {background: ' . $iconColorRated . ';-webkit-background-clip: text;-webkit-text-fill-color: transparent;}';
      $internalStyleArray[] = $iconColorRated;
    }
    if( $iconColorAvg !== '' ) {
      $iconColorAvg = '.rating-stars ul > li.star.widget-stars-highlight > i.fa {color: ' . $iconColorAvg . ';} .half-icon-highlight i {background: linear-gradient(to right, ' . $iconColorAvg . ' 50%,#ccc 50%);-webkit-background-clip: text;-webkit-text-fill-color: transparent;}';
      $internalStyleArray[] = $iconColorAvg;
    }
    if( $borderWidth ) {
      $borderWidth = '.rmp-main {border: ' . $borderWidth . 'px solid ' . $borderColor . ';}';
      $internalStyleArray[] = $borderWidth;
    }
    if( $borderRadius && $borderWidth ) {
      $borderRadius = '.rmp-main {border-radius: ' . $borderRadius . 'px;}';
      $internalStyleArray[] = $borderRadius;
    }
    if( $backgroundColor !== '' ) {
      $backgroundColor = '.rmp-main {background-color: ' . $backgroundColor . ';}';
      $internalStyleArray[] = $backgroundColor;
    }
    if( $iconMargin ) {
      $iconMargin = '.rating-stars #rmp-stars .star .fa  {margin-left: ' . $iconMargin . 'px; margin-right:' . $iconMargin . 'px;}';
      $internalStyleArray[] = $iconMargin;
    }
    //generate output - all internal css
    if ( !empty($internalStyleArray) ) {
      return implode(' ',$internalStyleArray);
    } else {
      return '';
    }
  }

  //returns custom results text or false if not inserted
  public static function custom_results_text() {
    $rmpCustomization = get_option( 'rmp_customize_strings' );
    $rmpCustomResultsText = esc_html( $rmpCustomization['customResultsText'] );
    if ( str_replace( ' ', '',$rmpCustomResultsText ) !== '' ) {
      $rmpCustomResultsText = str_replace( '{{votecount}}','<span id="votes"></span>',$rmpCustomResultsText );
      $rmpCustomResultsText = str_replace( '{{avgrating}}','<span id="rating"></span>', $rmpCustomResultsText );
      return $rmpCustomResultsText;
    } else {
      return false;
    }
  }

} //end of class
