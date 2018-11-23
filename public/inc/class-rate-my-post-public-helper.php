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
  //sanitize custom strings
  public static function custom_string( $type ) {
    $rmpCustomStrings = get_option( 'rmp_customize_strings' );
    $rmpCustomString = $rmpCustomStrings[$type];
    return sanitize_text_field( $rmpCustomString );
  }

  //sanitize custom frnt
  public static function custom_font( $type ) {
    $rmpCustomFont = get_option( 'rmp_customize_strings' );
    $rmpCustomFont = intval( $rmpCustomFont[$type] );
    if ( $rmpCustomFont !== 0 ) {
      return 'font-size:' . $rmpCustomFont . 'px;';
    } else {
      return '';
    }
  }

  //sanitize custom margin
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

//custom social icon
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

  //icon type according to options - stars, thumbs or hearts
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

  //font size and color for icon
  public static function icon_size() {
    $rmp_customize = get_option( 'rmp_customize_strings' );
    $iconSize = intval( $rmp_customize['iconSize'] );

    if ( $iconSize ) {
      return 'style="font-size:' . $iconSize . 'px;"';
    } else {
      return '';
    }
  }

  //generate inline css for custom colors
  public static function custom_colors_css() {
    //get and sanitize custom colors
    $rmp_customize = get_option( 'rmp_customize_strings' );
    $iconColorResults = esc_html( str_replace( ' ', '',$rmp_customize['iconColorResults'] ) );
    $iconColorHover = esc_html( str_replace( ' ', '',$rmp_customize['iconColorHover'] ) );
    $iconColorRated = esc_html( str_replace( ' ', '',$rmp_customize['iconColorRated'] ) );
    $iconColorAvg = esc_html( str_replace( ' ', '',$rmp_customize['iconColorAvg'] ) );
    //check if colors are inserted and create css if they are
    if( $iconColorResults !== '' ) {
      $iconColorResults = '.rmp-results .star-result .fa.star-highlight {color: ' . $iconColorResults . ';}';
    }
    if( $iconColorHover !== '' ) {
      $iconColorHover = '.rating-stars ul > li.star.hover > i.fa {color: ' . $iconColorHover . ';}.rating-stars ul > li.star.widget-stars-highlight.hover > i.fa {color: ' . $iconColorHover . ';}';
    }
    if( $iconColorRated !== '' ) {
      $iconColorRated = '.rating-stars ul > li.star.selected > i.fa {color: ' . $iconColorRated . ';}.rating-stars ul > li.star.widget-stars-highlight.selected > i.fa {color: '. $iconColorRated . ';}';
    }
    if( $iconColorAvg !== '' ) {
      $iconColorAvg = '.rating-stars ul > li.star.widget-stars-highlight > i.fa {color: ' . $iconColorAvg . ';}';
    }
    //create custom css
    if ( $iconColorResults !== '' || $iconColorHover !== '' || $iconColorRated !== '' || $iconColorAvg !== '' ) {
      return $iconColorResults . $iconColorHover . $iconColorRated . $iconColorAvg;
    } else {
      return '';
    }
  }

} //end of class
