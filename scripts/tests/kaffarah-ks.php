<?php
// E-1230-C (D-113): Saturday 10 AM mail. Clock = Saturday 26 Dec 2026 for Sunday 27 Dec, so real orders of later Sundays are never in the batch.
// Mail, HTTP and cron booking are blocked. Run: wp eval-file. Save the daan_kf_* options before.
define('DAAN_KF_TEST', true); define('DAAN_KF_TEST_COUNT', true);
$mails=array(); $fail=''; add_filter('pre_wp_mail', function($r,$a) use(&$mails,&$fail){ if($fail!=='' && strpos($a['subject'],$fail)!==false) return false; $mails[]=$a; return true; }, 0, 2);
add_filter('pre_http_request', function(){ return array('body'=>'{"ok":true,"result":{"message_id":1}}','response'=>array('code'=>200),'headers'=>array(),'cookies'=>array()); }, 0);
$cron=array(); add_filter('pre_schedule_event', function($r,$e) use(&$cron){ if($e->hook!=='daan_kf_10am') return $r; $cron[]=$e->timestamp; return true; }, 0, 2); add_filter('pre_unschedule_event', function($r,$ts,$h) use(&$cron){ if($h!=='daan_kf_10am') return $r; $cron=array_values(array_diff($cron,array($ts))); return true; }, 0, 3);
$ok=0;$bad=0; $t=function($n,$c) use(&$ok,&$bad){ if($c){$ok++;} else {$bad++; echo "FAIL: $n\n";} };
$at=function($s){ return (new DateTimeImmutable($s, new DateTimeZone('Asia/Kolkata')))->getTimestamp(); };
$sun='2026-12-27'; $sat='2026-12-26';
if(daan_kf_sat_count($sun)['paid']) exit("STOP: real orders are due $sun\n");
$old=get_option('daan_kf_sat_mail'); delete_option('daan_kf_sat_mail'); $made=array();
$mk=function($qty,$name,$created,$paid) use(&$made,$at){ $o=wc_create_order(); $o->add_product(wc_get_product(6812),$qty); $o->set_address(array('first_name'=>$name,'last_name'=>'TEST','email'=>'test@example.com','phone'=>'9999999999','country'=>'IN','state'=>'UP','postcode'=>'244221','city'=>'Test','address_1'=>'Test'),'billing'); $o->set_payment_method('upq_manual_qr'); $o->update_meta_data('_daan_kit_type','kaffarah'); $o->update_meta_data('_daan_donation_cause','Kaffarah (Qasam)'); $o->calculate_totals(); $o->set_date_created($at($created)); $o->save(); $o->update_status('on-hold','E-1230-C test'); if($paid){ $o->update_status('completed','test paid'); $o=wc_get_order($o->get_id()); $o->set_date_completed($at($paid)); $o->set_date_paid($at($paid)); $o->delete_meta_data('_kf_sunday'); $o->save(); do_action('woocommerce_order_status_completed',$o->get_id(),$o); } $made[]=$o->get_id(); return $o->get_id(); };
$g=function($id){ return wc_get_order($id); }; $meta=function($id) use($g){ return (string)$g($id)->get_meta('_kf_sat_mail'); };
$one=$mk(1,'TEST','2026-12-24 11:00','2026-12-24 12:00'); $two=$mk(2,'','2026-12-25 11:00','2026-12-25 12:00');
$hold=$mk(1,'TEST','2026-12-24 11:00',''); $next=$mk(1,'TEST','2026-12-26 09:00','2026-12-26 09:30');
$ref=$mk(1,'TEST','2026-12-24 11:00','2026-12-24 12:00'); wc_create_refund(array('order_id'=>$ref,'amount'=>2400,'reason'=>'test'));
$given=$mk(1,'TEST','2026-12-24 11:00','2026-12-24 12:00'); $x=$g($given); $x->update_meta_data('_kf_delivered_on',$sun); $x->save();
$bade=$mk(1,'TEST','2026-12-24 11:00','2026-12-24 12:00'); $x=$g($bade); $x->set_billing_email(''); $x->save();
$own=array_map(function($o){return $o->get_id();}, daan_kf_sat_count($sun)['paid']); if(array_diff($own,$made)) exit("STOP: a real order is in the batch\n");
$t('sundays', daan_kf_order_sunday($g($one))===$sun && daan_kf_order_sunday($g($next))==='2027-01-03');
$run=function($s) use(&$mails,$at){ $mails=array(); return daan_kf_run_10am($at($s)); };
foreach(array('2026-12-25 10:00'=>'Friday 10:00',"$sat 09:59:59"=>'Saturday 09:59',"$sat 20:01"=>'Saturday 20:01',"$sun 10:00"=>'Sunday 10:00','2026-12-28 10:00'=>'Monday') as $s=>$n) $t("$n: none", $run($s)===0 && !$mails && get_option('daan_kf_sat_mail')===false);
// segment closed
add_filter('pre_option_daan_kf_live',$no=function(){return 'no';}); $t('segment closed: none', $run("$sat 10:00")===0 && !$mails); remove_filter('pre_option_daan_kf_live',$no);
// 10:00: one order's mail fails, the other goes
$fail='#'.$two; $n=$run("$sat 10:00"); $subj=array_column($mails,'subject');
$t('10:00 sends 1 + copy, 1 fails', $n===1 && count($mails)===2 && $subj[0]==="Your kaffarah is scheduled for tomorrow, Sunday (#$one)" && strpos($subj[1],'[Copy] #'.$one)===0);
$t('to the donor, copy to us', $mails[0]['to']==='test@example.com' && $mails[1]['to']===DAAN_OT_BCC); $m1=$mails[0]['message'];
$t('meta only after success', $meta($one)===$sun && $meta($two)==='');
$t('retry booked at 11:00', $cron===array($at("$sat 11:00")));
$notes=function($id){ return implode(' | ',array_map(function($c){return $c->content;}, wc_get_order_notes(array('order_id'=>$id)))); };
$t('notes', strpos($notes($one),'e-mail sent for')!==false && strpos($notes($two),'e-mail failed')!==false);
// paid after the 10:00 run: no extra mail
$late=$mk(1,'TEST','2026-12-25 12:00','2026-12-26 10:20');
$n=$run("$sat 11:00"); $t('retry fails again, nobody twice', $n===0 && !$mails); $t('booked again at 12:00', end($cron)===$at("$sat 12:00"));
$fail=''; $cron=array(); $n=$run("$sat 19:30"); $t('19:30 retry sends the failed one only', $n===1 && strpos($mails[0]['subject'],"#$two)")!==false && count($mails)===2); $m2=$mails[0]['message']; $t('nothing booked after 20:00', !$cron);
$t('second run sends nothing', $run("$sat 19:45")===0 && !$mails && !$cron);
$t('on-hold, next Sunday, refunded, given, no e-mail, late payment: none', implode('',array_map($meta,array($hold,$next,$ref,$given,$bade,$late)))==='');
// late first run, all in one go, retry booking removed
delete_option('daan_kf_sat_mail'); foreach(array($one,$two) as $id){ $x=$g($id); $x->delete_meta_data('_kf_sat_mail'); $x->save(); }
$t('run at 14:00 catches up, no retry left', $run("$sat 14:00")===3 && !$cron);
// moved to another Sunday
$x=$g($one); $x->update_meta_data('_kf_sat_mail','2026-12-20'); $x->save(); delete_option('daan_kf_sat_mail'); $t('moved order gets the new Sunday, others not again', $run("$sat 10:00")===1 && $meta($one)===$sun);
// text
$txt=function($h){ return trim(preg_replace('/\s+/u',' ',html_entity_decode(wp_strip_all_tags(preg_replace('#</p>#','</p> ',preg_replace('#<style.*?</style>#s','',$h))),ENT_QUOTES))); }; $a=$txt($m1); $b=$txt($m2);
$t('1: text', strpos($a,'Assalamu alaikum TEST, Thank you')!==false && strpos($a,"scheduled for tomorrow, Sunday, 27 December 2026.")!==false && strpos($a,"Reference number: $one Number of kaffarah: 1 Tomorrow's plan: 2 full meals each for 10 people in need (20 meals, non-veg biryani)")!==false);
$t('2: text, no first name', strpos($b,'Assalamu alaikum, Thank you')!==false && strpos($b,'Number of kaffarah: 2')!==false && strpos($b,'20 people in need (40 meals')!==false);
$t('no price, photo, video, "was given"', !preg_match('/₹|photo|video|was given/i',$a.$b)); $t('links', strpos($m1,'https://wa.me/919528206525"')!==false && strpos($m1,'/kaffarah-terms/')!==false);
file_put_contents(getenv('HOME').'/ks-mail.html',$m2);
if($old===false) delete_option('daan_kf_sat_mail'); else update_option('daan_kf_sat_mail',$old,false);
foreach($made as $id){ foreach($g($id)->get_refunds() as $r) $r->delete(false); $g($id)->delete(false); }
echo 'orders: '.implode(',',$made)."\nRESULT $ok ok, $bad failed\n";
