<?php
// API JSON simples para hospedagem PHP compartilhada. Não requer banco de dados.
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
const VALID_COLUMNS = ['demonstracao','escopo','proposta','contrato'];
$file = __DIR__ . '/data/cards.json';
function respond(array $data, int $status=200): never { http_response_code($status); echo json_encode($data, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES); exit; }
function safe_cut(string $value, int $limit): string { if (function_exists('mb_substr')) return mb_substr($value, 0, $limit); preg_match_all('/./us', $value, $m); return implode('', array_slice($m[0] ?? str_split($value), 0, $limit)); }
function read_cards(string $file): array { if (!is_file($file)) return []; $raw=file_get_contents($file); $data=json_decode($raw ?: '[]',true); return is_array($data)?$data:[]; }
function save_cards(string $file,array $cards): void { $fp=fopen($file,'c+'); if(!$fp) respond(['error'=>'Não foi possível abrir o armazenamento.'],500); if(!flock($fp,LOCK_EX)){fclose($fp);respond(['error'=>'Não foi possível bloquear o armazenamento.'],500);} ftruncate($fp,0); rewind($fp); fwrite($fp,json_encode(array_values($cards),JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES)); fflush($fp); flock($fp,LOCK_UN); fclose($fp); }
$method=$_SERVER['REQUEST_METHOD'] ?? 'GET';
if($method==='GET'){ respond(['cards'=>read_cards($file)]); }
if($method!=='POST') respond(['error'=>'Método não permitido.'],405);
$input=json_decode(file_get_contents('php://input') ?: '',true);
if(!is_array($input)) respond(['error'=>'JSON inválido.'],400);
$action=$input['action'] ?? '';
$cards=read_cards($file);
if($action==='save'){
  $id=trim((string)($input['id'] ?? ''));
  $title=trim((string)($input['title'] ?? ''));
  $description=trim((string)($input['description'] ?? ''));
  $owner=trim((string)($input['owner'] ?? ''));
  $column=(string)($input['column'] ?? 'demonstracao');
  if($title==='') respond(['error'=>'Informe um título.'],422);
  if(!in_array($column,VALID_COLUMNS,true)) respond(['error'=>'Etapa inválida.'],422);
  $item=['id'=>$id ?: bin2hex(random_bytes(8)),'title'=>safe_cut($title,100),'description'=>safe_cut($description,600),'owner'=>safe_cut($owner,80),'column'=>$column,'updated_at'=>date(DATE_ATOM)];
  $found=false; foreach($cards as $i=>$card){if(($card['id']??'')===$item['id']){$cards[$i]=$item;$found=true;break;}}
  if(!$found){$item['created_at']=date(DATE_ATOM);$cards[]=$item;}
  save_cards($file,$cards); respond(['ok'=>true,'card'=>$item,'cards'=>$cards]);
}
if($action==='delete'){
  $id=(string)($input['id']??'');$before=count($cards);$cards=array_values(array_filter($cards,fn($c)=>($c['id']??'')!==$id));
  if(count($cards)===$before) respond(['error'=>'Cartão não encontrado.'],404);
  save_cards($file,$cards);respond(['ok'=>true,'cards'=>$cards]);
}
respond(['error'=>'Ação desconhecida.'],400);
