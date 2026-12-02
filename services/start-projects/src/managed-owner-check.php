<?php

if (!defined('WP_CLI') || !WP_CLI) exit(1);
$origin = untrailingslashit(home_url());
$email = getenv('KIWE_MANAGED_BUYER_EMAIL');
if ($origin !== getenv('KIWE_MANAGED_SITE_ORIGIN') || !is_string($email) || !is_email($email) || is_multisite()) {
    WP_CLI::error('This verification does not match the managed WordPress website.');
}
$user = get_user_by('email', $email);
$policy = get_option('kiwe_access_policy_v1', []);
$owner = is_array($policy) ? (int) ($policy['ownerId'] ?? 0) : 0;
$verified = $user instanceof WP_User && strcasecmp($user->user_email, $email) === 0
    && preg_match('/^kiwe_owner_[a-f0-9]{10}$/D', $user->user_login)
    && user_can($user, 'manage_options') && (!$owner || $owner === $user->ID);
echo $verified ? "verified\n" : "owner-mismatch\n";
