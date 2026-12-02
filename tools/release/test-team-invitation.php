<?php
declare(strict_types=1);

namespace DSA\Access {
 final class Team_Workspace_Service {
  public static function suspended(int $id): bool { return isset($GLOBALS['suspended'][$id]); }
  public function create_account(array $input,bool $team=false): array {
   if (!$team || $input['role']!==Team_Invitation_Service::PENDING_ROLE) throw new \RuntimeException('Existing invitation writer was not used');
   $id=count($GLOBALS['users'])+10;
   $name=trim($input['firstName'].' '.$input['lastName']);
   $user=new \WP_User($id,$input['email'],'fixture-'.$id,$name?:$input['email'],$input['role']);
   $GLOBALS['users'][$id]=$user;
   return ['login'=>$user->user_login];
  }
 }
 function time(): int { return $GLOBALS['clock']; }
}
namespace DSA\Onboarding {
 final class Design_Context_Profile_Service {
  public const USER_META_TEAM_TITLE='team_title';
  public const USER_META_TEAM_MEMBER='public_team';
 }
}
namespace {
 use DSA\Access\Team_Invitation_Service as Invitations;
 define('ABSPATH',__DIR__.'/');
 define('DAY_IN_SECONDS',86400);
 $clock=1800000000;
 $roles=[]; $users=[]; $meta=[]; $messages=[]; $hooks=[]; $suspended=[];
 $actor=1; $lostCapability=''; $mailAvailable=true;
 class WP_Error { public function __construct(public string $code,public string $message) {} }
 class WP_User {
  public array $caps;
  public function __construct(public int $ID,public string $user_email,public string $user_login,public string $display_name,string $role) {
   $this->set_role($role);
  }
  public function set_role(string $role): void { $this->caps=[$role=>true]; }
 }
 class Fixture_Database {
  public $users='fixture_users';
  public function prepare($sql,$value) { return $sql; }
  public function get_var($sql) { return '1'; }
 }
 $wpdb=new Fixture_Database();
 function add_action($hook,$fn,$priority=10,$args=1): void { $GLOBALS['hooks'][$hook]=$fn; }
 function get_current_user_id(): int { return $GLOBALS['actor']; }
 function user_can($id,$cap,...$args): bool { return $id===1&&$cap!==$GLOBALS['lostCapability']; }
 function current_user_can($cap,...$args): bool { return user_can(get_current_user_id(),$cap,...$args); }
 function get_current_blog_id(): int { return 1; }
 function wp_salt($key): string { return 'fixture-wordpress-key'; }
 function __($label,$domain): string { return $label; }
 function sanitize_email($value): string { return trim($value); }
 function is_email($value): bool { return (bool)filter_var($value,FILTER_VALIDATE_EMAIL); }
 function sanitize_text_field($value): string { return trim(strip_tags($value)); }
 function is_wp_error($value): bool { return $value instanceof WP_Error; }
 function wp_slash($value) { return $value; }
 function get_role($role) { return $GLOBALS['roles'][$role]??null; }
 function add_role($role,$label,$caps): void { $GLOBALS['roles'][$role]=(object)['capabilities'=>$caps]; }
 function get_userdata($id) { return $GLOBALS['users'][$id]??false; }
 function clean_user_cache($id): void {}
 function get_user_by($property,$value) {
  foreach($GLOBALS['users']as$user) if($user->user_login===$value) return $user;
  return false;
 }
 function email_exists($email) {
  foreach($GLOBALS['users']as$user) if($user->user_email===$email) return $user->ID;
  return false;
 }
 function get_user_meta($id,$key,$single) { return $GLOBALS['meta'][$id][$key]??null; }
 function update_user_meta($id,$key,$value): bool { $GLOBALS['meta'][$id][$key]=$value; return true; }
 function delete_user_meta($id,$key,$value): bool {
  if (($GLOBALS['meta'][$id][$key]??null)!==$value) return false;
  unset($GLOBALS['meta'][$id][$key]);return true;
 }
 function retrieve_password($login) {
  if (!$GLOBALS['mailAvailable']) return new WP_Error('mail','Fixture mail disabled');
  $GLOBALS['messages'][]=$login; return true;
 }
 function is_multisite(): bool { return false; }
 require dirname(__DIR__,2).'/wp-content/mu-plugins/dsa/includes/Access/Team_Invitation_Service.php';
 $service=new Invitations();
 $checks=0;
 $check=static function(bool $condition,string $message)use(&$checks):void{
  if(!$condition)throw new RuntimeException('FAIL '.$message);
  ++$checks;
 };
 $service->register();
 $check(isset($hooks['after_password_reset'],$hooks['admin_post_kiwe_invite_teammate']),'Private native form and password completion hooks');
 $invite=['email'=>'teammate@example.test','firstName'=>'First','lastName'=>'Person','title'=>'Baker','public'=>'yes'];
 $actor=2;
 $check(is_wp_error($service->invite($invite)) && !$messages && !$users,'Unauthorized actor cannot create an account or send mail');
 $actor=1;
 $check(is_wp_error($service->invite(array_replace($invite,['firstName'=>'','lastName'=>'']))) && !$users,'Public profile requires a public name');
 $result=$service->invite($invite);
 $first=get_userdata(email_exists($invite['email']));
 $check($result['status']==='awaiting_acceptance' && count($messages)===1,'Native mail receives one invitation');
 $check($first->caps===[Invitations::PENDING_ROLE=>true] && !get_user_meta($first->ID,'public_team',true),'Invited account is pending and private before native password setup');
 $check(is_wp_error($service->invite($invite)) && count($messages)===1,'Fast repeated submission does not resend mail');
 $hooks['after_password_reset']($first);
 $check($first->caps===[Invitations::ROLE=>true] && get_role(Invitations::ROLE)->capabilities===['read'=>true,Invitations::PROFILE_CAP=>true],'Accept grants only the bounded Team member role');
 $check(get_user_meta($first->ID,'public_team',true)==='1' && get_user_meta($first->ID,'team_title',true)==='Baker','Authorized public visibility begins after acceptance');
 $check(!get_user_meta($first->ID,'_kiwe_team_invitation_1',true),'Successful acceptance consumes its pending grant');
 $check(is_wp_error($service->invite($invite)) && count($messages)===1,'An existing account is never enrolled or emailed by this form');
 $others=array_replace($invite,['email'=>'private@example.test','public'=>'']);
 $mailAvailable=false;
 $check(is_wp_error($service->invite($others)) && email_exists($others['email']),'Undeliverable email retains the same pending account for resend');
 $clock+=61;$mailAvailable=true;
 $service->invite($others);
 $private=get_userdata(email_exists($others['email']));
 $hooks['after_password_reset']($private);
 $check($private->caps===[Invitations::ROLE=>true] && !get_user_meta($private->ID,'public_team',true),'Private teammates get the same bounded access and stay private');
 $expiry=array_replace($invite,['email'=>'expired@example.test']);
 $service->invite($expiry);
 $expired=get_userdata(email_exists($expiry['email']));
 $clock+=8*DAY_IN_SECONDS;
 $hooks['after_password_reset']($expired);
 $check($expired->caps===[Invitations::PENDING_ROLE=>true],'Expired approval cannot grant Team membership');
 $service->invite($expiry);
 $lostCapability='promote_users';
 $hooks['after_password_reset']($expired);
 $check($expired->caps===[Invitations::PENDING_ROLE=>true],'Inviter permission is checked again at acceptance');
 $lostCapability='';
 $expired->user_email='different@example.test';
 $hooks['after_password_reset']($expired);
 $check($expired->caps===[Invitations::PENDING_ROLE=>true],'Changing the email invalidates the original invitation');
 echo json_encode(['passed'=>true,'checks'=>$checks]).PHP_EOL;
}
