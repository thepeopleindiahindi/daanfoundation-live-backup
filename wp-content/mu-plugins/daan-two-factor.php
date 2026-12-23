<?php
/**
 * Plugin Name: Daan Two-Factor methods (D-090)
 * Description: With the official Two-Factor plugin, only the authenticator app (TOTP) and Backup Codes are offered. Email and the test method are off. Safe to delete to roll back.
 */
add_filter( 'two_factor_providers', function ( $providers ) {
	return array_intersect_key(
		(array) $providers,
		array_flip( array( 'Two_Factor_Totp', 'Two_Factor_Backup_Codes' ) )
	);
}, 99 );
