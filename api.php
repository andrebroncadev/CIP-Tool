<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
const VALID_COLUMNS = ['demonstracao','escopo','proposta','contrato'];
function respond(array $data,int $status=200):never{http_response_code($status);echo json_encode($data,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);exit;}
function safe_cut(string $value,int $limit):string{if(function_exists('mb_substr'))return mb_substr($value,0,$limit);preg_match_all('/./us',$value,$m);return implode('',array_slice($m[0]??str_split($value),0,$limit));}
function supabase_call(string $path,string $method,string $token,?array $body=null):array{
 $base=rtrim((string)getenv('SUPABASE_URL'),'/');$key=(string)getenv('SUPABASE_PUBLISHABLE_KEY');
 if($base===''||$key==='')respond(['error'=>'Banco de dados não configurado no servidor.'],500);
 $headers="apikey: {$key}\r\nAuthorization: Bearer {$token}\r\nContent-Type: application/json\r\nPrefer: return=representation\r\n";
 $context=stream_context_create(['http'=>['method'=>$method,'header'=>$headers,'content'=>$body===null?'':json_encode($body,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES),'ignore_errors'=>true,'timeout'=>20]]);
 $raw=@file_get_contents($base.$path,false,$context);$status=0;
 foreach($http_response_header??[] as $line){if(preg_match('/^HTTP\/\S+\s+(\d+)/',$line,$m))$status=(int)$m[1];}
 $data=json_decode($raw?:'[]',true);
 if($status<200||$status>=300){$message=is_array($data)?($data['message']??$data['error_description']??$data['hint']??'Falha no banco de dados.'):'Falha no banco de dados.';respond(['error'=>$message],$status?:502);}
 return is_array($data)?$data:[];
}
$auth=$_SERVER['HTTP_AUTHORIZATION']??$_SERVER['REDIRECT_HTTP_AUTHORIZATION']??'';
if($auth===''&&function_exists('getallheaders')){$headers=getallheaders();$auth=$headers['Authorization']??$headers['authorization']??'';}
if(!preg_match('/^Bearer\s+(.+)$/i',$auth,$match))respond(['error'=>'Sessão ausente. Entre novamente.'],401);
$token=trim($match[1]);$method=$_SERVER['REQUEST_METHOD']??'GET';
$base='/rest/v1/cip_kanban_cards?select=*&order=created_at.asc';
if($method==='GET'){
 $rows=supabase_call($base,'GET',$token);
 $cards=array_map(static function($row){$row['column']=$row['stage']??'demonstracao';unset($row['stage']);return $row;},$rows);
 respond(['cards'=>$cards]);
}
if($method!=='POST')respond(['error'=>'Método não permitido.'],405);
$input=json_decode(file_get_contents('php://input')?:'',true);
if(!is_array($input))respond(['error'=>'JSON inválido.'],400);
$action=$input['action']??'';
if($action==='save'){
 $title=trim((string)($input['title']??''));$column=(string)($input['column']??'demonstracao');
 if($title==='')respond(['error'=>'Informe um título.'],422);
 if(!in_array($column,VALID_COLUMNS,true))respond(['error'=>'Etapa inválida.'],422);
 $body=['title'=>safe_cut($title,100),'description'=>safe_cut(trim((string)($input['description']??'')),600),'owner'=>safe_cut(trim((string)($input['owner']??'')),80),'stage'=>$column,'updated_at'=>date(DATE_ATOM)];
 $id=trim((string)($input['id']??''));
 if($id!=='')$rows=supabase_call('/rest/v1/cip_kanban_cards?id=eq.'.rawurlencode($id),'PATCH',$token,$body);
 else $rows=supabase_call('/rest/v1/cip_kanban_cards','POST',$token,$body);
 if(!$rows)respond(['error'=>'O cartão não foi encontrado ou não pôde ser salvo.'],404);
 $row=$rows[0];$row['column']=$row['stage'];unset($row['stage']);
 $all=supabase_call($base,'GET',$token);$cards=array_map(static function($r){$r['column']=$r['stage']??'demonstracao';unset($r['stage']);return $r;},$all);
 respond(['ok'=>true,'card'=>$row,'cards'=>$cards]);
}
if($action==='delete'){
 $id=trim((string)($input['id']??''));if($id==='')respond(['error'=>'Identificador ausente.'],422);
 supabase_call('/rest/v1/cip_kanban_cards?id=eq.'.rawurlencode($id),'DELETE',$token);
 $all=supabase_call($base,'GET',$token);$cards=array_map(static function($r){$r['column']=$r['stage']??'demonstracao';unset($r['stage']);return $r;},$all);
 respond(['ok'=>true,'cards'=>$cards]);
}
respond(['error'=>'Ação desconhecida.'],400);
