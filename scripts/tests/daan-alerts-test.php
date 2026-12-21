<?php // stub test: no WordPress, no network, no database
error_reporting(E_ALL);
define('ABSPATH','/');define('MINUTE_IN_SECONDS',60);define('DAY_IN_SECONDS',86400);
define('DAAN_SHEET_URL','https://script.google.com/x');define('DAAN_SHEET_SECRET','SSECRET');define('DAAN_TG_BOT_TOKEN','TTOKEN');define('DAAN_UPD_STEP_META','_rk_');define('DAAN_UPD_PAUSE_META','_pause');
$G=['opt'=>[],'tr'=>[],'act'=>[],'tg'=>[],'sheet'=>[],'as'=>[],'mail'=>[],'orders'=>[],'tgfail'=>0,'sheetfail'=>0,'member'=>'member','route'=>null,'mid'=>100,'ran'=>[],'migrate'=>0,'gone'=>0];
function remove_action($h,$f,$p=10){global $G;$G['act'][$h]=array_values(array_filter($G['act'][$h]??[],fn($x)=>$x[0]!==$f));}
function is_email($e){return str_contains($e,'@');}
function daan_receipt_url($o){return 'https://daanfoundation.in/?receipt='.$o->id.'&key=wc_order_K'.$o->id;}
class ML{public $id='customer_completed_order';public $on=true;public $ok=true;public $boom=false;public $sent=[];function is_enabled(){return $this->on;}function trigger($id,$o){if($this->boom)throw new Exception('x');$this->sent[]=$id;fire('woocommerce_email_sent',$this->ok,$this->id,$this);}}
class ML2 extends ML{public $id='customer_on_hold_order';}
$ML=new ML;$ML2=new ML2;
function WC(){return new class{function mailer(){return $this;}function get_emails(){global $ML,$ML2;return [$ML2,$ML];}};}
function add_action($h,$f,$p=10,$n=1){global $G;$G['act'][$h][]=[$f,$n];}
function register_activation_hook(...$a){} function register_deactivation_hook(...$a){}
function fire($h,...$a){global $G;foreach($G['act'][$h]??[] as [$f,$n])$f(...array_slice($a,0,$n));}
function get_option($k,$d=false){global $G;return $G['opt'][$k]??$d;}
function update_option($k,$v){global $G;$G['opt'][$k]=$v;}
function delete_option($k){global $G;unset($G['opt'][$k]);}
function get_transient($k){global $G;return $G['tr'][$k]??false;}
function set_transient($k,$v,$t){global $G;if(!str_starts_with($k,'daan_al_m_'))$G['tr'][$k]=$v;}
function wp_salt($x){return 'salt';}
function number_format_i18n($n,$d=0){return number_format($n,$d);}
function wp_date($f,$t=null){return date($f,$t??time());}
function wp_json_encode($x){return json_encode($x);}
function wp_parse_url($u,$c){return parse_url($u,$c)?:null;}
function is_wp_error($r){return $r===null;}
function sanitize_text_field($s){return strip_tags($s);}
function absint($n){return abs((int)$n);}
function nocache_headers(){}
function wp_mail(...$a){global $G;$G['mail'][]=$a;return true;}
function as_schedule_single_action($t,$h,$a,$g){global $G;$G['as'][]=$a;}
function register_rest_route($n,$r,$a){global $G;$G['route']=$a;}
class WP_REST_Response{function __construct(public $d,public $c){}}
function wp_remote_retrieve_header($r,$h){return $r['loc']??'';}
function wp_remote_retrieve_body($r){return $r['body'];}
function wp_remote_retrieve_response_code($r){return $r['code'];}
function wp_remote_get($u,$a){return ['code'=>200,'body'=>'ok'];}
function wp_remote_post($u,$a){
	global $G;$b=json_decode($a['body'],true);
	if(str_contains($u,'telegram')){
		$m=basename($u);
		if($G['tgfail'])return null;
		if($G['migrate']&&($b['chat_id']??'')==='-1')return ['code'=>400,'body'=>json_encode(['ok'=>false,'parameters'=>['migrate_to_chat_id'=>-1002]])];
		if($G['gone']&&$m==='editMessageText')return ['code'=>400,'body'=>json_encode(['ok'=>false,'description'=>'Bad Request: message to edit not found'])];
		$G['tg'][]=[$m,$b];
		$r=$m==='getChatMember'?['status'=>$G['member']]:($m==='sendMessage'?['message_id'=>++$G['mid']]:true);
		return ['code'=>200,'body'=>json_encode(['ok'=>true,'result'=>$r])];
	}
	if($G['sheetfail'])return ['code'=>200,'body'=>'forbidden'];
	$G['sheet'][]=$b;return ['code'=>302,'body'=>'','loc'=>'https://script.googleusercontent.com/e'];
}
class DB{public $prefix='wp_';function prepare($q,...$a){return $q;}function get_var($q){return 1;}} $wpdb=new DB;
class DT{function __construct(public $t){}function getTimestamp(){return $this->t;}}
class IT{function __construct(public $n,public $ty,public $q=1,public $m=0){}function get_name(){return $this->n;}function get_type(){return $this->ty;}function get_quantity(){return $this->q;}function get_meta($k){return $this->m;}}
class WC_Order{
	public $m=[];public $notes=[];
	function __construct(public $id,public $st,public $items,public $total,public $fn='Asha <b>',public $ph='+91 98765-43210',public $t=0){global $G;$this->t=$this->t?:time();$G['orders'][$id]=$this;}
	function get_id(){return $this->id;} function get_order_number(){return (string)$this->id;} function get_type(){return 'shop_order';}
	function get_status(){return $this->st;} function has_status($s){return $this->st===$s;} function get_date_created(){return new DT($this->t);}
	function get_billing_first_name(){return $this->fn;} function get_billing_last_name(){return 'Rao';} function get_billing_phone(){return $this->ph;} function get_billing_email(){return 'a@example.com';}
	function get_total(){return $this->total;} function get_payment_method_title(){return 'UPI';} function get_items($x){return $this->items;}
	function get_meta($k){return $this->m[$k]??'';} function update_meta_data($k,$v){$this->m[$k]=$v;} function delete_meta_data($k){unset($this->m[$k]);} function save_meta_data(){} function add_order_note($n){$this->notes[]=$n;}
}
function wc_get_order($id){global $G;return $G['orders'][$id]??false;}
function wc_get_orders($a){global $G;return array_values(array_filter($G['orders'],fn($o)=>in_array('wc-'.$o->st,$a['status'])&&$o->t>=(int)substr($a['date_created'],2)));}
function upq_actions_allowed($o,$c=''){return $o->st!=='on-hold'?[]:($c==='warning'?['pay_ok','pay_no','cancel']:['pay_ok','pay_no']);}
function upq_already_text($o){return 'Already done';}
function upq_run_action($o,$a,$v){
	global $G;$G['ran'][]=$a;$o->m['_upq_last_action']=['by'=>$v,'at'=>time()];
	if($a==='pay_ok')$o->st='completed';elseif($a==='pay_no')$o->m['_upq_pay_not_received_at']=time();else $o->st='cancelled';
	fire('woocommerce_order_status_changed',$o->id,'x','y');fire('upq_state_changed',$o,$a,$v);return [true,'ok '.$a,'done'];
}
function daan_upd_is_winter($o){return str_contains($o->items[0]->n,'Lihaf');}
require $argv[1];

$bad=0;$n=0;
function ok($t,$x){global $bad,$n;$n++;if(!$x)$bad++;echo $x?'ok   ':'FAIL ',$t,"\n";}
function btn($rows,$txt){foreach($rows as $r)foreach($r as $b)if(str_contains($b['text'],$txt))return $b;return null;}
function last($m){global $G;for($i=count($G['tg'])-1;$i>=0;$i--)if($G['tg'][$i][0]===$m)return $G['tg'][$i][1];return null;}
function kb($m){return last($m)['reply_markup']['inline_keyboard'];}
function cnt($m){global $G;return count(array_filter($G['tg'],fn($x)=>$x[0]===$m));}
function press($data,$chat='-1',$mid=101){daan_al_update(['callback_query'=>['id'=>'9','data'=>$data,'from'=>['id'=>5,'first_name'=>'Ali'],'message'=>['message_id'=>$mid,'chat'=>['id'=>$chat]]]]);fire('shutdown');return last('answerCallbackQuery')['text'];}
$msg=fn($t,$c='-1',$ty='group')=>daan_al_update(['message'=>['text'=>$t,'chat'=>['id'=>$c,'type'=>$ty]]]);
update_option('daan_al_since',time()-86400*10);

$msg('/start');ok('/start outside the window ignored',!get_option('daan_al_chat'));
update_option('daan_al_window',time()+60);$msg('/start','7','private');ok('private chat refused',!get_option('daan_al_chat'));
$msg('/start@x_bot');ok('group stored, window closed',get_option('daan_al_chat')==='-1'&&!get_option('daan_al_window'));
$k=count($G['tg']);$msg('/pending','-99');ok('other group ignored',count($G['tg'])===$k);
$G['tg']=[];$G['mid']=100;

$o=new WC_Order(1,'on-hold',[new IT('Donation — Community Kitchen','fee',1,10)],600.0);$o->m['_pan']='ABCDE1234F';
fire('woocommerce_order_status_on-hold',1);fire('woocommerce_order_status_changed',1,'pending','on-hold');fire('shutdown');fire('woocommerce_order_status_on-hold',1);fire('shutdown');
ok('exactly one message and one row',cnt('sendMessage')===1&&count($G['sheet'])===1&&cnt('editMessageText')===0);
$c=last('sendMessage');$kb=kb('sendMessage');echo $c['text'],"\n",rawurldecode(btn($kb,'WhatsApp')['url']),"\n";
ok('two buttons, no cancel yet',btn($kb,'✅ Payment received')&&btn($kb,'Not received')&&!btn($kb,'Cancel'));
ok('html escaped',str_contains($c['text'],'Asha &lt;b&gt;'));
$all=json_encode($G['tg']);ok('no PAN or e-mail in Telegram',!str_contains($all,'ABCDE')&&!str_contains($all,'example.com'));
ok('no PAN in the sheet',!str_contains(json_encode($G['sheet']),'ABCDE'));
ok('button data within 64 bytes',strlen(str_replace('1.K','12345678.K',btn($kb,'✅ Payment received')['callback_data']))<=64);
ok('sheet row',$G['sheet'][0]['status']==='Payment pending'&&$G['sheet'][0]['cause']==='Community Kitchen (10 meals)'&&$G['sheet'][0]['amount']==='₹600');

$K=btn($kb,'✅ Payment received')['callback_data'];$N=btn($kb,'Not received')['callback_data'];
ok('other chat refused',str_contains(press($K,'-5'),'no longer valid')&&$o->st==='on-hold');
ok('changed data refused',str_contains(press(preg_replace('/^1/','2',$K)),'no longer valid'));
$G['member']='left';ok('person who left refused',str_contains(press($K),'Only members')&&$o->st==='on-hold');$G['member']='member';
press($K);$e=last('editMessageText');ok('asks first, nothing changed',$o->st==='on-hold'&&!$G['ran']&&str_contains($e['text'],'❓')&&btn(kb('editMessageText'),'Yes')&&btn(kb('editMessageText'),'Back'));
press(btn(kb('editMessageText'),'Back')['callback_data']);ok('back restores the buttons',(bool)btn(kb('editMessageText'),'Not received'));
press($N);press(btn(kb('editMessageText'),'Yes')['callback_data']);$e=last('editMessageText');
ok('not received: message and sheet',str_contains($e['text'],'Payment not received')&&str_contains($e['text'],'Telegram, Ali')&&end($G['sheet'])['status']==='Payment not received');
ok('no second "not received"',!btn(kb('editMessageText'),'Not received')&&(bool)btn(kb('editMessageText'),'✅ Payment received'));
ok('WhatsApp text follows the state',str_contains(rawurldecode(btn(kb('editMessageText'),'WhatsApp')['url']),'have not received the payment yet')&&str_contains(rawurldecode(btn(kb('editMessageText'),'WhatsApp')['url']),'Community Kitchen'));
press($K);$yes=btn(kb('editMessageText'),'Yes')['callback_data'];press($yes);$e=last('editMessageText');
echo rawurldecode(btn(kb('editMessageText'),'WhatsApp: Payment received')['url']??''),"\n";ok('WhatsApp text for received',str_contains(rawurldecode(btn(kb('editMessageText'),'WhatsApp: Payment received')['url']??''),'₹600 for Community Kitchen'));ok('received: message and sheet',$o->st==='completed'&&str_contains($e['text'],'✅')&&!btn(kb('editMessageText'),'✅ Payment received')&&end($G['sheet'])['status']==='Payment received');
$r=count($G['ran']);ok('second press changes nothing',press($yes)==='Already done'&&count($G['ran'])===$r);
$p='1.k.'.(time()-5);ok('expired button refused',str_contains(press($p.'.'.daan_al_sig($p)),'no longer valid'));

$o2=new WC_Order(2,'on-hold',[new IT('Ration Kit','line_item',2)],3072.5,'Ravi','123');$o2->m['_upq_hold_since']=time()-86400*8;$cd=daan_al_card($o2);
ok('cancel after 7 days; no WhatsApp for a bad number',btn($cd['rows'],'Cancel')&&!btn($cd['rows'],'WhatsApp')&&str_contains($cd['text'],'Ration Kit × 2')&&str_contains($cd['text'],'₹3,072.50'));
$o3=new WC_Order(3,'on-hold',[new IT('X','fee')],10);$p='3.c.'.(time()+500);ok('early cancel refused',press($p.'.'.daan_al_sig($p),'-1',900)==='Already done'&&$o3->st==='on-hold');

$o4=new WC_Order(4,'completed',[new IT('Lihaf Daan','line_item')],450);$h=btn(daan_al_card($o4)['rows'],'Hold');ok('lihaf has the hold button',(bool)$h);
press($h['callback_data'],'-1',901);ok('hold set',!empty($o4->m['_pause'])&&btn(daan_al_card($o4)['rows'],'Resume'));
press(btn(daan_al_card($o4)['rows'],'Resume')['callback_data'],'-1',901);ok('hold removed',empty($o4->m['_pause']));
$o4->m['_rk_3']=1;ok('no hold after the delivered mail',!btn(daan_al_card($o4)['rows'],'Hold'));

$old=new WC_Order(5,'on-hold',[new IT('X','fee')],10,'Old','9',time()-86400*30);$a=count($G['tg']);$s=count($G['sheet']);daan_al_sync(5);ok('older donation untouched',count($G['tg'])===$a&&count($G['sheet'])===$s);

$o6=new WC_Order(6,'on-hold',[new IT('X','fee')],10);$G['tgfail']=$G['sheetfail']=1;daan_al_sync(6);ok('failure queues a retry, no alert yet',$G['as']===[[6,2]]&&!$G['mail']);
daan_al_sync(6,3);daan_al_sync(6,3);ok('one alert per part per day',count($G['mail'])===2);
ok('no secret or donor in the alert',!preg_match('/TTOKEN|SSECRET|WHOOK|Asha/',json_encode($G['mail'])));
$G['tgfail']=$G['sheetfail']=0;$a=cnt('sendMessage');daan_al_sync(6);daan_al_sync(6);ok('later success sends once',cnt('sendMessage')===$a+1);
$G['gone']=1;$o6->m['_upq_pay_not_received_at']=1;$a=cnt('sendMessage');daan_al_sync(6);daan_al_sync(6);ok('deleted message does not come back',cnt('sendMessage')===$a);$G['gone']=0;

$G['migrate']=1;daan_al_say('x');ok('supergroup id followed',get_option('daan_al_chat')==='-1002');update_option('daan_al_chat','-1');$G['migrate']=0;
$msg('/pending');ok('pending list without old ones',str_contains(last('sendMessage')['text'],'waiting')&&!btn(kb('sendMessage'),'#5'));
press(btn(kb('sendMessage'),'#2')['callback_data']);ok('open from the list',str_contains(last('sendMessage')['text'],'Donation #2'));
$msg('/today');echo last('sendMessage')['text'],"\n";
$msg('/order 5');ok('old donation not opened',str_contains(last('sendMessage')['text'],'not found'));
$a=cnt('sendMessage');fire('daan_pending_digest');ok('daily summary',cnt('sendMessage')===$a+1);
fire('rest_api_init');$req=fn($h)=>new class($h){function __construct(public $h){}function get_header($x){return $this->h;}};$pc=$G['route']['permission_callback'];
ok('webhook secret',!$pc($req(null))&&!$pc($req('x'))&&$pc($req(daan_al_hook_secret())));
define('T_PH','TOKEN-YAHAN');ok('placeholder counts as missing',daan_al_const('T_PH')===''&&daan_al_const('NOPE')===''&&daan_al_const('DAAN_TG_BOT_TOKEN')==='TTOKEN');
// 1.1.0: receipt link in the WhatsApp text, "Send receipt again"
$wt=fn($o)=>rawurldecode(btn(daan_al_card($o)['rows'],'WhatsApp')['url']??'');
$q=new WC_Order(20,'on-hold',[new IT('Donation — Community Kitchen','fee',1,10)],600.0);$q->m['_pan']='ABCDE1234F';
ok('pending: text unchanged, no receipt link, no button',str_contains($wt($q),'We are checking your payment and will confirm soon.')&&!str_contains($wt($q),'receipt')&&!btn(daan_al_card($q)['rows'],'Send receipt'));
$q->m['_upq_pay_not_received_at']=1;ok('not received: text unchanged, no receipt link, no button',str_contains($wt($q),'please send us the payment screenshot or UTR here.')&&!str_contains($wt($q),'receipt')&&!btn(daan_al_card($q)['rows'],'Send receipt'));unset($q->m['_upq_pay_not_received_at']);
$p='20.s.'.(time()+500);$early=$p.'.'.daan_al_sig($p);ok('signed receipt button on an unpaid donation sends nothing',str_contains(press($early,'-1',920),'Not sent')&&!$ML->sent&&$q->st==='on-hold');
$q->st='cancelled';ok('cancelled: no button',!btn(daan_al_card($q)['rows'],'Send receipt')&&!$wt($q));
$q->st='completed';echo $wt($q),"\n";
ok('received: receipt link and the new text',str_contains($wt($q),"Your receipt: https://daanfoundation.in/?receipt=20&key=wc_order_K20\nWe have also sent it to your email.")&&!str_contains($wt($q),'has been sent to your email'));
$cd=daan_al_card($q);$S=btn($cd['rows'],'Send receipt again');ok('received: button there, within 64 bytes',$S&&strlen(str_replace('20.S','12345678.S',$S['callback_data']))<=64);
ok('card text without PAN, e-mail, receipt key',!preg_match('/ABCDE|example\.com|wc_order|receipt=/',$cd['text']));
ok('receipt: other chat refused',str_contains(press($S['callback_data'],'-5',920),'no longer valid'));
ok('receipt: changed data refused',str_contains(press(preg_replace('/^20/','4',$S['callback_data']),'-1',920),'no longer valid'));
$p='20.s.'.(time()-5);ok('receipt: expired button refused',str_contains(press($p.'.'.daan_al_sig($p),'-1',920),'no longer valid'));
$G['member']='left';ok('receipt: person who left refused',str_contains(press($S['callback_data'],'-1',920),'Only members'));$G['member']='member';
$ran=count($G['ran']);$meta=$q->m;press($S['callback_data'],'-1',920);$e=last('editMessageText');
ok('receipt: asks first, nothing sent',!$ML->sent&&str_contains($e['text'],'Are you sure?')&&btn(kb('editMessageText'),'Yes')&&btn(kb('editMessageText'),'Back'));
$Y=btn(kb('editMessageText'),'Yes')['callback_data'];$a=press($Y,'-1',920);
ok('receipt: sent once, only the completed mail',str_contains($a,'✅ Receipt sent again')&&$ML->sent===[20]&&!$ML2->sent);
ok('receipt: note says who',end($q->notes)==='Receipt e-mail sent again via Telegram, Ali.');
ok('receipt: status, timers and donor updates untouched',$q->st==='completed'&&count($G['ran'])===$ran&&!array_diff(array_keys($q->m),array_keys($meta),['_daan_al_msgs','_daan_al_sheet','_daan_al_receipt_at']));
ok('receipt: normal buttons are back',(bool)btn(kb('editMessageText'),'Send receipt again')&&!btn(kb('editMessageText'),'Yes'));
$k=count($q->notes);ok('receipt: second time within 10 minutes refused',str_contains(press($Y,'-1',920),'last 10 minutes')&&$ML->sent===[20]&&count($q->notes)===$k);
$q->m['_daan_al_receipt_at']=time()-601;$ML->ok=false;$a=press($Y,'-1',920);ok('receipt: failure is told and noted',str_contains($a,'❌ Failed')&&str_contains(end($q->notes),'could NOT be sent again via Telegram, Ali'));
$q->m['_daan_al_receipt_at']=0;$ML->ok=true;$ML->boom=true;ok('receipt: a crash in the mail counts as failed',str_contains(press($Y,'-1',920),'❌ Failed'));$ML->boom=false;
$q->m['_daan_al_receipt_at']=0;$ML->on=false;$k=count($ML->sent);ok('receipt: mail switched off is told',str_contains(press($Y,'-1',920),'Nothing was sent')&&count($ML->sent)===$k);$ML->on=true;
ok('receipt: listener removed',empty($G['act']['woocommerce_email_sent']));
echo "checks: $n, failed: $bad\n";
