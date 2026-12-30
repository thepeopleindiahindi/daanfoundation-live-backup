<?php
define('DAAN_KF_TEST', true); define('DAAN_KF_TEST_COUNT', true);
$mails=array(); add_filter('pre_wp_mail', function($r,$a) use(&$mails){ $mails[]=$a; return true; }, 0, 2);
$http=0; add_filter('pre_http_request', function($p,$a,$u) use(&$http){ if(preg_match('#telegram|google#',$u)){ $http++; return array('body'=>'{"ok":true,"result":{"message_id":1}}','response'=>array('code'=>200),'headers'=>array(),'cookies'=>array()); } return $p; }, 0, 3);
$ok=0;$bad=0; $t=function($name,$cond) use(&$ok,&$bad){ if($cond){$ok++;} else {$bad++; echo "FAIL: $name\n";} };
$ist=function($s){ return (new DateTimeImmutable($s, new DateTimeZone('Asia/Kolkata')))->getTimestamp(); };
// Sunday rules (Jan 2027: Fri 1, Sat 2, Sun 3, Mon 4, Sun 10)
$t('Fri 23:59 -> Sun 3', daan_kf_due_sunday($ist('2027-01-01 23:59'))==='2027-01-03');
$t('Sat 00:01 -> Sun 10', daan_kf_due_sunday($ist('2027-01-02 00:01'))==='2027-01-10');
$t('Mon -> Sun 10', daan_kf_due_sunday($ist('2027-01-04 10:00'))==='2027-01-10');
$t('Sun order -> next Sun', daan_kf_due_sunday($ist('2027-01-03 09:00'))==='2027-01-10');
$t('Fri order, paid Sat 23:00 -> Sun 3', daan_kf_due_sunday($ist('2027-01-01 20:00'),$ist('2027-01-02 23:00'))==='2027-01-03');
$t('Fri order, paid Sun 3 -> Sun 10', daan_kf_due_sunday($ist('2027-01-01 20:00'),$ist('2027-01-03 08:00'))==='2027-01-10');
$t('Thu order paid Mon -> Sun 10', daan_kf_due_sunday($ist('2026-12-31 20:00'),$ist('2027-01-04 08:00'))==='2027-01-10');
// price / kit
$t('kit type', daan_kit_type(6812)==='kaffarah');
$t('unit 2400', (int)daan_kit_unit_price('kaffarah')===2400);
$t('product price 2400', (float)wc_get_product(6812)->get_price()==2400.0);
$t('name', wc_get_product(6812)->get_name()==='Kaffarah (Qasam)');
$t('purchasable', wc_get_product(6812)->is_purchasable());
$t('not d048 closed', !daan_d048_is_closed(6812));
$t('5922 still fk', daan_fk_is_product(5922));
// search
foreach(array('kaffara','Qasam ka kaffara kitna hai','KAFFĀRAH','कसम तोड़ने का कफ्फारा','क़सम','قسم توڑ دی','کفارہ','kaffarath kerala','broke my oath','kasam-todne') as $q) $t("search hit: $q", daan_kf_search_match($q));
foreach(array('ration kit','fidya','community kitchen','donate','قسم','winter blanket','zakat') as $q) $t("search miss: $q", !daan_kf_search_match($q));
// orders
function kf_mk($qty,$created,$paid=null){ $o=wc_create_order(); $o->add_product(wc_get_product(6812),$qty); $o->set_address(array('first_name'=>'TEST','last_name'=>'KF','email'=>get_option('admin_email'),'phone'=>'9999999999','country'=>'IN','state'=>'UP','postcode'=>'244221','city'=>'Amroha','address_1'=>'Test'),'billing');
 $o->set_payment_method('upq_manual_qr'); $o->update_meta_data('_daan_kit_type','kaffarah'); $o->update_meta_data('_daan_donation_cause','Kaffarah (Qasam)'); $o->calculate_totals(); $o->set_date_created($created); $o->save(); $o->update_status('on-hold','E-1225-B Part 3 test');
 if($paid){ $o->update_status('completed','test paid'); $o=wc_get_order($o->get_id()); $o->set_date_completed($paid); $o->set_date_paid($paid); $o->delete_meta_data('_kf_sunday'); $o->save(); do_action('woocommerce_order_status_completed',$o->get_id(),$o); } return wc_get_order($o->get_id()); }
// Test dates relative to the last Sunday (so batches are "due")
$tz=new DateTimeZone('Asia/Kolkata'); $now=new DateTimeImmutable('now',$tz); $w=(int)$now->format('w');
$lastSun=$now->setTime(0,0)->modify('-'.($w===0?7:$w).' days'); // the most recent past Sunday
$fri=$lastSun->modify('-2 days')->setTime(22,0); $sat=$lastSun->modify('-1 day')->setTime(12,0);
$a=kf_mk(2,$fri->getTimestamp(),$sat->setTime(13,0)->getTimestamp());
$b=kf_mk(1,$sat->getTimestamp(),$sat->setTime(14,0)->getTimestamp());
$t('qty2 total 4800', (float)$a->get_total()==4800.0);
$t('Friday order -> last Sunday', daan_kf_order_sunday($a)===$lastSun->format('Y-m-d'));
$t('Saturday order -> Sunday after', daan_kf_order_sunday($b)===$lastSun->modify('+7 days')->format('Y-m-d'));
$t('saved meta', $a->get_meta('_kf_sunday')===$lastSun->format('Y-m-d'));
$t('exec scope excluded', !daan_ot_exec_scope($a)['causes']);
$t('upd kind none', daan_upd_kind($a)==='none');
$m0=count($mails); $h0=$http;
// no button -> nothing sent, alert sent
$sent=daan_kf_run_9pm(); $t('9pm no button: 0 sent', $sent===0 && !wc_get_order($a->get_id())->get_meta('_kf_delivered_on'));
$al=daan_kf_run_830pm(); $t('830 alert raised', $al>=1 && $http>$h0);
// press button for last Sunday
update_option('daan_kf_done_'.$lastSun->format('Y-m-d'), array('given'=>$lastSun->format('Y-m-d'),'by'=>0,'at'=>time()), false);
$m1=count($mails); $sent=daan_kf_run_9pm();
$a2=wc_get_order($a->get_id()); $b2=wc_get_order($b->get_id());
$t('9pm after button: A sent', $a2->get_meta('_kf_delivered_on')===$lastSun->format('Y-m-d'));
$t('B (next Sunday) not sent', !$b2->get_meta('_kf_delivered_on'));
$donor=array_values(array_filter(array_slice($mails,$m1), function($m){ return strpos($m['subject'],'Your kaffarah has been given')!==false && strpos($m['subject'],'[Copy]')===false; }));
$t('one donor mail', count($donor)===1);
if($donor){ $txt=wp_strip_all_tags($donor[0]['message']); $t('20 people / 40 meals', strpos($txt,'20 people in need')!==false && strpos($txt,'(40 meals')!==false); echo "MAIL: ".$donor[0]['subject']."\n".preg_replace('/\s+/',' ',$txt)."\n"; }
$t('second run sends nothing', daan_kf_run_9pm()===0);
// order mail block
ob_start(); do_action('woocommerce_email_before_order_table',$b2,false,false,null); $blk=ob_get_clean();
$t('order mail block', strpos($blk,'2,400')!==false && strpos($blk,'kaffarah-terms')!==false && stripos($blk,'fidy')===false);
echo "BLOCK: ".preg_replace('/\s+/',' ',wp_strip_all_tags($blk))."\n";
// tamper: line with wrong subtotal
$o=new WC_Order(); $it=new WC_Order_Item_Product(); $it->set_product(wc_get_product(6812)); $it->set_quantity(1); $it->set_subtotal(100); $it->set_total(100); $o->add_item($it);
$thrown=false; try{ do_action('woocommerce_checkout_create_order',$o,array()); }catch(Exception $e){ $thrown=strpos($e->getMessage(),'2,400')!==false; echo "tamper msg: ".$e->getMessage()."\n"; } $t('tampered rejected',$thrown);
// mix
$o=new WC_Order(); $it=new WC_Order_Item_Product(); $it->set_product(wc_get_product(6812)); $it->set_quantity(1); $it->set_subtotal(2400); $o->add_item($it); $it2=new WC_Order_Item_Product(); $it2->set_product(wc_get_product(5925)); $it2->set_quantity(1); $it2->set_subtotal(60); $o->add_item($it2);
$thrown=false; try{ do_action('woocommerce_checkout_create_order',$o,array()); }catch(Exception $e){ $thrown=strpos($e->getMessage(),'separate donation')!==false; echo "mix msg: ".$e->getMessage()."\n"; } $t('mixed rejected',$thrown);
$o=new WC_Order(); $it=new WC_Order_Item_Product(); $it->set_product(wc_get_product(6812)); $it->set_quantity(2); $it->set_subtotal(4800); $o->add_item($it);
$okc=true; try{ do_action('woocommerce_checkout_create_order',$o,array()); }catch(Exception $e){ $okc=false; echo "clean order threw: ".$e->getMessage()."\n"; } $t('clean kaffarah order passes',$okc);
echo "orders: ".$a->get_id().",".$b->get_id()."\n";
// cleanup
delete_option('daan_kf_done_'.$lastSun->format('Y-m-d')); delete_option('daan_kf_last_9pm');
foreach(array($a->get_id(),$b->get_id()) as $id){ wc_get_order($id)->delete(false); }
echo "mails blocked: ".count($mails).", http blocked: $http\nRESULT $ok ok, $bad failed\n";
