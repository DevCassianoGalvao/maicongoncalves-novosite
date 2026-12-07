<?php
defined('APP') or exit;
$meta = ($meta ?? []) + ['title' => 'Fiscalize Você – compras da Prefeitura de Nova Friburgo | Vereador Maicon Gonçalves', 'description' => 'Veja as compras da Prefeitura de Nova Friburgo, com o valor de cada unidade.', 'page' => 'fiscalize'];
?><!doctype html>
<html lang="pt-BR" data-base="<?= e(B) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php require ROOT . '/app/views/meta.php'; ?>
<meta name="theme-color" content="#031436">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700;800;900&display=swap">
<link rel="stylesheet" href="<?= B ?>/site.css?v=23ccda99">
<script>(function(){var d=document.documentElement,skip=false;d.classList.add('js');try{skip=sessionStorage.getItem('mgNav')==='1';sessionStorage.removeItem('mgNav')}catch(e){}
if(!skip&&false&&!matchMedia('(prefers-reduced-motion: reduce)').matches){d.classList.add('has-intro');setTimeout(function(){d.classList.remove('has-intro')},6000)}})();</script>
</head>
<body>
<svg class="defs" aria-hidden="true" focusable="false"><defs>
  <linearGradient id="g-or" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#FFB070"/><stop offset=".55" stop-color="#FE6500"/><stop offset="1" stop-color="#D94A00"/></linearGradient>
  <linearGradient id="g-rb" gradientUnits="userSpaceOnUse" x1="0" y1="0" x2="1600" y2="0"><stop offset="0" stop-color="#FF8A3D"/><stop offset=".5" stop-color="#FE6500"/><stop offset="1" stop-color="#FF9A52"/></linearGradient>
  <linearGradient id="g-sky" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#D2ECFB"/><stop offset="1" stop-color="#6BAEDB"/></linearGradient>
  <linearGradient id="g-wh" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#fff"/><stop offset="1" stop-color="#CFDCF2"/></linearGradient>
  <linearGradient id="g-nv" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#1348B3"/><stop offset="1" stop-color="#020B1F"/></linearGradient>
  <linearGradient id="g-bl" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#6FA0FF"/><stop offset="1" stop-color="#0137A8"/></linearGradient>
  <linearGradient id="g-glass" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#fff" stop-opacity=".42"/><stop offset="1" stop-color="#fff" stop-opacity=".05"/></linearGradient>
  <linearGradient id="g-hill-a" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#E4ECF9"/><stop offset="1" stop-color="#B3C6E8"/></linearGradient>
  <linearGradient id="g-hill-b" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#B9CCEC"/><stop offset="1" stop-color="#7E9DD6"/></linearGradient>
  <linearGradient id="g-m1" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#C9D7F0"/><stop offset="1" stop-color="#9DB5E0"/></linearGradient>
  <linearGradient id="g-m2" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#3D68C4"/><stop offset="1" stop-color="#143A8C"/></linearGradient>
  <linearGradient id="g-m3" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#0A2C73"/><stop offset="1" stop-color="#041C4B"/></linearGradient>
  <filter id="f-soft" x="-40%" y="-40%" width="180%" height="200%"><feDropShadow dx="0" dy="7" stdDeviation="7" flood-color="#020B1F" flood-opacity=".3"/></filter>
</defs></svg>
<div class="intro" id="intro" aria-hidden="true"><div class="intro-in"><img class="intro-logo" src="<?= B ?>/img/logo.webp" alt="" width="640" height="293"><span class="intro-bar"><i></i></span></div></div>
<header class="hd" id="hd">
  <div class="hd-bar">
    <a class="hd-logo" href="<?= B ?>/" aria-label="Vereador Maicon Gonçalves, início"><img src="<?= B ?>/img/logo.webp" alt="Vereador Maicon Gonçalves" width="640" height="293"></a>
    <nav class="hd-nav" aria-label="Principal">
      <a href="<?= B ?>/" class=""><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M219.31,108.68l-80-80a16,16,0,0,0-22.62,0l-80,80A15.87,15.87,0,0,0,32,120v96a8,8,0,0,0,8,8h64a8,8,0,0,0,8-8V160h32v56a8,8,0,0,0,8,8h64a8,8,0,0,0,8-8V120A15.87,15.87,0,0,0,219.31,108.68ZM208,208H160V152a8,8,0,0,0-8-8H104a8,8,0,0,0-8,8v56H48V120l80-80,80,80Z"/></svg>Início</a>
      <a href="<?= B ?>/minha-historia/" class=""><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M232,48H160a40,40,0,0,0-32,16A40,40,0,0,0,96,48H24a8,8,0,0,0-8,8V200a8,8,0,0,0,8,8H96a24,24,0,0,1,24,24,8,8,0,0,0,16,0,24,24,0,0,1,24-24h72a8,8,0,0,0,8-8V56A8,8,0,0,0,232,48ZM96,192H32V64H96a24,24,0,0,1,24,24V200A39.81,39.81,0,0,0,96,192Zm128,0H160a39.81,39.81,0,0,0-24,8V88a24,24,0,0,1,24-24h64ZM160,88h40a8,8,0,0,1,0,16H160a8,8,0,0,1,0-16Zm48,40a8,8,0,0,1-8,8H160a8,8,0,0,1,0-16h40A8,8,0,0,1,208,128Zm0,32a8,8,0,0,1-8,8H160a8,8,0,0,1,0-16h40A8,8,0,0,1,208,160Z"/></svg>Minha história</a>
      <a href="<?= B ?>/fl360/" class=""><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M244.8,150.4a8,8,0,0,1-11.2-1.6A51.6,51.6,0,0,0,192,128a8,8,0,0,1-7.37-4.89,8,8,0,0,1,0-6.22A8,8,0,0,1,192,112a24,24,0,1,0-23.24-30,8,8,0,1,1-15.5-4A40,40,0,1,1,219,117.51a67.94,67.94,0,0,1,27.43,21.68A8,8,0,0,1,244.8,150.4ZM190.92,212a8,8,0,1,1-13.84,8,57,57,0,0,0-98.16,0,8,8,0,1,1-13.84-8,72.06,72.06,0,0,1,33.74-29.92,48,48,0,1,1,58.36,0A72.06,72.06,0,0,1,190.92,212ZM128,176a32,32,0,1,0-32-32A32,32,0,0,0,128,176ZM72,120a8,8,0,0,0-8-8A24,24,0,1,1,87.24,82a8,8,0,1,0,15.5-4A40,40,0,1,0,37,117.51,67.94,67.94,0,0,0,9.6,139.19a8,8,0,1,0,12.8,9.61A51.6,51.6,0,0,1,64,128,8,8,0,0,0,72,120Z"/></svg>FL360</a>
      <a href="<?= B ?>/descobrindo-talentos/" class=""><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm76.52,147.42H170.9l-9.26-12.76,12.63-36.78,15-4.89,26.24,20.13A87.38,87.38,0,0,1,204.52,171.42Zm-164-34.3L66.71,117l15,4.89,12.63,36.78L85.1,171.42H51.48A87.38,87.38,0,0,1,40.47,137.12Zm10-50.64,5.51,18.6L40.71,116.77A87.33,87.33,0,0,1,50.43,86.48ZM109,152,97.54,118.65,128,97.71l30.46,20.94L147,152Zm91.07-46.92,5.51-18.6a87.33,87.33,0,0,1,9.72,30.29Zm-6.2-35.38-9.51,32.08-15.07,4.89L136,83.79V68.21l29.09-20A88.58,88.58,0,0,1,193.86,69.7ZM146.07,41.87,128,54.29,109.93,41.87a88.24,88.24,0,0,1,36.14,0ZM90.91,48.21l29.09,20V83.79L86.72,106.67l-15.07-4.89L62.14,69.7A88.58,88.58,0,0,1,90.91,48.21ZM63.15,187.42H83.52l7.17,20.27A88.4,88.4,0,0,1,63.15,187.42ZM110,214.13,98.12,180.71,107.35,168h41.3l9.23,12.71-11.83,33.42a88,88,0,0,1-36.1,0Zm55.36-6.44,7.17-20.27h20.37A88.4,88.4,0,0,1,165.31,207.69Z"/></svg>Peneira</a>
      <a href="<?= B ?>/noticias/" class=""><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M88,112a8,8,0,0,1,8-8h80a8,8,0,0,1,0,16H96A8,8,0,0,1,88,112Zm8,40h80a8,8,0,0,0,0-16H96a8,8,0,0,0,0,16ZM232,64V184a24,24,0,0,1-24,24H32A24,24,0,0,1,8,184.11V88a8,8,0,0,1,16,0v96a8,8,0,0,0,16,0V64A16,16,0,0,1,56,48H216A16,16,0,0,1,232,64Zm-16,0H56V184a23.84,23.84,0,0,1-1.37,8H208a8,8,0,0,0,8-8Z"/></svg>Notícias</a>
      <a href="<?= B ?>/impostometro-nova-friburgo/" class=""><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M80,120h96a8,8,0,0,0,8-8V64a8,8,0,0,0-8-8H80a8,8,0,0,0-8,8v48A8,8,0,0,0,80,120Zm8-48h80v32H88ZM200,24H56A16,16,0,0,0,40,40V216a16,16,0,0,0,16,16H200a16,16,0,0,0,16-16V40A16,16,0,0,0,200,24Zm0,192H56V40H200ZM100,148a12,12,0,1,1-12-12A12,12,0,0,1,100,148Zm40,0a12,12,0,1,1-12-12A12,12,0,0,1,140,148Zm40,0a12,12,0,1,1-12-12A12,12,0,0,1,180,148Zm-80,40a12,12,0,1,1-12-12A12,12,0,0,1,100,188Zm40,0a12,12,0,1,1-12-12A12,12,0,0,1,140,188Zm40,0a12,12,0,1,1-12-12A12,12,0,0,1,180,188Z"/></svg>Impostômetro</a>
    </nav>
    <a class="hd-cta btn btn--orange btn--sm " href="<?= B ?>/friburgo-no-mapa/"><span>Friburgo no Mapa</span><span class="btn-i"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M231.38,46.54a12,12,0,0,0-10.29-2.18L161.4,59.28l-60-30a12,12,0,0,0-8.28-.91l-64,16A12,12,0,0,0,20,56V200a12,12,0,0,0,14.91,11.64L94.6,196.72l60,30a12,12,0,0,0,8.28.91l64-16A12,12,0,0,0,236,200V56A12,12,0,0,0,231.38,46.54ZM108,59.42l40,20V196.58l-40-20Zm-64,6,40-10V174.63l-40,10ZM212,190.63l-40,10V81.37l40-10Z"/></svg><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M231.38,46.54a12,12,0,0,0-10.29-2.18L161.4,59.28l-60-30a12,12,0,0,0-8.28-.91l-64,16A12,12,0,0,0,20,56V200a12,12,0,0,0,14.91,11.64L94.6,196.72l60,30a12,12,0,0,0,8.28.91l64-16A12,12,0,0,0,236,200V56A12,12,0,0,0,231.38,46.54ZM108,59.42l40,20V196.58l-40-20Zm-64,6,40-10V174.63l-40,10ZM212,190.63l-40,10V81.37l40-10Z"/></svg></span></a>
    <div class="hd-soc">
      <?= social_links() ?>
    </div>
    <button class="hd-burger" id="burger" aria-label="Abrir menu" aria-expanded="false" aria-controls="mm"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M224,128a8,8,0,0,1-8,8H40a8,8,0,0,1,0-16H216A8,8,0,0,1,224,128ZM40,72H216a8,8,0,0,0,0-16H40a8,8,0,0,0,0,16ZM216,184H40a8,8,0,0,0,0,16H216a8,8,0,0,0,0-16Z"/></svg></button>
  </div>
</header>
<div class="mm" id="mm" aria-hidden="true">
  <button class="mm-x" id="mmx" aria-label="Fechar menu"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M205.66,194.34a8,8,0,0,1-11.32,11.32L128,139.31,61.66,205.66a8,8,0,0,1-11.32-11.32L116.69,128,50.34,61.66A8,8,0,0,1,61.66,50.34L128,116.69l66.34-66.35a8,8,0,0,1,11.32,11.32L139.31,128Z"/></svg></button>
  <nav aria-label="Menu">
    <a href="<?= B ?>/"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M219.31,108.68l-80-80a16,16,0,0,0-22.62,0l-80,80A15.87,15.87,0,0,0,32,120v96a8,8,0,0,0,8,8h64a8,8,0,0,0,8-8V160h32v56a8,8,0,0,0,8,8h64a8,8,0,0,0,8-8V120A15.87,15.87,0,0,0,219.31,108.68ZM208,208H160V152a8,8,0,0,0-8-8H104a8,8,0,0,0-8,8v56H48V120l80-80,80,80Z"/></svg>Início</a>
    <a href="<?= B ?>/minha-historia/"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M232,48H160a40,40,0,0,0-32,16A40,40,0,0,0,96,48H24a8,8,0,0,0-8,8V200a8,8,0,0,0,8,8H96a24,24,0,0,1,24,24,8,8,0,0,0,16,0,24,24,0,0,1,24-24h72a8,8,0,0,0,8-8V56A8,8,0,0,0,232,48ZM96,192H32V64H96a24,24,0,0,1,24,24V200A39.81,39.81,0,0,0,96,192Zm128,0H160a39.81,39.81,0,0,0-24,8V88a24,24,0,0,1,24-24h64ZM160,88h40a8,8,0,0,1,0,16H160a8,8,0,0,1,0-16Zm48,40a8,8,0,0,1-8,8H160a8,8,0,0,1,0-16h40A8,8,0,0,1,208,128Zm0,32a8,8,0,0,1-8,8H160a8,8,0,0,1,0-16h40A8,8,0,0,1,208,160Z"/></svg>Minha história</a>
    <a href="<?= B ?>/fl360/"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M244.8,150.4a8,8,0,0,1-11.2-1.6A51.6,51.6,0,0,0,192,128a8,8,0,0,1-7.37-4.89,8,8,0,0,1,0-6.22A8,8,0,0,1,192,112a24,24,0,1,0-23.24-30,8,8,0,1,1-15.5-4A40,40,0,1,1,219,117.51a67.94,67.94,0,0,1,27.43,21.68A8,8,0,0,1,244.8,150.4ZM190.92,212a8,8,0,1,1-13.84,8,57,57,0,0,0-98.16,0,8,8,0,1,1-13.84-8,72.06,72.06,0,0,1,33.74-29.92,48,48,0,1,1,58.36,0A72.06,72.06,0,0,1,190.92,212ZM128,176a32,32,0,1,0-32-32A32,32,0,0,0,128,176ZM72,120a8,8,0,0,0-8-8A24,24,0,1,1,87.24,82a8,8,0,1,0,15.5-4A40,40,0,1,0,37,117.51,67.94,67.94,0,0,0,9.6,139.19a8,8,0,1,0,12.8,9.61A51.6,51.6,0,0,1,64,128,8,8,0,0,0,72,120Z"/></svg>FL360</a>
    <a href="<?= B ?>/descobrindo-talentos/"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm76.52,147.42H170.9l-9.26-12.76,12.63-36.78,15-4.89,26.24,20.13A87.38,87.38,0,0,1,204.52,171.42Zm-164-34.3L66.71,117l15,4.89,12.63,36.78L85.1,171.42H51.48A87.38,87.38,0,0,1,40.47,137.12Zm10-50.64,5.51,18.6L40.71,116.77A87.33,87.33,0,0,1,50.43,86.48ZM109,152,97.54,118.65,128,97.71l30.46,20.94L147,152Zm91.07-46.92,5.51-18.6a87.33,87.33,0,0,1,9.72,30.29Zm-6.2-35.38-9.51,32.08-15.07,4.89L136,83.79V68.21l29.09-20A88.58,88.58,0,0,1,193.86,69.7ZM146.07,41.87,128,54.29,109.93,41.87a88.24,88.24,0,0,1,36.14,0ZM90.91,48.21l29.09,20V83.79L86.72,106.67l-15.07-4.89L62.14,69.7A88.58,88.58,0,0,1,90.91,48.21ZM63.15,187.42H83.52l7.17,20.27A88.4,88.4,0,0,1,63.15,187.42ZM110,214.13,98.12,180.71,107.35,168h41.3l9.23,12.71-11.83,33.42a88,88,0,0,1-36.1,0Zm55.36-6.44,7.17-20.27h20.37A88.4,88.4,0,0,1,165.31,207.69Z"/></svg>Peneira</a>
    <a href="<?= B ?>/noticias/"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M88,112a8,8,0,0,1,8-8h80a8,8,0,0,1,0,16H96A8,8,0,0,1,88,112Zm8,40h80a8,8,0,0,0,0-16H96a8,8,0,0,0,0,16ZM232,64V184a24,24,0,0,1-24,24H32A24,24,0,0,1,8,184.11V88a8,8,0,0,1,16,0v96a8,8,0,0,0,16,0V64A16,16,0,0,1,56,48H216A16,16,0,0,1,232,64Zm-16,0H56V184a23.84,23.84,0,0,1-1.37,8H208a8,8,0,0,0,8-8Z"/></svg>Notícias</a>
    <a href="<?= B ?>/impostometro-nova-friburgo/"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M80,120h96a8,8,0,0,0,8-8V64a8,8,0,0,0-8-8H80a8,8,0,0,0-8,8v48A8,8,0,0,0,80,120Zm8-48h80v32H88ZM200,24H56A16,16,0,0,0,40,40V216a16,16,0,0,0,16,16H200a16,16,0,0,0,16-16V40A16,16,0,0,0,200,24Zm0,192H56V40H200ZM100,148a12,12,0,1,1-12-12A12,12,0,0,1,100,148Zm40,0a12,12,0,1,1-12-12A12,12,0,0,1,140,148Zm40,0a12,12,0,1,1-12-12A12,12,0,0,1,180,148Zm-80,40a12,12,0,1,1-12-12A12,12,0,0,1,100,188Zm40,0a12,12,0,1,1-12-12A12,12,0,0,1,140,188Zm40,0a12,12,0,1,1-12-12A12,12,0,0,1,180,188Z"/></svg>Impostômetro</a>
  </nav>
  <a class="mm-cta btn btn--orange" href="<?= B ?>/friburgo-no-mapa/"><span>Friburgo no Mapa</span><span class="btn-i"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M231.38,46.54a12,12,0,0,0-10.29-2.18L161.4,59.28l-60-30a12,12,0,0,0-8.28-.91l-64,16A12,12,0,0,0,20,56V200a12,12,0,0,0,14.91,11.64L94.6,196.72l60,30a12,12,0,0,0,8.28.91l64-16A12,12,0,0,0,236,200V56A12,12,0,0,0,231.38,46.54ZM108,59.42l40,20V196.58l-40-20Zm-64,6,40-10V174.63l-40,10ZM212,190.63l-40,10V81.37l40-10Z"/></svg><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M231.38,46.54a12,12,0,0,0-10.29-2.18L161.4,59.28l-60-30a12,12,0,0,0-8.28-.91l-64,16A12,12,0,0,0,20,56V200a12,12,0,0,0,14.91,11.64L94.6,196.72l60,30a12,12,0,0,0,8.28.91l64-16A12,12,0,0,0,236,200V56A12,12,0,0,0,231.38,46.54ZM108,59.42l40,20V196.58l-40-20Zm-64,6,40-10V174.63l-40,10ZM212,190.63l-40,10V81.37l40-10Z"/></svg></span></a>
  <div class="mm-soc">
      <?= social_links() ?>
  </div>
</div>

<?php
// Fiscalize Você: filtros pela URL (GET). Só compras com status "publicado".
$fvPer = (string) ($_GET['periodo'] ?? '7');
$fvDe = null; $fvAte = null;
switch ($fvPer) {
    case '30': $fvDe = date('Y-m-d', strtotime('-30 days')); break;
    case '90': $fvDe = date('Y-m-d', strtotime('-90 days')); break;
    case 'ano': $fvDe = date('Y-01-01'); break;
    case 'tudo': break;
    case 'pers':
        $fvDe = preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) ($_GET['de'] ?? '')) ? $_GET['de'] : null;
        $fvAte = preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) ($_GET['ate'] ?? '')) ? $_GET['ate'] : null;
        break;
    default: $fvPer = '7'; $fvDe = date('Y-m-d', strtotime('-7 days'));
}
$fvF = ['de' => $fvDe, 'ate' => $fvAte, 'sec' => mb_substr(trim((string) ($_GET['secretaria'] ?? '')), 0, 20), 'q' => mb_substr(trim((string) ($_GET['busca'] ?? '')), 0, 80),
    'sit' => in_array($_GET['situacao'] ?? '', ['acima', 'sem'], true) ? $_GET['situacao'] : '', 'ord' => in_array($_GET['ordem'] ?? '', ['total', 'unitario'], true) ? $_GET['ordem'] : 'recentes'];
$fvItems = fv_public_items($fvF);
$fvSecs = q("SELECT DISTINCT secretaria FROM fv_compras WHERE status = 'publicado'")->fetchAll(PDO::FETCH_COLUMN);
usort($fvSecs, function ($a, $b) { return strcmp(fv_fold(fv_secretaria_name($a)), fv_fold(fv_secretaria_name($b))); });
// resumo (reage aos filtros)
$fvTotal = 0.0; $fvCompras = []; $fvAcima = 0; $fvSem = 0;
foreach ($fvItems as $it) {
    $fvTotal += (float) $it['valor_total_item'];
    $k = $it['compra_id'];
    if (!isset($fvCompras[$k])) $fvCompras[$k] = ['v' => 0.0, 'sec' => $it['secretaria'], 'obj' => $it['objeto']];
    $fvCompras[$k]['v'] += (float) $it['valor_total_item'];
    if (in_array($it['situacao'], ['acima', 'muito_acima'], true)) $fvAcima++;
    if (in_array($it['situacao'], ['sem_referencia', 'revisar'], true)) $fvSem++;
}
$fvMaior = null;
foreach ($fvCompras as $c) if (!$fvMaior || $c['v'] > $fvMaior['v']) $fvMaior = $c;
$fvUpd = fv_cfg('ultima_lista');
$fvPage = max(1, (int) ($_GET['p'] ?? 1));
$fvPerPage = 24;
$fvShown = array_slice($fvItems, 0, $fvPage * $fvPerPage);
$fvQs = function (array $over) { $q = array_filter(array_merge(array_intersect_key($_GET, array_flip(['periodo', 'de', 'ate', 'secretaria', 'busca', 'situacao', 'ordem'])), $over), 'strlen'); return url('/fiscalize-voce/') . ($q ? '?' . http_build_query($q) : ''); };
$fvLimA = (int) fv_cfg('limite_acima'); $fvLimM = (int) fv_cfg('limite_muito_acima');
$fvWa = preg_replace('/\D/', '', (string) (settings_all()['whatsapp'] ?? ''));
$fvAv = fva_ativo();
$fvAvShow = $fvAv || auth_user() !== null; // desligado: só o painel vê (prévia)
?>
<main class="fv">
<section class="ph-hero ph-hero--c fv-hero">
  <div class="hero-bg" aria-hidden="true"><span class="orb orb-1"></span><span class="orb orb-2"></span></div>
  <div class="wrap ph-hero-in">
    <span class="chip" data-h><i></i>Dinheiro público em Nova Friburgo</span>
    <h1 class="h1" data-split><span class="scr">Fiscalize Você<svg viewBox="0 0 300 26" preserveAspectRatio="none" aria-hidden="true"><path d="M4 15C62 4 124 6 182 10s86 0 114 3"/><path d="M34 22c58-6 132-6 214-2"/></svg><svg class="spark" viewBox="0 0 40 40" aria-hidden="true"><path d="M8 30L4 12"/><path d="M20 28l8-22"/><path d="M30 34l8-6"/></svg></span></h1>
    <p class="lead" data-h>Veja as compras da Prefeitura de Nova Friburgo, com o valor de cada unidade.</p>
    <p class="fv-upd" data-h><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M136,80v43.47l36.12,21.67a8,8,0,0,1-8.24,13.72l-40-24A8,8,0,0,1,120,128V80a8,8,0,0,1,16,0Zm-8-48A95.44,95.44,0,0,0,60.08,60.15C52.81,67.51,46.35,74.59,40,82V64a8,8,0,0,0-16,0v40a8,8,0,0,0,8,8H72a8,8,0,0,0,0-16H49c7.15-8.42,14.27-16.35,22.39-24.57a80,80,0,1,1,1.66,114.75,8,8,0,1,0-11,11.64A96,96,0,1,0,128,32Z"/></svg>Dados atualizados em <?= $fvUpd ? date('d/m/Y \à\s H\hi', strtotime($fvUpd)) : '—' ?>, a partir do Portal Nacional de Contratações Públicas.</p>
  </div>
</section>

<section class="sec fv-filters-sec" id="filtros">
  <div class="wrap">
<?php if (!fv_is_public()): ?>    <p class="fv-preview" role="status"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M56.88,31.93A12,12,0,1,0,39.12,48.07l16,17.65C20.67,88.66,5.72,121.58,5,123.13a12.08,12.08,0,0,0,0,9.75c.37.82,9.13,20.26,28.49,39.61C59.37,198.34,92,212,128,212a131.34,131.34,0,0,0,51-10l20.09,22.1a12,12,0,0,0,17.76-16.14ZM128,188c-29.59,0-55.47-10.73-76.91-31.88A130.69,130.69,0,0,1,29.52,128c5.27-9.31,18.79-29.9,42-44.29l90.09,99.11A109.33,109.33,0,0,1,128,188Zm123-55.12c-.36.81-9,20-28,39.16a12,12,0,1,1-17-16.9A130.48,130.48,0,0,0,226.48,128a130.36,130.36,0,0,0-21.57-28.12C183.46,78.73,157.59,68,128,68c-3.35,0-6.7.14-10,.42a12,12,0,1,1-2-23.91c3.93-.34,8-.51,12-.51,36,0,68.63,13.67,94.49,39.52,19.35,19.35,28.11,38.8,28.48,39.61A12.08,12.08,0,0,1,251,132.88Z"/></svg><span>Prévia: esta página está <b>oculta</b>. Só quem está logado no painel consegue ver. Para abrir ao público: Painel › Compras da Prefeitura › Configurações.</span></p>
<?php endif; ?>
    <form class="fv-filters" method="get" action="<?= B ?>/fiscalize-voce/#compras" id="fv-form">
      <div class="fd fv-f-busca"><label for="fv-busca">Buscar</label><input type="search" id="fv-busca" name="busca" value="<?= e($fvF['q']) ?>" placeholder="Ex.: teclado, merenda, gasolina"></div>
      <div class="fd"><label for="fv-periodo">Período</label><select id="fv-periodo" name="periodo">
        <?php foreach (['7' => 'Últimos 7 dias', '30' => 'Últimos 30 dias', '90' => 'Últimos 90 dias', 'ano' => 'Este ano', 'tudo' => 'Tudo', 'pers' => 'Escolher datas'] as $k => $l): ?><option value="<?= $k ?>"<?= $fvPer === (string) $k ? ' selected' : '' ?>><?= $l ?></option><?php endforeach; ?>
      </select></div>
      <div class="fd fv-f-datas"<?= $fvPer === 'pers' ? '' : ' hidden' ?>><label>De / até</label><div class="fv-dates"><input type="date" name="de" value="<?= e($fvDe ?? '') ?>" aria-label="De"><input type="date" name="ate" value="<?= e($fvAte ?? '') ?>" aria-label="Até"></div></div>
      <div class="fd"><label for="fv-sec">Secretaria</label><select id="fv-sec" name="secretaria"><option value="">Todas</option>
        <?php foreach ($fvSecs as $s): ?><option value="<?= e($s ?: '_') ?>"<?= $fvF['sec'] === ($s ?: '_') ? ' selected' : '' ?>><?= e($s ? secretaria_short(fv_secretaria_name($s)) : 'Várias / não identificada') ?></option><?php endforeach; ?>
      </select></div>
      <div class="fd"><label for="fv-sit">Situação</label><select id="fv-sit" name="situacao"><option value="">Todas</option><option value="acima"<?= $fvF['sit'] === 'acima' ? ' selected' : '' ?>>Acima da referência</option><option value="sem"<?= $fvF['sit'] === 'sem' ? ' selected' : '' ?>>Sem referência</option></select></div>
      <div class="fd"><label for="fv-ord">Ordenar</label><select id="fv-ord" name="ordem"><option value="recentes">Mais recentes</option><option value="total"<?= $fvF['ord'] === 'total' ? ' selected' : '' ?>>Maior valor total</option><option value="unitario"<?= $fvF['ord'] === 'unitario' ? ' selected' : '' ?>>Maior valor por unidade</option></select></div>
      <button class="btn btn--orange btn--sm fv-go" type="submit"><span>Filtrar</span><span class="btn-i"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M234.29,47.91A20,20,0,0,0,216,36H40A20,20,0,0,0,25.2,69.45l.12.14L92,140.75V216a20,20,0,0,0,31.1,16.64l32-21.33A20,20,0,0,0,164,194.66V140.75l66.67-71.16.12-.14A20,20,0,0,0,234.29,47.91Zm-91,79.89A12,12,0,0,0,140,136v56.52l-24,16V136a12,12,0,0,0-3.25-8.2L49.23,60H206.77Z"/></svg><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M234.29,47.91A20,20,0,0,0,216,36H40A20,20,0,0,0,25.2,69.45l.12.14L92,140.75V216a20,20,0,0,0,31.1,16.64l32-21.33A20,20,0,0,0,164,194.66V140.75l66.67-71.16.12-.14A20,20,0,0,0,234.29,47.91Zm-91,79.89A12,12,0,0,0,140,136v56.52l-24,16V136a12,12,0,0,0-3.25-8.2L49.23,60H206.77Z"/></svg></span></button>
    </form>

    <div class="fv-kpis" aria-label="Resumo do período">
      <div class="fv-kpi fv-kpi--big"><small>Valor total das compras</small><b><?= fv_money($fvTotal) ?></b><span>valor homologado no período</span></div>
      <div class="fv-kpi"><small>Compras</small><b><?= count($fvCompras) ?></b><span><?= count($fvItems) ?> <?= count($fvItems) === 1 ? 'item' : 'itens' ?></span></div>
      <div class="fv-kpi"><small>Maior compra</small><b><?= $fvMaior ? fv_money($fvMaior['v'], false) : '—' ?></b><span><?= $fvMaior ? e(fv_secretaria_label($fvMaior['sec'])) : 'nenhuma no período' ?></span></div>
      <div class="fv-kpi fv-kpi--warn"><small>Acima da referência</small><b><?= $fvAcima ?></b><span><?= $fvAcima === 1 ? 'item' : 'itens' ?> com valor por unidade mais alto</span></div>
      <div class="fv-kpi"><small>Sem referência</small><b><?= $fvSem ?></b><span>sem preço para comparar ainda</span></div>
    </div>
  </div>
</section>

<section class="sec fv-list-sec" id="compras">
  <div class="wrap">
<?php if (!$fvItems): ?>
    <div class="fv-empty">
      <p><b>Nenhuma compra encontrada com esses filtros.</b></p>
      <p>As compras aparecem aqui depois que nossa equipe confere os números com o processo oficial.</p>
<?php if ($fvPer !== 'tudo'): ?>      <a class="btn btn--white btn--sm" href="<?= e($fvQs(['periodo' => 'tudo', 'de' => '', 'ate' => '', 'p' => ''])) ?>#compras"><span>Ver todo o período</span><span class="btn-i"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M224.49,136.49l-72,72a12,12,0,0,1-17-17L187,140H40a12,12,0,0,1,0-24H187L135.51,64.48a12,12,0,0,1,17-17l72,72A12,12,0,0,1,224.49,136.49Z"/></svg><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M224.49,136.49l-72,72a12,12,0,0,1-17-17L187,140H40a12,12,0,0,1,0-24H187L135.51,64.48a12,12,0,0,1,17-17l72,72A12,12,0,0,1,224.49,136.49Z"/></svg></span></a><?php endif; ?>
    </div>
<?php else: ?>
    <ul class="fv-cards">
<?php foreach ($fvShown as $it):
    $sit = $it['situacao'];
    $dif = $it['diferenca_percentual'] !== null ? (float) $it['diferenca_percentual'] : null;
    $mod = mb_strtolower((string) $it['modalidade'], 'UTF-8'); ?>
      <li class="fv-card fv-card--<?= e($sit) ?>">
        <div class="fv-card-hd">
          <span class="fv-sec"><?= e(fv_secretaria_label($it['secretaria'])) ?></span>
          <span class="fv-date"><?= date_short($it['data_compra']) ?></span>
        </div>
        <h3 class="fv-title"><?= e(fv_qty($it['quantidade'])) ?> × <?= e($it['titulo_simples'] ?: fv_short_title((string) $it['descricao'])) ?></h3>
        <div class="fv-unit"><small>Valor por unidade</small><b><?= fv_money($it['valor_unitario']) ?></b><span><?= e(fv_per($it['unidade_medida'])) ?></span></div>
        <dl class="fv-facts">
          <div><dt>Valor total</dt><dd><?= fv_money($it['valor_total_item']) ?></dd></div>
          <div><dt>Quantidade</dt><dd><?= e(fv_qty_unit($it['quantidade'], $it['unidade_medida'])) ?></dd></div>
        </dl>
        <div class="fv-sit">
<?php if (in_array($sit, ['acima', 'muito_acima'], true)): ?>
          <span class="fv-tag fv-tag--<?= $sit === 'muito_acima' ? 'hot' : 'warm' ?>"><?= $sit === 'muito_acima' ? 'Muito acima' : 'Acima' ?> da referência (+<?= number_format($dif, 0, ',', '.') ?>%)</span>
<?php elseif ($sit === 'normal'): ?>
          <span class="fv-tag fv-tag--ok">Perto da referência (<?= ($dif > 0 ? '+' : '') . number_format((float) $dif, 0, ',', '.') ?>%)</span>
<?php else: ?>
          <span class="fv-tag">Sem referência para comparar</span>
<?php endif; ?>
<?php if ($it['referencia_valor'] !== null): ?>
          <p>Referência: <b><?= fv_money($it['referencia_valor']) ?></b> <?= e(fv_per($it['unidade_medida'])) ?> · <?= $it['referencia_url'] ? '<a href="' . e($it['referencia_url']) . '" target="_blank" rel="noopener nofollow">' . e($it['referencia_fonte']) . '</a>' : e($it['referencia_fonte']) ?></p>
<?php endif; ?>
        </div>
<?php if ($it['srp']): ?>
        <p class="fv-note"><abbr title="<?= e(FV_TERMOS['registro de preços']) ?>">Registro de preços</abbr>: é o valor máximo que pode ser comprado no período, conforme a necessidade. Não é o valor já pago.</p>
<?php endif; ?>
<?php if ($it['esclarecimento']): ?>
        <div class="fv-esc"><b>Esclarecimento da Prefeitura<?= $it['esclarecimento_data'] ? ' (' . date_short($it['esclarecimento_data']) . ')' : '' ?>:</b> <?= nl2br(e($it['esclarecimento'])) ?></div>
<?php endif; ?>
        <p class="fv-forn">Fornecedor: <b><?= e($it['fornecedor_nome'] ?: '—') ?></b><?= $it['fornecedor_cnpj'] ? ' · CNPJ ' . e(fv_cnpj($it['fornecedor_cnpj'])) : '' ?></p>
        <div class="fv-card-ft">
          <a class="fv-src" href="<?= e($it['url_fonte']) ?>" target="_blank" rel="noopener nofollow"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M228,104a12,12,0,0,1-24,0V69l-59.51,59.51a12,12,0,0,1-17-17L187,52H152a12,12,0,0,1,0-24h64a12,12,0,0,1,12,12Zm-44,24a12,12,0,0,0-12,12v64H52V84h64a12,12,0,0,0,0-24H48A20,20,0,0,0,28,80V208a20,20,0,0,0,20,20H176a20,20,0,0,0,20-20V140A12,12,0,0,0,184,128Z"/></svg>Ver fonte oficial</a>
          <small>Processo <?= e($it['numero_processo'] ?: '—') ?> · <?php $t = null; foreach (['pregão', 'dispensa', 'inexigibilidade'] as $k) if (strpos($mod, $k) !== false) $t = $k; ?><?= $t ? '<abbr title="' . e(FV_TERMOS[$t]) . '">' . e($it['modalidade']) . '</abbr>' : e($it['modalidade']) ?></small>
        </div>
        <button class="fv-err-btn" type="button" data-item="<?= (int) $it['id'] ?>" data-label="<?= e(fv_qty($it['quantidade']) . ' × ' . ($it['titulo_simples'] ?: fv_short_title((string) $it['descricao'])) . ' — processo ' . ($it['numero_processo'] ?: $it['pncp_id'])) ?>">Encontrou algum erro?</button>
      </li>
<?php endforeach; ?>
    </ul>
<?php if (count($fvItems) > count($fvShown)): ?>
    <div class="fv-more"><a class="btn btn--white" href="<?= e($fvQs(['p' => $fvPage + 1])) ?>#compras"><span>Ver mais compras (<?= count($fvItems) - count($fvShown) ?>)</span><span class="btn-i"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M216.49,104.49l-80,80a12,12,0,0,1-17,0l-80-80a12,12,0,0,1,17-17L128,159l71.51-71.52a12,12,0,0,1,17,17Z"/></svg><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M216.49,104.49l-80,80a12,12,0,0,1-17,0l-80-80a12,12,0,0,1,17-17L128,159l71.51-71.52a12,12,0,0,1,17,17Z"/></svg></span></a></div>
<?php endif; ?>
<?php endif; ?>
  </div>
</section>

<?php if ($fvAvShow): ?>
<section class="sec sec--mist fva-sec" id="avisos">
  <div class="wrap fva-in">
    <div class="fva-txt">
      <span class="im-eyb"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M224,44H32A12,12,0,0,0,20,56V192a20,20,0,0,0,20,20H216a20,20,0,0,0,20-20V56A12,12,0,0,0,224,44ZM193.15,68,128,127.72,62.85,68ZM44,188V83.28l75.89,69.57a12,12,0,0,0,16.22,0L212,83.28V188Z"/></svg>Avisos de editais</span>
      <h2 class="h2">Saiba quando a Prefeitura for contratar</h2>
      <p class="lead">Receba por e-mail os editais novos da Prefeitura de Nova Friburgo, com o que vai ser comprado, o valor estimado e o prazo para enviar proposta.</p>
      <ul class="fva-pts">
        <li><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M232,96a7.89,7.89,0,0,0-.3-2.2L217.35,43.6A16.07,16.07,0,0,0,202,32H54A16.07,16.07,0,0,0,38.65,43.6L24.31,93.8A7.89,7.89,0,0,0,24,96h0v16a40,40,0,0,0,16,32v72a8,8,0,0,0,8,8H208a8,8,0,0,0,8-8V144a40,40,0,0,0,16-32V96ZM54,48H202l11.42,40H42.61Zm50,56h48v8a24,24,0,0,1-48,0Zm-16,0v8a24,24,0,0,1-35.12,21.26,7.88,7.88,0,0,0-1.82-1.06A24,24,0,0,1,40,112v-8ZM200,208H56V151.2a40.57,40.57,0,0,0,8,.8,40,40,0,0,0,32-16,40,40,0,0,0,64,0,40,40,0,0,0,32,16,40.57,40.57,0,0,0,8-.8Zm4.93-75.8a8.08,8.08,0,0,0-1.8,1.05A24,24,0,0,1,168,112v-8h48v8A24,24,0,0,1,204.93,132.2Z"/></svg><span>Para empresas, MEIs e prestadores de serviço da cidade disputarem as compras públicas.</span></li>
        <li><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M230.6,49.53A15.81,15.81,0,0,0,216,40H40A16,16,0,0,0,28.19,66.76l.08.09L96,139.17V216a16,16,0,0,0,24.87,13.32l32-21.34A16,16,0,0,0,160,194.66V139.17l67.74-72.32.08-.09A15.8,15.8,0,0,0,230.6,49.53ZM40,56h0Zm106.18,74.58A8,8,0,0,0,144,136v58.66L112,216V136a8,8,0,0,0-2.16-5.47L40,56H216Z"/></svg><span>Escolha as áreas ou palavras que interessam. Ou receba tudo.</span></li>
        <li><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M208,32H184V24a8,8,0,0,0-16,0v8H88V24a8,8,0,0,0-16,0v8H48A16,16,0,0,0,32,48V208a16,16,0,0,0,16,16H208a16,16,0,0,0,16-16V48A16,16,0,0,0,208,32ZM72,48v8a8,8,0,0,0,16,0V48h80v8a8,8,0,0,0,16,0V48h24V80H48V48ZM208,208H48V96H208V208Zm-38.34-85.66a8,8,0,0,1,0,11.32l-48,48a8,8,0,0,1-11.32,0l-24-24a8,8,0,0,1,11.32-11.32L116,164.69l42.34-42.35A8,8,0,0,1,169.66,122.34Z"/></svg><span>No máximo um e-mail por dia, só quando sair edital novo. Sai quando quiser.</span></li>
      </ul>
    </div>
<?php if (!$fvAv): ?>    <p class="fv-preview fva-prev" role="status"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M56.88,31.93A12,12,0,1,0,39.12,48.07l16,17.65C20.67,88.66,5.72,121.58,5,123.13a12.08,12.08,0,0,0,0,9.75c.37.82,9.13,20.26,28.49,39.61C59.37,198.34,92,212,128,212a131.34,131.34,0,0,0,51-10l20.09,22.1a12,12,0,0,0,17.76-16.14ZM128,188c-29.59,0-55.47-10.73-76.91-31.88A130.69,130.69,0,0,1,29.52,128c5.27-9.31,18.79-29.9,42-44.29l90.09,99.11A109.33,109.33,0,0,1,128,188Zm123-55.12c-.36.81-9,20-28,39.16a12,12,0,1,1-17-16.9A130.48,130.48,0,0,0,226.48,128a130.36,130.36,0,0,0-21.57-28.12C183.46,78.73,157.59,68,128,68c-3.35,0-6.7.14-10,.42a12,12,0,1,1-2-23.91c3.93-.34,8-.51,12-.51,36,0,68.63,13.67,94.49,39.52,19.35,19.35,28.11,38.8,28.48,39.61A12.08,12.08,0,0,1,251,132.88Z"/></svg><span>Prévia: os avisos estão <b>desligados</b>. Só quem está logado vê este bloco. Para ligar: Painel › Fiscalize Você › Configurações.</span></p>
<?php endif; ?>
    <form class="fva-card" id="fva-form" novalidate>
      <input type="hidden" name="t" value="">
      <div class="fv-hp" aria-hidden="true"><label>Site <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
      <div class="fva-row">
        <div class="fd"><label for="fva-e">Seu e-mail</label><input id="fva-e" name="email" type="email" maxlength="190" required autocomplete="email" placeholder="voce@empresa.com.br"></div>
        <div class="fd"><label for="fva-n">Nome ou empresa <small>(opcional)</small></label><input id="fva-n" name="nome" maxlength="120" autocomplete="organization"></div>
      </div>
      <fieldset class="fva-areas"><legend>Áreas <small>(deixe em branco para receber todas)</small></legend>
<?php foreach (FVA_AREAS as $k => $a): ?>
        <label class="fva-chk"><input type="checkbox" name="areas[]" value="<?= e($k) ?>"><span><?= e($a[0]) ?></span></label>
<?php endforeach; ?>
      </fieldset>
      <div class="fd"><label for="fva-p">Palavras-chave <small>(opcional, separe por vírgula)</small></label><input id="fva-p" name="palavras" maxlength="500" placeholder="Ex.: merenda, asfalto, uniforme"></div>
      <label class="fva-chk fva-ok-chk"><input type="checkbox" name="aceite" value="1" required><span>Quero receber os avisos de editais por e-mail. Li a <a href="<?= B ?>/privacidade/" target="_blank">Política de Privacidade</a>.</span></label>
      <p class="fva-msg" id="fva-msg" role="alert" hidden></p>
      <button class="btn btn--orange" type="submit"><span>Quero receber os editais</span><span class="btn-i"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M230.14,25.86a20,20,0,0,0-19.57-5.11l-.22.07L18.44,79a20,20,0,0,0-3.06,37.25L99,157l40.71,83.65a19.81,19.81,0,0,0,18,11.38c.57,0,1.15,0,1.73-.07A19.82,19.82,0,0,0,177,237.56L235.18,45.65a1.42,1.42,0,0,0,.07-.22A20,20,0,0,0,230.14,25.86ZM156.91,221.07l-34.37-70.64,46-45.95a12,12,0,0,0-17-17l-46,46L34.93,99.09,210,46Z"/></svg><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M230.14,25.86a20,20,0,0,0-19.57-5.11l-.22.07L18.44,79a20,20,0,0,0-3.06,37.25L99,157l40.71,83.65a19.81,19.81,0,0,0,18,11.38c.57,0,1.15,0,1.73-.07A19.82,19.82,0,0,0,177,237.56L235.18,45.65a1.42,1.42,0,0,0,.07-.22A20,20,0,0,0,230.14,25.86ZM156.91,221.07l-34.37-70.64,46-45.95a12,12,0,0,0-17-17l-46,46L34.93,99.09,210,46Z"/></svg></span></button>
      <p class="fva-h">Vamos mandar um link para confirmar o seu e-mail. Os editais vêm do Portal Nacional de Contratações Públicas (PNCP).</p>
    </form>
  </div>
</section>
<?php endif; ?>

<section class="sec fv-about" id="como-ler">
  <div class="wrap fv-about-in">
    <div>
      <h2 class="h2">Como ler esta página</h2>
      <ul class="fv-howto">
        <li><b>Valor por unidade</b> = valor total do item ÷ quantidade. O cálculo é automático e conferido pela nossa equipe antes de aparecer aqui.</li>
        <li><b>Referência</b> é o preço de comparação, sempre com a fonte: outras compras da própria Prefeitura, compras públicas de outros órgãos ou o Painel de Preços do governo federal.</li>
        <li><b>Acima da referência</b> aparece a partir de +<?= $fvLimA ?>%; <b>muito acima</b>, a partir de +<?= $fvLimM ?>%.</li>
        <li><b>Sem referência para comparar</b>: ainda não temos um preço confiável para comparar esse item.</li>
      </ul>
      <dl class="fv-gloss">
<?php foreach (FV_TERMOS as $t => $d): ?>
        <div><dt><?= e(mb_strtoupper(mb_substr($t, 0, 1), 'UTF-8') . mb_substr($t, 1)) ?></dt><dd><?= e($d) ?></dd></div>
<?php endforeach; ?>
      </dl>
    </div>
    <div class="fv-disclaimer">
      <p>Dados públicos do <a href="https://pncp.gov.br" target="_blank" rel="noopener">PNCP</a> e do Portal da Transparência da Prefeitura. Os cálculos são feitos automaticamente pela equipe do gabinete.</p>
      <p><b>Um valor por unidade acima da referência não prova irregularidade.</b> Ele indica que vale perguntar. Quem apura é o Tribunal de Contas do Estado, o Ministério Público e a Câmara Municipal.</p>
      <p>A Prefeitura pode enviar esclarecimentos a qualquer momento; eles aparecem junto da compra, com a data.</p>
      <button class="btn btn--orange fv-err-btn" type="button" data-item="" data-label=""><span>Encontrou algum erro? Fale com o gabinete</span><span class="btn-i"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M172,108a12,12,0,0,1-12,12H96a12,12,0,0,1,0-24h64A12,12,0,0,1,172,108Zm-12,28H96a12,12,0,0,0,0,24h64a12,12,0,0,0,0-24Zm76-8A108,108,0,0,1,78.77,224.15L46.34,235A20,20,0,0,1,21,209.66l10.81-32.43A108,108,0,1,1,236,128Zm-24,0A84,84,0,1,0,55.27,170.06a12,12,0,0,1,1,9.81l-9.93,29.79,29.79-9.93a12.1,12.1,0,0,1,3.8-.62,12,12,0,0,1,6,1.62A84,84,0,0,0,212,128Z"/></svg><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M172,108a12,12,0,0,1-12,12H96a12,12,0,0,1,0-24h64A12,12,0,0,1,172,108Zm-12,28H96a12,12,0,0,0,0,24h64a12,12,0,0,0,0-24Zm76-8A108,108,0,0,1,78.77,224.15L46.34,235A20,20,0,0,1,21,209.66l10.81-32.43A108,108,0,1,1,236,128Zm-24,0A84,84,0,1,0,55.27,170.06a12,12,0,0,1,1,9.81l-9.93,29.79,29.79-9.93a12.1,12.1,0,0,1,3.8-.62,12,12,0,0,1,6,1.62A84,84,0,0,0,212,128Z"/></svg></span></button>
    </div>
  </div>
</section>

<dialog class="fv-dlg" id="fv-dlg" aria-labelledby="fv-dlg-t">
  <form class="fv-dlg-in" id="fv-err-form" method="dialog">
    <button class="fv-dlg-x" type="button" aria-label="Fechar" data-close><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M208.49,191.51a12,12,0,0,1-17,17L128,145,64.49,208.49a12,12,0,0,1-17-17L111,128,47.51,64.49a12,12,0,0,1,17-17L128,111l63.51-63.52a12,12,0,0,1,17,17L145,128Z"/></svg></button>
    <h2 id="fv-dlg-t">Encontrou algum erro?</h2>
    <p class="fv-dlg-item" id="fv-dlg-item" hidden></p>
    <p>Conte o que está errado. Nossa equipe confere com o processo oficial e corrige.</p>
    <input type="hidden" name="item" value="">
    <input type="hidden" name="t" value="">
    <div class="fv-hp" aria-hidden="true"><label>Site <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
    <div class="fd"><label for="fv-e-nome">Seu nome</label><input id="fv-e-nome" name="nome" maxlength="120" autocomplete="name"></div>
    <div class="fd"><label for="fv-e-contato">E-mail ou WhatsApp</label><input id="fv-e-contato" name="contato" maxlength="190" required autocomplete="email"></div>
    <div class="fd"><label for="fv-e-msg">O que está errado?</label><textarea id="fv-e-msg" name="mensagem" maxlength="1500" required></textarea></div>
    <p class="fv-dlg-msg" id="fv-dlg-msg" role="alert" hidden></p>
    <div class="fv-dlg-acts">
      <button class="btn btn--orange" type="submit"><span>Enviar</span><span class="btn-i"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M230.14,25.86a20,20,0,0,0-19.57-5.11l-.22.07L18.44,79a20,20,0,0,0-3.06,37.25L99,157l40.71,83.65a19.81,19.81,0,0,0,18,11.38c.57,0,1.15,0,1.73-.07A19.82,19.82,0,0,0,177,237.56L235.18,45.65a1.42,1.42,0,0,0,.07-.22A20,20,0,0,0,230.14,25.86ZM156.91,221.07l-34.37-70.64,46-45.95a12,12,0,0,0-17-17l-46,46L34.93,99.09,210,46Z"/></svg><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M230.14,25.86a20,20,0,0,0-19.57-5.11l-.22.07L18.44,79a20,20,0,0,0-3.06,37.25L99,157l40.71,83.65a19.81,19.81,0,0,0,18,11.38c.57,0,1.15,0,1.73-.07A19.82,19.82,0,0,0,177,237.56L235.18,45.65a1.42,1.42,0,0,0,.07-.22A20,20,0,0,0,230.14,25.86ZM156.91,221.07l-34.37-70.64,46-45.95a12,12,0,0,0-17-17l-46,46L34.93,99.09,210,46Z"/></svg></span></button>
<?php if ($fvWa): ?>      <a class="fv-wa" href="https://wa.me/<?= e($fvWa) ?>?text=<?= rawurlencode('Olá! Vi um possível erro no Fiscalize Você: ') ?>" target="_blank" rel="noopener">ou fale pelo WhatsApp</a><?php endif; ?>
    </div>
  </form>
</dialog>
</main>
<script>
(function () {
  var f = document.getElementById('fv-form');
  if (f) {
    var per = f.querySelector('[name=periodo]'), datas = f.querySelector('.fv-f-datas');
    f.querySelectorAll('select').forEach(function (s) {
      s.addEventListener('change', function () {
        if (s === per) { datas.hidden = per.value !== 'pers'; if (per.value === 'pers') return; }
        f.submit();
      });
    });
    datas.querySelectorAll('input').forEach(function (i) { i.addEventListener('change', function () { if (datas.querySelector('[name=de]').value) f.submit(); }); });
  }
  var af = document.getElementById('fva-form');
  if (af) {
    af.t.value = Date.now();
    var am = document.getElementById('fva-msg');
    af.addEventListener('submit', function (ev) {
      ev.preventDefault();
      var show = function (ok, t) { am.hidden = false; am.className = 'fva-msg' + (ok ? ' is-ok' : ''); am.textContent = t; };
      if (!af.email.value || !af.email.checkValidity()) { show(false, 'Confira o e-mail digitado.'); af.email.focus(); return; }
      if (!af.aceite.checked) { show(false, 'Marque que você quer receber os avisos.'); return; }
      var btn = af.querySelector('button[type=submit]'); btn.disabled = true;
      fetch(document.documentElement.getAttribute('data-base') + '/api/fiscalize-avisos.php', { method: 'POST', body: new FormData(af), credentials: 'same-origin' })
        .then(function (r) { return r.json(); })
        .then(function (j) {
          if (j.ok) { show(true, 'Quase lá! Enviamos um link para ' + af.email.value + '. Abra o e-mail e clique em Confirmar (veja também o spam).'); af.reset(); af.t.value = Date.now(); }
          else show(false, j.error || 'Não foi possível se inscrever agora.');
        })
        .catch(function () { show(false, 'Sem conexão no momento. Tente de novo.'); })
        .then(function () { btn.disabled = false; });
    });
  }
  var dlg = document.getElementById('fv-dlg'), form = document.getElementById('fv-err-form'), msg = document.getElementById('fv-dlg-msg'), lab = document.getElementById('fv-dlg-item');
  if (!dlg || !dlg.showModal) return;
  document.querySelectorAll('.fv-err-btn').forEach(function (b) {
    b.addEventListener('click', function () {
      form.reset(); msg.hidden = true;
      form.item.value = b.getAttribute('data-item') || '';
      form.t.value = Date.now();
      var l = b.getAttribute('data-label'); lab.hidden = !l; lab.textContent = l || '';
      dlg.showModal();
    });
  });
  dlg.querySelector('[data-close]').addEventListener('click', function () { dlg.close(); });
  dlg.addEventListener('click', function (ev) { if (ev.target === dlg) dlg.close(); });
  form.addEventListener('submit', function (ev) {
    ev.preventDefault();
    var btn = form.querySelector('button[type=submit]'); btn.disabled = true;
    fetch(document.documentElement.getAttribute('data-base') + '/api/fiscalize-erro.php', { method: 'POST', body: new FormData(form), credentials: 'same-origin' })
      .then(function (r) { return r.json(); })
      .then(function (j) {
        msg.hidden = false; msg.className = 'fv-dlg-msg' + (j.ok ? ' is-ok' : '');
        msg.textContent = j.ok ? 'Recebemos, obrigado! Vamos conferir com o processo oficial.' : (j.error || 'Não foi possível enviar agora.');
        if (j.ok) setTimeout(function () { dlg.close(); }, 2600);
      })
      .catch(function () { msg.hidden = false; msg.className = 'fv-dlg-msg'; msg.textContent = 'Sem conexão no momento. Tente de novo.'; })
      .then(function () { btn.disabled = false; });
  });
})();
</script>

<div class="ft-top on-white" aria-hidden="true">
  <svg viewBox="0 0 1440 200" preserveAspectRatio="xMidYMax slice">
    <circle class="mt-sun" cx="1080" cy="78" r="38" fill="url(#g-or)"/>
    <path d="M0 200V120l120-50 90 30 120-80 90 60 100-35 120 65 120-100 90 60 110-40 120 70 120-50 120 50 120-40v140z" fill="url(#g-m1)"/>
    <path d="M0 200v-56l90-30 110 30 100-60 110 50 130-40 120 55 140-65 130 55 130-45 130 50 120-35 130 30v61z" fill="url(#g-m2)"/>
    <path d="M0 200v-28l140-25 140 30 150-35 170 38 170-33 170 31 170-28 170 30 160-23v43z" fill="#041C4B"/>
  </svg>
</div>
<footer class="ft">
  <div class="wrap">
    <div class="ft-grid">
      <div>
        <img class="ft-logo" src="<?= B ?>/img/logo.webp" alt="Vereador Maicon Gonçalves" width="640" height="293" loading="lazy">
        <p>Mandato presente nas comunidades, ouvindo as pessoas e trabalhando por soluções reais.</p>
      </div>
      <div>
        <div class="ft-h">Navegação</div>
        <nav class="ft-nav" aria-label="Rodapé">
          <a href="<?= B ?>/">Início</a><a href="<?= B ?>/minha-historia/">Minha história</a><a href="<?= B ?>/fl360/">FL360</a><a href="<?= B ?>/descobrindo-talentos/">Peneira</a><a href="<?= B ?>/noticias/">Notícias</a><a href="<?= B ?>/impostometro-nova-friburgo/">Impostômetro</a><a href="<?= B ?>/friburgo-no-mapa/">Friburgo no Mapa</a>
        </nav>
      </div>
      <div>
        <div class="ft-h">Contato</div>
        <ul class="ft-c">
          <li><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M128,64a40,40,0,1,0,40,40A40,40,0,0,0,128,64Zm0,64a24,24,0,1,1,24-24A24,24,0,0,1,128,128Zm0-112a88.1,88.1,0,0,0-88,88c0,31.4,14.51,64.68,42,96.25a254.19,254.19,0,0,0,41.45,38.3,8,8,0,0,0,9.18,0A254.19,254.19,0,0,0,174,200.25c27.45-31.57,42-64.85,42-96.25A88.1,88.1,0,0,0,128,16Zm0,206c-16.53-13-72-60.75-72-118a72,72,0,0,1,144,0C200,161.23,144.53,209,128,222Z"/></svg><span><?= implode('<br>', array_map('e', address_lines())) ?></span></li>
          <li><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M232,216H208V40a16,16,0,0,0-16-16H64A16,16,0,0,0,48,40V216H24a8,8,0,0,0,0,16H232a8,8,0,0,0,0-16Zm-40,0H176V40h16ZM64,40h96V216H64Zm80,92a12,12,0,1,1-12-12A12,12,0,0,1,144,132Z"/></svg><span><?= e(S('office')) ?></span></li>
          <li><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M224,48H32a8,8,0,0,0-8,8V192a16,16,0,0,0,16,16H216a16,16,0,0,0,16-16V56A8,8,0,0,0,224,48ZM203.43,64,128,133.15,52.57,64ZM216,192H40V74.19l82.59,75.71a8,8,0,0,0,10.82,0L216,74.19V192Z"/></svg><span><span class="sel"><?= e(S('email')) ?></span> <button class="copy" data-copy="<?= e(S('email')) ?>" aria-label="Copiar e-mail"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M216,32H88a8,8,0,0,0-8,8V80H40a8,8,0,0,0-8,8V216a8,8,0,0,0,8,8H168a8,8,0,0,0,8-8V176h40a8,8,0,0,0,8-8V40A8,8,0,0,0,216,32ZM160,208H48V96H160Zm48-48H176V88a8,8,0,0,0-8-8H96V48H208Z"/></svg></button></span></li>
        </ul>
      </div>
      <div>
        <div class="ft-h">Redes sociais</div>
        <div class="ft-soc">
          <?= social_links() ?>
        </div>
      </div>
    </div>
    <div class="ft-end"><span>© <?= date('Y') ?> Vereador Maicon Gonçalves. Todos os direitos reservados.</span><a href="<?= B ?>/privacidade/">Política de privacidade</a></div>
  </div>
</footer>
<a class="wa" href="<?= e(wa_link()) ?>" target="_blank" rel="noopener"><b><svg class="ic" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true"><path d="M26.576 5.363c-2.69-2.69-6.406-4.354-10.511-4.354-8.209 0-14.865 6.655-14.865 14.865 0 2.732 0.737 5.291 2.022 7.491l-0.038-0.070-2.109 7.702 7.879-2.067c2.051 1.139 4.498 1.809 7.102 1.809h0.006c8.209-0.003 14.862-6.659 14.862-14.868 0-4.103-1.662-7.817-4.349-10.507l0 0zM16.062 28.228h-0.005c-0 0-0.001 0-0.001 0-2.319 0-4.489-0.64-6.342-1.753l0.056 0.031-0.451-0.267-4.675 1.227 1.247-4.559-0.294-0.467c-1.185-1.862-1.889-4.131-1.889-6.565 0-6.822 5.531-12.353 12.353-12.353s12.353 5.531 12.353 12.353c0 6.822-5.53 12.353-12.353 12.353h-0zM22.838 18.977c-0.371-0.186-2.197-1.083-2.537-1.208-0.341-0.124-0.589-0.185-0.837 0.187-0.246 0.371-0.958 1.207-1.175 1.455-0.216 0.249-0.434 0.279-0.805 0.094-1.15-0.466-2.138-1.087-2.997-1.852l0.010 0.009c-0.799-0.74-1.484-1.587-2.037-2.521l-0.028-0.052c-0.216-0.371-0.023-0.572 0.162-0.757 0.167-0.166 0.372-0.434 0.557-0.65 0.146-0.179 0.271-0.384 0.366-0.604l0.006-0.017c0.043-0.087 0.068-0.188 0.068-0.296 0-0.131-0.037-0.253-0.101-0.357l0.002 0.003c-0.094-0.186-0.836-2.014-1.145-2.758-0.302-0.724-0.609-0.625-0.836-0.637-0.216-0.010-0.464-0.012-0.712-0.012-0.395 0.010-0.746 0.188-0.988 0.463l-0.001 0.002c-0.802 0.761-1.3 1.834-1.3 3.023 0 0.026 0 0.053 0.001 0.079l-0-0.004c0.131 1.467 0.681 2.784 1.527 3.857l-0.012-0.015c1.604 2.379 3.742 4.282 6.251 5.564l0.094 0.043c0.548 0.248 1.25 0.513 1.968 0.74l0.149 0.041c0.442 0.14 0.951 0.221 1.479 0.221 0.303 0 0.601-0.027 0.889-0.078l-0.031 0.004c1.069-0.223 1.956-0.868 2.497-1.749l0.009-0.017c0.165-0.366 0.261-0.793 0.261-1.242 0-0.185-0.016-0.366-0.047-0.542l0.003 0.019c-0.092-0.155-0.34-0.247-0.712-0.434z"/></svg></b><span>Fale comigo!</span></a>
<div class="ck" id="ck" role="dialog" aria-live="polite" aria-label="Aviso de cookies" hidden>
  <p>Usamos cookies essenciais para o site funcionar e o Google Analytics para medir quantas pessoas visitam o site, sem publicidade. Saiba mais na <a href="<?= B ?>/privacidade/">Política de privacidade</a>.</p>
  <button type="button" class="btn btn--orange btn--sm" id="ck-ok"><span>Aceitar</span><span class="btn-i"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M232.49,80.49l-128,128a12,12,0,0,1-17,0l-56-56a12,12,0,1,1,17-17L96,183,215.51,63.51a12,12,0,0,1,17,17Z"/></svg><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M232.49,80.49l-128,128a12,12,0,0,1-17,0l-56-56a12,12,0,1,1,17-17L96,183,215.51,63.51a12,12,0,0,1,17,17Z"/></svg></span></button>
</div>
<div class="toast" id="toast" role="status" aria-live="polite"></div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
<script src="<?= B ?>/site.js?v=01a3b9d2"></script>

</body>
</html>
