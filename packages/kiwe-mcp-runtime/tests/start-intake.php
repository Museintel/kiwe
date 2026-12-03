<?php
declare(strict_types=1);

namespace DSA\Access {
 final class Continuity_App_Service {
  public function services_snapshot(): array { return [ 'recordMode'=>$GLOBALS['serviceMode'] ]; }
 }
}
namespace DSA\Onboarding {
 final class Context_Write_Coordinator {
  public static function run(callable $action) { return $action(); }
 }
 final class Design_Context_Profile_Service {
  public static function identity_fields(): array { return ['industrySector'=>['options'=>['food_beverage','other']]]; }
  public function save_identity_changes(array $changes,string $expected,int $actor): array {
   $GLOBALS['business']['identity'] = array_replace($GLOBALS['business']['identity'],$changes); ++$GLOBALS['businessWrites'];
   return $GLOBALS['business']['identity'];
  }
 }
}
namespace DSA\Apps {
 final class Runtime_Registry {
  public static function installed(string $id): bool { return $id==='mcp'; }
  public static function owner(string $id): string { return Runtime_Registry::class; }
  public static function enabled(): bool { return true; }
 }
 final class Store_App_Service { public static function enabled(): bool { return $GLOBALS['store']; } }
}
namespace DSA\MCP {
 final class Native_Provider { public static function controls_site(): bool { return $GLOBALS['owner']; } }
 final class Urls { public static function issuer(): string { return 'https://bakery.example.test'; } }
 final class Authoring_Service { public static function mutate(string $key,callable $action) { return $action(); } }
 final class Setup_Service {
  public function __construct(Operation_Registry $registry) {}
  public static function context_allowed(): bool { return $GLOBALS['context']; }
  public function read(array $args,array $paths): array {
   $area=$args['area']; $values=$GLOBALS['business'][$area]; $page=$args['page']??1;
   $hosted=[];
   foreach (array_intersect_key($values,array_flip($paths)) as $path=>$value) {
    $hosted[]=['path'=>$path,'needsNativeRead'=>false,'valueJson'=>\wp_json_encode($value)];
   }
   return ['expected'=>hash('sha256',serialize($values)),'hasMore'=>count($hosted)>$page*8,'fields'=>array_slice($hosted,($page-1)*8,8)];
  }
  public function prepare(string $kind,array $args): array { return ['nativeExpected'=>str_repeat('a',64)]; }
  public function apply(string $kind,array $args,string $expected): array {
   if ($kind==='context') {
    $area=$args['area'];
    if ($expected!==hash('sha256',serialize($GLOBALS['business'][$area]))) throw new \RuntimeException('native preimage');
    $GLOBALS['business'][$area][$args['field']]=json_decode($args['valueJson'],true);
    ++$GLOBALS['businessWrites']; return [];
   }
   ++$GLOBALS['serviceWrites'];
   $id=$GLOBALS['serviceMode'] ? 18 : 0;
   if ($id) $GLOBALS['statuses'][$id]='draft';
   return ['resultJson'=>\wp_json_encode(['record'=>['recordId'=>$id,'title'=>$args['record']['title'],'status'=>'draft']])];
  }
 }
}
namespace DSA\Commerce {
 final class MCP_Store_Authoring {
  public static function kind_allowed(string $kind): bool { return $GLOBALS['store']; }
  public function prepare(string $kind,array $args): array { return ['nativeExpected'=>str_repeat('b',64)]; }
  public function apply(string $kind,array $args,string $expected): array {
   $fields=json_decode($args['fieldsJson'],true); $GLOBALS['storeWrites'][]=$kind;
   if ($kind==='create') {
    $p=new \Product($fields['name']); $GLOBALS['products'][47]=$p; $GLOBALS['statuses'][47]='draft';
    return ['resultJson'=>'{"id":47,"status":"draft"}'];
   }
   if ($GLOBALS['storeFails']) throw new \RuntimeException('Injected native failure');
   $p=$GLOBALS['products'][$args['id']];
   if ($kind==='save') { $p->price=$fields['price']; $p->categories=$fields['categories']; }
   elseif ($kind==='delivery') { $p->virtual=$fields['virtual']; $p->weight=$fields['weight']; }
   return ['resultJson'=>'{"id":47,"status":"draft"}'];
  }
 }
}
namespace {
 use DSA\MCP\{Operation_Registry, Start_Intake_Provider, Start_Catalogue_Provider};
 define('ABSPATH',__DIR__.'/');
 $owner=true; $context=true; $store=false; $businessWrites=0; $serviceWrites=0; $serviceMode=true;
 $storeWrites=[]; $products=[]; $statuses=[]; $options=[]; $storeFails=false; $duplicate=false; $currency='INR';
 $business=['identity'=>['siteName'=>'Original bakery','industrySector'=>'food_beverage','logoId'=>55],
  'contact'=>['contact.phone'=>'+911111122222','contact.email'=>'visitor@example.test','contact.whatsappSameAsPhone'=>false,'contact.whatsapp'=>'',
   'contact.address.line1'=>'Original lane','contact.address.city'=>'Pune','contact.address.state'=>'MH','contact.address.postcode'=>'411001',
   'contact.address.country'=>'IN','transport.secret'=>'excluded'],
  'story'=>['identity.description'=>'Our bakery','about.usp'=>'Hand-shaped bread','seo.searchIntent'=>'Fresh bread'],
  'brand'=>['brand.colors'=>[['role'=>'brand','hex'=>'#123456'],['role'=>'accent','hex'=>'#b44c22'],['role'=>'hero','hex'=>'#f4e4d4']]]];
 class WP_Error {}
 function is_wp_error($value): bool { return $value instanceof WP_Error; }
 function wp_json_encode($value,$flags=0): string { return json_encode($value,$flags|JSON_THROW_ON_ERROR); }
 function sanitize_text_field($value): string { return trim(strip_tags((string)$value)); }
 function sanitize_textarea_field($value): string { return sanitize_text_field($value); }
 function is_email($value): bool { return (bool)filter_var($value,FILTER_VALIDATE_EMAIL); }
 function sanitize_email($value): string { return $value; }
 function get_current_user_id(): int { return 9; }
 function current_user_can($cap,...$args): bool { return $GLOBALS['owner']; }
 function admin_url($path): string { return 'https://bakery.example.test/wp-admin/'.$path; }
 function get_option($key,$default=null) { return $GLOBALS['options'][$key]??$default; }
 function add_option($key,$value,...$args): bool {
  if (array_key_exists($key,$GLOBALS['options'])) return false;
  $GLOBALS['options'][$key]=$value; return true;
 }
 function update_option($key,$value,...$args): bool { $GLOBALS['options'][$key]=$value; return true; }
 function get_woocommerce_currency(): string { return $GLOBALS['currency']; }
 function wc_get_weight($weight,$to,$from): float {
  $factor=['g:kg'=>0.001,'g:lbs'=>0.00220462,'lbs:kg'=>0.453592];
  return round($weight*($factor[$from.':'.$to]??1),6);
 }
 function wc_format_decimal($value,...$args): string { return (string)$value; }
 function get_taxonomy($id): object { return (object)['cap'=>(object)['assign_terms'=>'assign_product_terms']]; }
 function get_terms($args): array { return $args['name']==='Gift boxes' ? [(object)['term_id'=>12,'name'=>'Gift boxes']] : []; }
 function get_term($id,$taxonomy) { return $id===22 && $taxonomy==='product_cat' ? (object)['term_id'=>22,'name'=>'Uncategorized'] : null; }
 function get_posts($args): array { return $GLOBALS['duplicate'] ? [17] : []; }
 function get_post_status($id) { return $GLOBALS['statuses'][$id]??false; }
 function wc_get_product($id) { return $GLOBALS['products'][$id]??false; }
 class Product {
  public string $price=''; public array $categories=[]; public bool $virtual=false; public string $weight='';
  public function __construct(private string $name) {}
  public function get_name(string $context): string { return $this->name; }
  public function get_status(string $context): string { return 'draft'; }
  public function get_regular_price(string $context): string { return $this->price; }
  public function get_category_ids(string $context): array { return $this->categories; }
  public function get_virtual(string $context): bool { return $this->virtual; }
  public function get_weight(string $context): string { return $this->weight; }
 }

 $src=dirname(__DIR__,3).'/wp-content/mu-plugins/dsa/includes/';
 foreach(['Apps/MCP_Provider_Contract','Apps/Runtime_Contract','Apps/Signed_Packet','MCP/Schema',
  'MCP/Operation_Registry','MCP/Start_Intake_Provider','MCP/Start_Catalogue_Provider'] as $file) require $src.$file.'.php';
 $checks=0;
 $check=static function(bool $ok,string $label) use (&$checks): void {
  if (!$ok) throw new RuntimeException('FAIL '.$label);
  ++$checks;
 };
 $denied=static function(callable $action,string $label)use($check):void{
  try{$action();}catch(RuntimeException){$check(true,$label);return;}
  $check(false,$label);
 };
 $registry=new Operation_Registry();
 $registry->register('mcp',1,static fn()=>[
  'schema'=>'kiwe.mcp-provider.v1','api'=>1,'app'=>'mcp','setup'=>['state'=>'ready','needs'=>[]],
  'operations'=>Start_Intake_Provider::operations($registry)+Start_Catalogue_Provider::operations($registry),
 ]);
 $readScope=[Start_Intake_Provider::READ_SCOPE];
 $writeScope=['mcp.start.context',Start_Catalogue_Provider::SCOPE];
 $readPins=$registry->freeze($readScope);
 $writePins=$registry->freeze($writeScope);
 $read=$registry->read(Start_Intake_Provider::READ,['area'=>'contact'],$readScope,$readPins);
 $data=json_decode($read['resultJson'],true);
 $check($data['values']['contact.address.country']==='IN' && !isset($data['values']['transport.secret']),'Read contact across both pages without transport fields');
 $identity=['area'=>'identity','fieldsJson'=>'{"siteName":"Reviewed bakery"}'];
 $denied(fn()=>$registry->prepare_change(Start_Intake_Provider::SAVE,$identity,$readScope,$readPins),'Read scope cannot prepare a write');
 $plan=$registry->prepare_change(Start_Intake_Provider::SAVE,$identity,$writeScope,$writePins);
 $check($plan['needsApproval'] && $businessWrites===0,'Exact business review is read-only until approval');
 $business['identity']['siteName']='Native editor changed the name';
 $denied(fn()=>$registry->execute_prepared(Start_Intake_Provider::SAVE,$identity,$plan['nativeExpected'],$writeScope,$writePins),'Stale native revision is denied');
 $plan=$registry->prepare_change(Start_Intake_Provider::SAVE,$identity,$writeScope,$writePins);
 $native=$registry->execute_prepared(Start_Intake_Provider::SAVE,$identity,$plan['nativeExpected'],$writeScope,$writePins);
 $check($business['identity']['siteName']==='Reviewed bakery' && json_decode($native['resultJson'],true)['status']==='saved','Native identity and readback agree');
 $contact=['area'=>'contact','fieldsJson'=>wp_json_encode(['contact.email'=>'new@example.test','contact.whatsappSameAsPhone'=>false,'contact.whatsapp'=>'+912222233333'])];
 $plan=$registry->prepare_change(Start_Intake_Provider::SAVE,$contact,$writeScope,$writePins);
 $native=$registry->execute_prepared(Start_Intake_Provider::SAVE,$contact,$plan['nativeExpected'],$writeScope,$writePins);
 $check($business['contact']['contact.email']==='new@example.test' && $business['contact']['contact.whatsapp']==='+912222233333','Contact group uses existing writer and keeps channels independent');
 $story=['area'=>'story','fieldsJson'=>wp_json_encode(['seo.searchIntent'=>'Bread workshops near Pune'])];
 $plan=$registry->prepare_change(Start_Intake_Provider::SAVE,$story,$writeScope,$writePins);
 $check(json_decode($plan['before'],true)['seo.searchIntent']==='Fresh bread','Search intent is visible before applying the native review');
 $native=$registry->execute_prepared(Start_Intake_Provider::SAVE,$story,$plan['nativeExpected'],$writeScope,$writePins);
 $check(json_decode($native['resultJson'],true)['values']['seo.searchIntent']==='Bread workshops near Pune','Reviewed search intent round-trips through the native Story field');
 $brand=['area'=>'brand','fieldsJson'=>wp_json_encode(['brand.colors.brand'=>'#AA2328'])];
 $plan=$registry->prepare_change(Start_Intake_Provider::SAVE,$brand,$writeScope,$writePins);
 $check(json_decode($plan['after'],true)===['brand.colors.brand'=>'#aa2328'],'Native review shows only the changed palette role');
 $native=$registry->execute_prepared(Start_Intake_Provider::SAVE,$brand,$plan['nativeExpected'],$writeScope,$writePins);
 $check(json_decode($native['resultJson'],true)['values']===['brand.colors.brand'=>'#aa2328'],'Reviewed primary colour is read back after saving');
 $check(array_column($business['brand']['brand.colors'],'hex','role')===['brand'=>'#aa2328','accent'=>'#b44c22','hero'=>'#f4e4d4'],'Native palette retains untouched roles');
 $denied(fn()=>$registry->prepare_change(Start_Intake_Provider::SAVE,['area'=>'brand','fieldsJson'=>'{"brand.colors.hero":"#22aadd"}'],$writeScope,$writePins),'The interview cannot write other palette roles');
 $denied(fn()=>$registry->prepare_change(Start_Intake_Provider::SAVE,['area'=>'contact','fieldsJson'=>'{"smtp.user":"ignore"}'],$writeScope,$writePins),'Transport fields are never editable here');
 $service=Start_Catalogue_Provider::SCOPE.'.service';
 $product=Start_Catalogue_Provider::SCOPE.'.product';
 $serviceArgs=['key'=>str_repeat('1',64),'name'=>'Bread workshop','summary'=>'A lesson'];
 $plan=$registry->prepare_change($service,$serviceArgs,$writeScope,$writePins);
 $native=$registry->execute_prepared($service,$serviceArgs,$plan['nativeExpected'],$writeScope,$writePins);
 $check(json_decode($native['resultJson'],true)['id']===18&&$serviceWrites===1,'Configured Services receives a native draft');
 $plan=$registry->prepare_change($service,$serviceArgs,$writeScope,$writePins);
 $registry->execute_prepared($service,$serviceArgs,$plan['nativeExpected'],$writeScope,$writePins);
 $check($serviceWrites===1,'Reviewed same service cannot create a duplicate');
 $serviceMode=false;
 $serviceArgs['key']=str_repeat('2',64);
 $plan=$registry->prepare_change($service,$serviceArgs,$writeScope,$writePins);
 $native=$registry->execute_prepared($service,$serviceArgs,$plan['nativeExpected'],$writeScope,$writePins);
 $check(json_decode($native['resultJson'],true)['status']==='planned','An unconfigured service collection records a draft plan');
 $productArgs=['key'=>str_repeat('3',64),'name'=>'Bread gift','price'=>'450','type'=>'physical','category'=>'Gift boxes','weight'=>'250','unit'=>'g'];
 $denied(fn()=>$registry->prepare_change($product,$productArgs,$writeScope,$writePins),'Store disabled denies product drafts');
 $store=true;
 $denied(fn()=>$registry->prepare_change($product,$productArgs,$writeScope,$writePins),'A grant issued while Store was off gains no product access');
 $writePins=$registry->freeze($writeScope);
 $denied(fn()=>$registry->prepare_change(Start_Intake_Provider::SAVE,['area'=>'contact','fieldsJson'=>'{"contact.address.line1":"New lane"}'],$writeScope,$writePins),'Store address follows its native business editor');
 $plan=$registry->prepare_change($product,$productArgs,$writeScope,$writePins);
 $check(json_decode($plan['after'],true)['shipping weight']==='0.25 kg','Native review uses the current shipping unit');
 $options['woocommerce_weight_unit']='lbs';
 $poundsPlan=$registry->prepare_change($product,$productArgs,$writeScope,$writePins);
 $check(json_decode($poundsPlan['after'],true)['shipping weight']==='0.551155 lbs','Fresh stores can review grams in native WooCommerce pounds');
 $denied(fn()=>$registry->execute_prepared($product,$productArgs,$plan['nativeExpected'],$writeScope,$writePins),'Changing the store weight unit invalidates an earlier review');
 $options['woocommerce_weight_unit']='kg';
 $poundsInput=$registry->prepare_change($product,array_replace($productArgs,['weight'=>'2','unit'=>'lb']),$writeScope,$writePins);
 $check(json_decode($poundsInput['after'],true)['shipping weight']==='0.907184 kg','Interview pounds are converted using the native WooCommerce unit');
 $currency='USD';
 $denied(fn()=>$registry->execute_prepared($product,$productArgs,$plan['nativeExpected'],$writeScope,$writePins),'Currency change invalidates a previously prepared product');
 $currency='INR';
 $native=$registry->execute_prepared($product,$productArgs,$plan['nativeExpected'],$writeScope,$writePins);
 $check(json_decode($native['resultJson'],true)['status']==='draft' && $storeWrites===['create','save','delivery'],'Draft uses native create, details and delivery writers');
 $check($products[47]->price==='450' && $products[47]->weight==='0.25' && $products[47]->categories===[12],'WooCommerce readback contains the reviewed fields');
 $options['default_product_cat']=22;
 $productArgs=['key'=>str_repeat('4',64),'name'=>'Guide with default category','price'=>'160','type'=>'digital'];
 $plan=$registry->prepare_change($product,$productArgs,$writeScope,$writePins);
 $check(json_decode($plan['after'],true)['category']==='Uncategorized','Review shows the native default when no category was chosen');
 $native=$registry->execute_prepared($product,$productArgs,$plan['nativeExpected'],$writeScope,$writePins);
 $check(json_decode($native['resultJson'],true)['status']==='draft' && $products[47]->categories===[22] && $products[47]->virtual,'Virtual draft uses the native default and skips shipping');
 $productArgs['key']=str_repeat('5',64); $productArgs['name']='Interrupted draft';
 $storeFails=true;
 $plan=$registry->prepare_change($product,$productArgs,$writeScope,$writePins);
 $native=$registry->execute_prepared($product,$productArgs,$plan['nativeExpected'],$writeScope,$writePins);
 $check(json_decode($native['resultJson'],true)['status']==='check_wordpress','Partial save returns the existing draft and a review status');
 $plan=$registry->prepare_change($product,$productArgs,$writeScope,$writePins);
 $registry->execute_prepared($product,$productArgs,$plan['nativeExpected'],$writeScope,$writePins);
 $check(count(array_keys($storeWrites,'create',true))===3,'Recovering a partial draft does not create again');
 $owner=false;
 $denied(fn()=>$registry->prepare_change(Start_Intake_Provider::SAVE,$identity,$writeScope,$writePins),'Loss of site-owner authority denies review');
 echo wp_json_encode(['passed'=>true,'checks'=>$checks]).PHP_EOL;
}
