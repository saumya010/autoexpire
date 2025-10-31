<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class AE_Admin {

  public static function init() {
    add_action( 'add_meta_boxes', [ __CLASS__, 'add_expiry_box' ] );
    add_action( 'save_post', [ __CLASS__, 'save_expiry_data' ] );
  }

  public static function add_expiry_box() {
    $types = get_post_types( [ 'public' => true ], 'names' );
    foreach ( $types as $type ) {
      add_meta_box(
        'autoexpire_expiry',
        __( 'AutoExpire Settings', 'autoexpire' ),
        [ __CLASS__, 'render_expiry_box' ],
        $type,
        'side',
        'default'
      );
    }
  }

  public static function render_expiry_box( $post ) {
    wp_nonce_field( 'autoexpire_save_expiry', 'autoexpire_nonce' );
    $expiry_date = get_post_meta( $post->ID, '_ae_expiry_date', true );
    $expiry_action = get_post_meta( $post->ID, '_ae_expiry_action', true );
    $redirect_url = get_post_meta( $post->ID, '_ae_redirect_url', true );
    ?>
    <p><label for="ae_expiry_date"><?php esc_html_e( 'Expiry Date & Time:', 'autoexpire' ); ?></label></p>
    <input type="datetime-local" name="ae_expiry_date" id="ae_expiry_date" class="widefat" value="<?php echo esc_attr( $expiry_date ); ?>">

    <p><label for="ae_expiry_action"><?php esc_html_e( 'On Expiry Action:', 'autoexpire' ); ?></label></p>
    <select name="ae_expiry_action" id="ae_expiry_action" class="widefat">
      <option value="draft" <?php selected( $expiry_action, 'draft' ); ?>><?php esc_html_e( 'Change to Draft', 'autoexpire' ); ?></option>
      <option value="trash" <?php selected( $expiry_action, 'trash' ); ?>><?php esc_html_e( 'Move to Trash', 'autoexpire' ); ?></option>
      <option value="redirect" <?php selected( $expiry_action, 'redirect' ); ?>><?php esc_html_e( 'Redirect to URL', 'autoexpire' ); ?></option>
    </select>

    <p><label for="ae_redirect_url"><?php esc_html_e( 'Redirect URL (optional):', 'autoexpire' ); ?></label></p>
    <input type="url" name="ae_redirect_url" id="ae_redirect_url" class="widefat" value="<?php echo esc_attr( $redirect_url ); ?>">
    <?php
  }

  public static function save_expiry_data( $post_id ) {
    if ( ! isset( $_POST['autoexpire_nonce'] ) || ! wp_verify_nonce( $_POST['autoexpire_nonce'], 'autoexpire_save_expiry' ) ) {
      return;
    }

    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    $date     = sanitize_text_field( $_POST['ae_expiry_date'] ?? '' );
    $action   = sanitize_text_field( $_POST['ae_expiry_action'] ?? 'draft' );
    $redirect = esc_url_raw( $_POST['ae_redirect_url'] ?? '' );

    update_post_meta( $post_id, '_ae_expiry_date', $date );
    update_post_meta( $post_id, '_ae_expiry_action', $action );
    update_post_meta( $post_id, '_ae_redirect_url', $redirect );

    // Normalize datetime string
    $timestamp = false;
    if ( ! empty( $date ) ) {
      // Replace 'T' with space to match standard MySQL datetime format
      $formatted_date = str_replace( 'T', ' ', $date );

      // Create DateTime object with WordPress timezone
      $wp_timezone = wp_timezone(); // Uses site timezone
      try {
        $datetime = new DateTime( $formatted_date, $wp_timezone );
        $timestamp = $datetime->getTimestamp();
      } catch ( Exception $e ) {
        error_log( "[AutoExpire] DateTime parse error for Post #$post_id: " . $e->getMessage() );
      }
    }

    // Clear existing scheduled events (use simpler hook signature)
    wp_clear_scheduled_hook( 'autoexpire_expire_post', [ $post_id ] );

    // Schedule new event if timestamp valid and in future
    if ( $timestamp && $timestamp > time() ) {
      error_log( "[AutoExpire] Scheduling event for Post #$post_id at " . date( 'Y-m-d H:i:s', $timestamp ) );
      wp_schedule_single_event( $timestamp, 'autoexpire_expire_post', [ $post_id ] );
    } else {
      error_log( "[AutoExpire] Invalid timestamp or past date for Post #$post_id" );
    }
  }
}
