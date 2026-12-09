<?php
/**
 * Fidya/Kaffarah restore: DB part. Run on the server:
 *   RFK_PACK=<pack.json> RFK_MODE=dry|apply RFK_SCOPE=core|all wp --skip-plugins --skip-themes eval-file db_restore.php
 * core = Fidya/Kaffarah products, pages and posts only. all = also the shared posts (Terms + posts where
 * Batch 2 removed a Fidya/Kaffarah line) — WARNING: "all" puts back the whole pre-D-048 text of those posts.
 * apply first writes the current state of every touched row to a rollback pack (same format), so it is reversible:
 *   RFK_PACK=<rollback.json> RFK_MODE=apply RFK_SCOPE=all ... puts things back as they were.
 * Never touches orders, users or donor data (refuses non post/page/product rows).
 */
global $wpdb;
$pack  = json_decode( file_get_contents( getenv( 'RFK_PACK' ) ), true );
$apply = 'apply' === getenv( 'RFK_MODE' );
$scope = getenv( 'RFK_SCOPE' ) ?: 'core';
$core  = array( 6812, 5922, 5849, 6789, 6790, 6768, 6946, 6978 );
$fields = array( 'post_title', 'post_content', 'post_excerpt', 'post_status', 'post_name', 'post_parent', 'menu_order', 'comment_status' );
$rb = dirname( getenv( 'RFK_PACK' ) ) . '/rollback-' . gmdate( 'Ymd-His' ) . '.json';
$save_rb = function () use ( &$rollback, $rb ) { file_put_contents( $rb, wp_json_encode( $rollback, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) ); };
$rollback = array( 'built' => gmdate( 'c' ), 'source' => 'rollback before restore', 'posts' => array(), 'options' => array() );
foreach ( $pack['posts'] as $id => $p ) {
	$id = (int) $id;
	if ( 'core' === $scope && ! in_array( $id, $core, true ) ) { continue; }
	if ( ! in_array( $p['row']['post_type'], array( 'post', 'page', 'product' ), true ) ) { echo "REFUSE $id type {$p['row']['post_type']}\n"; continue; }
	$cur = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$wpdb->posts} WHERE ID=%d", $id ), ARRAY_A );
	$cmeta = $wpdb->get_results( $wpdb->prepare( "SELECT meta_key,meta_value FROM {$wpdb->postmeta} WHERE post_id=%d ORDER BY meta_id", $id ), ARRAY_A );
	$cterms = array_map( 'intval', $wpdb->get_col( $wpdb->prepare( "SELECT term_taxonomy_id FROM {$wpdb->term_relationships} WHERE object_id=%d", $id ) ) );
	$diff = array();
	foreach ( $fields as $f ) { if ( ! $cur || (string) $cur[ $f ] !== (string) $p['row'][ $f ] ) { $diff[] = $f; } }
	$norm = function ( $m ) { $o = array(); foreach ( $m as $r ) { $o[ $r['meta_key'] ][] = $r['meta_value']; } return $o; };
	$pm = $norm( $p['meta'] ); $cm = $norm( $cmeta );
	foreach ( array_unique( array_merge( array_keys( $pm ), array_keys( $cm ) ) ) as $k ) {
		if ( in_array( $k, array( '_edit_lock', '_edit_last' ), true ) ) { continue; }
		if ( ( $pm[ $k ] ?? null ) !== ( $cm[ $k ] ?? null ) ) { $diff[] = 'meta:' . $k; }
	}
	$pt = $p['term_taxonomy_ids']; sort( $pt ); $ct = $cterms; sort( $ct );
	if ( $pt !== $ct ) { $diff[] = 'terms'; }
	echo ( $diff ? ( $apply ? 'RESTORE ' : 'WOULD  ' ) : 'SAME   ' ) . "$id {$p['row']['post_type']} {$p['row']['post_name']}" . ( $diff ? ' :: ' . implode( ', ', $diff ) : '' ) . "\n";
	if ( ! $apply || ! $diff ) { continue; }
	$rollback['posts'][ $id ] = array( 'row' => $cur, 'meta' => $cmeta, 'term_taxonomy_ids' => $cterms );
	$save_rb(); // saved before the row changes
	$upd = array(); foreach ( $fields as $f ) { $upd[ $f ] = $p['row'][ $f ]; }
	$wpdb->update( $wpdb->posts, $upd, array( 'ID' => $id ) );
	$wpdb->delete( $wpdb->postmeta, array( 'post_id' => $id ) );
	foreach ( $p['meta'] as $r ) { $wpdb->insert( $wpdb->postmeta, array( 'post_id' => $id, 'meta_key' => $r['meta_key'], 'meta_value' => $r['meta_value'] ) ); }
	$wpdb->delete( $wpdb->term_relationships, array( 'object_id' => $id ) );
	foreach ( $pt as $tt ) { $wpdb->insert( $wpdb->term_relationships, array( 'object_id' => $id, 'term_taxonomy_id' => $tt ) ); }
	foreach ( array_unique( array_merge( $pt, $ct ) ) as $tt ) { $tax = $wpdb->get_var( $wpdb->prepare( "SELECT taxonomy FROM {$wpdb->term_taxonomy} WHERE term_taxonomy_id=%d", $tt ) ); if ( $tax ) { wp_update_term_count_now( array( $tt ), $tax ); } }
	clean_post_cache( $id );
}
foreach ( $pack['options'] as $o ) {
	$c = get_option( $o['option_name'], null );
	$same = maybe_serialize( $c ) === $o['option_value'];
	echo ( $same ? 'SAME   ' : ( $apply ? 'RESTORE ' : 'WOULD  ' ) ) . "option {$o['option_name']}\n";
	if ( $apply && ! $same ) { $rollback['options'][] = array( 'option_name' => $o['option_name'], 'option_value' => maybe_serialize( $c ), 'autoload' => $o['autoload'] ); $save_rb(); update_option( $o['option_name'], maybe_unserialize( $o['option_value'] ) ); }
}
if ( $apply ) {
	$save_rb();
	echo "rollback pack: $rb\n";
}
