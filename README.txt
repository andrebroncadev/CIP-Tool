SIG CIP — PAINEL PHP + SUPABASE
================================

ARQUITETURA
- index.php: painel Kanban responsivo com quatro etapas e autenticação.
- api.php: API PHP que valida o token Supabase e persiste os cartões no PostgreSQL via PostgREST.
- docs.php: gerador original dos oito documentos, diagramas, impressão/PDF e exportação Word.
- assets/: estilos e JavaScript.
- database/schema.sql: estrutura da tabela e políticas RLS.
- Dockerfile.vercel: runtime PHP 8.4 com FrankenPHP para Vercel.

REQUISITOS
- PHP 8.4 no contêiner FrankenPHP.
- Projeto Supabase com Auth e tabela public.cip_kanban_cards.
- Variáveis de ambiente SUPABASE_URL e SUPABASE_PUBLISHABLE_KEY.

SUPABASE
1. Abra o SQL Editor do projeto Supabase.
2. Execute database/schema.sql (a tabela já foi criada no projeto associado durante a configuração).
3. Em Authentication, habilite cadastro por e-mail/senha. Se confirmação de e-mail estiver habilitada, confirme o endereço antes de entrar.
4. A aplicação usa a chave publishable no navegador e o token da sessão para aplicar RLS. Não use service_role no frontend.

VERCEL
- Projeto: cip-tool
- Framework: Container
- Build automático pela branch main do GitHub.
- Configure SUPABASE_URL e SUPABASE_PUBLISHABLE_KEY em Production, Preview e Development.
- O estado do quadro fica no Supabase; o contêiner não depende de arquivos locais persistentes.

FUNCIONALIDADES
- Login e criação de conta.
- Criar, editar e excluir cartões.
- Arrastar cartões entre Demonstração, Levantamento de escopo, Proposta e Contrato.
- Buscar por título, descrição e responsável; filtrar responsável.
- Atualização persistente no banco PostgreSQL.
- Gerador de documentos 1 a 8 preservado, com impressão/PDF e exportação Word (.doc).

SEGURANÇA
- A tabela usa Row Level Security e exige usuário autenticado.
- A API não aceita operações sem Bearer token.
- A chave publishable é pública por projeto; nunca publique a chave service_role.
- Revise os documentos antes de protocolar, principalmente nomes, datas, RA e assinaturas.
