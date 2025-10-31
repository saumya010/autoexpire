<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class AE_Settings {

  public static function init() {
    add_action( 'admin_menu', [ __CLASS__, 'add_menu' ] );
    add_action( 'admin_init', [ __CLASS__, 'register_settings' ] );
  }

  public static function add_menu() {
    add_options_page(
      __( 'AutoExpire Settings', 'autoexpire' ),
      __( 'AutoExpire', 'autoexpire' ),
      'manage_options',
      'autoexpire-settings',
      [ __CLASS__, 'render_settings_page' ]
    );
  }

  public static function register_settings() {
    register_setting( 'autoexpire_settings', 'autoexpire_default_action', [
      'default' => 'draft',
      'sanitize_callback' => 'sanitize_text_field'
    ] );
    register_setting( 'autoexpire_settings', 'autoexpire_email_notify', [
      'default' => 1,
      'sanitize_callback' => 'absint'
    ] );
  }

  public static function render_settings_page() {
    ?>
    <div class="wrap">
      <h1><?php esc_html_e( 'AutoExpire Settings', 'autoexpire' ); ?></h1>
      <form method="post" action="options.php">
        <?php
        settings_fields( 'autoexpire_settings' );
        $default_action = get_option( 'autoexpire_default_action', 'draft' );
        $email_notify   = get_option( 'autoexpire_email_notify', 1 );
        ?>
        <table class="form-table">
            <tr>
              <th><?php esc_html_e( 'Default Expiry Action', 'autoexpire' ); ?></th>
              <td>
                <select name="autoexpire_default_action">
                  <option value="draft" <?php selected( $default_action, 'draft' ); ?>><?php esc_html_e( 'Draft', 'autoexpire' ); ?></option>
                  <option value="trash" <?php selected( $default_action, 'trash' ); ?>><?php esc_html_e( 'Trash', 'autoexpire' ); ?></option>
                  <option value="redirect" <?php selected( $default_action, 'redirect' ); ?>><?php esc_html_e( 'Redirect', 'autoexpire' ); ?></option>
                </select>
              </td>
            </tr>
            <tr>
              <th><?php esc_html_e( 'Email Author on Expiry', 'autoexpire' ); ?></th>
              <td><input type="checkbox" name="autoexpire_email_notify" value="1" <?php checked( $email_notify, 1 ); ?>></td>
            </tr>
        </table>
        <?php submit_button(); ?>
      </form>
    </div>
    <?php
  }
}
