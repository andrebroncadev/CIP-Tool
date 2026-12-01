SIG CIP — PACOTE PHP
====================

CONTEÚDO
- index.php: painel Kanban responsivo com quatro etapas (Demonstração, Levantamento de escopo, Proposta e Contrato).
- api.php: API PHP para criar, editar, mover e excluir cartões.
- docs.php: gerador de documentos originais do HTML fornecido, com os 8 documentos, diagramas, impressão/PDF e exportação Word (.doc), adaptado para celular.
- assets/: estilos e JavaScript do painel.
- data/cards.json: armazenamento inicial vazio dos cartões.

REQUISITOS
- PHP 8.0 ou superior (PHP 8.1+ recomendado).
- Servidor Apache ou Nginx com PHP habilitado.
- A pasta data/ precisa ter permissão de escrita para o PHP (normalmente 755 ou 775, conforme o provedor).
- Não precisa de MySQL, Composer, Node.js ou chave de API.

INSTALAÇÃO
1. Extraia o ZIP no computador.
2. Envie o conteúdo da pasta cip-php para a pasta pública do seu site (por exemplo public_html/sig-cip/ ou o diretório raiz do subdomínio).
3. Confirme que o servidor está executando PHP 8+.
4. Dê permissão de escrita à pasta data/ e ao arquivo data/cards.json para o usuário do PHP.
5. Abra o endereço publicado. A página inicial é index.php.

FUNCIONALIDADES
- Criar, editar e excluir cartões.
- Arrastar cartões entre as quatro etapas.
- Buscar por título, descrição ou responsável; filtrar por responsável.
- Persistência no servidor em JSON com bloqueio de escrita.
- Gerador com os documentos 1 a 8 preservados a partir do HTML enviado.
- Impressão/Salvar em PDF pelo navegador e exportação Word compatível (.doc).
- Interface adaptável a celular, tablet e desktop.

IMPORTANTE SOBRE HOSPEDAGEM
Este pacote é PHP tradicional. Ele precisa de hospedagem que execute PHP (Apache/Nginx com PHP ou hospedagem compartilhada PHP). Vercel não oferece PHP nativo como runtime tradicional. É possível executar PHP por contêiner/Docker, mas esta versão grava cartões em arquivo JSON local; em ambiente serverless/efêmero, esse armazenamento não deve ser tratado como persistência durável. Para usar exatamente este ZIP, prefira hospedagem PHP convencional com disco persistente. Para Vercel, será necessário adaptar o backend para banco/armazenamento persistente e configurar o runtime de contêiner. O ZIP não contém credenciais nem depende de serviços pagos.

SEGURANÇA / USO
O painel não possui autenticação de usuários nesta versão. Não publique informações pessoais, dados sensíveis ou conteúdo institucional restrito sem colocar autenticação e HTTPS na frente da aplicação. A pasta data/ inclui proteção .htaccess para Apache; em Nginx, configure bloqueio equivalente para /data/.

OBSERVAÇÕES
- Os cartões começam vazios para evitar criar registros fictícios sobre a equipe ou a instituição.
- O gerador preserva o conteúdo dos oito documentos do HTML original. Revise nomes, datas, RA, assinaturas e informações institucionais antes de protocolar qualquer documento.
- A exportação Word usa HTML no formato .doc (compatível com Microsoft Word e LibreOffice), não DOCX nativo.
