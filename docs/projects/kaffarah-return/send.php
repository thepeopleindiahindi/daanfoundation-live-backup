<?php
/* KAFFARAH RETURN: one donor per call. Dry run unless KF_SEND=yes. Needs mail-batches.php + batches.json beside it.
   KF_B = batch 1-4, KF_I = donor index from 0 (empty = all, dry run only), KF_SKIP = order numbers to leave out, KF_SHOW=1 prints the text. */
$D = getenv( 'KF_DIR' ); require_once $D . '/mail-batches.php';
$b = getenv( 'KF_B' ); $groups = json_decode( file_get_contents( $D . '/batches.json' ), true )[ $b ];
$only = getenv( 'KF_I' ); $all = ( false === $only || '' === $only ); $send = 'yes' === getenv( 'KF_SEND' );
if ( $send && $all ) { echo "FAILED KF_I needed\n"; return; }
$skip = array_filter( array_map( 'intval', explode( ',', (string) getenv( 'KF_SKIP' ) ) ) );
$F = '_daan_kf_old_mail_sent'; $n = 0; $sum = 0; $cnt = 0; $seen = array();
foreach ( $groups as $i => $grp ) {
	$ids = $grp['ids']; $ems = array();
	if ( ! $all && (int) $only !== $i ) { continue; }
	$os = array(); $stop = ''; $left = array(); $sure = true;
	foreach ( $ids as $id ) {
		$o = in_array( $id, $skip, true ) ? null : wc_get_order( $id );
		if ( ! $o || ! $o->has_status( array( 'completed', 'on-hold' ) ) || $o->get_total_refunded() > 0 ) { $left[] = $id; continue; }
		$e = strtolower( trim( $o->get_billing_email() ) );
		if ( $o->get_meta( $F ) ) { $stop = "$id already sent"; break; }
		if ( ! is_email( $e ) ) { $stop = "$id email problem"; break; }
		$ems[ $id ] = $e; $os[] = $o; if ( ! $o->has_status( 'completed' ) ) { $sure = false; }
	}
	if ( ! $stop && ! $os ) { $stop = 'no order left'; }
	if ( ! $stop ) { // same address already mailed on any other order
		$em = $ems[ $grp['to'] ] ?? end( $ems );
		foreach ( array_unique( $ems ) as $e ) {
			$x = wc_get_orders( array( 'billing_email' => $e, 'limit' => 1, 'return' => 'ids', 'meta_key' => $F, 'meta_compare' => 'EXISTS' ) );
			if ( $x || isset( $seen[ $e ] ) ) { $stop = 'address already mailed'; }
			$seen[ $e ] = 1;
		}
	}
	if ( $stop ) { echo "$b/$i SKIP #" . implode( ',#', $ids ) . " $stop\n"; continue; }
	$g = array();
	foreach ( $os as $o ) { $g[] = array( $o->get_date_created()->setTimezone( new DateTimeZone( 'Asia/Kolkata' ) )->format( 'j F Y' ), (float) $o->get_total(), (string) $o->get_order_number() ); }
	$name = ucwords( strtolower( trim( preg_replace( '/\s+/', ' ', $os[0]->get_billing_first_name() . ' ' . $os[0]->get_billing_last_name() ) ) ) );
	$nos = array_column( $g, 2 ); $more = count( $nos ) - 2;
	$sub = 'An important update about your kaffarah (Donation #' . implode( ', #', array_slice( $nos, 0, 2 ) ) . ( $more > 0 ? " and $more more" : '' ) . ')';
	$body = daan_kf_batch_mail( $name, $g, $sure ); $n++; $cnt += count( $g ); $sum += array_sum( array_column( $g, 1 ) );
	if ( ! $send ) {
		echo "$b/$i " . ( $sure ? 'SURE' : 'IF' ) . ' #' . implode( ',#', $nos ) . ( $left ? ' LEFT OUT #' . implode( ',#', $left ) : '' ) . ( '' === $name ? ' NO NAME' : '' ) . "\n";
		if ( getenv( 'KF_SHOW' ) ) { echo "$sub\n" . wp_strip_all_tags( str_replace( array( '</p>', '</li>' ), "\n", $body ) ) . "\n"; }
		continue;
	}
	foreach ( $os as $o ) { $o->update_meta_data( $F, 'sending ' . time() ); $o->save_meta_data(); }
	$why = ''; add_action( 'wp_mail_failed', function ( $e ) use ( &$why ) { $why = $e->get_error_message(); } );
	$ok = wp_mail( $em, $sub, $body, array( 'Content-Type: text/html; charset=UTF-8' ) );
	foreach ( $os as $o ) {
		$o->update_meta_data( $ok ? $F : $F . '_failed', time() ); $o->save_meta_data();
		if ( $ok ) { $o->add_order_note( "Old kaffarah update mail (D-114, batch $b) sent " . wp_date( 'j M Y, g:i A' ) . '.' ); }
	}
	echo wp_date( 'H:i:s' ) . " $b/$i #" . implode( ',#', $nos ) . ' ' . ( $ok ? 'SENT' : "FAILED $why" ) . "\n";
}
if ( ! $send ) { echo "batch $b: $n donors, $cnt orders, Rs $sum\n"; }
