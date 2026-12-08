# Site do Vereador Maicon Gonçalves

Site em PHP + MySQL, com painel para as notícias e o Friburgo no Mapa (envio e acompanhamento de demandas, em `/friburgo-no-mapa/`) que avisa o gabinete pelo Brevo.
Os endereços são os mesmos do WordPress antigo (`/noticias/`, `/slug-da-noticia/`…), então nenhum link do Google se perde.

## Subir na hospedagem (cPanel)

1. **Código**: cPanel › Git Version Control › Create › clone deste repositório.
   - Mais simples: clonar direto na pasta do site (ex.: `public_html`, precisa estar vazia).
   - Se já houver coisas em `public_html` (ex.: a pasta `plataformafl360`), clone em outra pasta e copie os arquivos para `public_html` **sem apagar** o que já existe lá.
2. **Banco**: cPanel › Bancos de dados MySQL › crie o banco, crie o usuário, adicione o usuário ao banco com **todos os privilégios**.
3. **.env**: copie `.env.example` para `.env` e preencha (banco, Brevo, `APP_URL`).
   De preferência coloque o `.env` **um nível acima** da pasta pública (ex.: `/home/conta/.env`). Na raiz do site também funciona; o `.htaccess` bloqueia o acesso.
4. **Instalar**: abra `https://seudominio/install/`, confira os itens e crie o seu acesso. O instalador cria as tabelas e importa os 6 artigos atuais. Depois disso ele trava sozinho.
5. **Painel**: `https://seudominio/admin/`.

Permissões: as pastas `uploads/` e `storage/` precisam permitir escrita (755 normalmente basta no cPanel).

Fotos grandes: o arquivo `.user.ini` sobe o limite de envio para 16 MB por foto. Se a hospedagem ignorar, ajuste `upload_max_filesize` e `post_max_size` em cPanel › MultiPHP INI Editor.

## Brevo (aviso de nova demanda)

- Gere a chave em Brevo › SMTP & API › Chaves de API e coloque em `BREVO_API_KEY`.
- O remetente (`MAIL_FROM_EMAIL`) precisa estar validado no Brevo (ideal: um e-mail do próprio domínio, com o domínio autenticado).
- As demandas chegam em `MAIL_TO` com as fotos em anexo (convertidas para JPG) e, quando a pessoa compartilha, a localização com link para o Google Maps.
- Se o envio falhar, os dados ficam registrados em `storage/logs/demandas-AAAA-MM.log`.

## Avisos para quem enviou a demanda

- Quando o gabinete aprova (vai à Prefeitura) e quando marca como resolvida, a pessoa recebe um e-mail com o protocolo e o link para acompanhar no mapa (dá para desmarcar na hora).
- Remetente: `PUBLIC_FROM_EMAIL` / `PUBLIC_FROM_NAME` (o e-mail do vereador, validado no Brevo). Vazio = usa `MAIL_FROM_EMAIL`.
- Registro dos envios em `storage/logs/avisos-AAAA-MM.log`.

## Novidades por e-mail (artigo novo)

- No formulário de demandas há a opção "Quero receber por e-mail as novidades do mandato". Só quem marca entra na lista (LGPD).
- Ao publicar um artigo, a caixa "Avisar por e-mail quem aceita novidades" manda o título e o link para essa lista. Cada artigo avisa uma vez só.
- Todo e-mail tem link de descadastro (`/descadastrar/`). Registro em `storage/logs/artigos-AAAA-MM.log`.

## Vídeos nas demandas

- A pessoa pode enviar 1 vídeo (além de até 3 fotos). O vídeo é comprimido **no próprio celular**, antes do envio: até 1 minuto, lado maior de 960 px, ~1 Mbps (1 min ≈ 7 MB). O site não fica mais pesado: o compressor (`js/video*.js`) só é baixado quando alguém escolhe um vídeo, e no mapa o vídeo só carrega quando a pessoa aperta play.
- Gera MP4 (H.264 + AAC) no Chrome, Safari e Android; WebM (VP9) nos navegadores sem H.264. Navegador sem suporte: aceita o arquivo original até 25 MB.
- Para atualizar o compressor: `cd tools && npm install && npm run video`, depois `python3 site/build.py`.
- Limites do PHP em `.user.ini` (32 MB por arquivo, 64 MB por envio).

## Exportar dados

- Painel › Demandas › Exportar dados (só administrador): planilha de pessoas (uma linha por pessoa) e de demandas.
- Cada exportação fica registrada em `storage/logs/exportacoes-AAAA-MM.log`.

## Níveis de acesso no painel

- **Administrador:** tudo, inclusive blog, Configurações, Usuários e excluir atendimentos.
- **Assessoria:** só as demandas (atendimentos e cadastrar demanda).
- Contas novas em Painel › Sistema › Usuários.

## Localização no formulário

Usa o GPS do aparelho (precisa de **https**), mostra um mapa do OpenStreetMap com pino que a pessoa pode arrastar para o ponto exato e preenche rua e bairro automaticamente pelo Nominatim (gratuito, sem chave).

## Estrutura

| Pasta | O que tem |
| --- | --- |
| `index.php` | Roteador do site (todas as páginas passam por ele) |
| `app/` | Núcleo em PHP e páginas geradas (`app/pages/`). Bloqueada para a web |
| `admin/` | Painel (artigos, categorias, configurações, conta) |
| `api/` | Envio das demandas (`demandas.php`) e endereço pela localização (`geocode.php`) |
| `install/` | Instalador, `schema.sql` (tabelas) e `seed.json` (artigos iniciais) |
| `uploads/` | Imagens enviadas pelo painel |
| `storage/` | Logs, cache e trava da instalação |
| `site/` | Fontes do layout + `build.py` (só para desenvolvimento) |

## Alterar o layout (desenvolvimento)

As páginas em `app/pages/` são geradas. Para mudar layout ou textos fixos:

```bash
cd tools && npm install   # uma vez (ícones)
python3 site/build.py     # edita site/src/* e roda isto
```

## Publicar artigos pelo Claude (MCP)

O site tem um servidor MCP em `/mcp/<MCP_SECRET>` (Streamable HTTP). O projeto "Gerador de Artigos" usa as ferramentas
`listar_categorias`, `listar_posts`, `obter_post`, `solicitar_upload_imagem`, `importar_imagem_url`, `criar_post`,
`atualizar_post` e `publicar_post`. Não existe ferramenta de excluir (só no painel).

1. No `.env` do servidor, crie `MCP_SECRET=` com 48+ caracteres aleatórios (`openssl rand -hex 32`). Vazio = MCP desligado (404).
2. No Claude: Configurações > Conectores > Adicionar conector personalizado, com a URL `https://maicongoncalves.com.br/mcp/<MCP_SECRET>`.
3. Ative o conector no projeto "Gerador de Artigos".

Foto: o Claude pede um link de upload (15 min, uso único), envia a foto com `curl -X PUT` e usa o `media_id` em `criar_post`.
A foto é salva sem EXIF/GPS, com 1688 px de largura, em WebP. Artigos nascem como **rascunho**, com um `url_preview` (7 dias, sem login).
Auditoria: tabela `mcp_log` (ferramenta, parâmetros sem texto do corpo, IP, resultado, id do artigo). Limites: 60 chamadas/min e 10 imagens/hora por IP.

## Fiscalize Você (compras da Prefeitura)

- Página `/fiscalize-voce/`, oculta por padrão: dá 404 para visitantes até marcar "Página aberta ao público" em Painel › Compras da Prefeitura › Configurações (flag `pagina_publica` na tabela `fv_config`). Fora do menu e do sitemap; `noindex` enquanto oculta.
- Dados: API de consulta do PNCP, filtrada pelo IBGE 3303401 (Nova Friburgo) e pelo CNPJ 28.606.630/0001-23 (Município). O valor por unidade vem do resultado homologado de cada item (valor total ÷ quantidade).
- Coleta: `php tools/fiscalize-coletar.php` (cron diário no cPanel; opções `--lista`, `--tempo=280`, `--recalcular`). O botão "Coletar agora" do painel roda ~50 s.
- Curadoria: compras entram como "nova"; só as "publicadas" aparecem. Itens corrigidos à mão não são sobrescritos pela coleta.
- Referências: cadastradas no painel (com fonte e link) ou, para materiais, a mediana do mesmo item em outras compras da Prefeitura (sempre marcada para conferir).
- Código: `app/fiscalize.php`, `admin/fiscalize*.php`, `site/src/fiscalize.html`, `api/fiscalize-erro.php`.
- **Avisos de editais por e-mail** (`app/fiscalize_avisos.php`): liga/desliga em Painel › Fiscalize Você › Configurações (`avisos_ativos`). Ligado, a página mostra o formulário "Saiba quando a Prefeitura for contratar" (e-mail + áreas e/ou palavras-chave). A pessoa confirma pelo link do e-mail (dupla confirmação) e gerencia ou sai em `/avisos-de-editais/?t=TOKEN`.
  - Entram editais com prazo de proposta ainda aberto (`dataEncerramentoProposta` do PNCP) ou, sem esse dado, das modalidades com disputa publicados nos últimos 3 dias. Dispensa e inexigibilidade sem prazo não entram.
  - O resumo sai no fim de `tools/fiscalize-coletar.php` (não precisa de cron novo), no máximo 1 e-mail por pessoa por dia; botão "Enviar resumo agora" no painel. Tabela `fv_avisos`; coluna `fv_compras.aviso_em`.
  - Envio pelo Brevo (mesmo remetente dos avisos de artigo). Plano grátis: 300 e-mails/dia.

## Amigos do Bem (instituições que recebem doações)

- Páginas: `/amigos-do-bem/` (lista com filtro por tipo de doação, bairro e busca, pedidos urgentes e mapa) e `/amigos-do-bem/{slug}/` (página de cada instituição). Fora do menu e do sitemap; `noindex` até ligar "Aparecer no Google".
- Painel: Amigos do Bem › Instituições (cadastro, fotos, tipos aceitos, pedidos urgentes, PIX, responsável, conferência a cada 90 dias), Tipos de doação, Importar planilha (CSV) e Configurações (link aberto/fechado, Google, apagar exemplos).
- Cada instituição tem um link secreto `/amigos-do-bem/atualizar/{token}/` para atualizar pedidos urgentes, tipos e horários sem senha.
- "Sua instituição quer participar?" cria um rascunho e um atendimento no painel. Cliques no WhatsApp são contados por instituição.
- As 6 instituições de exemplo (fictícias, imagens em `img/amigos-exemplo/`) são criadas na primeira vez que as tabelas são criadas; apague em Configurações antes de lançar.
- Código: `app/amigos.php`, `admin/amigos*.php`, `site/src/amigos*.html`, `api/amigos-*.php`.

## Armazenamento e backup (Painel › Sistema › Armazenamento e backup)

- **Miniaturas:** `api/foto.php?...&s=s` (320 px) e `&s=m` (720 px) geram e guardam miniaturas em `storage/demandas/_thumbs/`. O mapa e o painel usam as miniaturas; a foto inteira só abre ao ampliar.
- **Vídeos:** comprimidos no celular (960 px, ~1 Mbps, até 60 s). Se o navegador não conseguir comprimir, o limite do envio sem compressão é 15 MB.
- **Backup semanal só deste site** (`app/backup.php`, `tools/backup.php`):
  - banco inteiro exportado em SQL → `banco-AAAA-MM-DD_HHMMSS.zip` (ficam os 8 últimos no Drive e 2 no servidor, em `storage/backup/`);
  - fotos e vídeos incrementais → `arquivos-…-parteN.zip` (até ~400 MB cada; só o que é novo desde o último backup, controlado por `storage/backup/manifesto.json`);
  - com senha definida no painel, os .zip saem criptografados (AES-256, abrir com 7-Zip/WinRAR);
  - envio para o Google Drive via OAuth (escopo `drive.file`), pasta "Backup – site vereador Maicon Gonçalves"; falha manda e-mail para o gabinete.
- **Cron (cPanel):** `20 4 * * 0 /usr/local/bin/php /home/xdigcomb/maicongoncalves.com.br/tools/backup.php >/dev/null 2>&1`
- **Restaurar:** importar o .sql do `banco-*.zip` mais recente no phpMyAdmin; extrair todos os `arquivos-*.zip` na pasta do site, do mais antigo para o mais novo; código vem do GitHub e o `.env` fica guardado à parte.

## Impostômetro de Nova Friburgo (`/impostometro-nova-friburgo/`)

- Publicado: no menu (antes do Friburgo no Mapa), no sitemap e liberado para o Google.
- Dados: o que a Prefeitura declara ao Tesouro Nacional (API pública do Siconfi, IBGE 3303401):
  - ano fechado: DCA Anexos I-C (receitas), I-D (despesas por tipo) e I-E (despesas por área), valores **liquidados**;
  - ano corrente: RREO Anexo 01 (bimestral), usado no contador;
  - população: estimativas do IBGE.
- `app/impostometro.php` busca, confere (soma por área tem de bater com o total) e guarda o resumo em `storage/impostometro.json`. A página atualiza sozinha depois de responder quando o resumo passa de 3 dias; se a API cair, usa o último resumo ou o retrato em `app/data/impostometro-base.json`.
- Contador: último número oficial do ano + ritmo do mesmo período do ano anterior (estimativa, ajusta quando sai o próximo bimestre).
- Seção "Ruas e obras": IPTU × urbanismo (função 15) × obras e equipamentos (investimentos), do primeiro ao último ano fechado, corrigidos pelo IPCA médio anual (IBGE, tabela 1737). Abaixo, as demandas de infraestrutura do Friburgo no Mapa (só publicadas/resolvidas; categorias em `IM_INFRA`).
- Cron opcional: `10 5 * * 1 /usr/local/bin/php /home/xdigcomb/maicongoncalves.com.br/tools/impostometro-coletar.php >/dev/null 2>&1` (`--tudo` rebusca todos os anos).

## Páginas novas (dez/2026): Obras da cidade, Mandato em números e Como resolver

Abertas para quem tiver o link, mas fora do menu, do sitemap e do Google (`noindex`). Para divulgar, tire o `robots` do bloco da página em `index.php` e inclua o endereço em `app/sitemap.php`.

- **/obras-da-cidade/**: contratos de obras e serviços de engenharia da Prefeitura no PNCP (`app/obras.php`). A coleta roda junto com o cron do Fiscalize Você (`tools/fiscalize-coletar.php`) e pelo botão "Coletar agora" em Painel › Obras da cidade. Só aparecem as obras **publicadas**. O gabinete define título, bairro, situação (Parada, Atrasada…), nota pública e valor pago. Moradores mandam fotos (`api/obra-foto.php`), que ficam guardadas fora da web e só aparecem depois de aprovadas.
- **/mandato/**: propostas do mandato (`app/mandato.php`, Painel › Mandato) com fase, números do mandato e consulta pública (voto apoio/não apoio e opiniões moderadas, `api/mandato-opiniao.php`). Rascunhos só aparecem para quem está logado. Os dois primeiros itens (foro e bets) entram como rascunho para o gabinete conferir.
- **/como-resolver/**: guia de serviços com conteúdo fixo em `app/guia.php` (telefones, endereços e fontes conferidos em 08/12/2026). Para corrigir, edite o arquivo e rode o build.
