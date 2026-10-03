<?php

class Rate_My_Post_Mutex {

	/**
	 * Build a database lock name. MySQL lock names are limited to 64 characters.
	 *
	 * @param string $lockName
	 *
	 * @return string
	 */
	private static function lock_name( $lockName ) {
		global $wpdb;

		return 'rmp_' . md5( $wpdb->prefix . $lockName );
	}

	/**
	 * Acquire a named lock. Waits up to $timeout seconds for the lock to become available.
	 *
	 * Uses MySQL GET_LOCK so the lock is shared across PHP processes and web servers,
	 * and is released automatically if the request dies before release() is called.
	 *
	 * @param string $lockName
	 * @param int $timeout
	 *
	 * @return bool
	 */
	public static function acquire( $lockName, $timeout = 5 ) {
		global $wpdb;

		$result = $wpdb->get_var(
			$wpdb->prepare( 'SELECT GET_LOCK(%s, %d)', self::lock_name( $lockName ), absint( $timeout ) )
		);

		return '1' === (string) $result;
	}

	/**
	 * Release lock.
	 *
	 * @param string $lockName
	 *
	 * @return bool
	 */
	public static function release( $lockName ) {
		global $wpdb;

		$result = $wpdb->get_var(
			$wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', self::lock_name( $lockName ) )
		);

		return '1' === (string) $result;
	}
}
