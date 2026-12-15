<?php
declare(strict_types=1);

function current_user(): ?array
{
    static $loaded = false;
    static $user = null;
    if ($loaded) return $user;
    $loaded = true;
    $id = (int)($_SESSION['user_id'] ?? 0);
    if (!$id) return null;
    try { $user = db_one('SELECT * FROM users_customuser WHERE id = ? AND is_active = 1', [$id]); }
    catch (Throwable $e) { $user = null; }
    if (!$user) unset($_SESSION['user_id']);
    return $user;
}

function require_login(): array
{
    $user = current_user();
    if (!$user) {
        $_SESSION['next'] = $_SERVER['REQUEST_URI'] ?? '/';
        redirect_to('/users/login/');
    }
    return $user;
}

function require_staff(): array
{
    $user = require_login();
    if (empty($user['is_staff']) && empty($user['is_superuser'])) {
        http_response_code(403);
        echo 'You do not have permission to view this page.';
        exit;
    }
    return $user;
}

function verify_django_password(string $password, string $encoded): bool
{
    if (password_verify($password, $encoded)) return true;
    $parts = explode('$', $encoded);
    if (count($parts) !== 4) return false;
    [$algorithm, $iterations, $salt, $digest] = $parts;
    if (!ctype_digit($iterations) || (int)$iterations > 2000000) return false;
    if ($algorithm === 'pbkdf2_sha256') {
        $computed = base64_encode(hash_pbkdf2('sha256', $password, $salt, (int)$iterations, 0, true));
        return hash_equals($digest, $computed);
    }
    if ($algorithm === 'pbkdf2_sha1') {
        $computed = base64_encode(hash_pbkdf2('sha1', $password, $salt, (int)$iterations, 0, true));
        return hash_equals($digest, $computed);
    }
    return false;
}

function login_user(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int)$user['id'];
    unset($_SESSION['next']);
}

function track_login_activity(): void
{
    $user=current_user();if(!$user)return;$today=date('Y-m-d');
    try{
        $existing=db_one('SELECT id FROM progress_loginstreak WHERE user_id=? AND date=?',[$user['id'],$today]);
        db_exec('INSERT INTO progress_loginstreak (user_id,date,login_count) VALUES (?,?,1) ON DUPLICATE KEY UPDATE login_count=login_count+1',[$user['id'],$today]);
        $streak=0;$cursor=new DateTimeImmutable($today);
        while($streak<400){$exists=db_one('SELECT id FROM progress_loginstreak WHERE user_id=? AND date=? LIMIT 1',[$user['id'],$cursor->format('Y-m-d')]);if(!$exists)break;$streak++;$cursor=$cursor->modify('-1 day');}
        $current=db_one('SELECT longest_streak FROM progress_userprogress WHERE user_id=?',[$user['id']]);$longest=max($streak,(int)($current['longest_streak']??0));$firstToday=$existing===null?1:0;
        db_exec('INSERT INTO progress_userprogress (user_id,total_reflections,total_logins,current_streak,longest_streak,last_login_date,total_journal_entries,created_at,updated_at) VALUES (?,0,?,?,?,?,0,NOW(),NOW()) ON DUPLICATE KEY UPDATE total_logins=total_logins+VALUES(total_logins),current_streak=VALUES(current_streak),longest_streak=GREATEST(longest_streak,VALUES(longest_streak)),last_login_date=VALUES(last_login_date),updated_at=NOW()',[$user['id'],$firstToday,$streak,$longest,$today]);
    }catch(Throwable $e){error_log('Login statistics update failed: '.$e->getMessage());}
}
