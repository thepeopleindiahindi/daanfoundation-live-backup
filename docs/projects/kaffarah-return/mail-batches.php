<?php
/** D-114: body of the batch 1-4 mails. $gifts = list of [date, amount, number]. $sure = every order Completed (payment confirmed). None of these donors is told we wrote to them earlier as a fact. */
function daan_kf_batch_mail( $name, $gifts, $sure ) {
	$s = 'font-family:Arial,Helvetica,sans-serif;font-size:16px;line-height:1.6;color:#1F2937;';
	$p = function ( $t ) use ( $s ) { return '<p style="' . $s . 'margin:0 0 14px;">' . $t . '</p>'; };
	$h = function ( $t ) use ( $s ) { return '<p style="' . $s . 'font-size:17px;font-weight:bold;margin:22px 0 8px;">' . $t . '</p>'; };
	$u = function ( $l ) use ( $s ) { return '<ul style="' . $s . 'margin:0 0 14px;padding-left:22px;"><li style="margin:0 0 6px;">' . implode( '</li><li style="margin:0 0 6px;">', $l ) . '</li></ul>'; };
	$g = array();
	foreach ( $gifts as $x ) {
		$g[] = array( esc_html( $x[0] ), '₹' . esc_html( number_format( $x[1] ) ) . ' (Donation #' . esc_html( $x[2] ) . ')' );
	}
	$did = $sure ? 'you gave ' : 'you filled in our donation form for ';
	if ( count( $g ) > 1 ) {
		$open = $p( 'We hope you are well. ' . ( $sure ? 'You gave these donations to Daan Foundation' : 'You filled in our donation form' ) . ' under "Fidyah &amp; Kaffarah":' )
			. $u( array_map( function ( $x ) { return $x[0] . ': ' . $x[1]; }, $g ) );
	} else {
		$open = $p( 'We hope you are well. On ' . $g[0][0] . ' ' . $did . $g[0][1] . ( $sure ? ' to Daan Foundation' : '' ) . ' under "Fidyah &amp; Kaffarah".' );
	}
	$why = 'Since then we have learned something about kaffarah. This is a matter of deen, so we felt it was necessary to inform you.';
	if ( $sure ) {
		$mid = $p( 'Thank you for your trust.' )
			. $p( $why . ' If your donation was not a kaffarah for a broken oath, please ignore this mail. You do not need to do anything.' )
			. $h( 'Your donation has been used' )
			. $p( 'We received your donation and used it to feed people in need, one full meal for each person, as we had promised.' );
	} else {
		$mid = $p( $why )
			. $p( 'Some of our older records do not clearly show whether a payment was completed, so we are sending this mail to everyone who filled in the form. If you did not make the payment, or it was not a kaffarah for a broken oath, please ignore this mail. You do not need to do anything.' )
			. $h( 'If you made the payment' )
			. $p( 'If you gave this donation, it has already been used to feed people in need, one full meal for each person, as we had promised. You may also have received an update from us about it.' );
	}
	return $p( 'Assalamu alaikum ' . esc_html( $name ) . ',' ) . $open . $mid
	. $h( 'What we have learned since then' )
	. $p( 'Some donors kindly told us that in a kaffarah for a broken oath, each person should be fed two times, not once. We asked scholars, and they confirmed it. We stopped taking kaffarah, studied the matter properly, and only then started again.' )
	. $h( 'What this means for you' )
	. $p( 'According to the scholars we asked, something still remains to be done in a kaffarah given with one meal. To complete it properly, 10 people should each receive two full meals.' )
	. $p( 'Different schools of thought may see this matter differently. The guidance we follow is that of Darul Uloom Deoband, as it was the easiest for us to reach and consult. So please do speak once with your own scholar, and follow what they tell you. You can ask in either of these ways:' )
	. '<p style="' . $s . 'margin:0 0 14px;padding:12px 16px;background:#FFF7ED;border-left:4px solid #EA580C;"><strong>In English:</strong><br>"I gave a kaffarah for a broken oath, and each poor person was given one full meal. Is it complete, or do I need to give something more?"<br><br><strong>In Roman Hindi:</strong><br>"Maine qasam todne ka kaffara diya tha, aur har gareeb ko ek waqt ka pura khana khilaya gaya. Kya mera kaffara ada ho gaya, ya mujhe kuch aur dena hoga?"</p>'
	. $p( 'Allah knows best.' )
	. $h( 'How we give kaffarah now' )
	. $u( array( 'The same 10 people each receive two full meals, 20 meals in all.', 'The meals are cooked separately from our Community Kitchen.', 'We send you a mail when your kaffarah has been given.' ) )
	. $p( 'You can read the full method, with the Qur\'an reference (5:89) and the Deoband fatwa links, here: <a href="https://daanfoundation.in/kaffarah/" style="color:#C2410C;">daanfoundation.in/kaffarah</a>' )
	. $h( 'If you would like your money back' )
	. $p( 'The meals have been given, but we should have known this earlier, and we take responsibility for that. If you feel we should return your money, we will. Please reply to this mail, or message us on WhatsApp at <a href="https://wa.me/919528206525" style="color:#C2410C;">+91 95282 06525</a>, with:' )
	. $u( array( 'the date and amount of your payment', 'your payment receipt or screenshot' ) )
	. $p( 'Once we have seen your receipt, we will refund you.' )
	. $p( 'We are sincerely sorry for this. Thank you for your trust, and please write to us with any question, big or small. May Allah accept your kaffarah, forgive our shortcomings and guide us all to what is right.' )
	. $p( 'With respect,<br>Daan Foundation' );
}
