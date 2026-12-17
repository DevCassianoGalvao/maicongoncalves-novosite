#!/usr/bin/env python3
"""Gera as páginas PHP do site a partir de site/src.

    python3 site/build.py

Saída:
  app/pages/*.php   páginas (layout + conteúdo), incluídas pelo roteador /index.php
  app/icons.php     ícones usados pelo PHP (função icon())
  site.css, site.js estilos e scripts públicos (raiz)
  install/seed.json artigos, categorias e configurações iniciais para o instalador

Precisa dos ícones Phosphor: cd tools && npm install
"""
import json, re, os, html, shutil, glob, hashlib

SITE = os.path.dirname(os.path.abspath(__file__))
REPO = os.path.dirname(SITE)
SRC = os.path.join(SITE, 'src')
PAGES = os.path.join(REPO, 'app', 'pages')
ICONS = os.path.join(REPO, 'tools', 'node_modules', '@phosphor-icons', 'core', 'assets')
e = html.escape


def read(n): return open(os.path.join(SRC, n), encoding='utf-8').read()


def svg(name, kind='i'):
    if name == 'whatsapp':  # logo oficial enviado pelo cliente (src/whatsapp.svg)
        d = re.search(r'<path d="([^"]+)"', read('whatsapp.svg')).group(1)
        return f'<svg class="ic" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true"><path d="{d}"/></svg>'
    w = {'i': 'regular', 'ib': 'bold', 'if': 'fill'}[kind]
    f = os.path.join(ICONS, w, name + ('' if w == 'regular' else '-' + w) + '.svg')
    inner = re.search(r'<svg[^>]*>(.*)</svg>', open(f, encoding='utf-8').read(), re.S).group(1)
    return f'<svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">{inner}</svg>'


SCR = read('_scr.html')


def render(t, **kw):
    t = t.replace('{{scr}}', SCR)
    for k, v in kw.items(): t = t.replace('{{' + k + '}}', v)
    t = re.sub(r'\{\{(i|ib|if):([a-z0-9-]+)\}\}', lambda m: svg(m.group(2), m.group(1)), t)
    left = re.findall(r'\{\{[^}]+\}\}', t)
    assert not left, left
    return t


def phps(s): return "'" + s.replace('\\', '\\\\').replace("'", "\\'") + "'"


def version(f): return hashlib.md5(open(os.path.join(SRC, f), 'rb').read()).hexdigest()[:8]


def version_js():
    fs = sorted(glob.glob(os.path.join(REPO, 'js', '*.js')))
    return hashlib.md5(b''.join(open(f, 'rb').read() for f in fs)).hexdigest()[:4] if fs else ''


def paths(t):
    """Links e arquivos passam a respeitar a subpasta do site (constante B)."""
    t = re.sub(r'((?:href|src|data-full|action)=")/(?!/)', r'\1<?= B ?>/', t)
    t = re.sub(r'((?:src|data-full)=")img/', r'\1<?= B ?>/img/', t)
    t = t.replace('href="site.css"', f'href="<?= B ?>/site.css?v={version("site.css")}"')
    t = t.replace('src="site.js"', f'src="<?= B ?>/site.js?v={version("site.js")}"')
    t = t.replace('src="radar.js"', f'src="<?= B ?>/radar.js?v={version("radar.js")}{version_js()}"')
    return t


HEAD, HEADER, FOOTER = read('_head.html'), read('_header.html'), read('_footer.html')
NAV = ('home', 'hist', 'fl', 'pen', 'news', 'imp', 'radar')


def page(name, title, desc, body, nav='', intro='false', ft_top='', kind=''):
    head = render(HEAD, intro=intro)
    header = render(HEADER, **{'on_' + k: ('is-on' if nav == k else '') for k in NAV})
    footer = render(FOOTER, ft_top=ft_top)
    doc = f'''<?php
defined('APP') or exit;
$meta = ($meta ?? []) + ['title' => {phps(title)}, 'description' => {phps(desc)}, 'page' => {phps(kind)}];
?><!doctype html>
<html lang="pt-BR" data-base="<?= e(B) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php require ROOT . '/app/views/meta.php'; ?>
{head}</head>
<body>
{header}
{render(body)}
{footer}
</body>
</html>
'''
    open(os.path.join(PAGES, name + '.php'), 'w', encoding='utf-8').write(paths(doc))


os.makedirs(PAGES, exist_ok=True)
for f in glob.glob(os.path.join(PAGES, '*.php')): os.remove(f)

bairros = read('_bairros.txt').split('\n')
with open(os.path.join(REPO, 'app', 'bairros.php'), 'w', encoding='utf-8') as out:  # lista para o painel
    out.write("<?php\n// Gerado por site/build.py a partir de site/src/_bairros.txt.\nreturn " + json.dumps([b for b in bairros[1:] if b.strip()], ensure_ascii=False).replace('[', '[', 1) + ";\n")
bopts = '<option value="">' + e(bairros[0]) + '</option>' + ''.join(f'<option>{e(b)}</option>' for b in bairros[1:] if b.strip())
T = 'Vereador Maicon Gonçalves'
page('home', 'Vereador Maicon Gonçalves | Nova Friburgo – RJ', 'Site oficial do vereador Maicon Gonçalves, de Nova Friburgo (RJ): ações do mandato, projetos de lei, programas FL360 e Peneira Descobrindo Talentos, notícias e contato direto com o gabinete.', read('index.html'), nav='home', intro='true', kind='home')
page('historia', 'Minha história – Vereador Maicon Gonçalves | Nova Friburgo', 'Da escola pública à Câmara Municipal: a trajetória de Maicon Gonçalves, professor de Educação Física e vereador de Nova Friburgo (RJ) eleito em 2024.', read('minha-historia.html'), nav='hist', ft_top='on-white', kind='historia')
page('fl360', 'FL360 – Friburgo Líder 360 | Vereador Maicon Gonçalves', 'FL360, programa de formação cidadã do vereador Maicon Gonçalves em Nova Friburgo: compreensão da gestão pública, das estruturas e dos serviços da cidade.', read('fl360.html'), nav='fl', ft_top='on-white', kind='fl360')
page('peneira', 'Peneira Descobrindo Talentos – futebol de base em Nova Friburgo | Vereador Maicon Gonçalves', 'Peneira Descobrindo Talentos: o maior movimento de captação do futebol de base da Serra Fluminense, com avaliação de jovens atletas de Nova Friburgo e região.', read('peneira.html'), nav='pen', ft_top='on-white', kind='peneira')
page('noticias', 'Notícias – Vereador Maicon Gonçalves | Nova Friburgo', 'Notícias do mandato do vereador Maicon Gonçalves: projetos, leis, fiscalização e ações na Câmara Municipal de Nova Friburgo (RJ).', read('noticias.html'), nav='news', kind='noticias')
page('noticia', T, '', read('noticia.html'), nav='news')
page('radar', 'Friburgo no Mapa – envie sua demanda | Vereador Maicon Gonçalves', 'Envie sua demanda ao nosso gabinete. Nós conferimos, encaminhamos oficialmente à Prefeitura de Nova Friburgo e você acompanha tudo em tempo real no mapa.', read('radar.html').replace('{{bairros}}', bopts), nav='radar', ft_top="<?= !empty($dash) ? '' : 'on-white' ?>", kind='demandas')
page('fiscalize', 'Fiscalize Você – compras da Prefeitura de Nova Friburgo | Vereador Maicon Gonçalves', 'Veja as compras da Prefeitura de Nova Friburgo, com o valor de cada unidade.', read('fiscalize.html'), ft_top='on-white', kind='fiscalize')
page('impostometro', 'Impostômetro de Nova Friburgo | Vereador Maicon Gonçalves', 'Quanto Nova Friburgo pagou de impostos à Prefeitura e como o dinheiro foi usado, com dados oficiais do Tesouro Nacional.', read('impostometro.html'), nav='imp', ft_top='on-white', kind='impostometro')
page('foro', 'Simulador de Remição de Foro | Vereador Maicon Gonçalves', 'Simule quanto poderia custar a remição do foro do seu imóvel em Nova Friburgo e entenda o projeto de lei do vereador Maicon Gonçalves.', read('foro.html'), ft_top='on-white', kind='foro')
page('amigos', 'Amigos do Bem – onde doar em Nova Friburgo | Vereador Maicon Gonçalves', 'Instituições de Nova Friburgo que recebem doações.', read('amigos.html'), ft_top='on-white', kind='amigos')
page('amigos-inst', 'Amigos do Bem | Vereador Maicon Gonçalves', '', read('amigos-inst.html'), ft_top='on-white', kind='amigos')
page('amigos-atualizar', 'Amigos do Bem | Vereador Maicon Gonçalves', '', read('amigos-atualizar.html'), ft_top='on-white', kind='amigos')
page('privacidade', 'Política de privacidade – Vereador Maicon Gonçalves', 'Como o gabinete do vereador Maicon Gonçalves trata os dados enviados pelo site, de acordo com a LGPD.', read('privacidade.html'), ft_top='on-white', kind='privacidade')
page('obras', 'Obras da cidade | Vereador Maicon Gonçalves', '', read('obras.html'))
page('mandato', 'O mandato em números | Vereador Maicon Gonçalves', '', read('mandato.html'))
page('natal', 'Natal em Nova Friburgo: quanto custou cada peça e o evento inteiro | Vereador Maicon Gonçalves', 'Quanto custou o Natal em Nova Friburgo de 2023 a 2026, com dados do Diário Oficial: o preço de cada peça da decoração, a compra de 2023 e todos os contratos do Encanto de Natal.', read('natal.html'), ft_top='on-night', kind='natal')
page('guia', 'Como resolver em Friburgo | Vereador Maicon Gonçalves', '', read('guia.html'), ft_top='on-white')
page('avisos-editais', 'Avisos de editais – Fiscalize Você | Vereador Maicon Gonçalves', '', read('avisos-editais.html'), kind='descadastrar')
page('descadastrar', 'Descadastrar – Vereador Maicon Gonçalves', '', read('descadastrar.html'), kind='descadastrar')
page('404', 'Página não encontrada – ' + T, '', read('404.html'), kind='404')

for f in ('site.css', 'site.js', 'radar.js'): shutil.copy(os.path.join(SRC, f), os.path.join(REPO, f))
# o radar.js carrega o compressor de vídeo (js/video.js, gerado por: cd tools && npm run video) só quando a pessoa escolhe um vídeo
vjs = os.path.join(REPO, 'js', 'video.js')
vv = hashlib.md5(b''.join(open(f, 'rb').read() for f in sorted(glob.glob(os.path.join(REPO, 'js', '*.js'))))).hexdigest()[:8] if os.path.exists(vjs) else '0'
rp = os.path.join(REPO, 'radar.js')
rjs = open(rp, encoding='utf-8').read().replace('__VIDEO_V__', vv)
open(rp, 'w', encoding='utf-8').write(rjs)

# ícones pedidos pelo PHP: icon('nome') ou icon('nome', 'bold'|'fill')
need = {(n, 'i') for n in ('facebook-logo', 'instagram-logo', 'tiktok-logo', 'youtube-logo',  # redes (content.php)
                           'squares-four', 'newspaper', 'plus-circle', 'tag', 'gear-six', 'user-circle', 'map-pin-plus', 'users', 'download-simple', 'caret-up', 'caret-down',  # menu do painel
                           'check-circle', 'warning-circle', 'tray', 'currency-circle-dollar', 'hand-heart')}
need |= {(n, 'i') for n in ('heartbeat', 'graduation-cap', 'buildings', 'road-horizon', 'users-three', 'bank', 'storefront', 'hand-heart', 'bus', 'mask-happy', 'soccer-ball', 'plant', 'tree', 'drop', 'shield-check', 'receipt', 'house-line', 'circles-four')}  # Impostômetro: IM_ICONES em app/impostometro.php
need |= {(n, 'if') for n in ('bowl-food', 't-shirt', 'bed', 'puzzle-piece', 'pencil-simple', 'hand-soap', 'baby', 'paw-print', 'armchair', 'book-open', 'hand-heart', 'hand-coins', 'gift', 'drop', 'first-aid-kit', 'tote', 'heart', 'house-line')}  # Amigos do Bem: AB_ICONES em app/amigos.php
need |= {(n, 'i') for n in ('heartbeat', 'graduation-cap', 'hard-hat', 'leaf', 'hand-heart', 'traffic-cone', 'confetti', 'plant', 'briefcase')} | {('check', 'ib')}  # avisos de editais: FVA_AREAS em app/fiscalize_avisos.php
need |= {(n, 'i') for n in ('file-text', 'seal-check', 'megaphone', 'clipboard-text', 'paper-plane-tilt', 'check-circle', 'calendar-check', 'users-three', 'hand-heart')}  # mp_numeros() em app/mandato.php
gsrc = open(os.path.join(REPO, 'app', 'guia.php'), encoding='utf-8').read()  # ícones do guia (GUIA_CATS e 'ic' de cada guia)
need |= {(n, 'i') for n in re.findall(r"'ic' => '([a-z0-9-]+)'", gsrc) + re.findall(r"=> \['[^']+', '([a-z0-9-]+)'\]", gsrc)}
for f in glob.glob(os.path.join(REPO, '**', '*.php'), recursive=True):
    if '/vendor/' in f or '/app/pages/' in f: continue
    for name, w in re.findall(r"icon\('([a-z0-9-]+)'(?:,\s*'(bold|fill)')?\)", open(f, encoding='utf-8').read()):
        need.add((name, {'': 'i', 'bold': 'ib', 'fill': 'if'}[w]))
with open(os.path.join(REPO, 'app', 'icons.php'), 'w', encoding='utf-8') as out:
    out.write("<?php\n// Gerado por site/build.py. Não edite à mão.\nreturn [\n")
    for name, k in sorted(need):
        key = name + {'i': '', 'ib': '-bold', 'if': '-fill'}[k]
        out.write(f"    '{key}' => '{svg(name, k)}',\n")
    out.write("];\n")

# conteúdo inicial para o instalador (os 6 artigos do site antigo)
POSTS = json.load(open(os.path.join(REPO, 'content', 'posts.json'), encoding='utf-8'))
seed = {'categories': [], 'posts': []}
for i, p in enumerate(POSTS):
    blocks = p['blocks']
    lead = blocks[0]['text'] if blocks and blocks[0]['tag'] == 'h2' else (p['description'] or '')
    if blocks and blocks[0]['tag'] == 'h2': blocks = blocks[1:]
    parts = []
    for b in blocks:
        t = e(b['text'], quote=False)
        if b['tag'] in ('h2', 'h3', 'h4'): parts.append(f'<h2>{t[0] + t[1:].lower() if t.isupper() else t}</h2>')
        elif b['tag'] == 'figcaption': continue
        elif b['text'].startswith('“') and '”' in b['text'] and b['text'].index('”') > len(b['text']) * 0.5: parts.append(f'<blockquote><p>{t}</p></blockquote>')
        else: parts.append(f'<p>{t}</p>')
    if p['category'] not in seed['categories']: seed['categories'].append(p['category'])
    y, m, d = p['date'].split('/')
    w, h = p['img_size']
    seed['posts'].append({
        'title': p['title'], 'slug': p['slug'], 'category': p['category'], 'excerpt': lead,
        'meta_description': p['description'] or '', 'content': '\n'.join(parts),
        'cover': 'img/' + p['img'], 'cover_w': w, 'cover_h': h, 'cover_alt': '',
        'gallery': [{'src': 'img/' + g['src'], 'w': g['w'], 'h': g['h']} for g in p['gallery']],
        'published_at': f'{y}-{m}-{d} 09:00:00',
    })
os.makedirs(os.path.join(REPO, 'install'), exist_ok=True)
json.dump(seed, open(os.path.join(REPO, 'install', 'seed.json'), 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
print('ok:', ', '.join(sorted(os.path.basename(f) for f in glob.glob(os.path.join(PAGES, '*.php')))), '|', len(need), 'ícones |', len(seed['posts']), 'artigos no seed')
