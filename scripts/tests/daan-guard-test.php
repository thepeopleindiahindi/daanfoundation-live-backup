<?php // Two ways: php daan-guard-test.php path/to/d047-guard.php (stubs) | wp eval-file daan-guard-test.php (live code; mails blocked, option put back)
global $GT; $GT = array( 'mail' => array(), 'ok' => true, 'bad' => 0, 'n' => 0 );
if ( ! defined( 'ABSPATH' ) ) {
	error_reporting( E_ALL );
	define( 'ABSPATH', '/' ); define( 'HOUR_IN_SECONDS', 3600 ); define( 'DAY_IN_SECONDS', 86400 ); define( 'DAAN_OT_ALERT_TO', 'alert@example.com' );
	$GT['opt'] = array();
	function add_action( ...$a ) {}
	function wp_strip_all_tags( $s ) { return strip_tags( $s ); }
	function esc_html( $s ) { return htmlspecialchars( $s ); }
	function get_option( $k, $d = false ) { global $GT; return $GT['opt'][ $k ] ?? $d; }
	function update_option( $k, $v, $al = null ) { global $GT; $GT['opt'][ $k ] = $v; $GT['al'] = $al; return true; }
	function delete_option( $k ) { global $GT; unset( $GT['opt'][ $k ] ); }
	function wp_mail( ...$a ) { global $GT; $GT['mail'][] = $a; return $GT['ok']; }
	require $argv[1];
} else {
	add_filter( 'pre_wp_mail', function ( $r, $a ) { global $GT; $GT['mail'][] = $a; return $GT['ok']; }, PHP_INT_MAX, 2 );
	add_action( 'phpmailer_init', function () { echo "ABORT: a mail got through\n"; exit( 1 ); }, -999 );
	wp_mail( 'probe@example.invalid', 'probe', 'x' );
	if ( 1 !== count( $GT['mail'] ) ) { echo "ABORT: probe\n"; exit( 1 ); }
	echo "mail-block probe ok\n";
}
$t = function ( $name, $ok ) { global $GT; $GT['n']++; $GT['bad'] += $ok ? 0 : 1; echo $ok ? 'ok   ' : 'FAIL ', $name, "\n"; };
$hit = function ( $s ) { return array_column( daan_guard_scan_text( $s ), 0 ); };
$fig = array( 'figure' );

$t( 'dhaba sentence: no hit', array() === $hit( '<h3>Pay for a plate at a local dhaba</h3><p>Ask the owner to serve one or two meals a day to anyone who cannot pay.</p>' ) );
$t( 'Our kitchen serves two meals a day.: hit', $fig === $hit( 'Our kitchen serves two meals a day.' ) );
$t( 'Ask a dhaba; we serve two meals a day.: hit', $fig === $hit( 'Ask a dhaba; we serve two meals a day.' ) );
foreach ( array( 'our', 'us', 'Daan', 'the Community Kitchen' ) as $w ) {
	$t( "dhaba + $w: hit", $fig === $hit( "A dhaba near $w gives two meals a day." ) );
}
$t( 'dhaba in another sentence: hit', $fig === $hit( 'Go to a dhaba. It serves two meals a day.' ) );
$t( 'words that only contain us/we: no hit', array() === $hit( 'A busy dhaba between towns serves just two meals a day.' ) );
$t( 'dhaba does not hide other figures', $fig === $hit( 'The dhaba gives two meals a day to 500,000 people.' ) && $fig === $hit( 'The dhaba gives 1000 meals a day.' ) && $fig === $hit( 'At the dhaba fitrana is ₹60.' ) );
$t( 'dhaba does not hide other rules', in_array( 'sensitive', $hit( 'The dhaba gives two meals a day and takes PayPal.' ), true ) );

$old = get_option( 'daan_guard_mailed', null );
delete_option( 'daan_guard_mailed' );
$a = array( 'post:1 content', 'figure', '500,000', 'Sentence A.' );
$b = array( 'post:2 content', 'figure', '500,000', 'Sentence B.' );
$c = array( 'post:1 content', 'figure', '500,000', 'Sentence A changed.' );
$n = function ( $hits, $day, $sec = 0 ) { global $GT; $GT['mail'] = array(); daan_guard_mail( $hits, 1800000000 + $day * 86400 + $sec ); return count( $GT['mail'] ); };
$t( '0 hits: no mail, nothing remembered', 0 === $n( array(), 0 ) && null === get_option( 'daan_guard_mailed', null ) );
$t( 'new hit: 1 mail', 1 === $n( array( $a ), 0 ) );
$t( 'next day, same: 0', 0 === $n( array( $a ), 1 ) );
$t( 'day 6, same: 0', 0 === $n( array( $a ), 6 ) );
$t( 'day 7, same (cron 5 seconds early): 1', 1 === $n( array( $a ), 7, -5 ) );
$t( 'day 8, same: 0', 0 === $n( array( $a ), 8 ) );
$t( 'day 9, a new hit joins: 1, new one first', 1 === $n( array( $a, $b ), 9 ) && false !== strpos( wp_json( $GLOBALS['GT']['mail'] ), 'last mail: 1.' ) );
$t( 'day 10, same two: 0', 0 === $n( array( $a, $b ), 10 ) );
$t( 'one hit gone: 0', 0 === $n( array( $a ), 11 ) );
$t( '0 hits: 0', 0 === $n( array(), 30 ) );
$t( 'same place, other sentence: 1', 1 === $n( array( $c ), 31 ) );
$was = get_option( 'daan_guard_mailed' );
$GT['ok'] = false;
$t( 'mail fails: not remembered', 1 === $n( array( $b ), 32 ) && $was === get_option( 'daan_guard_mailed' ) );
$GT['ok'] = true;
$t( 'next run tries again: 1', 1 === $n( array( $b ), 33 ) );
if ( isset( $GT['opt'] ) ) { $t( 'option without autoload', false === $GT['al'] ); }
null === $old ? delete_option( 'daan_guard_mailed' ) : update_option( 'daan_guard_mailed', $old, false );
echo 'checks: ', $GT['n'], ', failed: ', $GT['bad'], ', PHP ', PHP_VERSION, "\n";
function wp_json( $x ) { return json_encode( $x, JSON_UNESCAPED_UNICODE ); }
