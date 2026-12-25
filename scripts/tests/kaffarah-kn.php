<?php
global $made;
define('DAAN_KF_TEST', true); define('DOING_AJAX', true);
class KfStop extends Exception {}
add_filter('wp_die_ajax_handler', function(){ return function(){ throw new KfStop(); }; });
$mails=array(); add_filter('pre_wp_mail', function($r,$a) use(&$mails){ $mails[]=$a; return true; }, 0, 2);
$tg=array(); add_filter('pre_http_request', function($p,$a,$u) use(&$tg){ if(preg_match('#telegram|google#',$u)){ $tg[]=is_string($a['body']??'')?$a['body']:wp_json_encode($a['body']??''); return array('body'=>'{"ok":true,"result":{"message_id":1}}','response'=>array('code'=>200),'headers'=>array(),'cookies'=>array()); } return $p; }, 0, 3);
$ok=0;$bad=0; $t=function($n,$c) use(&$ok,&$bad){ if($c){$ok++; echo "ok: $n\n";} else {$bad++; echo "FAIL: $n\n";} };
$_SERVER['REMOTE_ADDR']='192.0.2.77'; $made=array();
function kf_post($x){ global $made; delete_transient('daan_order_rl_'.md5($_SERVER['REMOTE_ADDR'])); $x=array_merge(array('action'=>'daan_place_order','daan_order_nonce'=>wp_create_nonce('daan_place_order'),'terms_agreed'=>'yes','amount'=>'2400','qty'=>'1','cause'=>'Kaffarah (Qasam)','first_name'=>'TEST','last_name'=>'KF','email'=>'daanfoundationindia@gmail.com','phone'=>'9999999999','city'=>'Amroha','state'=>'Uttar Pradesh','pincode'=>'244221','frequency'=>'one-time','payment_method'=>'upq_manual_qr','daan_token'=>wp_generate_uuid4()),$x);
 $_POST=wp_slash($x); $_REQUEST=$_POST; ob_start(); try{ daan_place_order(); }catch(KfStop $e){} $r=json_decode(ob_get_clean(),true); if(!empty($r['success'])) $made[]=$r['data']['order_id']; return $r; }
$err=function($r){ return empty($r['success']) ? ($r['data']['message']??'?') : 'ACCEPTED'; };
$NOTE='ZQNOTE '.'<b>Salaam</b> <script>alert(1)</script> dekhiye https://evil.example/x?a=1 aur www.bad.com/y aur foo.com/z &lt;i&gt;theek&lt;/i&gt;';
$r=kf_post(array('qty'=>'2','amount'=>'4800','frequency'=>'monthly','donor_note'=>$NOTE,'wc_order_attribution_source_type'=>'organic','wc_order_attribution_utm_source'=>'google','wc_order_attribution_referrer'=>'https://www.google.com/','wc_order_attribution_utm_campaign'=>'','wc_order_attribution_utm_medium'=>'organic','wc_order_attribution_utm_content'=>'','wc_order_attribution_utm_id'=>'','wc_order_attribution_utm_term'=>'','wc_order_attribution_utm_source_platform'=>'','wc_order_attribution_utm_creative_format'=>'','wc_order_attribution_utm_marketing_tactic'=>'','wc_order_attribution_session_entry'=>'','wc_order_attribution_session_start_time'=>'','wc_order_attribution_session_pages'=>'1','wc_order_attribution_session_count'=>'1','wc_order_attribution_user_agent'=>'x'));
$t('order accepted: '.$err($r), !empty($r['success'])); $o=wc_get_order($r['data']['order_id']??0); if(!$o) exit("no order\n");
$n=$o->get_customer_note(); echo "NOTE: $n\n";
$t('note saved', strpos($n,'ZQNOTE')===0 && strpos($n,'Salaam')!==false && strpos($n,'theek')!==false);
$t('HTML stripped', !preg_match('/[<>]|script|alert/',$n)); $t('links stripped', !preg_match('/evil|bad\.com|foo\.com|http|www/',$n));
$t('total 4800', (float)$o->get_total()===4800.0); $t('on-hold', $o->has_status('on-hold'));
$t('is kaffarah order', daan_kf_is_order($o)); $t('qty 2', daan_kf_qty($o)===2); $t('one line 6812, no fee', count($o->get_items())===1 && !$o->get_items('fee'));
$t('cause', $o->get_meta('_daan_donation_cause')==='Kaffarah (Qasam)' && daan_mis_cause($o)==='Kaffarah (Qasam)');
$li=current($o->get_items()); $t('line cause', $li->get_meta('Cause')==='Kaffarah (Qasam)' && $li->get_name()==='Kaffarah (Qasam)');
$t('MIS qty 2', daan_mis_qty($o)===2);
$t('planned Sunday saved', $o->get_meta('_kf_sunday')===daan_kf_due_sunday($o->get_date_created()->getTimestamp()));
$t('monthly forced to one-time', $o->get_meta('_daan_donation_frequency')==='one-time');
$t('terms stamped', $o->get_meta('_daan_terms_agreed')==='yes' && $o->get_meta('_daan_kf_terms_agreed')==='yes');
$t('attribution', $o->get_meta('_wc_order_attribution_utm_source')==='google');
$t('D-095a test marked + excluded', $o->get_meta('_daan_test_order')==='yes' && daan_mis_is_test($o));
$t('UPI method', $o->get_payment_method()==='upq_manual_qr' && $o->get_billing_country()==='IN');
$donor=0;$staff=0;$sun=0; $dt=daan_kf_date_text($o->get_meta('_kf_sunday'));
foreach($mails as $m){ $to=implode(',',(array)$m['to']); $has=strpos($m['message'],'ZQNOTE')!==false; $s=strpos($m['message'],$dt)!==false; $h=is_array($m['headers'])?implode(' ',$m['headers']):$m['headers']; echo 'MAIL "'.$m['subject'].'" note='.($has?1:0).' sunday='.($s?1:0).' bcc='.(stripos($h,'bcc')!==false?1:0)."\n"; }
$em=WC()->mailer()->get_emails(); foreach(array('WC_Email_Customer_On_Hold_Order'=>'donor','WC_Email_New_Order'=>'staff','WC_Email_Customer_Completed_Order'=>'donor completed') as $k=>$l){ if(empty($em[$k])) continue; $em[$k]->object=$o; $h=$em[$k]->get_content_html(); $t("$l mail shows note once", substr_count($h,'ZQNOTE')===1); echo "   $k enabled=".$em[$k]->is_enabled()."\n"; if($l==='donor'){ foreach(array($dt,'40 meals','kaffarah-terms') as $q) echo "   $q: ".substr_count($h,$q)."\n"; preg_match_all('/.{0,60}fidy.{0,40}/i',$h,$fm); echo '   fidy: '.implode(' | ',$fm[0])."\n"; } if($l==='donor') $t('donor mail: Sunday, 40 meals, terms', strpos($h,$dt)!==false && strpos($h,'40 meals')!==false && strpos($h,'kaffarah-terms')!==false && stripos(wp_strip_all_tags($h),'fidy')===false); }
// export row
ob_start(); $row=''; if(function_exists('daan_ot_csv_cell')){ $src=file_get_contents(WP_PLUGIN_DIR.'/daan-order-tools/daan-order-tools.php'); $t('export blanks the kaffarah note', strpos($src,"daan_kf_is_order( \$order ) ? '' : \$order->get_customer_note()")!==false);} ob_end_flush();
// Telegram: every text the alerts plugin builds
if(function_exists('daan_al_unpaid')) { daan_al_unpaid($o->get_id()); }
$tg[]=wp_json_encode(daan_al_card($o),JSON_UNESCAPED_UNICODE); $tg[]=wp_json_encode(daan_al_sheet_row($o),JSON_UNESCAPED_UNICODE); $tg[]=(string)daan_al_unpaid_wa_url($o); echo 'WA: '.urldecode(end($tg))."\n";
$c=daan_kf_sat_text($o->get_meta('_kf_sunday'), array('paid'=>array($o),'unpaid'=>array(),'n'=>2)); echo "SAT: ".str_replace("\n",' / ',$c)."\n";
$t('Saturday count: 2 kaffarah, 20 people, 40 diet', strpos($c,'(2 kaffarah) = 20 log, 40 diet')!==false);
echo 'telegram/google calls: '.count($tg)."\n"; $t('note never in Telegram/Google/count', strpos(implode(' ',$tg).$c.wp_json_encode(daan_al_cause($o)),'ZQNOTE')===false);
$t('no customer_note in alerts/mis code', !preg_match('/customer_note/', file_get_contents(WP_PLUGIN_DIR.'/daan-alerts/daan-alerts.php').file_get_contents(WP_PLUGIN_DIR.'/daan-order-tools/mis.php')));
// 300 limit
$r=kf_post(array('donor_note'=>str_repeat('क',350))); $x=wc_get_order($r['data']['order_id']??0); $t('note 350 cut to 300', $x && mb_strlen($x->get_customer_note(),'UTF-8')===300);
$r=kf_post(array()); $x=wc_get_order($r['data']['order_id']??0); $t('no note: order fine, empty note', $x && $x->get_customer_note()==='' && (float)$x->get_total()===2400.0);
$t('note cleaner: normal text kept', daan_kf_clean_note("Please call at 5 p.m. My email a.b@gmail.com\nShukriya 3 < 5")!=='' && strpos(daan_kf_clean_note('a.b@gmail.com call at 5 p.m.'),'a.b@gmail.com call at 5 p.m.')===0);
// tamper
$max=daan_kit_max_qty('kaffarah');
foreach(array('amount too low'=>array('qty'=>'2','amount'=>'2400'),'amount 1'=>array('amount'=>'1'),'qty 0'=>array('qty'=>'0'),'qty -1'=>array('qty'=>'-1','amount'=>'2400'),'qty missing'=>array('qty'=>''),'qty over max'=>array('qty'=>(string)($max+1),'amount'=>(string)(($max+1)*2400)),
 'mix amount (+60 meal)'=>array('amount'=>'2460'),'mixed cause'=>array('cause'=>'Kaffarah (Qasam), Community Kitchen'),'old cause'=>array('cause'=>'Fidyah & Kaffarah'),'no terms'=>array('terms_agreed'=>''),'PIN/state'=>array('pincode'=>'110001'),'mobile'=>array('phone'=>'5999999999')) as $k=>$x){ $m=$err(kf_post($x)); $t("rejected: $k -> $m", $m!=='ACCEPTED'); }
$r=kf_post(array('cause'=>'Community Kitchen','qty'=>'2','amount'=>(string)(2*daan_meal_price()),'donor_note'=>'ZQNOTE')); $x=wc_get_order($r['data']['order_id']??0); $t('other cause still works, note ignored, not kaffarah', $x && $x->get_customer_note()==='' && !daan_kf_is_order($x));
// general list
$t('not in general cause lists', !preg_grep('/kaffar/i',array_merge(daan_donate_form_causes(),daan_donation_causes(),array_keys(daan_fixed_causes()))));
// Step N with an order made by our form
$tz=new DateTimeZone('Asia/Kolkata'); $now=new DateTimeImmutable('now',$tz); $w=(int)$now->format('w'); $ls=$now->setTime(0,0)->modify('-'.($w===0?7:$w).' days'); $ymd=$ls->format('Y-m-d');
if(get_option('daan_kf_done_'.$ymd)===false){
 define('DAAN_KF_TEST_COUNT',true); $o=wc_get_order($o->get_id()); $o->set_date_created($ls->modify('-2 days')->setTime(23,0)->getTimestamp()); $o->save(); $o->update_status('completed','test paid'); $o=wc_get_order($o->get_id()); $o->set_date_completed($ls->modify('-1 day')->setTime(13,0)->getTimestamp()); $o->delete_meta_data('_kf_sunday'); $o->save(); do_action('woocommerce_order_status_completed',$o->get_id(),$o); $o=wc_get_order($o->get_id());
 $t('own-form order lands on its Sunday', $o->get_meta('_kf_sunday')===$ymd);
 $only=array_diff(array_map(function($z){return $z->get_id();}, daan_kf_open_batches()[$ymd]??array()), array($o->get_id())); $t('batch holds only the test order', !$only);
 if(!$only){ $m0=count($mails); $t('no mail before the button', daan_kf_run_9pm()===0); update_option('daan_kf_done_'.$ymd,array('given'=>$ymd,'by'=>0,'at'=>time()),false); $s=daan_kf_run_9pm(); $t('one "ada ho gaya" after the button', $s===1); $tx=''; foreach(array_slice($mails,$m0) as $m) $tx.=$m['message']; $t('its text: 20 people, 40 diet, no note', strpos($tx,'20 zaroorat-mand')!==false && strpos($tx,'40 diet')!==false && strpos($tx,'ZQNOTE')===false); delete_option('daan_kf_done_'.$ymd); delete_option('daan_kf_last_9pm'); }
} else echo "SKIP Step N: real button state exists for $ymd\n";
// safety net
$t('donate url', daan_kf_donate_url(3)===home_url('/donate/?cause=kaffarah&qty=3')); $t('url clamps', daan_kf_donate_url(99999)===home_url('/donate/?cause=kaffarah&qty='.$max) && strpos(daan_kf_donate_url(-4),'qty=1')!==false);
$t('add to cart blocked', false===apply_filters('woocommerce_add_to_cart_validation',true,6812,1)); $t('other cause add to cart ok', true===apply_filters('woocommerce_add_to_cart_validation',true,5925,1));
echo 'orders: '.implode(',',$made)."\n"; foreach($made as $id){ if(function_exists('as_unschedule_action')){ as_unschedule_action('daan_al_unpaid',array((int)$id,1),'daan-alerts'); } wc_get_order($id)->delete(false); }
delete_transient('daan_order_rl_'.md5($_SERVER['REMOTE_ADDR']));
echo 'mails blocked: '.count($mails)."\nRESULT $ok ok, $bad failed\n";
