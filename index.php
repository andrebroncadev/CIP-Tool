<?php
// SIG CIP — painel de fluxo e acesso ao gerador de documentos.
$supabaseUrl = getenv('SUPABASE_URL') ?: '';
$supabaseKey = getenv('SUPABASE_PUBLISHABLE_KEY') ?: '';
$columns = [
  ['id'=>'demonstracao','title'=>'Demonstração','tone'=>'violet'],
  ['id'=>'escopo','title'=>'Levantamento de escopo','tone'=>'blue'],
  ['id'=>'proposta','title'=>'Proposta','tone'=>'amber'],
  ['id'=>'contrato','title'=>'Contrato','tone'=>'green'],
];
?><!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#5d45bd"><title>SIG CIP | Painel de fluxo</title>
<link rel="stylesheet" href="assets/app.css">
</head>
<body>
<div class="auth-screen" id="authScreen">
 <section class="auth-card">
  <a class="brand auth-brand" href="index.php"><span class="brand-mark">C</span><span class="brand-name">SIG <b>CIP</b><small>Gestão de processos</small></span></a>
  <div class="eyebrow">FATEC SÃO SEBASTIÃO · PROJETO INTEGRADOR</div>
  <h1>Acesse seu espaço</h1><p>Entre com seu e-mail institucional ou crie uma conta para acessar o painel.</p>
  <form id="authForm">
   <label>E-mail<input id="authEmail" type="email" autocomplete="username" required placeholder="seu@email.com"></label>
   <label>Senha<input id="authPassword" type="password" autocomplete="current-password" minlength="6" required placeholder="Mínimo de 6 caracteres"></label>
   <div class="auth-buttons"><button class="primary-btn" id="loginBtn" type="submit">Entrar</button><button class="soft-btn" id="signupBtn" type="button">Criar conta</button></div>
   <p class="auth-message" id="authMessage" role="status"></p>
  </form>
 </section>
</div>
<div class="shell hidden" id="appShell">
  <aside class="sidebar" id="sidebar">
    <a class="brand" href="index.php" aria-label="SIG CIP início"><span class="brand-mark">C</span><span class="brand-name">SIG <b>CIP</b><small>Gestão de processos</small></span></a>
    <div class="side-label">WORKSPACE</div>
    <a class="side-link active" href="index.php"><span>▦</span><span>Painel de fluxo</span></a>
    <a class="side-link" href="docs.php"><span>▤</span><span>Documentos oficiais</span></a>
    <div class="side-bottom"><div class="side-label">PROJETO INTEGRADOR</div><div class="side-note">FATEC São Sebastião<br>Projeto Integrador II · 2026/2</div><div class="profile"><span class="avatar">PI</span><span><b>Equipe do PI</b><small>Área de trabalho</small></span></div></div>
  </aside>
  <main class="main">
    <header class="topbar"><button class="mobile-menu" id="menuBtn" aria-label="Abrir menu">☰</button><div class="crumb">Workspace <span>/</span> <b>Painel de fluxo</b></div><div class="top-actions"><span class="status-dot"></span><span class="online-label">Dados salvos no Supabase</span><span class="user-email" id="userEmail"></span><a class="top-doc-link" href="docs.php">Abrir documentos ↗</a><button class="soft-btn" id="logoutBtn" type="button">Sair</button></div></header>
    <section class="content">
      <div class="page-heading"><div><div class="eyebrow">CENTRO INTEGRADO PROFISSIONALIZANTE</div><h1>Fluxo de processos</h1><p>Acompanhe os registros por etapa. Arraste os cartões entre as colunas para atualizar o andamento.</p></div><button class="primary-btn" id="newCardBtn">＋ Novo cartão</button></div>
      <div class="toolbar"><div class="search-wrap"><span>⌕</span><input id="searchInput" type="search" placeholder="Buscar por título, responsável ou descrição..."></div><div class="toolbar-right"><select id="ownerFilter" aria-label="Filtrar responsável"><option value="">Todos os responsáveis</option></select><button class="soft-btn" id="refreshBtn">↻ Atualizar</button></div></div>
      <div class="board-meta"><span id="countLabel">0 registros</span><span class="board-hint"> <span class="legend-dot"></span> Arraste para mudar de etapa</span></div>
      <div class="board" id="board">
      <?php foreach($columns as $c): ?>
        <section class="column" data-column="<?=htmlspecialchars($c['id'])?>"><header class="column-head"><div><span class="column-indicator <?=$c['tone']?>"></span><h2><?=htmlspecialchars($c['title'])?></h2></div><span class="column-count" data-count="<?=$c['id']?>">0</span></header><div class="card-list" data-dropzone="<?=$c['id']?>"><div class="empty-state">Nenhum cartão nesta etapa</div></div><button class="add-inline" data-add="<?=$c['id']?>">＋ Adicionar cartão</button></section>
      <?php endforeach; ?>
      </div>
      <footer class="footer-note">SIG CIP · Protótipo de organização do Projeto Integrador · <span>As informações são armazenadas no banco de dados Supabase.</span></footer>
    </section>
  </main>
</div>
<dialog id="cardDialog" class="modal"><form id="cardForm" method="dialog"><div class="modal-head"><div><div class="eyebrow">REGISTRO DO FLUXO</div><h2 id="modalTitle">Novo cartão</h2></div><button type="button" class="close-btn" id="closeModal" aria-label="Fechar">×</button></div><input type="hidden" id="cardId"><label>Título <input id="cardTitle" maxlength="100" required placeholder="Ex.: Reunião de alinhamento"></label><label>Descrição <textarea id="cardDescription" rows="3" maxlength="600" placeholder="Detalhes ou próximos passos"></textarea></label><div class="form-row"><label>Responsável <input id="cardOwner" maxlength="80" placeholder="Nome"></label><label>Etapa <select id="cardColumn"><option value="demonstracao">Demonstração</option><option value="escopo">Levantamento de escopo</option><option value="proposta">Proposta</option><option value="contrato">Contrato</option></select></label></div><div class="modal-actions"><button type="button" class="danger-btn hidden" id="deleteBtn">Excluir</button><span class="spacer"></span><button type="button" class="soft-btn" id="cancelBtn">Cancelar</button><button type="submit" class="primary-btn">Salvar cartão</button></div></form></dialog>
<div class="toast" id="toast" role="status" aria-live="polite"></div>
<script>window.CIP_CONFIG = <?= json_encode(['url'=>$supabaseUrl,'key'=>$supabaseKey], JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_SLASHES) ?>;</script>
<script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>
<script src="assets/app.js" defer></script>
</body></html>
