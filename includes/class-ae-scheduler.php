<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class AE_Scheduler {

  public static function init() {
    add_action( 'autoexpire_expire_post', [ __CLASS__, 'handle_expiry' ] );
    add_action( 'template_redirect', [ __CLASS__, 'handle_frontend_redirect' ] );
  }

  public static function handle_expiry( $post_id ) {
    $action = get_post_meta( $post_id, '_ae_expiry_action', true );
    $redirect = get_post_meta( $post_id, '_ae_redirect_url', true );

    switch ( $action ) {
      case 'trash':
        wp_trash_post( $post_id );
        break;
      case 'draft':
        wp_update_post( [ 'ID' => $post_id, 'post_status' => 'draft' ] );
        break;
      case 'redirect':
        update_post_meta( $post_id, '_ae_is_redirected', 1 );
        update_post_meta( $post_id, '_ae_redirect_url_final', esc_url_raw( $redirect ) );
        break;
    }
    // translators: %s is replaced by the post title.
    $message = sprintf( __( 'The post "%s" has expired as scheduled.', 'autoexpire' ), get_the_title( $post_id ) );
    $author_id = get_post_field( 'post_author', $post_id );
    $author = get_userdata( $author_id );

    if ( $author && ! empty( $author->user_email ) ) {
      wp_mail( $author->user_email, __( 'Your post has expired', 'autoexpire' ), $message );
    }
  }

  public static function handle_frontend_redirect() {
    if ( is_admin() || ! is_singular() ) {
      return;
    }

    global $post;
    if ( ! $post instanceof WP_Post ) {
      return;
    }

    $is_redirected = get_post_meta( $post->ID, '_ae_is_redirected', true );
    $redirect_url  = get_post_meta( $post->ID, '_ae_redirect_url_final', true );

    if ( $is_redirected && ! empty( $redirect_url ) ) {
      wp_safe_redirect( esc_url_raw( $redirect_url ), 301 );
      exit;
    }
  }
}
