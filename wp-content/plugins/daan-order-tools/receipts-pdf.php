<?php
/**
 * D-120: the printable receipt. A4 portrait, one receipt = exactly half a sheet (210 x 148.5 mm); a single one in
 * the upper half. Made on demand from the frozen record (receipts.php) and never stored.
 * Library: mPDF 8.4.0 (GPL-2.0), outside the web folder: <site folder>/daan-lib/mpdf. Install: docs/pdf-lib/README.md.
 */

defined( 'ABSPATH' ) || exit;

// Owner's words (31 Dec 2026): on the PDF and on the donor's web receipt. Do not change.
const DAAN_RC_DECLARATION = 'Declaration: Daan Foundation hereby declares that it has received the donation stated above from the donor named above.';
const DAAN_RC_NO_SIGN     = 'This is a computer-generated receipt and does not require a signature.';
const DAAN_RC_VOID        = 'This receipt has been cancelled and is not valid.';

/** Rs 1,09,422 the Indian way: "₹1,09,422", with paise only when there are any. */
function daan_rc_money( $amount ) {
	$p     = (int) round( (float) $amount * 100 );
	$r     = (string) intdiv( $p, 100 );
	$paise = $p % 100;
	if ( strlen( $r ) > 3 ) {
		$r = preg_replace( '/\B(?=(\d{2})+$)/', ',', substr( $r, 0, -3 ) ) . ',' . substr( $r, -3 );
	}
	return '₹' . $r . ( $paise ? '.' . str_pad( (string) $paise, 2, '0', STR_PAD_LEFT ) : '' );
}

function daan_rc_number_words( $n ) {
	$small = array( '', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen' );
	$tens  = array( '', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety' );
	foreach ( array( 10000000 => 'Crore', 100000 => 'Lakh', 1000 => 'Thousand', 100 => 'Hundred' ) as $unit => $word ) {
		if ( $n >= $unit ) {
			return trim( daan_rc_number_words( intdiv( $n, $unit ) ) . " $word " . daan_rc_number_words( $n % $unit ) );
		}
	}
	return $n < 20 ? $small[ $n ] : trim( $tens[ intdiv( $n, 10 ) ] . ' ' . $small[ $n % 10 ] );
}

/** "Rupees One Thousand Five Hundred Eighty Six Only" */
function daan_rc_words( $amount ) {
	$p     = (int) round( (float) $amount * 100 );
	$paise = $p % 100;
	return 'Rupees ' . ( daan_rc_number_words( intdiv( $p, 100 ) ) ?: 'Zero' ) . ( $paise ? ' and ' . daan_rc_number_words( $paise ) . ' Paise' : '' ) . ' Only';
}

/** Full address in one line, in the order of D-119; missing parts are left out. */
function daan_rc_address( $r ) {
	$parts = array( $r->house, $r->street, '' !== $r->landmark ? 'Landmark: ' . $r->landmark : '', $r->city, '' !== $r->district ? 'District: ' . $r->district : '', $r->state );
	$text  = implode( ', ', array_filter( $parts, 'strlen' ) );
	return $text . ( '' !== $r->pin ? ( '' !== $text ? ' - ' : '' ) . $r->pin : '' );
}

function daan_rc_lib() {
	return dirname( untrailingslashit( ABSPATH ) ) . '/daan-lib';
}

/** Head, body and foot of one receipt; the foot has its own place, so the body can never push it out. */
function daan_rc_html( $r, $logo ) {
	$row = function ( $cells ) {
		$cells = array_filter( $cells, function ( $c ) { return '' !== (string) $c[1]; } );
		if ( ! $cells ) {
			return '';
		}
		$h = '<table class="g"><tr>';
		foreach ( $cells as $c ) {
			$h .= '<td width="' . round( 100 / count( $cells ), 2 ) . '%"><span class="l">' . esc_html( $c[0] ) . '</span><br><span class="v' . ( empty( $c[2] ) ? '' : ' ' . $c[2] ) . '">' . esc_html( $c[1] ) . '</span></td>';
		}
		return $h . '</tr></table>';
	};
	$head = '<table class="h"><tr><td width="52%"><img src="' . esc_attr( $logo ) . '" style="height:13mm"></td><td width="48%" align="right"><span class="t">Donation Receipt</span><br><span class="n">Receipt No. ' . esc_html( daan_rc_no( $r ) ) . '</span></td></tr></table>'
		. '<div class="o"><b>Daan Foundation</b><br>' . esc_html( function_exists( 'daan_org_line' ) ? daan_org_line() : '' ) . '<br>Katkoi Plot No. 145, Amroha District, Uttar Pradesh, India 244221</div>';
	if ( 'valid' !== $r->status ) {
		$head .= '<div class="x">CANCELLED' . ( $r->cancelled_at ? ' <span style="font-size:9pt">on ' . esc_html( daan_rc_time( $r->cancelled_at ) ) . '</span>' : '' ) . '</div>';
	}
	$body = $row( array( array( 'Donation No.', $r->order_number ), array( 'Donation made', daan_rc_time( $r->donated_at ) ), array( 'Payment details sent', daan_rc_time( $r->utr_at ) ), array( 'Payment accepted', daan_rc_time( $r->accepted_at ) ) ) )
		. $row( array( array( 'Received from', $r->name, preg_match( '/^[\p{Latin}\p{Devanagari}\p{Arabic}\p{Common}\p{Inherited}]*$/u', $r->name ) ? 'b' : '' ) ) ) // the bold fonts lack some scripts (Tamil)
		. $row( array( array( 'Address', daan_rc_address( $r ) ) ) )
		. $row( array( array( 'Mobile', $r->mobile ), array( 'Email', $r->email ), array( 'Donor PAN', $r->pan ) ) )
		. $row( array( array( 'Donation for', $r->cause ), array( 'Quantity', $r->qty ? $r->qty : '' ) ) )
		. '<table class="a"><tr><td width="30%"><span class="l">Amount</span><br><span class="m">' . esc_html( daan_rc_money( $r->amount ) ) . '</span></td><td width="70%"><span class="l">In words</span><br><span class="v b">' . esc_html( daan_rc_words( $r->amount ) ) . '</span></td></tr></table>'
		. $row( array( array( 'Payment method', $r->method ), array( 'UTR / Transaction ID', $r->utr ) ) );
	$line = function_exists( 'daan_d048_receipt_line' ) ? (string) daan_d048_receipt_line( $r->cause ) : '';
	$foot = '<div class="d">' . ( 'valid' === $r->status ? esc_html( DAAN_RC_DECLARATION ) . '<br>' . esc_html( DAAN_RC_NO_SIGN ) : '<b>' . esc_html( DAAN_RC_VOID ) . '</b>' ) . '</div>'
		. '<div class="f">' . ( '' !== $line ? esc_html( $line ) . '<br>' : '' ) . 'Note: Daan Foundation is not registered under Section 80G; this donation is not eligible for tax deduction.</div>';
	return array( $head, $body, $foot );
}

/**
 * mPDF with a quicker fit(). WriteFixedPosHTML( ..., 'auto' ) makes a long text smaller by drawing it about ten times,
 * a little wider each time, until it fits. fit() leaves out drawings whose outcome is already known: a wider block is
 * never taller, so two drawn widths give the limits for every width between them. First try: beyond
 * the widest drawing the height is taken as unchanged. If the last drawing shows another one, the block is done again
 * within the measured limits.
 * The page is exactly the same as with 'auto' (compared on 238 receipts, 31 Dec 2026).
 */
function daan_rc_mpdf( $config ) {
	return new class( $config ) extends \Mpdf\Mpdf {
		private $daan_fit = null;

		public function fit( $html, $x, $y, $w, $h ) {
			$before         = $this->pages[ $this->page ];
			$this->daan_fit = (object) array( 'n' => 0, 'y' => $y, 'target' => $h / $w, 'drawn' => array(), 'guess' => true, 'guessed' => null, 'differs' => false );
			$this->WriteFixedPosHTML( $html, $x, $y, $w, $h, 'auto' );
			if ( $this->daan_fit->differs ) {
				$this->pages[ $this->page ] = $before;
				$this->daan_fit->n          = 0;
				$this->daan_fit->guess      = false;
				$this->daan_fit->guessed    = null;
				$this->WriteFixedPosHTML( $html, $x, $y, $w, $h, 'auto' );
			}
			$this->daan_fit = null;
		}

		/** The height at this width when it need not be drawn, otherwise null. */
		private function daan_known( $f ) {
			$most  = null; // from the nearest narrower drawing
			$least = null; // from the nearest wider drawing
			ksort( $f->drawn );
			foreach ( $f->drawn as $width => $height ) {
				if ( $width / 1000 <= $this->pgwidth + 0.001 ) {
					$most = $height;
				} elseif ( null === $least ) {
					$least = $height;
				}
			}
			if ( $f->guess && null === $least && $f->n > 2 ) {
				$least      = $most;
				$f->guessed = $most;
			}
			if ( $f->n < 3 || null === $most || null === $least ) {
				return null;
			}
			// The library's step depends on these limits (1.5, 1.2, 1.1): both heights must lead to the same step.
			$step = function ( $height ) use ( $f ) {
				$r = $height / $this->pgwidth / $f->target;
				foreach ( array( 1.5, 1.2, 1.1, 1.0 ) as $limit ) {
					if ( abs( $r - $limit ) < 0.00001 ) {
						return 0;
					}
					if ( $r > $limit ) {
						return $limit;
					}
				}
				return 0;
			};
			return $step( $most ) && $step( $most ) === $step( $least ) ? $most : null;
		}

		public function WriteHTML( $html, $mode = \Mpdf\HTMLParserMode::DEFAULT_MODE, $init = true, $close = true ) {
			$f = $this->daan_fit;
			if ( ! $f || \Mpdf\HTMLParserMode::HTML_HEADER_BUFFER !== $mode ) {
				return parent::WriteHTML( $html, $mode, $init, $close );
			}
			++$f->n;
			$known = $this->daan_known( $f );
			if ( null !== $known ) {
				$this->y = $f->y + $known;
				return;
			}
			$width = (int) round( $this->pgwidth * 1000 );
			parent::WriteHTML( $html, $mode, $init, $close );
			$height = $this->y - $f->y;
			if ( null !== $f->guessed && abs( $height - $f->guessed ) > 0.0001 ) {
				$f->differs = true;
			}
			$f->drawn[ $width ] = $height;
		}
	};
}

/**
 * PDF as a string, two receipts per sheet in the given order.
 * With $fy (the year file): the number decides the place, odd above and even below; sheet 40 = 79 and 80. Every sheet
 * carries its number and every receipt a bookmark.
 */
function daan_rc_pdf( $rows, $fy = '' ) {
	$lib = daan_rc_lib();
	require_once $lib . '/mpdf/vendor/autoload.php';
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 180 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	}
	$pdf = daan_rc_mpdf( array( 'mode' => 'utf-8', 'format' => 'A4', 'margin_left' => 0, 'margin_right' => 0, 'margin_top' => 0, 'margin_bottom' => 0, 'margin_header' => 0, 'margin_footer' => 0, 'tempDir' => $lib . '/tmp', 'default_font' => 'dejavusanscondensed', 'default_font_size' => 9.5, 'autoScriptToLang' => true, 'autoLangToFont' => true ) );
	$pdf->SetTitle( $fy ? 'Daan Receipts ' . $fy : ( 1 === count( $rows ) ? 'Donation Receipt ' . daan_rc_no( $rows[0] ) : 'Donation Receipts' ) );
	$pdf->SetAuthor( 'Daan Foundation' );
	$pdf->SetAutoPageBreak( false );
	$pdf->WriteHTML( 'table{width:100%;border-collapse:collapse}td{vertical-align:top;padding:0}
		.l{font-size:7.5pt;color:#444}.v{font-size:9.5pt;color:#000}.b{font-weight:bold}.t{font-size:15pt;font-weight:bold}.n{font-size:11.5pt;font-weight:bold}
		.o{font-size:7.5pt;color:#222;border-bottom:0.4mm solid #000;padding:1mm 0 1.5mm}.g{margin-top:2mm}.g td{padding-right:3mm}
		.a{margin-top:2.5mm;border:0.35mm solid #000}.a td{padding:1.8mm 2.5mm}.m{font-size:15pt;font-weight:bold}
		.x{margin-top:1.5mm;border:0.8mm solid #000;text-align:center;font-size:15pt;font-weight:bold;padding:0.6mm;letter-spacing:1mm}
		.f{font-size:7.5pt;color:#222}.d{font-size:8.5pt;color:#000;border-top:0.25mm solid #000;padding:1.5mm 0}', \Mpdf\HTMLParserMode::HEADER_CSS );
	$logo = WP_CONTENT_DIR . '/uploads/2024/12/logo_final-600x194.png';
	$on   = 0; // the sheet we are on
	foreach ( array_values( $rows ) as $i => $r ) {
		$place = $fy ? (int) $r->number - 1 : $i;
		$lower = $place % 2;
		$sheet = intdiv( $place, 2 ) + 1;
		if ( $sheet !== $on ) {
			$on = $sheet;
			$pdf->AddPage();
			if ( $fy ) { // just under the cutting line, above the lower receipt (which starts at 156.5 mm)
				$pdf->WriteFixedPosHTML( '<div style="font-size:6.5pt;color:#444;text-align:right">' . esc_html( $fy . ', sheet ' . $sheet ) . '</div>', 138, 149.6, 60, 4, 'auto' );
			}
		}
		if ( $lower ) { // cutting line, only when there are two receipts on the sheet
			$pdf->SetDrawColor( 120 );
			$pdf->SetLineWidth( 0.15 );
			$pdf->SetDash( 1.5, 1.5 );
			$pdf->Line( 5, 148.5, 205, 148.5 );
			$pdf->SetDash();
		}
		$y                          = $lower ? 148.5 : 0;
		if ( $fy ) {
			$pdf->Bookmark( daan_rc_no( $r ) . ( 'valid' === $r->status ? '' : ' (cancelled)' ), 0, $y );
		}
		$top                        = 'valid' === $r->status ? 32 : 42;
		list( $head, $body, $foot ) = daan_rc_html( $r, $logo );
		$pdf->fit( $head, 12, $y + 8, 186, $top );
		$pdf->fit( $body, 12, $y + 8 + $top, 186, 107 - $top ); // smaller text when it is too long
		$pdf->fit( $foot, 12, $y + 121, 186, 19 );
	}
	return $pdf->Output( '', \Mpdf\Output\Destination::STRING_RETURN );
}
