=== AutoExpire ===
Contributors: saumya010
Tags: post expiry, schedule, draft, trash, redirect, automation
Requires at least: 6.0
Tested up to: 6.8
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Automatically expire posts, pages, or custom post types by date with options to draft, trash, or redirect.

== Description ==
AutoExpire lets you easily set expiration dates for posts, pages, or custom post types.

**Features:**
* Set expiry date/time per post
* Choose what happens (draft, trash, or redirect)
* Email notification to post author
* Global default settings
* Lightweight and cron-based

== Installation ==
1. Upload the `autoexpire` folder to the `/wp-content/plugins/` directory.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Go to **Settings → AutoExpire** to configure defaults and roles.
4. When editing a post, you’ll see the AutoExpire meta box to set expiration date/time and actions.

== Changelog ==
= 1.0.0 =
* Initial release.

== Frequently Asked Questions ==

= Why aren't my posts expiring as scheduled? =
AutoExpire relies on WordPress's cron system (WP-Cron) to trigger expiration events. 
Sometimes WP-Cron may not run automatically due to server configurations or loopback request issues.

= How do I fix WP-Cron issues? =
1. **Enable the Alternate WP-Cron method**  
  Add the following line to your `wp-config.php` file, above "That's all, stop editing!":
  ```php
  define( 'ALTERNATE_WP_CRON', true );
2. Use a real server cron job (recommended for production)
  Disable the default WP-Cron:
  ```php
  define( 'DISABLE_WP_CRON', true );
  Set up a cron job on your server to run every 5 minutes. Example (Linux):
  ```php
  */5 * * * * curl -s https://yourdomain.com/wp-cron.php?doing_wp_cron >/dev/null 2>&1
3. Verify Scheduled Events
  Install the WP Crontrol plugin.
  Check that autoexpire_expire_post events are listed with correct timestamps.
  You can click “Run Now” to manually trigger any event.

= Can I test AutoExpire without waiting for the scheduled time? =
Yes! Using WP Crontrol, locate your scheduled event and click “Run Now.”
Check your logs (wp-content/debug.log) to confirm the trigger fired.

= What if posts are not expiring even after applying these fixes? =
Make sure the expiry date/time is set in the future.
Check that your input uses the correct format (YYYY-MM-DD HH:MM).
Review your site's timezone settings (Settings → General → Timezone).
Confirm that your theme or other plugins are not interfering with post status updates.