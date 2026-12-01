# SIG CIP — Painel de fluxo

Painel PHP 8.4 para o Projeto Integrador da FATEC São Sebastião.

- Quadro Kanban responsivo com quatro etapas.
- Login e cadastro com Supabase Auth.
- Cartões persistidos em PostgreSQL/Supabase com Row Level Security.
- Gerador dos oito documentos originais em `docs.php`.
- Implantação Vercel via FrankenPHP + Caddy.

Variáveis Vercel: `SUPABASE_URL` e `SUPABASE_PUBLISHABLE_KEY`.

O schema SQL está em `database/schema.sql`. Consulte `README.txt` para instruções de configuração.
