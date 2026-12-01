<?php
declare(strict_types=1);
$base=rtrim(getenv('SUPABASE_URL')?:'','/');
$key=getenv('SUPABASE_PUBLISHABLE_KEY')?:'';
$auth=$_SERVER['HTTP_AUTHORIZATION']??'';
if(!$base||!$key||!preg_match('/^Bearer\s+(.+)$/i',$auth,$m)){http_response_code(401);exit('Não autorizado.');}
$ctx=stream_context_create(['http'=>['method'=>'GET','header'=>"apikey: {$key}\r\nAuthorization: Bearer {$m[1]}\r\n",'ignore_errors'=>true,'timeout'=>8]]);
$user=json_decode(@file_get_contents($base.'/auth/v1/user',false,$ctx)?:'{}',true);
$status=0;
foreach($http_response_header??[] as $h){if(preg_match('/^HTTP\/\S+\s+(\d+)/',$h,$m2))$status=(int)$m2[1];}
if($status!==200||strtolower((string)($user['email']??''))!=='andrebronca@gmail.com'){http_response_code(403);exit('Área restrita ao administrador.');}
$file='/app/private/docs-original.html';
if(!is_file($file)){http_response_code(404);exit('Documento indisponível.');}
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-store, private');
readfile($file);
