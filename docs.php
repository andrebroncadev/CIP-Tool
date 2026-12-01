<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Gerador de Documentos Oficiais Fatec São Sebastião</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    @page {
      size: A4 portrait;
      margin: 1.5cm 1.5cm 1.5cm 2cm;
    }
    @media print {
      html, body {
        background: white !important;
        margin: 0 !important;
        padding: 0 !important;
      }
      .no-print { display: none !important; }
      .print-wrapper {
        margin: 0 !important;
        padding: 0 !important;
        max-width: none !important;
        width: 100% !important;
      }
      .doc-sheet {
        box-shadow: none !important;
        border: none !important;
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        max-width: none !important;
        min-height: auto !important;
      }
      .page-break {
        page-break-before: always;
        break-before: page;
      }
      .avoid-break, tr, table, .diagram-box, .signature-box {
        page-break-inside: avoid;
        break-inside: avoid;
      }
    }
    .doc-sheet {
      font-family: Arial, Helvetica, sans-serif;
      color: #111111;
      line-height: 1.42;
      font-size: 11pt;
    }
    .doc-sheet h1 { font-size: 13pt; font-weight: bold; text-align: center; margin: 12px 0; text-transform: uppercase; }
    .doc-sheet h2 { font-size: 11pt; font-weight: bold; margin: 14px 0 6px 0; text-transform: uppercase; border-bottom: 1px solid #333333; padding-bottom: 2px; }
    .doc-sheet h3 { font-size: 10.5pt; font-weight: bold; margin: 10px 0 4px 0; }
    .doc-sheet p { text-align: justify; margin-bottom: 8px; }
    .doc-sheet ul, .doc-sheet ol { margin-left: 20px; margin-bottom: 8px; }
    .doc-sheet ul { list-style-type: disc; }
    .doc-sheet ol { list-style-type: decimal; }
    .doc-sheet li { margin-bottom: 3px; text-align: justify; }
    .doc-sheet table { width: 100%; border-collapse: collapse; margin: 8px 0; font-size: 9.5pt; }
    .doc-sheet th, .doc-sheet td { border: 1px solid #333333; padding: 5px 7px; text-align: left; vertical-align: top; }
    .doc-sheet th { background-color: #f0f0f0; font-weight: bold; }
    .diagram-box {
      border: 1px solid #333333;
      background: #ffffff;
      padding: 10px;
      margin: 10px 0;
      text-align: center;
    }
    .signature-box {
      margin-top: 14px;
      border: 1.5px solid #111111;
      padding: 12px 14px;
      background: #ffffff;
    }

    /* Camada responsiva do portal SIG CIP */
    :root{color-scheme:light}
    body{background:#f6f5fa!important;color:#29263b}
    .no-print{background:#352078!important;padding:18px 20px!important;position:sticky;top:0}
    .no-print>div:first-child{max-width:1320px!important}
    .no-print h1{color:#fff!important;font-size:18px!important;letter-spacing:-.3px}
    .no-print p{color:#d7d0ed!important;font-size:12px!important}
    .no-print button{border-radius:9px!important;padding:10px 14px!important}
    .no-print .tab-btn{white-space:normal;line-height:1.35}
    .print-wrapper{max-width:1040px!important;margin:28px auto!important;padding:0 18px!important}
    .doc-sheet{padding:52px 58px!important;border-radius:9px;overflow-wrap:anywhere}
    .doc-sheet table{table-layout:auto;max-width:100%}
    .doc-sheet td,.doc-sheet th{overflow-wrap:anywhere}
    .diagram-box{max-width:100%;overflow-x:auto}
    .diagram-box svg{max-width:100%;height:auto}
    .portal-back{display:inline-flex;align-items:center;gap:8px;color:#e7e0fb;text-decoration:none;font-size:12px;font-weight:700;margin-bottom:10px}
    .portal-back:hover{color:white}
    @media(max-width:760px){
      .no-print{position:relative;padding:15px 13px!important}
      .no-print>div:first-child{gap:12px!important}
      .no-print h1{font-size:16px!important;line-height:1.35}
      .no-print .flex.flex-wrap{display:grid;grid-template-columns:1fr 1fr;gap:8px}
      .no-print .flex.flex-wrap button{font-size:11px!important;padding:10px 8px!important}
      .no-print>div:nth-child(2){margin-top:12px!important;padding-top:12px!important}
      .no-print .tab-btn{font-size:10px!important;padding:8px 10px!important;flex:0 0 auto}
      .no-print .max-w-6xl.mx-auto.mt-4{display:flex;flex-wrap:nowrap;overflow-x:auto;scrollbar-width:thin;padding-bottom:8px}
      .print-wrapper{margin:14px auto!important;padding:0 9px!important}
      .doc-sheet{padding:22px 16px!important;font-size:10pt!important;min-height:0!important}
      .doc-sheet h1{font-size:12pt!important}
      .doc-sheet table{font-size:8pt!important;display:block;overflow-x:auto;max-width:100%}
      .doc-sheet th,.doc-sheet td{padding:4px!important;min-width:70px}
      .doc-sheet .avoid-break[style*="display: flex"]{display:block!important}
      .doc-sheet .avoid-break[style*="display: flex"]>div{text-align:left!important;margin-bottom:5px}
      .diagram-box{padding:5px!important}
      .signature-box{padding:10px!important}
    }
    @media print{body{background:#fff!important}.no-print,.portal-back{display:none!important}.print-wrapper{max-width:none!important;margin:0!important;padding:0!important}.doc-sheet{padding:0!important;border:0!important;border-radius:0!important}}

  </style>
</head>
<body class="bg-slate-100 min-h-screen">

  <!-- Barra de Controle (Não sai na impressão/PDF) -->
  <div class="no-print" style="padding-bottom:0!important"><div class="max-w-6xl mx-auto"><a class="portal-back" href="index.php">← Voltar ao painel SIG CIP</a></div></div>
  <div class="no-print bg-slate-900 text-white p-4 shadow-md sticky top-0 z-50">
    <div class="max-w-6xl mx-auto flex flex-col md:flex-row md:items-center md:justify-between gap-4">
      <div>
        <h1 class="text-lg font-bold text-red-400">Fatec São Sebastião — Gerador de Entregas (Teams & Gov.br)</h1>
        <p class="text-xs text-slate-300">Selecione um dos oito documentos e exporte em PDF ou Word.</p>
      </div>
      <div class="flex flex-wrap gap-2">
        <button onclick="window.print()" class="bg-red-600 hover:bg-red-700 text-white font-semibold px-4 py-2 rounded text-sm shadow transition">
          🖨️ Salvar / Imprimir PDF
        </button>
        <button onclick="exportToWord()" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded text-sm shadow transition">
          📄 Baixar Word (.doc)
        </button>
      </div>
    </div>

    <!-- Abas dos Documentos -->
    <div class="max-w-6xl mx-auto mt-4 flex flex-wrap gap-2 border-t border-slate-700 pt-3">
      <button id="tab-7" onclick="selectDoc(7)" class="tab-btn bg-amber-600 hover:bg-amber-500 text-white font-semibold px-3 py-1.5 rounded text-xs">
        ★ 7. Pacote Nívea (Carta + Doc Técnica + Diagramas)
      </button>
      <button id="tab-8" onclick="selectDoc(8)" class="tab-btn bg-amber-600 hover:bg-amber-500 text-white font-semibold px-3 py-1.5 rounded text-xs">
        ★ 8. Carta Final Teams (Nívea + 5 Alunos)
      </button>
      <button id="tab-1" onclick="selectDoc(1)" class="tab-btn bg-slate-800 hover:bg-slate-700 text-slate-200 px-3 py-1.5 rounded text-xs">
        1. Carta Simples (Gov.br)
      </button>
      <button id="tab-2" onclick="selectDoc(2)" class="tab-btn bg-slate-800 hover:bg-slate-700 text-slate-200 px-3 py-1.5 rounded text-xs">
        2. Entendimento do Problema
      </button>
      <button id="tab-3" onclick="selectDoc(3)" class="tab-btn bg-slate-800 hover:bg-slate-700 text-slate-200 px-3 py-1.5 rounded text-xs">
        3. Filtro de Três Perguntas
      </button>
      <button id="tab-4" onclick="selectDoc(4)" class="tab-btn bg-slate-800 hover:bg-slate-700 text-slate-200 px-3 py-1.5 rounded text-xs">
        4. Matriz 5W2H
      </button>
      <button id="tab-5" onclick="selectDoc(5)" class="tab-btn bg-emerald-700 hover:bg-emerald-600 text-white font-semibold px-3 py-1.5 rounded text-xs">
        5. Relatório Pessoal (André)
      </button>
      <button id="tab-6" onclick="selectDoc(6)" class="tab-btn bg-emerald-700 hover:bg-emerald-600 text-white font-semibold px-3 py-1.5 rounded text-xs">
        6. Ficha Individual (André)
      </button>
    </div>
  </div>

  <!-- Área da Folha A4 -->
  <div class="print-wrapper max-w-4xl mx-auto my-8 px-4">
    <div id="document-container" class="doc-sheet bg-white shadow-xl p-10 md:p-14 border border-slate-200 min-h-[29.7cm]">
      <!-- Conteúdo inserido via JS -->
    </div>
  </div>

  <script>
    const headerFatec = `
      <div class="avoid-break" style="border-bottom: 2px solid #000000; padding-bottom: 8px; margin-bottom: 14px; display: flex; justify-content: space-between; align-items: center;">
        <div>
          <div style="font-size: 12.5pt; font-weight: bold; color: #000000;">FATEC SÃO SEBASTIÃO</div>
          <div style="font-size: 9pt; color: #000000;">Faculdade de Tecnologia de São Sebastião, Centro Paula Souza</div>
          <div style="font-size: 8.5pt; color: #000000;">Análise e Desenvolvimento de Sistemas | Projeto Integrador II</div>
        </div>
        <div style="text-align: right; font-size: 8.5pt; color: #000000;">
          <strong>GOVERNO DO ESTADO DE SÃO PAULO</strong><br/>
          Prof.: Isleide Wilson de Almeida Martins<br/>
          Semestre: 2º (2026/2)
        </div>
      </div>
    `;

    const cartaCorpoComAssinaturas = `
      <h1>CARTA DE SOLICITAÇÃO À EMPRESA / INSTITUIÇÃO</h1>
      <p style="text-align: right; margin-top: 8px; margin-bottom: 8px;">São Sebastião, 24 de agosto de 2026.</p>
      <p style="margin-top: 8px; margin-bottom: 10px;">
        <strong>À Instituição:</strong> Centro Integrado Profissionalizante (CIP) | Prefeitura Municipal de São Sebastião<br/>
        <strong>CNPJ:</strong> 46.482.832/0001-92<br/>
        <strong>Prezada Sra. Nívea Quinsan,</strong>
      </p>
      <p style="text-indent: 1.25cm; margin-bottom: 7px;">
        Vimos pela presente, solicitar a autorização de V.Sa. aos portadores da presente, relacionados abaixo, alunos do 2º semestre do Curso Superior de Tecnologia em Análise e Desenvolvimento de Sistemas da Faculdade de Tecnologia de São Sebastião, do Centro Paula Souza, para realização de um trabalho acadêmico referente à extensão na disciplina <strong>Projeto Integrador</strong>.
      </p>
      <p style="text-indent: 1.25cm; margin-bottom: 7px;">
        Informamos a V.Sa. que se trata de um trabalho acadêmico curricular com a finalidade de conhecer e observar uma situação da instituição e propor sugestões de melhorias, sem a necessidade de implementação pela empresa caso não tenha interesse.
      </p>
      <p style="text-indent: 1.25cm; margin-bottom: 7px;">
        Os dados colhidos, bem como toda a documentação técnica e modelagem do sistema desenvolvido especificamente para o Centro Integrado Profissionalizante (apresentada na sequência deste documento), são entregues integralmente à instituição, respeitando o sigilo institucional e a Lei Geral de Proteção de Dados (LGPD).
      </p>
      <p style="text-indent: 1.25cm; margin-bottom: 10px;">
        Esperamos contar com a cooperação de V.Sa. e enviamos nossas saudações cordiais.
      </p>

      <div class="avoid-break">
        <p style="margin-top: 8px; margin-bottom: 4px;"><strong>Alunos(as) Integrantes (em ordem alfabética):</strong></p>
        <table style="margin-top: 2px; margin-bottom: 10px; font-size: 9pt;">
          <tr>
            <td style="width: 33%; padding-top: 20px; text-align: center;">___________________________<br/><strong>André</strong> (Discente ADS)</td>
            <td style="width: 33%; padding-top: 20px; text-align: center;">___________________________<br/><strong>Laura</strong> (Discente ADS)</td>
            <td style="width: 33%; padding-top: 20px; text-align: center;">___________________________<br/><strong>Leandro</strong> (Discente ADS)</td>
          </tr>
          <tr>
            <td style="width: 33%; padding-top: 20px; text-align: center;">___________________________<br/><strong>Marcelo</strong> (Discente ADS)</td>
            <td style="width: 33%; padding-top: 20px; text-align: center;">___________________________<br/><strong>Ruan</strong> (Discente ADS)</td>
            <td style="width: 33%; padding-top: 8px; text-align: center; background: #f9f9f9; font-size: 8pt; color: #000000;">Assinaturas eletrônicas via Gov.br ou assinatura física dos integrantes</td>
          </tr>
        </table>
      </div>

      <div class="signature-box avoid-break">
        <p style="margin-bottom: 24px; font-size: 10pt;"><strong>Ciente, de Acordo e Validação da Proposta Técnica (Assinatura Institucional Gov.br):</strong></p>
        <div style="border-top: 1px solid #000000; width: 85%; padding-top: 4px; font-size: 9.5pt;">
          <strong>Nívea Quinsan</strong><br/>
          Responsável pelo Centro Integrado Profissionalizante (CIP)<br/>
          Prefeitura Municipal de São Sebastião | CNPJ: 46.482.832/0001-92
        </div>
      </div>
    `;

    const diagramasSvg = `
      <h2>5. DIAGRAMAS TÉCNICOS E MODELAGEM DO SISTEMA</h2>
      <h3>5.1 Diagrama de Casos de Uso (UML)</h3>
      <div class="diagram-box avoid-break">
        <svg width="100%" height="260" viewBox="0 0 760 260" xmlns="http://www.w3.org/2000/svg" style="font-family: Arial, sans-serif; font-size: 10px;">
          <rect x="165" y="10" width="430" height="240" fill="#ffffff" stroke="#000000" stroke-width="1.5"/>
          <text x="380" y="28" text-anchor="middle" font-weight="bold" font-size="11" fill="#000000">Sistema Integrado de Gestão Acadêmica (SIG CIP)</text>

          <!-- Ator 1: Secretaria / Coordenação -->
          <circle cx="65" cy="65" r="12" fill="none" stroke="#000000" stroke-width="1.5"/>
          <line x1="65" y1="77" x2="65" y2="112" stroke="#000000" stroke-width="1.5"/>
          <line x1="45" y1="90" x2="85" y2="90" stroke="#000000" stroke-width="1.5"/>
          <line x1="65" y1="112" x2="48" y2="135" stroke="#000000" stroke-width="1.5"/>
          <line x1="65" y1="112" x2="82" y2="135" stroke="#000000" stroke-width="1.5"/>
          <text x="65" y="150" text-anchor="middle" font-weight="bold" fill="#000000">Secretaria e</text>
          <text x="65" y="162" text-anchor="middle" font-weight="bold" fill="#000000">Coordenação</text>

          <!-- Ator 2: Instrutor -->
          <circle cx="65" cy="185" r="10" fill="none" stroke="#000000" stroke-width="1.5"/>
          <line x1="65" y1="195" x2="65" y2="220" stroke="#000000" stroke-width="1.5"/>
          <line x1="48" y1="205" x2="82" y2="205" stroke="#000000" stroke-width="1.5"/>
          <line x1="65" y1="220" x2="52" y2="238" stroke="#000000" stroke-width="1.5"/>
          <line x1="65" y1="220" x2="78" y2="238" stroke="#000000" stroke-width="1.5"/>
          <text x="65" y="252" text-anchor="middle" font-weight="bold" fill="#000000">Instrutor</text>

          <!-- Ator 3: Público / Empregador -->
          <circle cx="695" cy="135" r="12" fill="none" stroke="#000000" stroke-width="1.5"/>
          <line x1="695" y1="147" x2="695" y2="182" stroke="#000000" stroke-width="1.5"/>
          <line x1="675" y1="160" x2="715" y2="160" stroke="#000000" stroke-width="1.5"/>
          <line x1="695" y1="182" x2="678" y2="205" stroke="#000000" stroke-width="1.5"/>
          <line x1="695" y1="182" x2="712" y2="205" stroke="#000000" stroke-width="1.5"/>
          <text x="695" y="220" text-anchor="middle" font-weight="bold" fill="#000000">Cidadão e</text>
          <text x="695" y="232" text-anchor="middle" font-weight="bold" fill="#000000">Empregador</text>

          <!-- Casos de Uso (Elipses UML em Preto e Branco) -->
          <ellipse cx="290" cy="58" rx="95" ry="18" fill="#ffffff" stroke="#000000" stroke-width="1.2"/>
          <text x="290" y="61" text-anchor="middle" fill="#000000">Manter Cadastro de Alunos</text>

          <ellipse cx="290" cy="105" rx="95" ry="18" fill="#ffffff" stroke="#000000" stroke-width="1.2"/>
          <text x="290" y="108" text-anchor="middle" fill="#000000">Gerenciar Cursos e Turmas</text>

          <ellipse cx="290" cy="155" rx="95" ry="18" fill="#ffffff" stroke="#000000" stroke-width="1.2"/>
          <text x="290" y="158" text-anchor="middle" fill="#000000">Efetivar Matrícula</text>

          <ellipse cx="495" cy="105" rx="85" ry="18" fill="#ffffff" stroke="#000000" stroke-width="1.2"/>
          <text x="495" y="108" text-anchor="middle" fill="#000000">Incluir em Lista de Espera</text>

          <ellipse cx="495" cy="160" rx="85" ry="18" fill="#ffffff" stroke="#000000" stroke-width="1.2"/>
          <text x="495" y="163" text-anchor="middle" fill="#000000">Emitir Certificado Digital</text>

          <ellipse cx="290" cy="212" rx="95" ry="18" fill="#ffffff" stroke="#000000" stroke-width="1.2"/>
          <text x="290" y="215" text-anchor="middle" fill="#000000">Registrar Frequência Diária</text>

          <ellipse cx="495" cy="215" rx="85" ry="18" fill="#ffffff" stroke="#000000" stroke-width="1.2"/>
          <text x="495" y="218" text-anchor="middle" fill="#000000">Validar Autenticidade</text>

          <!-- Associações -->
          <line x1="88" y1="88" x2="195" y2="58" stroke="#000000" stroke-width="1.1"/>
          <line x1="88" y1="95" x2="195" y2="105" stroke="#000000" stroke-width="1.1"/>
          <line x1="88" y1="105" x2="195" y2="155" stroke="#000000" stroke-width="1.1"/>
          <line x1="88" y1="205" x2="195" y2="212" stroke="#000000" stroke-width="1.1"/>
          <line x1="672" y1="170" x2="580" y2="215" stroke="#000000" stroke-width="1.1"/>

          <!-- Relacionamentos UML tracejados -->
          <line x1="375" y1="145" x2="420" y2="115" stroke="#000000" stroke-width="1" stroke-dasharray="4,3"/>
          <text x="396" y="122" text-anchor="middle" font-size="8.5" fill="#000000">«extend»</text>

          <line x1="385" y1="158" x2="410" y2="160" stroke="#000000" stroke-width="1" stroke-dasharray="4,3"/>
          <line x1="495" y1="178" x2="365" y2="202" stroke="#000000" stroke-width="1" stroke-dasharray="4,3"/>
          <text x="445" y="196" text-anchor="middle" font-size="8.5" fill="#000000">«include»</text>
        </svg>
      </div>

      <h3>5.2 Diagrama de Fluxo de Atividades (Matrícula, Frequência e Certificação)</h3>
      <div class="diagram-box avoid-break">
        <svg width="100%" height="235" viewBox="0 0 760 235" xmlns="http://www.w3.org/2000/svg" style="font-family: Arial, sans-serif; font-size: 9.5px;">
          <defs>
            <marker id="arrow" viewBox="0 0 10 10" refX="8" refY="5" markerWidth="6" markerHeight="6" orient="auto-start-reverse">
              <path d="M 0 1 L 10 5 L 0 9 z" fill="#000000"/>
            </marker>
          </defs>

          <!-- Início -->
          <circle cx="30" cy="45" r="9" fill="#000000"/>
          <line x1="39" y1="45" x2="68" y2="45" stroke="#000000" stroke-width="1.2" marker-end="url(#arrow)"/>

          <!-- Decisão 1: CPF cadastrado? -->
          <polygon points="120,18 172,45 120,72 68,45" fill="#ffffff" stroke="#000000" stroke-width="1.2"/>
          <text x="120" y="42" text-anchor="middle" font-weight="bold">CPF já</text>
          <text x="120" y="53" text-anchor="middle" font-weight="bold">cadastrado?</text>

          <!-- Não -> Cadastrar -->
          <line x1="172" y1="45" x2="215" y2="45" stroke="#000000" stroke-width="1.2" marker-end="url(#arrow)"/>
          <text x="190" y="39" text-anchor="middle" font-size="8.5">Não</text>
          <rect x="215" y="25" width="125" height="40" rx="6" fill="#ffffff" stroke="#000000" stroke-width="1.2"/>
          <text x="277" y="42" text-anchor="middle">Cadastrar Munícipe</text>
          <text x="277" y="54" text-anchor="middle">(Base Única CPF)</text>

          <!-- Sim -> Recuperar -->
          <line x1="120" y1="72" x2="120" y2="108" stroke="#000000" stroke-width="1.2" marker-end="url(#arrow)"/>
          <text x="134" y="92" font-size="8.5">Sim</text>
          <rect x="58" y="108" width="125" height="38" rx="6" fill="#ffffff" stroke="#000000" stroke-width="1.2"/>
          <text x="120" y="124" text-anchor="middle">Recuperar Cadastro</text>
          <text x="120" y="136" text-anchor="middle">e Histórico</text>

          <!-- Convergência para Decisão 2: Há vagas? -->
          <line x1="277" y1="65" x2="277" y2="100" stroke="#000000" stroke-width="1.2" marker-end="url(#arrow)"/>
          <line x1="183" y1="127" x2="225" y2="127" stroke="#000000" stroke-width="1.2" marker-end="url(#arrow)"/>

          <polygon points="277,100 329,127 277,154 225,127" fill="#ffffff" stroke="#000000" stroke-width="1.2"/>
          <text x="277" y="124" text-anchor="middle" font-weight="bold">Há vagas</text>
          <text x="277" y="135" text-anchor="middle" font-weight="bold">na turma?</text>

          <!-- Não -> Lista de Espera -->
          <line x1="277" y1="154" x2="277" y2="184" stroke="#000000" stroke-width="1.2" marker-end="url(#arrow)"/>
          <text x="292" y="172" font-size="8.5">Não</text>
          <rect x="210" y="184" width="135" height="36" rx="6" fill="#ffffff" stroke="#000000" stroke-width="1.2"/>
          <text x="277" y="200" text-anchor="middle">Inserir em Lista de</text>
          <text x="277" y="211" text-anchor="middle">Espera Cronológica</text>

          <!-- Sim -> Efetivar Matrícula -->
          <line x1="329" y1="127" x2="375" y2="127" stroke="#000000" stroke-width="1.2" marker-end="url(#arrow)"/>
          <text x="350" y="121" text-anchor="middle" font-size="8.5">Sim</text>
          <rect x="375" y="107" width="120" height="40" rx="6" fill="#ffffff" stroke="#000000" stroke-width="1.2"/>
          <text x="435" y="124" text-anchor="middle">Efetivar Matrícula</text>
          <text x="435" y="136" text-anchor="middle">e Diário de Classe</text>

          <!-- Decisão 3: Frequência >= 75%? -->
          <line x1="495" y1="127" x2="530" y2="127" stroke="#000000" stroke-width="1.2" marker-end="url(#arrow)"/>
          <polygon points="582,100 634,127 582,154 530,127" fill="#ffffff" stroke="#000000" stroke-width="1.2"/>
          <text x="582" y="124" text-anchor="middle" font-weight="bold">Freq. mínima</text>
          <text x="582" y="135" text-anchor="middle" font-weight="bold">de 75%?</text>

          <!-- Sim -> Emitir Certificado -->
          <line x1="582" y1="100" x2="582" y2="65" stroke="#000000" stroke-width="1.2" marker-end="url(#arrow)"/>
          <text x="596" y="85" font-size="8.5">Sim</text>
          <rect x="515" y="25" width="135" height="40" rx="6" fill="#ffffff" stroke="#000000" stroke-width="1.2"/>
          <text x="582" y="42" text-anchor="middle">Emitir Certificado PDF</text>
          <text x="582" y="54" text-anchor="middle">com Hash Verificador</text>

          <!-- Não -> Registrar Reprovação/Evasão -->
          <line x1="582" y1="154" x2="582" y2="184" stroke="#000000" stroke-width="1.2" marker-end="url(#arrow)"/>
          <text x="596" y="172" font-size="8.5">Não</text>
          <rect x="515" y="184" width="135" height="36" rx="6" fill="#ffffff" stroke="#000000" stroke-width="1.2"/>
          <text x="582" y="200" text-anchor="middle">Registrar Status:</text>
          <text x="582" y="211" text-anchor="middle">Reprovado / Evadido</text>

          <!-- Fim -->
          <line x1="650" y1="45" x2="705" y2="45" stroke="#000000" stroke-width="1.2" marker-end="url(#arrow)"/>
          <line x1="650" y1="202" x2="717" y2="202" stroke="#000000" stroke-width="1.2"/>
          <line x1="717" y1="202" x2="717" y2="59" stroke="#000000" stroke-width="1.2" marker-end="url(#arrow)"/>
          <circle cx="717" cy="45" r="11" fill="none" stroke="#000000" stroke-width="1.5"/>
          <circle cx="717" cy="45" r="6" fill="#000000"/>
        </svg>
      </div>

      <h3>5.3 Modelo Entidade Relacionamento Completo (8 Entidades Normalizadas)</h3>
      <div class="diagram-box avoid-break">
        <svg width="100%" height="265" viewBox="0 0 760 265" xmlns="http://www.w3.org/2000/svg" style="font-family: Arial, sans-serif; font-size: 9px;">
          <!-- Linha 1: USUARIO, TURMA, CURSO -->
          <rect x="20" y="12" width="155" height="68" fill="#ffffff" stroke="#000000" stroke-width="1.2"/>
          <rect x="20" y="12" width="155" height="17" fill="#eeeeee" stroke="#000000" stroke-width="1.2"/>
          <text x="97" y="24" text-anchor="middle" font-weight="bold">USUARIO</text>
          <text x="26" y="40">PK id_usuario</text>
          <text x="26" y="52">nome | email (UK)</text>
          <text x="26" y="64">senha_hash | perfil</text>
          <text x="26" y="75">ativo (boolean)</text>

          <rect x="295" y="12" width="175" height="68" fill="#ffffff" stroke="#000000" stroke-width="1.2"/>
          <rect x="295" y="12" width="175" height="17" fill="#eeeeee" stroke="#000000" stroke-width="1.2"/>
          <text x="382" y="24" text-anchor="middle" font-weight="bold">TURMA</text>
          <text x="301" y="40">PK id_turma</text>
          <text x="301" y="52">FK id_curso | id_instrutor</text>
          <text x="301" y="64">codigo_turma | turno</text>
          <text x="301" y="75">vagas_totais | data_inicio/fim</text>

          <rect x="580" y="12" width="160" height="68" fill="#ffffff" stroke="#000000" stroke-width="1.2"/>
          <rect x="580" y="12" width="160" height="17" fill="#eeeeee" stroke="#000000" stroke-width="1.2"/>
          <text x="660" y="24" text-anchor="middle" font-weight="bold">CURSO</text>
          <text x="586" y="40">PK id_curso</text>
          <text x="586" y="52">nome_curso | ementa</text>
          <text x="586" y="64">carga_horaria</text>
          <text x="586" y="75">ativo (boolean)</text>

          <!-- Linha 2: ALUNO, MATRICULA, AULA -->
          <rect x="20" y="102" width="155" height="72" fill="#ffffff" stroke="#000000" stroke-width="1.2"/>
          <rect x="20" y="102" width="155" height="17" fill="#eeeeee" stroke="#000000" stroke-width="1.2"/>
          <text x="97" y="114" text-anchor="middle" font-weight="bold">ALUNO</text>
          <text x="26" y="130">PK id_aluno</text>
          <text x="26" y="142">UK cpf | nome_completo</text>
          <text x="26" y="154">data_nascimento | telefone</text>
          <text x="26" y="166">email | bairro | escolaridade</text>

          <rect x="295" y="102" width="175" height="72" fill="#ffffff" stroke="#000000" stroke-width="1.2"/>
          <rect x="295" y="102" width="175" height="17" fill="#eeeeee" stroke="#000000" stroke-width="1.2"/>
          <text x="382" y="114" text-anchor="middle" font-weight="bold">MATRICULA</text>
          <text x="301" y="130">PK id_matricula</text>
          <text x="301" y="142">FK id_aluno | id_turma</text>
          <text x="301" y="154">data_matricula | ordem_espera</text>
          <text x="301" y="166">status (Ativa/Espera/Concluído)</text>

          <rect x="580" y="102" width="160" height="72" fill="#ffffff" stroke="#000000" stroke-width="1.2"/>
          <rect x="580" y="102" width="160" height="17" fill="#eeeeee" stroke="#000000" stroke-width="1.2"/>
          <text x="660" y="114" text-anchor="middle" font-weight="bold">AULA</text>
          <text x="586" y="130">PK id_aula</text>
          <text x="586" y="142">FK id_turma</text>
          <text x="586" y="154">data_aula | horas_aula</text>
          <text x="586" y="166">conteudo_ministrado</text>

          <!-- Linha 3: AUDITORIA_LOG, CERTIFICADO, FREQUENCIA -->
          <rect x="20" y="195" width="155" height="60" fill="#ffffff" stroke="#000000" stroke-width="1.2"/>
          <rect x="20" y="195" width="155" height="17" fill="#eeeeee" stroke="#000000" stroke-width="1.2"/>
          <text x="97" y="207" text-anchor="middle" font-weight="bold">AUDITORIA_LOG</text>
          <text x="26" y="223">PK id_log | FK id_usuario</text>
          <text x="26" y="235">acao | tabela_afetada</text>
          <text x="26" y="247">data_hora | ip_origem</text>

          <rect x="295" y="195" width="175" height="60" fill="#ffffff" stroke="#000000" stroke-width="1.2"/>
          <rect x="295" y="195" width="175" height="17" fill="#eeeeee" stroke="#000000" stroke-width="1.2"/>
          <text x="382" y="207" text-anchor="middle" font-weight="bold">CERTIFICADO</text>
          <text x="301" y="223">PK id_certificado | FK id_mat</text>
          <text x="301" y="235">UK hash_validacao</text>
          <text x="301" y="247">data_emissao | perc_frequencia</text>

          <rect x="580" y="195" width="160" height="60" fill="#ffffff" stroke="#000000" stroke-width="1.2"/>
          <rect x="580" y="195" width="160" height="17" fill="#eeeeee" stroke="#000000" stroke-width="1.2"/>
          <text x="660" y="207" text-anchor="middle" font-weight="bold">FREQUENCIA</text>
          <text x="586" y="223">PK id_frequencia</text>
          <text x="586" y="235">FK id_aula | id_matricula</text>
          <text x="586" y="247">presente | justificativa</text>

          <!-- Relacionamentos -->
          <line x1="175" y1="45" x2="295" y2="45" stroke="#000000" stroke-width="1.1"/>
          <text x="235" y="40" text-anchor="middle" font-size="8">1 : N (ministra)</text>

          <line x1="580" y1="45" x2="470" y2="45" stroke="#000000" stroke-width="1.1"/>
          <text x="525" y="40" text-anchor="middle" font-size="8">1 : N (possui)</text>

          <line x1="175" y1="138" x2="295" y2="138" stroke="#000000" stroke-width="1.1"/>
          <text x="235" y="133" text-anchor="middle" font-size="8">1 : N (realiza)</text>

          <line x1="382" y1="80" x2="382" y2="102" stroke="#000000" stroke-width="1.1"/>
          <text x="405" y="94" font-size="8">1 : N</text>

          <line x1="470" y1="65" x2="580" y2="125" stroke="#000000" stroke-width="1.1"/>
          <text x="530" y="88" font-size="8">1 : N</text>

          <line x1="382" y1="174" x2="382" y2="195" stroke="#000000" stroke-width="1.1"/>
          <text x="405" y="187" font-size="8">1 : 1</text>

          <line x1="470" y1="155" x2="580" y2="215" stroke="#000000" stroke-width="1.1"/>
          <text x="525" y="177" font-size="8">1 : N</text>

          <line x1="660" y1="174" x2="660" y2="195" stroke="#000000" stroke-width="1.1"/>
          <text x="678" y="187" font-size="8">1 : N</text>

          <line x1="97" y1="80" x2="97" y2="195" stroke="#000000" stroke-width="1" stroke-dasharray="3,2"/>
        </svg>
      </div>

      <h3>5.4 Diagrama de Arquitetura Lógica em Três Camadas</h3>
      <div class="diagram-box avoid-break">
        <svg width="100%" height="135" viewBox="0 0 760 135" xmlns="http://www.w3.org/2000/svg" style="font-family: Arial, sans-serif; font-size: 9.5px;">
          <rect x="25" y="18" width="200" height="95" rx="6" fill="#ffffff" stroke="#000000" stroke-width="1.3"/>
          <rect x="25" y="18" width="200" height="22" rx="4" fill="#eeeeee" stroke="#000000" stroke-width="1.3"/>
          <text x="125" y="33" text-anchor="middle" font-weight="bold">1. Camada de Apresentação</text>
          <text x="125" y="56" text-anchor="middle">Interface Web Responsiva</text>
          <text x="125" y="71" text-anchor="middle">(HTML5, CSS3, JavaScript)</text>
          <text x="125" y="92" text-anchor="middle" font-size="8.5">Acesso via Navegador (PC / Mobile)</text>

          <line x1="225" y1="65" x2="280" y2="65" stroke="#000000" stroke-width="1.3"/>
          <text x="252" y="58" text-anchor="middle" font-size="8.5">HTTPS / JSON</text>

          <rect x="280" y="18" width="200" height="95" rx="6" fill="#ffffff" stroke="#000000" stroke-width="1.3"/>
          <rect x="280" y="18" width="200" height="22" rx="4" fill="#eeeeee" stroke="#000000" stroke-width="1.3"/>
          <text x="380" y="33" text-anchor="middle" font-weight="bold">2. Camada de Aplicação (API)</text>
          <text x="380" y="56" text-anchor="middle">Serviço RESTful e Regras de Negócio</text>
          <text x="380" y="71" text-anchor="middle">(Autenticação RBAC, PDF, Logs)</text>
          <text x="380" y="92" text-anchor="middle" font-size="8.5">Hospedagem em Nuvem / Servidor</text>

          <line x1="480" y1="65" x2="535" y2="65" stroke="#000000" stroke-width="1.3"/>
          <text x="507" y="58" text-anchor="middle" font-size="8.5">SQL / TLS</text>

          <rect x="535" y="18" width="200" height="95" rx="6" fill="#ffffff" stroke="#000000" stroke-width="1.3"/>
          <rect x="535" y="18" width="200" height="22" rx="4" fill="#eeeeee" stroke="#000000" stroke-width="1.3"/>
          <text x="635" y="33" text-anchor="middle" font-weight="bold">3. Camada de Persistência</text>
          <text x="635" y="56" text-anchor="middle">Banco de Dados Relacional</text>
          <text x="635" y="71" text-anchor="middle">(PostgreSQL / MySQL)</text>
          <text x="635" y="92" text-anchor="middle" font-size="8.5">Backup Automatizado e Integridade</text>
        </svg>
      </div>
    `;

    const docs = {
      1: `
        ${headerFatec}
        <h1>CARTA DE SOLICITAÇÃO À EMPRESA / INSTITUIÇÃO</h1>
        <p style="text-align: right; margin-top: 12px;">São Sebastião, 24 de agosto de 2026.</p>
        <p style="margin-top: 12px;">
          <strong>À Instituição:</strong> Centro Integrado Profissionalizante (CIP) | Prefeitura Municipal de São Sebastião<br/>
          <strong>CNPJ:</strong> 46.482.832/0001-92<br/>
          <strong>Prezada Sra. Nívea Quinsan,</strong>
        </p>
        <p style="text-indent: 1.25cm;">
          Vimos pela presente, solicitar a autorização de V.Sa. aos portadores da presente, relacionados abaixo, alunos do 2º semestre do Curso Superior de Tecnologia em Análise e Desenvolvimento de Sistemas da Faculdade de Tecnologia de São Sebastião, do Centro Paula Souza, para realização de um trabalho acadêmico referente à extensão na disciplina <strong>Projeto Integrador</strong>.
        </p>
        <p style="text-indent: 1.25cm;">
          Informamos a V.Sa. que se trata de um trabalho acadêmico curricular com a finalidade de conhecer e observar uma situação da instituição e propor sugestões de melhorias, sem a necessidade de implementação pela empresa caso não tenha interesse.
        </p>
        <p style="text-indent: 1.25cm;">
          Os dados colhidos serão apresentados à instituição ao final do trabalho ou quando solicitado, se preferirem, respeitando o sigilo institucional e a Lei Geral de Proteção de Dados (LGPD).
        </p>
        <p style="text-indent: 1.25cm;">
          Esperamos contar com a cooperação de V.Sa. e enviamos nossas saudações cordiais.
        </p>
        <p style="margin-top: 12px;"><strong>Alunos(as) Integrantes (em ordem alfabética):</strong></p>
        <ul>
          <li>André</li>
          <li>Laura</li>
          <li>Leandro</li>
          <li>Marcelo</li>
          <li>Ruan</li>
        </ul>
        <div class="signature-box avoid-break" style="margin-top: 24px;">
          <p style="margin-bottom: 36px;"><strong>Autorização Institucional (Assinatura Eletrônica via Gov.br):</strong></p>
          <div style="border-top: 1px solid #000000; width: 85%; padding-top: 5px;">
            <strong>Nívea Quinsan</strong><br/>
            Responsável pelo Centro Integrado Profissionalizante (CIP)<br/>
            Prefeitura Municipal de São Sebastião | CNPJ: 46.482.832/0001-92
          </div>
        </div>
      `,
      2: `
        ${headerFatec}
        <h1>DOCUMENTO FORMAL SOBRE O ENTENDIMENTO DO PROBLEMA</h1>
        <table>
          <tr><th style="width: 30%;">Instituição Parceira</th><td>Centro Integrado Profissionalizante (CIP) | Prefeitura Municipal de São Sebastião</td></tr>
          <tr><th>CNPJ</th><td>46.482.832/0001-92 (CNPJ da Prefeitura Municipal de São Sebastião)</td></tr>
          <tr><th>Responsável na Unidade</th><td>Nívea Quinsan</td></tr>
          <tr><th>Equipe Acadêmica</th><td>André, Laura, Leandro, Marcelo, Ruan</td></tr>
        </table>
        <h2>1. CONTEXTUALIZAÇÃO DO CENÁRIO ATUAL</h2>
        <p style="text-indent: 1.25cm;">
          O Centro Integrado Profissionalizante (CIP) é uma unidade pública vinculada à administração municipal de São Sebastião/SP, dedicada à oferta gratuita de cursos de qualificação profissional e capacitação técnica para jovens e adultos do município. Apesar da relevância social e da crescente procura pelos cursos, os processos internos de secretaria ainda dependem de fichas físicas e planilhas eletrônicas descentralizadas.
        </p>
        <h2>2. DESCRIÇÃO DO PROBLEMA CENTRAL</h2>
        <p style="text-indent: 1.25cm;">
          O problema central consiste na <strong>ausência de um sistema informatizado centralizado para gestão acadêmica e administrativa</strong>, gerando fragmentação das informações desde a inscrição do munícipe até a emissão de certificados.
        </p>
        <h2>3. GARGALOS OPERACIONAIS IDENTIFICADOS</h2>
        <ul>
          <li><strong>Redundância Cadastral:</strong> Reentrada manual de dados de cidadãos que participam de múltiplos cursos ao longo do ano.</li>
          <li><strong>Controle Manual de Vagas e Lista de Espera:</strong> Acompanhamento sujeito a atrasos na convocação de suplentes em caso de desistência.</li>
          <li><strong>Diário de Frequência em Papel:</strong> Necessidade de transcrição manual das listas de chamada e demora na identificação de evasão.</li>
          <li><strong>Conferência Morosa para Certificação:</strong> Verificação manual da frequência mínima de 75% e emissão individual sem validação digital rápida.</li>
        </ul>
        <h2>4. VISÃO DA SOLUÇÃO PROPOSTA</h2>
        <p style="text-indent: 1.25cm;">
          Concepção do <strong>Sistema Integrado de Gestão Acadêmica (SIG CIP)</strong>: aplicação web responsiva com cadastro único por CPF, gestão automatizada de turmas e lista de espera, chamada digital e emissão de certificados em PDF com código verificador.
        </p>
      `,
      3: `
        ${headerFatec}
        <h1>APLICAÇÃO DO FILTRO DE TRÊS PERGUNTAS (ESCOPO E MVP)</h1>
        <table>
          <tr><th style="width: 30%;">Projeto</th><td>Sistema Integrado de Gestão Acadêmica (SIG CIP)</td></tr>
          <tr><th>Instituição</th><td>Centro Integrado Profissionalizante (CIP) | CNPJ: 46.482.832/0001-92</td></tr>
          <tr><th>Responsável</th><td>Nívea Quinsan</td></tr>
        </table>
        <h2>1. QUAL PROBLEMA REAL E RELEVANTE ESTAMOS RESOLVENDO?</h2>
        <p style="text-indent: 1.25cm;">
          Resolvemos a fragmentação e a manualidade dos registros acadêmicos do CIP (inscrições, matrículas, controle de frequência e emissão de certificados), eliminando duplicidades cadastrais, lentidão no atendimento ao munícipe e retrabalho administrativo da secretaria.
        </p>
        <h2>2. QUEM SE BENEFICIA DIRETAMENTE E QUAL VALOR É ENTREGUE?</h2>
        <ul>
          <li><strong>Secretaria e Coordenação (Sra. Nívea Quinsan e equipe):</strong> Redução significativa do tempo operacional de emissão de certificados e relatórios gerenciais.</li>
          <li><strong>Instrutores:</strong> Lançamento ágil de frequência diária e cálculo automático de assiduidade.</li>
          <li><strong>Munícipes de São Sebastião:</strong> Matrícula rápida via CPF único e certificado digital verificável.</li>
        </ul>
        <h2>3. O ESCOPO CABE NO PRAZO E RECURSOS DISPONÍVEIS (MVP)?</h2>
        <p style="text-indent: 1.25cm;">
          <strong>Sim.</strong> O Produto Mínimo Viável (MVP) foi delimitado em 5 módulos essenciais para execução acadêmica de baixo custo (a ser dimensionado conforme o volume/lote de dados, infraestrutura em nuvem e disponibilidade da equipe): (1) Cadastro Único por CPF; (2) Gestão de Cursos e Turmas; (3) Matrículas e Lista de Espera; (4) Diário de Frequência Digital; e (5) Emissão de Certificados com Hash de Autenticação.
        </p>
      `,
      4: `
        ${headerFatec}
        <h1>MATRIZ 5W2H APLICADA AO PROJETO (SIG CIP)</h1>
        <table>
          <thead>
            <tr>
              <th>WHAT (O quê?)</th>
              <th>WHY (Por quê?)</th>
              <th>WHERE (Onde?)</th>
              <th>WHEN (Quando?)</th>
              <th>WHO (Quem?)</th>
              <th>HOW (Como?)</th>
              <th>HOW MUCH (Estimativa)</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Formalização e Diagnóstico</td>
              <td>Identificar gargalos reais da secretaria</td>
              <td>CIP São Sebastião</td>
              <td>Ago/2026</td>
              <td>Equipe P.I. e Nívea Quinsan</td>
              <td>Análise de fluxo e assinatura Gov.br</td>
              <td>Baixo custo (Dedicação acadêmica da equipe)</td>
            </tr>
            <tr>
              <td>Definição de Escopo (MVP)</td>
              <td>Evitar inflação de escopo</td>
              <td>Fatec São Sebastião</td>
              <td>Set/2026</td>
              <td>Equipe P.I. e Prof. Isleide</td>
              <td>Filtro de 3 Perguntas e Backlog</td>
              <td>Baixo custo (Ferramentas colaborativas)</td>
            </tr>
            <tr>
              <td>Modelagem UML e Banco de Dados</td>
              <td>Estruturar integridade e LGPD</td>
              <td>Fatec São Sebastião</td>
              <td>Set a Out/2026</td>
              <td>Leandro, Marcelo, André, Laura</td>
              <td>Diagramas UML, DER e normas ABNT</td>
              <td>Baixo custo (Ferramentas abertas e horas técnicas)</td>
            </tr>
            <tr>
              <td>Protótipo e Validação UI/UX</td>
              <td>Validar telas principais</td>
              <td>Homologação / CIP</td>
              <td>Out a Nov/2026</td>
              <td>Ruan e Equipe Técnica</td>
              <td>Prototipação web responsiva</td>
              <td>Baixo custo (Ambiente de testes e tempo da equipe)</td>
            </tr>
            <tr>
              <td>Entrega ExpoFatec e Relatórios</td>
              <td>Concluir extensão acadêmica</td>
              <td>12ª ExpoFatec</td>
              <td>Nov/2026</td>
              <td>Todos os integrantes</td>
              <td>Templates oficiais CPS</td>
              <td>Baixo custo (Documentação digital)</td>
            </tr>
            <tr>
              <td>Implantação Piloto e Nuvem</td>
              <td>Substituir papel com segurança</td>
              <td>Secretaria do CIP / Nuvem</td>
              <td>Ciclo seguinte (2027/1)</td>
              <td>Equipe Técnica, TI e CIP</td>
              <td>Dimensionamento do lote de dados e nuvem</td>
              <td>Baixo custo (A definir conforme lote de dados, nuvem e equipe)</td>
            </tr>
          </tbody>
        </table>
      `,
      5: `
        ${headerFatec}
        <h1>RELATÓRIO INDIVIDUAL DE ATIVIDADES DE EXTENSÃO</h1>
        <table>
          <tr><th style="width: 25%;">Nome do Aluno</th><td>André</td><th style="width: 15%;">RA:</th><td style="width: 20%;"></td></tr>
          <tr><th>Curso</th><td>CST em Análise e Desenvolvimento de Sistemas</td><th>Semestre</th><td>2º Semestre (2026/2)</td></tr>
          <tr><th>Disciplina</th><td>Projeto Integrador II</td><th>Professor</th><td>Isleide Wilson de Almeida Martins</td></tr>
          <tr><th>Instituição</th><td>Centro Integrado Profissionalizante (CIP)</td><th>CNPJ</th><td>46.482.832/0001-92</td></tr>
          <tr><th>Responsável CIP</th><td>Nívea Quinsan</td><th>Carga Horária</th><td>40 horas cumpridas</td></tr>
        </table>
        <h2>1. INTRODUÇÃO E DIAGNÓSTICO</h2>
        <p style="text-indent: 1.25cm;">
          Este relatório apresenta as atividades extensionistas realizadas junto ao Centro Integrado Profissionalizante (CIP) de São Sebastião. O diagnóstico identificou a necessidade de substituir registros manuais e planilhas isoladas de inscrições, frequência e certificação por um sistema web centralizado, denominado SIG CIP.
        </p>
        <h2>2. DESENVOLVIMENTO E ATUAÇÃO INDIVIDUAL</h2>
        <p style="text-indent: 1.25cm;">
          No âmbito do grupo (André, Laura, Leandro, Marcelo e Ruan), atuei diretamente no levantamento de todos os requisitos funcionais e não funcionais, na definição das regras de negócio (unicidade por CPF, controle automático de lista de espera e trava de 75% de assiduidade para certificação) e na consolidação da documentação técnica formal e do parecer de viabilidade.
        </p>
        <h2>3. RESULTADOS E CONSIDERAÇÕES FINAIS</h2>
        <p style="text-indent: 1.25cm;">
          O projeto entregou toda a arquitetura lógica, diagramas UML, modelo relacional de banco de dados e planejamento 5W2H concebido para operar com baixo custo (com dimensionamento futuro de nuvem, lote de dados e disponibilidade da equipe), cumprindo integralmente a carga horária de 40 horas de extensão.
        </p>
        <div class="avoid-break" style="margin-top: 28px;">
          <table>
            <tr>
              <td style="width: 33%; padding-top: 28px; text-align: center;">_______________________<br/><strong>André</strong><br/>Discente (RA: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)</td>
              <td style="width: 33%; padding-top: 28px; text-align: center;">_______________________<br/><strong>Prof. Isleide Wilson</strong><br/>Orientador Fatec</td>
              <td style="width: 33%; padding-top: 28px; text-align: center;">_______________________<br/><strong>Nívea Quinsan</strong><br/>Responsável CIP</td>
            </tr>
          </table>
        </div>
      `,
      6: `
        ${headerFatec}
        <h1>FICHA INDIVIDUAL DE EXTENSÃO ALUNO</h1>
        <table>
          <tr><th style="width: 22%;">Nome:</th><td style="width: 38%;">André</td><th style="width: 15%;">RA:</th><td style="width: 25%;"></td></tr>
          <tr><th>Curso:</th><td>Análise e Desenvolvimento de Sistemas</td><th>Semestre:</th><td>2º Semestre (2026/2)</td></tr>
          <tr><th>Disciplina:</th><td colspan="3">Projeto Integrador II</td></tr>
          <tr><th>Professor:</th><td colspan="3">Isleide Wilson de Almeida Martins</td></tr>
        </table>
        <h2>DADOS DO PROJETO</h2>
        <table>
          <tr><th style="width: 32%;">Título do projeto:</th><td>Sistema Integrado de Gestão Acadêmica para o Centro Integrado Profissionalizante (SIG CIP)</td></tr>
          <tr><th>Empresa / Instituição:</th><td>Centro Integrado Profissionalizante (CIP) | Prefeitura Municipal de São Sebastião</td></tr>
          <tr><th>CNPJ:</th><td>46.482.832/0001-92</td></tr>
          <tr><th>Responsável na empresa:</th><td>Nívea Quinsan</td></tr>
          <tr><th>Período de realização:</th><td>13/08/2026 a 26/11/2026</td></tr>
          <tr><th>Carga horária prevista:</th><td>40 horas &nbsp;&nbsp;|&nbsp;&nbsp; <strong>Carga horária cumprida:</strong> 40 horas</td></tr>
        </table>
        <h2>ATIVIDADES DESENVOLVIDAS</h2>
        <table>
          <tr><th style="width: 32%;">Problema identificado:</th><td>Controle manual e descentralizado de matrículas, frequência e certificados no CIP.</td></tr>
          <tr><th>Objetivos:</th><td>Especificar e modelar um sistema web centralizado para otimizar a secretaria escolar e a certificação.</td></tr>
          <tr><th>Metodologia adotada:</th><td>Pesquisa diagnóstica aplicada, Filtro de 3 Perguntas, Matriz 5W2H, UML e Modelagem Relacional.</td></tr>
          <tr><th>Principais resultados:</th><td>Especificação completa de requisitos (RF/RNF), regras de negócio, diagramas UML/DER e parecer técnico.</td></tr>
          <tr><th>Evidências anexadas:</th><td>Carta de Solicitação, Entendimento do Problema, 5W2H, Documentação Técnica e Relatório.</td></tr>
        </table>
        <div class="avoid-break" style="margin-top: 28px;">
          <table>
            <tr>
              <td style="width: 33%; padding-top: 28px; text-align: center;">_______________________<br/><strong>André</strong> (Aluno)</td>
              <td style="width: 33%; padding-top: 28px; text-align: center;">_______________________<br/><strong>Prof. Isleide Wilson</strong></td>
              <td style="width: 33%; padding-top: 28px; text-align: center;">_______________________<br/><strong>Nívea Quinsan</strong> (CIP)</td>
            </tr>
          </table>
        </div>
      `,
      7: `
        ${headerFatec}
        ${cartaCorpoComAssinaturas}

        <div class="page-break"></div>
        ${headerFatec}
        <h1>DOCUMENTAÇÃO TÉCNICA FORMAL DO SISTEMA (SIG CIP)</h1>
        <p style="text-align: center; font-size: 9.5pt; margin-bottom: 10px;">
          <strong>Projeto:</strong> Sistema Integrado de Gestão Acadêmica (SIG CIP) | <strong>Beneficiário:</strong> Centro Integrado Profissionalizante (CIP)
        </p>

        <h2>1. OBJETIVO E ESCOPO DO SISTEMA (SIG CIP)</h2>
        <p style="text-indent: 1.25cm;">
          O SIG CIP é uma solução web concebida especificamente para modernizar a gestão acadêmica e administrativa do Centro Integrado Profissionalizante de São Sebastião, substituindo controles manuais e planilhas isoladas por uma base única integrada acessível via navegador. A arquitetura foi projetada para operação de <strong>baixo custo</strong>, cuja infraestrutura definitiva (serviço em nuvem, capacidade de armazenamento e alocação da equipe técnica) será dimensionada em conjunto com a unidade conforme o lote real de dados a ser tratado.
        </p>

        <h2>2. REQUISITOS FUNCIONAIS (RF01 A RF12)</h2>
        <table>
          <thead>
            <tr><th style="width: 11%;">Código</th><th style="width: 27%;">Requisito Funcional</th><th>Descrição Técnica Detalhada</th></tr>
          </thead>
          <tbody>
            <tr><td><strong>RF01</strong></td><td>Autenticação e Controle de Acesso</td><td>Permitir login seguro por e-mail/usuário e senha criptografada, restringindo telas e ações conforme o perfil (Coordenação, Secretaria ou Instrutor).</td></tr>
            <tr><td><strong>RF02</strong></td><td>Recuperação e Gestão de Usuários</td><td>Permitir à coordenação cadastrar novos servidores/instrutores, redefinir credenciais e ativar ou inativar acessos sem excluir histórico.</td></tr>
            <tr><td><strong>RF03</strong></td><td>Cadastro Único de Munícipe (Aluno)</td><td>Cadastrar, consultar, editar e higienizar dados pessoais dos alunos utilizando o CPF como identificador único na base institucional.</td></tr>
            <tr><td><strong>RF04</strong></td><td>Histórico Acadêmico Consolidado</td><td>Exibir na ficha do aluno todos os cursos já realizados, em andamento, reprovações ou desistências anteriores no CIP.</td></tr>
            <tr><td><strong>RF05</strong></td><td>Gestão de Catálogo de Cursos</td><td>Permitir cadastrar e atualizar cursos com nome, ementa resumida, carga horária total, pré-requisitos e status (Ativo ou Inativo).</td></tr>
            <tr><td><strong>RF06</strong></td><td>Abertura e Gestão de Turmas</td><td>Vincular um curso a uma turma especificando código, turno (manhã, tarde, noite), dias da semana, data de início/término, instrutor e limite de vagas.</td></tr>
            <tr><td><strong>RF07</strong></td><td>Efetivação de Matrícula</td><td>Matricular alunos em turmas abertas com validação automática de disponibilidade de vagas e emissão de comprovante de inscrição.</td></tr>
            <tr><td><strong>RF08</strong></td><td>Gestão de Lista de Espera</td><td>Alocar automaticamente solicitações excedentes em fila cronológica de espera e promover o próximo candidato em caso de desistência formalizada.</td></tr>
            <tr><td><strong>RF09</strong></td><td>Diário de Frequência Digital</td><td>Permitir ao instrutor registrar aulas ministradas (data e conteúdo) e lançar presença (Presente, Ausente ou Justificado) por aluno.</td></tr>
            <tr><td><strong>RF10</strong></td><td>Cálculo Automático de Assiduidade</td><td>Calcular em tempo real o percentual acumulado de frequência de cada aluno com base na carga horária lançada e alertar risco de evasão.</td></tr>
            <tr><td><strong>RF11</strong></td><td>Emissão e Validação de Certificados</td><td>Gerar certificado em PDF com código verificador único (hash) para concluintes aprovados e disponibilizar consulta pública de autenticidade.</td></tr>
            <tr><td><strong>RF12</strong></td><td>Relatórios Gerenciais e Exportação</td><td>Gerar e exportar relatórios consolidados de inscritos, taxa de ocupação, evasão por turma e concluintes por período para prestação de contas.</td></tr>
          </tbody>
        </table>

        <div class="page-break"></div>
        ${headerFatec}
        <h2>3. REQUISITOS NÃO FUNCIONAIS (RNF01 A RNF08)</h2>
        <table>
          <thead>
            <tr><th style="width: 11%;">Código</th><th style="width: 27%;">Categoria / Requisito</th><th>Critério de Qualidade e Restrição Técnica</th></tr>
          </thead>
          <tbody>
            <tr><td><strong>RNF01</strong></td><td>Usabilidade e Interface</td><td>Interface web limpa, intuitiva e responsiva (computadores, tablets e smartphones), reduzindo o tempo de treinamento da secretaria.</td></tr>
            <tr><td><strong>RNF02</strong></td><td>Segurança e Criptografia</td><td>Armazenamento de senhas com algoritmo hash seguro (BCrypt ou Argon2) e tráfego de dados protegido sob protocolo HTTPS/TLS.</td></tr>
            <tr><td><strong>RNF03</strong></td><td>Conformidade com a LGPD</td><td>Tratamento de dados pessoais aderente à Lei nº 13.709/2018 (finalidade específica, minimização de dados e controle de acesso por perfil).</td></tr>
            <tr><td><strong>RNF04</strong></td><td>Trilha de Auditoria (Logs)</td><td>Registro automático de operações críticas (criação/alteração de matrículas, notas/frequência e emissão de certificados) com usuário e data/hora.</td></tr>
            <tr><td><strong>RNF05</strong></td><td>Desempenho e Tempo de Resposta</td><td>Tempo de resposta inferior a 2 segundos para consultas cadastrais por CPF e carregamento de diários de frequência em conexões padrão.</td></tr>
            <tr><td><strong>RNF06</strong></td><td>Disponibilidade e Backup</td><td>Rotina automatizada de cópia de segurança (backup) diária do banco de dados em nuvem, garantindo recuperação rápida em caso de falha.</td></tr>
            <tr><td><strong>RNF07</strong></td><td>Escalabilidade e Lote de Dados</td><td>Arquitetura preparada para crescer de forma modular conforme o volume real do lote de dados históricos e novas turmas incorporadas ao sistema.</td></tr>
            <tr><td><strong>RNF08</strong></td><td>Portabilidade e Baixo Custo</td><td>Utilização de tecnologias abertas e amplamente suportadas (PostgreSQL/MySQL, API REST e padrões Web), permitindo hospedagem flexível em nuvem ou servidor local.</td></tr>
          </tbody>
        </table>

        <h2>4. REGRAS DE NEGÓCIO (RN01 A RN06)</h2>
        <table>
          <thead>
            <tr><th style="width: 11%;">Código</th><th style="width: 27%;">Regra de Negócio</th><th>Definição Lógica e Aplicação</th></tr>
          </thead>
          <tbody>
            <tr><td><strong>RN01</strong></td><td>Unicidade Cadastral por CPF</td><td>Não é permitido cadastrar dois registros distintos para o mesmo CPF; novas inscrições reutilizam o cadastro existente do munícipe.</td></tr>
            <tr><td><strong>RN02</strong></td><td>Trava de Lotação de Turma</td><td>A quantidade de matrículas com status Ativa nunca pode ultrapassar o atributo vagas_totais definido na abertura da turma.</td></tr>
            <tr><td><strong>RN03</strong></td><td>Ordem Cronológica na Fila</td><td>A convocação de suplentes da lista de espera obedece rigorosamente à ordem cronológica de inscrição registrada pelo sistema.</td></tr>
            <tr><td><strong>RN04</strong></td><td>Conflito de Horário/Turno</td><td>Um aluno não pode manter duas matrículas ativas simultaneamente em turmas que ocorram no mesmo turno e dias da semana.</td></tr>
            <tr><td><strong>RN05</strong></td><td>Critério Mínimo de Certificação</td><td>A emissão do certificado fica bloqueada automaticamente caso o aluno possua frequência inferior a 75% ou status diferente de Concluído.</td></tr>
            <tr><td><strong>RN06</strong></td><td>Imutabilidade de Certificado Emitido</td><td>Após emitido, o registro do certificado e seu código verificador não podem ser alterados, admitindo apenas cancelamento formal auditado.</td></tr>
          </tbody>
        </table>

        <div class="page-break"></div>
        ${headerFatec}
        ${diagramasSvg}

        <div class="page-break"></div>
        ${headerFatec}
        <h2>6. PARECER TÉCNICO DE VIABILIDADE, NUVEM E DIMENSIONAMENTO</h2>
        <table>
          <tr><th style="width: 28%;">Dimensão Avaliada</th><th>Análise Técnica e Parecer</th></tr>
          <tr><td><strong>Viabilidade Técnica</strong></td><td><strong>Plenamente Viável:</strong> Arquitetura web em três camadas utilizando tecnologias abertas (PostgreSQL/MySQL, API REST e HTML5/CSS3/JS), dispensando instalação local nas estações do CIP e operando diretamente via navegador.</td></tr>
          <tr><td><strong>Infraestrutura, Nuvem e Custos</strong></td><td><strong>Baixo Custo Sob Dimensionamento:</strong> O projeto foi concebido com ferramentas open source para manter o custo operacional reduzido, sem comprometer valores fixos nesta etapa. A escolha do provedor em nuvem (ou servidor municipal), o dimensionamento de armazenamento conforme o lote de dados históricos e o cronograma de dedicação da equipe técnica serão alinhados em conjunto antes da implantação.</td></tr>
          <tr><td><strong>Viabilidade Operacional</strong></td><td>Alta aderência à rotina atual da secretaria e dos instrutores, reduzindo significativamente o tempo de conferência manual de listas de chamada, controle de lista de espera e emissão de certificados.</td></tr>
          <tr><td><strong>Conformidade Legal (LGPD)</strong></td><td>Atende aos requisitos de segurança da informação, controle de acesso por perfil (RBAC) e rastreabilidade via tabela de auditoria exigidos para dados pessoais de munícipes.</td></tr>
          <tr><td><strong>Parecer Conclusivo</strong></td><td><strong>FAVORÁVEL:</strong> Recomenda-se a validação formal deste pacote técnico e o agendamento da reunião técnica para definição do lote inicial de dados, escolha da infraestrutura em nuvem e planejamento da implantação piloto.</td></tr>
        </table>

        <div class="signature-box avoid-break" style="margin-top: 20px;">
          <p style="margin-bottom: 28px;"><strong>Validação Técnica e Institucional (Conferência Final):</strong></p>
          <div style="border-top: 1px solid #000000; width: 85%; padding-top: 5px;">
            <strong>Nívea Quinsan</strong><br/>
            Responsável pelo Centro Integrado Profissionalizante (CIP)<br/>
            Prefeitura Municipal de São Sebastião | CNPJ: 46.482.832/0001-92
          </div>
        </div>
      `,
      8: `
        ${headerFatec}
        ${cartaCorpoComAssinaturas}
      `
    };

    let currentDocId = 7;

    function selectDoc(id) {
      currentDocId = id;
      const container = document.getElementById('document-container');
      if (container && docs[id]) {
        container.innerHTML = docs[id];
      }
      document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('ring-2', 'ring-white', 'scale-[1.02]');
      });
      const activeBtn = document.getElementById('tab-' + id);
      if (activeBtn) {
        activeBtn.classList.add('ring-2', 'ring-white', 'scale-[1.02]');
      }
    }

    function exportToWord() {
      const content = document.getElementById('document-container').innerHTML;
      const fileNames = {
        1: '01_Carta_Solicitacao_Gov_CIP.doc',
        2: '02_Entendimento_do_Problema_CIP.doc',
        3: '03_Filtro_Tres_Perguntas_CIP.doc',
        4: '04_Matriz_5W2H_CIP.doc',
        5: '05_Relatorio_Pessoal_Andre_CIP.doc',
        6: '06_Ficha_Individual_Andre_CIP.doc',
        7: '07_Pacote_Completo_Nivea_CIP.doc',
        8: '08_Carta_Final_Teams_CIP.doc'
      };
      const header = `
        <html xmlns:o='urn:schemas-microsoft-com:office:office'
              xmlns:w='urn:schemas-microsoft-com:office:word'
              xmlns='http://www.w3.org/TR/REC-html40'>
        <head><meta charset='utf-8'><title>Documento Fatec</title>
        <style>
          @page { size: A4 portrait; margin: 1.5cm 1.5cm 1.5cm 2cm; }
          body { font-family: Arial, sans-serif; font-size: 11pt; line-height: 1.42; color: #111111; }
          h1 { font-size: 13pt; text-align: center; text-transform: uppercase; }
          h2 { font-size: 11pt; text-transform: uppercase; border-bottom: 1px solid #333333; }
          table { width: 100%; border-collapse: collapse; margin: 8px 0; font-size: 9.5pt; }
          th, td { border: 1px solid #333333; padding: 5px 7px; }
          th { background-color: #f0f0f0; }
        </style></head><body>`;
      const footer = '</body></html>';
      const blob = new Blob(['\ufeff', header + content + footer], { type: 'application/msword' });
      const url = URL.createObjectURL(blob);
      const link = document.createElement('a');
      link.href = url;
      link.download = fileNames[currentDocId] || 'Documento_Fatec.doc';
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
      URL.revokeObjectURL(url);
    }

    window.onload = function() {
      selectDoc(7);
    };
  </script>
</body>
</html>