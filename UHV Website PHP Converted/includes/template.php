<?php
declare(strict_types=1);

function tpl_tokens(string $source): array
{
    return preg_split('/({%\s*.*?\s*%}|{{\s*.*?\s*}})/s', $source, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY) ?: [];
}

function tpl_tag(string $token): string
{
    return trim(substr($token, 2, -2));
}

function tpl_parse_nodes(array $tokens, int &$i, array $stops = []): array
{
    $nodes = [];
    $n = count($tokens);
    while ($i < $n) {
        $token = $tokens[$i];
        if (str_starts_with($token, '{%')) {
            $tag = tpl_tag($token);
            $command = strtok($tag, " \t\r\n") ?: '';
            if (in_array($command, $stops, true)) break;
            $i++;
            if ($command === 'if') {
                $branches = [];
                $condition = trim(substr($tag, 2));
                while (true) {
                    $body = tpl_parse_nodes($tokens, $i, ['elif', 'else', 'endif']);
                    $branches[] = [$condition, $body];
                    if ($i >= $n) break;
                    $stop = tpl_tag($tokens[$i]);
                    $stopCommand = strtok($stop, " \t\r\n") ?: '';
                    $i++;
                    if ($stopCommand === 'elif') { $condition = trim(substr($stop, 4)); continue; }
                    if ($stopCommand === 'else') {
                        $else = tpl_parse_nodes($tokens, $i, ['endif']);
                        $branches[] = [null, $else];
                        if ($i < $n) $i++;
                    }
                    break;
                }
                $nodes[] = ['type' => 'if', 'branches' => $branches];
            } elseif ($command === 'for') {
                if (!preg_match('/^for\s+(.+?)\s+in\s+(.+)$/s', $tag, $m)) continue;
                [$body,$stop] = tpl_parse_for_body($tokens,$i);
                $nodes[] = ['type'=>'for','names'=>array_map('trim',explode(',',trim($m[1]))),'expr'=>trim($m[2]),'body'=>$body,'empty'=>$stop];
            } elseif ($command === 'block') {
                $name = trim(substr($tag, 5));
                $body = tpl_parse_nodes($tokens, $i, ['endblock']);
                if ($i < $n) $i++;
                $nodes[] = ['type'=>'block','name'=>explode(' ',$name)[0],'body'=>$body];
            } elseif ($command === 'with') {
                $assignments = [];
                $exprText = trim(substr($tag, 5));
                if(preg_match('/^(.+?)\s+as\s+(\w+)$/s',$exprText,$alias))$assignments[$alias[2]]=trim($alias[1]);
                else {preg_match_all('/([\w.]+)\s*=\s*("[^"]*"|\'[^\']*\'|[^\s]+)/', $exprText, $matches, PREG_SET_ORDER);foreach ($matches as $match) $assignments[$match[1]] = $match[2];}
                $body = tpl_parse_nodes($tokens, $i, ['endwith']);
                if ($i < $n) $i++;
                $nodes[] = ['type'=>'with','assignments'=>$assignments,'body'=>$body];
            } elseif (in_array($command, ['extends','load'], true)) {
                $nodes[] = ['type'=>'noop'];
            } else {
                $nodes[] = ['type'=>'tag','value'=>$tag];
            }
        } elseif (str_starts_with($token, '{{')) {
            $nodes[] = ['type'=>'var','value'=>trim(substr($token,2,-2))];
            $i++;
        } else {
            $nodes[] = ['type'=>'text','value'=>$token];
            $i++;
        }
    }
    return $nodes;
}

function tpl_parse_for_body(array $tokens, int &$i): array
{
    $body = tpl_parse_nodes($tokens,$i,['empty','endfor']);
    if ($i >= count($tokens)) return [$body,[]];
    $stop=tpl_tag($tokens[$i]); $i++;
    if (str_starts_with($stop,'empty')) {
        $empty=tpl_parse_nodes($tokens,$i,['endfor']);
        if($i<count($tokens))$i++;
        return [$body,$empty];
    }
    return [$body,[]];
}

function tpl_split(string $text, string $separator): array
{
    $parts=[];$start=0;$quote='';$depth=0;$len=strlen($text);$sepLen=strlen($separator);
    for($i=0;$i<$len;$i++){
        $c=$text[$i];
        if($quote!==''){if($c===$quote && ($i===0||$text[$i-1]!=='\\'))$quote='';continue;}
        if($c==='"'||$c==="'"){$quote=$c;continue;}
        if($c==='(')$depth++;elseif($c===')')$depth--;
        if($depth===0 && substr($text,$i,$sepLen)===$separator){$parts[]=trim(substr($text,$start,$i-$start));$i+=$sepLen-1;$start=$i+1;}
    }
    $parts[]=trim(substr($text,$start));return $parts;
}

function tpl_path(mixed $value,string $path): mixed
{
    $path=trim($path);
    if($path===''||$path==='_')return $value;
    foreach(explode('.',$path) as $part){
        if($part==='')continue;
        if(is_array($value)){
            if($part==='all')continue;
            if($part==='items'){$value=array_map(fn($k,$v)=>[$k,$v],array_keys($value),array_values($value));continue;}
            if($part==='keys'){$value=array_keys($value);continue;}
            if($part==='values'){$value=array_values($value);continue;}
            if($part==='count'){$value=count($value);continue;}
            $value=$value[$part]??null;
        }elseif(is_object($value)){
            if($part==='all')continue;
            if($part==='count' && is_countable($value)){$value=count($value);continue;}
            if(method_exists($value,$part)){$value=$value->{$part}();continue;}
            $value=$value->{$part}??null;
        }else return null;
    }
    return $value;
}

function tpl_atom(string $expression,array $context): mixed
{
    $expression=trim($expression);
    if($expression==='')return '';
    if(($expression[0]??'')==='"'||($expression[0]??'')==="'")return stripcslashes(substr($expression,1,-1));
    if(is_numeric($expression))return str_contains($expression,'.')?(float)$expression:(int)$expression;
    if($expression==='True'||$expression==='true')return true;
    if($expression==='False'||$expression==='false')return false;
    if($expression==='None'||$expression==='none'||$expression==='null')return null;
    return tpl_path($context,$expression);
}

function tpl_eval(string $expression,array $context): mixed
{
    $expression=trim($expression);
    $parts=tpl_split($expression,' or ');
    if(count($parts)>1){foreach($parts as $p)if(tpl_truth(tpl_eval($p,$context)))return true;return false;}
    $parts=tpl_split($expression,' and ');
    if(count($parts)>1){foreach($parts as $p)if(!tpl_truth(tpl_eval($p,$context)))return false;return true;}
    if(str_starts_with($expression,'not '))return !tpl_truth(tpl_eval(substr($expression,4),$context));
    foreach([' not in ',' == ',' != ',' >= ',' <= ',' > ',' < ',' in ',' is not ',' is '] as $op){$parts=tpl_split($expression,$op);if(count($parts)!==2)continue;$a=tpl_atom($parts[0],$context);$b=tpl_atom($parts[1],$context);return match(trim($op)){'=='=>$a==$b,'!='=>$a!=$b,'>'=>$a>$b,'<'=>$a<$b,'>='=>$a>=$b,'<='=>$a<=$b,'in'=>is_array($b)?in_array($a,$b,true):(is_string($b)&&str_contains($b,(string)$a)),'not in'=>is_array($b)?!in_array($a,$b,true):(!is_string($b)||!str_contains($b,(string)$a)),'is'=>$a===$b,'is not'=>$a!==$b,default=>false};}
    return tpl_atom($expression,$context);
}

function tpl_truth(mixed $value): bool
{
    if(is_array($value)||$value instanceof Countable)return count($value)>0;
    return (bool)$value;
}

function tpl_filter(mixed $value,string $filter): mixed
{
    $parts=tpl_split($filter,':');$name=trim($parts[0]);$arg=isset($parts[1])?tpl_atom($parts[1],[]):null;
    if($value instanceof SafeHtml)$raw=$value->value;else $raw=is_scalar($value)?(string)$value:'';
    return match($name){
        'safe'=>new SafeHtml($raw),
        'escape'=>e($raw),
        'default'=>tpl_truth($value)?$value:($arg??''),
        'upper'=>mb_strtoupper($raw),
        'lower'=>mb_strtolower($raw),
        'truncatechars'=>new SafeHtml(e(mb_strimwidth($raw,0,max(0,(int)$arg-1),'')).(mb_strlen($raw)>(int)$arg?'…':'')),
        'truncatewords'=>implode(' ',array_slice(preg_split('/\s+/u',trim($raw))?:[],0,(int)$arg)).(str_word_count($raw)>(int)$arg?'…':''),
        'wordcount'=>str_word_count(strip_tags($raw)),
        'date'=>tpl_date($value,(string)$arg),
        'linebreaks'=>new SafeHtml(nl2br(e($raw),false)),
        'slice'=>tpl_slice($value,(string)$arg),
        'length'=>is_countable($value)?count($value):mb_strlen($raw),
        'default_if_none'=>$value===null?($arg??''):$value,
        default=>$value,
    };
}

function tpl_date(mixed $value,string $format): string
{
    if(!$value)return '';
    $time=is_numeric($value)?(int)$value:strtotime((string)$value);
    if(!$time)return '';
    $map=['F'=>'F','j'=>'j','Y'=>'Y','M'=>'M','d'=>'d','g'=>'g','i'=>'i','A'=>'A','W'=>'W'];
    $php='';for($i=0;$i<strlen($format);$i++){$c=$format[$i];if($c==='\\'&&isset($format[$i+1])){$php.='\\'.$format[++$i];}else{$php.=$map[$c]??'\\'.$c;}}
    return date($php,$time);
}

function tpl_slice(mixed $value,string $arg): mixed
{
    if(is_string($arg)&&strlen($arg)>1)$arg=substr($arg,1,-1);
    $p=explode(':',(string)$arg);$start=(int)($p[0]??0);$length=isset($p[1])?(int)$p[1]-$start:1;
    if(is_array($value))return array_slice($value,$start,$length);
    return mb_substr((string)$value,$start,$length);
}

function tpl_render_nodes(array $nodes,array $context,array $overrides=[]): string
{
    $out='';
    foreach($nodes as $node){
        switch($node['type']){
            case 'text':$out.=$node['value'];break;
            case 'var':
                $filters=tpl_split($node['value'],'|');$value=tpl_atom(array_shift($filters)??'', $context);
                foreach($filters as $filter)$value=tpl_filter($value,$filter);
                $out.=e($value);break;
            case 'if':
                foreach($node['branches'] as [$cond,$body]){if($cond===null||tpl_truth(tpl_eval($cond,$context))){$out.=tpl_render_nodes($body,$context,$overrides);break;}}
                break;
            case 'for':
                $items=tpl_eval($node['expr'],$context);if(!is_iterable($items)||count(is_array($items)?$items:iterator_to_array($items))===0){$out.=tpl_render_nodes($node['empty'],$context,$overrides);break;}
                $items=is_array($items)?$items:iterator_to_array($items);$index=0;$total=count($items);
                foreach($items as $item){$local=$context;foreach($node['names'] as $i=>$name){$local[trim($name)]=is_array($item)?($item[$i]??null):($i===0?$item:null);} $index++;$local['forloop']=['counter'=>$index,'counter0'=>$index-1,'first'=>$index===1,'last'=>$index===$total,'revcounter'=>$total-$index+1];$out.=tpl_render_nodes($node['body'],$local,$overrides);}
                break;
            case 'with':$local=$context;foreach($node['assignments'] as $key=>$value)$local[$key]=tpl_eval($value,$context);$out.=tpl_render_nodes($node['body'],$local,$overrides);break;
            case 'block':$out.=tpl_render_nodes($overrides[$node['name']]??$node['body'],$context,$overrides);break;
            case 'tag':$out.=tpl_render_tag($node['value'],$context);break;
        }
    }
    return $out;
}

function tpl_render_tag(string $tag,array $context): string
{
    if($tag==='csrf_token')return csrf_field()->value;
    if(preg_match('/^static\s+(.+)$/s',$tag,$m))return e(asset_url((string)tpl_atom($m[1],$context)));
    if(preg_match('/^url\s+([\'\"])(.+?)\1(?:\s+(.+))?$/s',$tag,$m)){
        $args=[];if(!empty($m[3]))foreach(preg_split('/\s+/',trim($m[3])) as $a)$args[]=tpl_atom($a,$context);
        return e(url_for($m[2],...$args));
    }
    if(preg_match('/^now\s+[\'\"](.+?)[\'\"]$/',$tag,$m))return date(tpl_date_format($m[1]));
    if(str_starts_with($tag,'cycle ')){preg_match_all('/[\'\"]([^\'\"]*)[\'\"]/',substr($tag,6),$m);static $cycle=0;$items=$m[1]??[];if(!$items)return '';return e($items[($cycle++)%count($items)]);}
    return '';
}

function tpl_date_format(string $format): string
{
    $map=['Y'=>'Y','y'=>'y','m'=>'m','n'=>'n','d'=>'d','j'=>'j','F'=>'F','M'=>'M','l'=>'l','D'=>'D','H'=>'H','i'=>'i','s'=>'s'];$out='';for($i=0;$i<strlen($format);$i++){$c=$format[$i];$out.=$map[$c]??'\\'.$c;}return $out;
}

function template_ast(string $file): array
{
    $source=file_get_contents($file) ?: '';$tokens=tpl_tokens($source);$i=0;return tpl_parse_nodes($tokens,$i);
}

function render_template(string $name,array $context=[]): string
{
    $path=APP_ROOT.'/templates/'.$name.'.php';
    if(!is_file($path)){http_response_code(500);return 'Template missing: '.e($name);}
    $child=template_ast($path);$overrides=[];$parent='base';
    foreach($child as $node){if($node['type']==='block')$overrides[$node['name']]=$node['body'];}
    $parentPath=APP_ROOT.'/templates/base.php';$ast=$parent==='base'?template_ast($parentPath):$child;
    $user=current_user();$viewName=(string)($context['view_name']??'core:home');$context=array_merge([
        'request'=>['path'=>parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH)?:'/','resolver_match'=>['view_name'=>$viewName,'url_name'=>substr($viewName,strrpos($viewName,':')!==false?strrpos($viewName,':')+1:0)]],
        'user'=>$user?array_merge($user,['is_authenticated'=>true]):['is_authenticated'=>false,'username'=>''],'messages'=>$_SESSION['_messages']??[],
    ],$context);
    unset($_SESSION['_messages']);
    return tpl_render_nodes($ast,$context,$overrides);
}
