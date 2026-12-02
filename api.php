<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8'); header('Cache-Control: no-store');
function out($d,$s=200){http_response_code($s);echo json_encode($d,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);exit;}
$auth=$_SERVER['HTTP_AUTHORIZATION']??$_SERVER['REDIRECT_HTTP_AUTHORIZATION']??''; if(!$auth&&function_exists('getallheaders')){$h=getallheaders();$auth=$h['Authorization']??$h['authorization']??'';}
if(!preg_match('/^Bearer\s+(.+)$/i',$auth,$m))out(['error'=>'Sessão ausente.'],401);
$base=rtrim((string)getenv('SUPABASE_URL'),'/');$key=(string)getenv('SUPABASE_PUBLISHABLE_KEY');if(!$base||!$key)out(['error'=>'Banco não configurado.'],500);
$tables=['supporters'=>'cip_supporters','contacts'=>'cip_supporter_contacts','projects'=>'cip_projects','opportunities'=>'cip_opportunities','supports'=>'cip_supports','activities'=>'cip_activities','tasks'=>'cip_tasks'];
$resource=$_GET['resource']??'';if(!isset($tables[$resource]))out(['error'=>'Recurso inválido.'],404);
$method=$_SERVER['REQUEST_METHOD']??'GET';$body=file_get_contents('php://input');$id=trim((string)($_GET['id']??''));
$path='/rest/v1/'.$tables[$resource].'?select=*';
if($id!=='')$path.='&id=eq.'.rawurlencode($id);
if($method==='GET')$path.='&order=created_at.desc';
$headers="apikey: {$key}\r\nAuthorization: Bearer ".trim($m[1])."\r\nContent-Type: application/json\r\nPrefer: return=representation\r\n";
$ctx=stream_context_create(['http'=>['method'=>$method,'header'=>$headers,'content'=>in_array($method,['POST','PATCH'])?$body:'','ignore_errors'=>true,'timeout'=>20]]);
$raw=@file_get_contents($base.$path,false,$ctx);$status=0;foreach($http_response_header??[] as $line){if(preg_match('/^HTTP\/\S+\s+(\d+)/',$line,$x))$status=(int)$x[1];}
$data=json_decode($raw?:'[]',true);if($status<200||$status>=300)out(['error'=>is_array($data)?($data['message']??$data['hint']??'Erro no banco.'):'Erro no banco.'],$status?:502);
out(['data'=>$data]);
