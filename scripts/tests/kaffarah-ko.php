<?php
define('DAAN_KF_TEST', true); define('DAAN_KF_TEST_COUNT', true);
$mails=0; add_filter('pre_wp_mail', function() use(&$mails){ $mails++; return true; }, 0);
$tg=array(); add_filter('pre_http_request', function($p,$a,$u) use(&$tg){ if(preg_match('#telegram|google#',$u)){ if(strpos($u,'telegram')!==false){ $b=json_decode($a['body'],true); $tg[]=$b['text']??''; } return array('body'=>'{"ok":true,"result":{"message_id":1}}','response'=>array('code'=>200),'headers'=>array(),'cookies'=>array()); } return $p; }, 0, 3);
$tz=new DateTimeZone('Asia/Kolkata');
function mk($qty,$ts,$paid){ $o=wc_create_order(); $o->add_product(wc_get_product(6812),$qty); $o->set_address(array('first_name'=>'TEST','last_name'=>'KF','email'=>get_option('admin_email'),'phone'=>'9999999999','country'=>'IN','state'=>'UP','postcode'=>'244221','city'=>'Amroha','address_1'=>'Test'),'billing'); $o->set_payment_method('upq_manual_qr'); $o->update_meta_data('_daan_kit_type','kaffarah'); $o->calculate_totals(); $o->set_date_created($ts); $o->save(); $o->update_status('on-hold','E-1225-B Step O test'); if($paid) $o->update_status('completed','test paid'); return wc_get_order($o->get_id()); }
$sun='2026-12-27';
$c0=daan_kf_sat_count($sun); echo "EMPTY: ".daan_kf_sat_text($sun,$c0)."\n";
$a=mk(2,(new DateTimeImmutable('2026-12-24 18:00',$tz))->getTimestamp(),true);
$b=mk(1,(new DateTimeImmutable('2026-12-25 11:00',$tz))->getTimestamp(),false);
$c=daan_kf_sat_count($sun); echo "MORNING: ".daan_kf_sat_text($sun,$c)."\n";
update_option('daan_kf_sat_sig_'.$sun, daan_kf_sat_sig($c), false);
echo "10PM same count -> '".daan_kf_run_10pm($sun)."'\n";
$b->update_status('completed','test paid later');
echo "10PM after change -> '".daan_kf_run_10pm($sun)."'\n";
echo "TELEGRAM sent: ".count($tg)."\n"; foreach($tg as $x) echo "  TG: ".str_replace("\n"," / ",$x)."\n";
$all=implode(' ',$tg); echo "privacy: ".(preg_match('/TEST|KF|9999999999|@/',$all)?'LEAK':'ok (no name/phone/email)')."\n";
echo "orders ".$a->get_id().",".$b->get_id()."; mails blocked $mails\n";
delete_option('daan_kf_sat_sig_'.$sun); foreach(array($a,$b) as $o) wc_get_order($o->get_id())->delete(false);
