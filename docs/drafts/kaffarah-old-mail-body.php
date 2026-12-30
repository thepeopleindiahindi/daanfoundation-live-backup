<?php
/** D-114: body of the phase 1 mail. $name; $gifts = list of [date, amount, number]. The site-wide mail layout wraps it. */
function daan_kf_old_mail( $name, $gifts ) {
	$s = 'font-family:Arial,Helvetica,sans-serif;font-size:16px;line-height:1.6;color:#1F2937;';
	$p = function ( $t ) use ( $s ) { return '<p style="' . $s . 'margin:0 0 14px;">' . $t . '</p>'; };
	$h = function ( $t ) use ( $s ) { return '<p style="' . $s . 'font-size:17px;font-weight:bold;margin:22px 0 8px;">' . $t . '</p>'; };
	$u = function ( $l ) use ( $s ) { return '<ul style="' . $s . 'margin:0 0 14px;padding-left:22px;"><li style="margin:0 0 6px;">' . implode( '</li><li style="margin:0 0 6px;">', $l ) . '</li></ul>'; };
	$g = array();
	foreach ( $gifts as $x ) {
		$g[] = 'on ' . esc_html( $x[0] ) . ' you gave ₹' . esc_html( number_format( $x[1] ) ) . ' (Donation #' . esc_html( $x[2] ) . ')';
	}
	return $p( 'Assalamu alaikum ' . esc_html( $name ) . ',' )
	. $p( 'We hope you are well. ' . ucfirst( implode( ' and ', $g ) ) . ' to Daan Foundation under "Fidyah &amp; Kaffarah". Thank you for your trust.' )
	. $p( 'Since then we have learned something about kaffarah. This is a matter of deen, so we felt it was necessary to inform you. If your donation was not a kaffarah for a broken oath, please ignore this mail. You do not need to do anything.' )
	. $h( 'Your donation has been used' )
	. $p( 'We received your donation and used it to feed people in need, one full meal for each person, as we had promised. We also wrote to you when this was done.' )
	. $h( 'What we have learned since then' )
	. $p( 'Some donors kindly told us that in a kaffarah for a broken oath, each person should be fed two times, not once. We asked scholars, and they confirmed it. We stopped taking kaffarah, studied the matter properly, and only then started again.' )
	. $h( 'What this means for you' )
	. $p( 'According to the scholars we asked, something still remains to be done in a kaffarah given with one meal. To complete it properly, 10 people should each receive two full meals.' )
	. $p( 'Different schools of thought may see this matter differently. The guidance we follow is that of Darul Uloom Deoband, as it was the easiest for us to reach and consult. So please do speak once with your own scholar, and follow what they tell you. You can put it this way:' )
	. '<p style="' . $s . 'margin:0 0 14px;padding:12px 16px;background:#FFF7ED;border-left:4px solid #EA580C;">"I gave a kaffarah for a broken oath, and each poor person was given one full meal. Is it complete, or do I need to give something more?"</p>'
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
