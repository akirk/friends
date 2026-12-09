<?php
/**
 * Plugin activation tests.
 *
 * @package Friends
 */

namespace Friends;

/**
 * Test activation before the Friends instance has registered its hooks.
 */
class ActivationTest extends \WP_UnitTestCase {

	/**
	 * Reactivation must restore polling even when plugins_loaded has already fired.
	 */
	public function test_reactivation_restores_feed_refresh_without_instance_hooks() {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		if ( is_multisite() ) {
			wp_get_current_user()->add_cap( 'manage_network_plugins' );
		}
		update_option( 'friends_plugin_version', Friends::VERSION );

		// In an activation request, the previously inactive plugin misses plugins_loaded.
		remove_filter( 'cron_schedules', array( Friends::get_instance(), 'add_fifteen_minutes_interval' ) );
		Friends::deactivate_plugin();
		$this->assertFalse( wp_next_scheduled( 'cron_friends_refresh_feeds' ) );

		Friends::activate_plugin();

		$event = wp_get_scheduled_event( 'cron_friends_refresh_feeds' );
		$this->assertNotFalse( $event );
		$this->assertSame( 'fifteen-minutes', $event->schedule );
		$this->assertSame( 900, $event->interval );
	}
}
