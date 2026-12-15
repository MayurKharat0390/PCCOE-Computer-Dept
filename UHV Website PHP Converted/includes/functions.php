<?php
declare(strict_types=1);

function e(mixed $value): string
{
    if ($value instanceof SafeHtml) return $value->value;
    if ($value instanceof FormField) return $value->html->value;
    if (is_array($value) && array_key_exists('message',$value)) $value = $value['message'];
    if ($value instanceof Stringable) $value = (string)$value;
    if (is_array($value) || is_object($value)) $value = '';
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

final class SafeHtml { public function __construct(public string $value) {} }
final class FormField
{
    public function __construct(public array $errors, public string $value, public string $help_text, public SafeHtml $html) {}
}

function url_for(string $name, mixed ...$args): string
{
    $routes = [
        'core:home' => '/', 'core:uhv_cell' => '/uhv-cell/', 'core:contact' => '/contact-us/',
        'users:login' => '/users/login/', 'users:logout' => '/users/logout/', 'users:signup' => '/users/signup/', 'users:profile' => '/users/profile/',
        'reflections:daily_reflection' => '/reflections/daily/', 'reflections:submit_reflection' => '/reflections/submit/%s/',
        'journals:list' => '/journals/', 'journals:create' => '/journals/create/', 'journals:detail' => '/journals/%s/',
        'activities:list' => '/activities/', 'activities:detail' => '/activities/%s/',
        'voices:list' => '/voices/', 'faculty:list' => '/faculty/', 'resources:list' => '/resources/', 'resources:detail' => '/resources/%s/',
        'progress:dashboard' => '/progress/dashboard/', 'innovations:list' => '/innovations/', 'innovations:detail' => '/innovations/%s/',
    ];
    if (!isset($routes[$name])) return BASE_URL . '/';
    $path = $routes[$name];
    if (str_contains($path, '%s')) $path = sprintf($path, rawurlencode((string)($args[0] ?? '')));
    return BASE_URL . $path;
}

function asset_url(string $path): string
{
    return BASE_URL . '/assets/' . ltrim($path, '/');
}

function upload_url(?string $path): string
{
    return $path ? BASE_URL . '/uploads/' . ltrim($path, '/') : '';
}

function redirect_to(string $path): never
{
    header('Location: ' . (str_starts_with($path, '/') ? BASE_URL . $path : url_for($path)), true, 303);
    exit;
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    return (string)$_SESSION['_csrf'];
}

function csrf_field(): SafeHtml
{
    return new SafeHtml('<input type="hidden" name="csrfmiddlewaretoken" value="' . e(csrf_token()) . '">');
}

function csrf_check(): void
{
    $sent = (string)($_POST['csrfmiddlewaretoken'] ?? $_POST['_csrf'] ?? '');
    if ($sent === '' || !hash_equals(csrf_token(), $sent)) {
        http_response_code(419);
        echo 'This form expired. Please go back, reload the page, and try again.';
        exit;
    }
}

function form_object(array $values = [], array $errors = [], array $help = []): object
{
    $form = new stdClass();
    $form->errors = $errors;
    foreach (array_unique(array_merge(array_keys($values), array_keys($errors), array_keys($help), ['media'])) as $field) {
        $value=(string)($values[$field]??'');$safeValue=e($value);$id='id_'.$field;
        if($field==='media')$markup='<input type="file" id="id_media" name="media[]" accept="image/*,video/*" multiple class="block w-full text-sm text-gray-600">';
        elseif(in_array($field,['message','content'],true)&&$field!=='content' /* journal content gets distinct style below */)$markup='<textarea id="'.$id.'" name="'.$field.'" rows="5" class="w-full px-5 py-4 rounded-2xl border border-gray-200 bg-white focus:border-primary-500 focus:ring-2 focus:ring-primary-100 transition">'.$safeValue.'</textarea>';
        elseif($field==='content')$markup='<textarea id="'.$id.'" name="content" rows="8" class="w-full min-h-56 px-6 py-5 rounded-2xl border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-100 transition">'.$safeValue.'</textarea>';
        elseif($field==='mood')$markup='<select id="id_mood" name="mood" class="w-full px-5 py-4 rounded-xl border border-gray-200"><option value="">Choose a mood</option>'.implode('',array_map(fn($v,$k)=>'<option value="'.e($k).'"'.($value===$k?' selected':'').'>'.e($v).'</option>',['😊 Happy','😌 Calm','🤔 Thoughtful','🙏 Grateful','💪 Challenged','😕 Confused'],['happy','calm','thoughtful','grateful','challenged','confused'])).'</select>';
        else{$type=str_contains($field,'password')?'password':($field==='email'?'email':($field==='username'?'text':'text'));$markup='<input type="'.$type.'" id="'.$id.'" name="'.e($field).'" value="'.($type==='password'?'':$safeValue).'" class="w-full px-5 py-4 rounded-2xl border border-gray-200 bg-white focus:border-primary-500 focus:ring-2 focus:ring-primary-100 transition"'.($field==='email'?' autocomplete="email"':'').'> ';}
        $form->{$field}=new FormField($errors[$field]??[],$value,(string)($help[$field]??''),new SafeHtml($markup));
    }
    $form->media=new SafeHtml($form->media->html->value??'');
    return $form;
}

function flash(string $message, string $level = 'success'): void
{
    $_SESSION['_messages'][] = ['message' => $message, 'level' => $level];
}

function upload_file(array $file, string $subdir, array $mimeExts): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK || (int)$file['size'] > UPLOAD_MAX_BYTES) return null;
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset($mimeExts[$mime])) return null;
    $dir = APP_ROOT . '/uploads/' . trim($subdir, '/');
    if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) return null;
    $name = bin2hex(random_bytes(16)) . '.' . $mimeExts[$mime];
    if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $name)) return null;
    return trim($subdir, '/') . '/' . $name;
}

function safe_return_path(string $path): string
{
    return str_starts_with($path, '/') && !str_starts_with($path, '//') ? $path : '/';
}

function send_configured_email(string $to,string $subject,string $body): bool
{
    $host=trim((string)(getenv('EMAIL_HOST')?:''));$user=trim((string)(getenv('EMAIL_USER')?:''));$password=(string)(getenv('EMAIL_PASSWORD')?:'');$from=trim((string)(getenv('EMAIL_FROM')?:$user));
    if($host===''||$from===''||$to==='')return false;
    $port=(int)(getenv('EMAIL_PORT')?:587);$timeout=15;$crypto=$port===465?'ssl://':'';$socket=@stream_socket_client($crypto.$host.':'.$port,$errno,$errstr,$timeout,STREAM_CLIENT_CONNECT);
    if(!$socket)return false;stream_set_timeout($socket,$timeout);
    $read=function()use($socket):string{$data='';do{$line=fgets($socket,515);if($line===false)break;$data.=$line;}while(strlen($line)>=4&&$line[3]==='-');return $data;};
    $send=function(string $line)use($socket,$read):string{fwrite($socket,$line."\r\n");return $read();};
    try{
        $greeting=$read();if(!str_starts_with($greeting,'220'))throw new RuntimeException('SMTP greeting failed');
        $ehlo=$send('EHLO '.($_SERVER['SERVER_NAME']??'localhost'));if(!str_starts_with($ehlo,'250'))throw new RuntimeException('SMTP EHLO failed');
        if($port!==465){$tls=$send('STARTTLS');if(!str_starts_with($tls,'220')||!stream_socket_enable_crypto($socket,true,STREAM_CRYPTO_METHOD_TLS_CLIENT))throw new RuntimeException('SMTP TLS failed');$send('EHLO '.($_SERVER['SERVER_NAME']??'localhost'));}
        if($user!==''&&$password!==''){$auth=$send('AUTH LOGIN');if(!str_starts_with($auth,'334'))throw new RuntimeException('SMTP authentication failed');if(!str_starts_with($send(base64_encode($user)),'334'))throw new RuntimeException('SMTP authentication failed');if(!str_starts_with($send(base64_encode($password)),'235'))throw new RuntimeException('SMTP authentication failed');}
        if(!str_starts_with($send('MAIL FROM:<'.$from.'>'),'250'))throw new RuntimeException('SMTP sender rejected');
        if(!str_starts_with($send('RCPT TO:<'.$to.'>'),'250'))throw new RuntimeException('SMTP recipient rejected');
        if(!str_starts_with($send('DATA'),'354'))throw new RuntimeException('SMTP DATA rejected');
        $subjectHeader='=?UTF-8?B?'.base64_encode($subject).'?=';$headers="From: {$from}\r\nTo: {$to}\r\nSubject: {$subjectHeader}\r\nMIME-Version: 1.0\r\nContent-Type: text/plain; charset=UTF-8\r\n";$safeBody=preg_replace('/\r?\n/','\r\n',$body)??$body;$safeBody=preg_replace('/(^|\r\n)\./','$1..',$safeBody)??$safeBody;fwrite($socket,$headers."\r\n".$safeBody."\r\n.\r\n");$accepted=$read();if(!str_starts_with($accepted,'250'))throw new RuntimeException('SMTP message rejected');$send('QUIT');fclose($socket);return true;
    }catch(Throwable $e){error_log('SMTP send failed: '.$e->getMessage());fclose($socket);return false;}
}
