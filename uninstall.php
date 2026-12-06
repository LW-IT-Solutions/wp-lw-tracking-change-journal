<?php
/**
 * Remove everything the plugin stored. On multisite this is done for every site.
 *
 * @package TrackingChangeJournal
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * Remove the options, scheduled checks and screen notices of the current site.
 */
function trcj_uninstall_site() {
	delete_option( 'trcj_settings' );
	delete_option( 'trcj_state' );
	delete_option( 'trcj_journal' );
	delete_option( 'trcj_pending' );
	wp_clear_scheduled_hook( 'trcj_daily' );
	wp_clear_scheduled_hook( 'trcj_check' );

	// Notices after a form on the tools screen, kept for one minute per administrator.
	$admins = get_users(
		array(
			'capability' => 'manage_options',
			'fields'     => 'ID',
		)
	);
	foreach ( $admins as $user_id ) {
		delete_transient( 'trcj_notice_' . (int) $user_id );
	}
}

if ( is_multisite() ) {
	foreach ( get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	) as $trcj_site_id ) {
		switch_to_blog( $trcj_site_id );
		trcj_uninstall_site();
		restore_current_blog();
	}
} else {
	trcj_uninstall_site();
}
