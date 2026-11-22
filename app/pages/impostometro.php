<?php
defined('APP') or exit;
$meta = ($meta ?? []) + ['title' => 'Impostômetro de Nova Friburgo | Vereador Maicon Gonçalves', 'description' => 'Quanto Nova Friburgo pagou de impostos à Prefeitura e como o dinheiro foi usado, com dados oficiais do Tesouro Nacional.', 'page' => 'impostometro'];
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
<link rel="stylesheet" href="<?= B ?>/site.css?v=f80553d3">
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
      <a href="<?= B ?>/impostometro-nova-friburgo/" class="is-on"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M80,120h96a8,8,0,0,0,8-8V64a8,8,0,0,0-8-8H80a8,8,0,0,0-8,8v48A8,8,0,0,0,80,120Zm8-48h80v32H88ZM200,24H56A16,16,0,0,0,40,40V216a16,16,0,0,0,16,16H200a16,16,0,0,0,16-16V40A16,16,0,0,0,200,24Zm0,192H56V40H200ZM100,148a12,12,0,1,1-12-12A12,12,0,0,1,100,148Zm40,0a12,12,0,1,1-12-12A12,12,0,0,1,140,148Zm40,0a12,12,0,1,1-12-12A12,12,0,0,1,180,148Zm-80,40a12,12,0,1,1-12-12A12,12,0,0,1,100,188Zm40,0a12,12,0,1,1-12-12A12,12,0,0,1,140,188Zm40,0a12,12,0,1,1-12-12A12,12,0,0,1,180,188Z"/></svg>Impostômetro</a>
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
// Impostômetro de Nova Friburgo: dados declarados pela Prefeitura ao Tesouro Nacional (Siconfi). Ver app/impostometro.php.
$imD = im_data();
if (!empty($imD['_velho'])) im_refresh_later();
$imAnos = $imD['anos'] ?? [];
$imAno = $imAnos ? (int) array_key_first($imAnos) : 0;
$imCont = im_contador($imD);
$imWa = preg_replace('/\D/', '', (string) (settings_all()['whatsapp'] ?? ''));
$mi = function (float $v, bool $longo = false): string {
    if ($v >= 1e9) return 'R$ ' . number_format($v / 1e9, 2, ',', '.') . ($longo ? ' bilhões' : ' bi');
    if ($v >= 1e6) return 'R$ ' . number_format($v / 1e6, 1, ',', '.') . ($longo ? ' milhões' : ' mi');
    return 'R$ ' . number_format($v / 1e3, 0, ',', '.') . ' mil';
};
$rs = function (float $v): string { return 'R$ ' . number_format($v, 0, ',', '.'); };
$pct = function (float $p, float $t): string { return $t > 0 ? number_format($p / $t * 100, $p / $t < 0.1 ? 1 : 0, ',', '.') : '0'; };
$cem = function (float $p, float $t): string { return $t > 0 ? 'R$ ' . number_format($p / $t * 100, 0, ',', '.') : 'R$ 0'; };
$upd = !empty($imD['atualizado']) ? date('d/m/Y', strtotime($imD['atualizado'])) : '—';
?>
<main class="im">
<section class="ph-hero ph-hero--c im-hero">
  <div class="hero-bg" aria-hidden="true"><span class="orb orb-1"></span><span class="orb orb-2"></span></div>
  <div class="wrap ph-hero-in">
    <span class="chip" data-h><i></i>Dinheiro público em Nova Friburgo</span>
    <h1 class="h1" data-split><span class="scr">Impostômetro<svg viewBox="0 0 300 26" preserveAspectRatio="none" aria-hidden="true"><path d="M4 15C62 4 124 6 182 10s86 0 114 3"/><path d="M34 22c58-6 132-6 214-2"/></svg><svg class="spark" viewBox="0 0 40 40" aria-hidden="true"><path d="M8 30L4 12"/><path d="M20 28l8-22"/><path d="M30 34l8-6"/></svg></span> de Nova Friburgo</h1>
    <p class="lead" data-h>Quanto a cidade pagou de impostos à Prefeitura e como esse dinheiro foi usado, em números simples.</p>
<?php if ($imCont['ok']): ?>
    <div class="im-meter" data-h>
      <p class="im-meter-k">Impostos e taxas pagos à Prefeitura em <?= $imCont['ano'] ?></p>
      <p class="im-meter-v" id="im-v" aria-live="off">R$ <?= number_format($imCont['impostos']['base'], 0, ',', '.') ?></p>
      <p class="im-meter-s"><span id="im-pc">—</span> por morador · somando os repasses do Estado e da União, a Prefeitura já recebeu <b id="im-tot">—</b></p>
      <a class="im-meter-n" href="#como-ler"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm0,192a88,88,0,1,1,88-88A88.1,88.1,0,0,1,128,216Zm16-40a8,8,0,0,1-8,8,16,16,0,0,1-16-16V128a8,8,0,0,1,0-16,16,16,0,0,1,16,16v40A8,8,0,0,1,144,176ZM112,84a12,12,0,1,1,12,12A12,12,0,0,1,112,84Z"/></svg><span>Estimativa em tempo real. <?= $imCont['bimestre'] ? 'Último número oficial: até ' . $imCont['oficial_ate'] . ' de ' . $imCont['ano'] : 'O número oficial de ' . $imCont['ano'] . ' ainda não foi publicado; usamos o ritmo de ' . ($imCont['ano'] - 1) ?>. Entenda o cálculo.</span></a>
    </div>
<?php endif; ?>
  </div>
</section>

<?php if ($imAno): ?>
<div class="im-yw">
<?php $imLista = array_keys($imAnos); ?>
<nav class="im-years" aria-label="Escolha o ano dos dados">
  <div class="wrap im-years-in">
    <button type="button" class="im-arr im-arr--prev" data-dir="1" aria-label="Ver o ano anterior"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M168.49,199.51a12,12,0,0,1-17,17l-80-80a12,12,0,0,1,0-17l80-80a12,12,0,0,1,17,17L97,128Z"/></svg><span>Ano anterior</span></button>
    <div class="im-now">
      <label for="im-sel">Você está vendo os dados de</label>
      <span class="im-sel-w"><select id="im-sel" class="im-sel"><?php foreach ($imLista as $a): ?><option value="<?= $a ?>"<?= (int) $a === $imAno ? ' selected' : '' ?>><?= $a ?></option><?php endforeach; ?></select><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M216.49,104.49l-80,80a12,12,0,0,1-17,0l-80-80a12,12,0,0,1,17-17L128,159l71.51-71.52a12,12,0,0,1,17,17Z"/></svg></span>
    </div>
    <button type="button" class="im-arr im-arr--next" data-dir="-1" aria-label="Ver o ano seguinte"><span>Ano seguinte</span><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M184.49,136.49l-80,80a12,12,0,0,1-17-17L159,128,87.51,56.49a12,12,0,1,1,17-17l80,80A12,12,0,0,1,184.49,136.49Z"/></svg></button>
    <div class="im-chips" role="tablist" aria-label="Todos os anos">
<?php foreach (array_reverse($imLista) as $a): ?>      <button type="button" role="tab" class="im-chip<?= (int) $a === $imAno ? ' is-on' : '' ?>" data-year="<?= $a ?>" aria-selected="<?= (int) $a === $imAno ? 'true' : 'false' ?>"><?= $a ?></button>
<?php endforeach; ?>
    </div>
  </div>
  <p class="im-flash" id="im-flash" role="status" aria-live="polite"></p>
</nav>

<?php foreach ($imAnos as $a => $y):
    $r = $y['receita']; $dp = $y['despesa']; $pop = im_pop($imD, (int) $a); $T = (float) $r['total']; $DT = (float) $dp['total'];
    $grupos = [
        ['k' => 'prop', 'n' => 'Pago direto pelos friburguenses', 'd' => 'Impostos e taxas cobrados pela própria Prefeitura.', 'v' => $r['proprios_total'],
            'it' => ['IPTU' => $r['proprios']['iptu'], 'ISS' => $r['proprios']['iss'], 'Taxas' => $r['proprios']['taxas'], 'ITBI' => $r['proprios']['itbi'], 'Iluminação pública' => $r['proprios']['luz'], 'IR retido pela Prefeitura' => $r['proprios']['irrf'], 'Outros' => $r['proprios']['outros']]],
        ['k' => 'uni', 'n' => 'Repasse do Governo Federal', 'd' => 'Parte de impostos federais que a União divide com a cidade, e verbas do SUS.', 'v' => $r['uniao_total'],
            'it' => ['FPM' => $r['uniao']['fpm'], 'SUS' => $r['uniao']['sus'], 'Royalties do petróleo' => $r['uniao']['royalties'], 'Outros' => $r['uniao']['outros']]],
        ['k' => 'est', 'n' => 'Repasse do Governo do Estado', 'd' => 'Parte do ICMS e do IPVA que o Estado divide com a cidade.', 'v' => $r['estado_total'],
            'it' => ['ICMS' => $r['estado']['icms'], 'IPVA' => $r['estado']['ipva'], 'Outros' => $r['estado']['outros']]],
        ['k' => 'fun', 'n' => 'FUNDEB', 'd' => 'Fundo que só pode ser usado na educação básica.', 'v' => $r['fundeb'], 'it' => []],
        ['k' => 'out', 'n' => 'Outras receitas', 'd' => 'Rendimento de aplicações, aluguéis, multas e contribuição dos servidores para a previdência.', 'v' => $r['outras'], 'it' => []],
    ];
    $areas = $dp['areas']; $princ = []; $resto = 0.0;
    foreach ($areas as $cod => $v) { if (count($princ) < 9 && $v / $DT >= 0.004) $princ[$cod] = $v; else $resto += $v; }
    $maxA = $princ ? max($princ) : 1;
    $tp = $dp['tipo'];
?>
<div class="im-year" data-year="<?= $a ?>"<?= (int) $a === $imAno ? '' : ' hidden' ?>>
<section class="sec im-sec">
  <div class="wrap">
    <div class="im-hd">
      <span class="im-eyb"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M204,88V192a12,12,0,0,1-12,12H88a12,12,0,0,1,0-24h75L55.51,72.48a12,12,0,0,1,17-17L180,163V88a12,12,0,0,1,24,0Z"/></svg>Quanto entrou · <?= $a ?></span>
      <h2 class="h2">De onde vem o dinheiro da Prefeitura em <span class="im-ytag"><?= $a ?></span></h2>
      <p class="lead">Em <?= $a ?>, a Prefeitura recebeu <b><?= $mi($T, true) ?></b>. De cada <b>R$ 100</b>, <b><?= $cem($r['proprios_total'], $T) ?></b> vieram de impostos e taxas pagos direto pelos friburguenses. O resto veio de repasses do Estado e da União e de outras receitas.</p>
    </div>
<?php $todos = $r['proprios_total'] + $r['estado']['icms'] + $r['estado']['ipva'] + $r['uniao']['fpm']; ?>
    <div class="im-all">
      <div class="im-all-hd">
        <span class="im-eyb"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M164.38,181.1a52,52,0,1,0-72.76,0,75.89,75.89,0,0,0-30,28.89,12,12,0,0,0,20.78,12,53,53,0,0,1,91.22,0,12,12,0,1,0,20.78-12A75.89,75.89,0,0,0,164.38,181.1ZM100,144a28,28,0,1,1,28,28A28,28,0,0,1,100,144Zm147.21,9.59a12,12,0,0,1-16.81-2.39c-8.33-11.09-19.85-19.59-29.33-21.64a12,12,0,0,1-1.82-22.91,20,20,0,1,0-24.78-28.3,12,12,0,1,1-21-11.6,44,44,0,1,1,73.28,48.35,92.18,92.18,0,0,1,22.85,21.69A12,12,0,0,1,247.21,153.59Zm-192.28-24c-9.48,2.05-21,10.55-29.33,21.65A12,12,0,0,1,6.41,136.79,92.37,92.37,0,0,1,29.26,115.1a44,44,0,1,1,73.28-48.35,12,12,0,1,1-21,11.6,20,20,0,1,0-24.78,28.3,12,12,0,0,1-1.82,22.91Z"/></svg>Todo mundo paga</span>
        <h3>Todo friburguense paga imposto, mesmo sem perceber</h3>
        <p>Não é só quem tem casa ou empresa. Está no preço do supermercado, na conta de luz, no combustível, no salário. E uma parte desse dinheiro volta para a Prefeitura.</p>
      </div>
      <ul class="im-all-list">
        <li><b>ICMS</b><span>Está no preço de quase tudo: comida, conta de luz, gasolina, celular. Um quarto do ICMS do estado é dividido entre as cidades.</span><em><?= $mi($r['estado']['icms']) ?> para Friburgo em <?= $a ?></em></li>
        <li><b>IPVA</b><span>Quem tem carro ou moto paga todo ano. Metade fica com a cidade onde o veículo está registrado.</span><em><?= $mi($r['estado']['ipva']) ?> em <?= $a ?></em></li>
        <li><b>IPTU</b><span>Imposto da casa e do terreno. Quem mora de aluguel muitas vezes paga junto com o aluguel.</span><em><?= $mi($r['proprios']['iptu']) ?> em <?= $a ?></em></li>
        <li><b>ISS</b><span>Está no preço dos serviços: oficina, salão, academia, escola particular.</span><em><?= $mi($r['proprios']['iss']) ?> em <?= $a ?></em></li>
        <li><b>Imposto de Renda e IPI</b><span>Parte do IR descontado do salário e do IPI dos produtos volta para a cidade pelo FPM.</span><em><?= $mi($r['uniao']['fpm']) ?> em <?= $a ?></em></li>
        <li><b>Taxas e iluminação pública</b><span>Vêm nas guias da Prefeitura e na conta de luz.</span><em><?= $mi($r['proprios']['taxas'] + $r['proprios']['luz']) ?> em <?= $a ?></em></li>
      </ul>
      <p class="im-all-sum">Em <?= $a ?>, os impostos pagos pela população chegaram à Prefeitura com <b><?= $mi($todos, true) ?></b>: <b><?= $rs($todos / max(1, $pop)) ?> por morador</b>, contando só o que é cobrado pela Prefeitura e a parte do ICMS, do IPVA e do FPM que volta para a cidade.</p>
    </div>
    <div class="im-stack" role="img" aria-label="Divisão do dinheiro recebido pela Prefeitura em <?= $a ?>">
<?php foreach ($grupos as $g): if ($g['v'] <= 0) continue; ?>      <i class="im-c-<?= $g['k'] ?><?= $g['v'] / $T < 0.12 ? ' is-thin' : '' ?>" style="flex-grow:<?= round($g['v'] / $T * 1000) ?>"><span><?= $pct($g['v'], $T) ?>%</span></i>
<?php endforeach; ?>
    </div>
    <div class="im-groups">
<?php foreach ($grupos as $g): if ($g['v'] <= 0) continue; ?>
      <article class="im-g">
        <header><i class="im-dot im-c-<?= $g['k'] ?>"></i><h3><?= $g['n'] ?></h3></header>
        <p class="im-g-v"><?= $mi($g['v']) ?> <small><?= $pct($g['v'], $T) ?>%</small></p>
        <p class="im-g-d"><?= $g['d'] ?></p>
<?php $its = array_filter($g['it'], function ($v) { return $v >= 50000; }); if ($its): $o = $its['Outros'] ?? null; unset($its['Outros']); arsort($its); if ($o) $its['Outros'] = $o; ?>        <ul class="im-g-it"><?php foreach ($its as $n => $v): ?><li><span><?= $n ?></span><b><?= $mi($v) ?></b></li><?php endforeach; ?></ul>
<?php endif; ?>
      </article>
<?php endforeach; ?>
    </div>
    <p class="im-note"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm0,192a88,88,0,1,1,88-88A88.1,88.1,0,0,1,128,216Zm16-40a8,8,0,0,1-8,8,16,16,0,0,1-16-16V128a8,8,0,0,1,0-16,16,16,0,0,1,16,16v40A8,8,0,0,1,144,176ZM112,84a12,12,0,1,1,12,12A12,12,0,0,1,112,84Z"/></svg><span>A parte dos impostos estaduais e federais que fica com o Estado e com a União não aparece aqui. Os valores já descontam o que a cidade é obrigada a enviar ao FUNDEB, o fundo da educação.</span></p>
  </div>
</section>

<section class="sec sec--mist im-sec">
  <div class="wrap">
    <div class="im-hd">
      <span class="im-eyb"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M204,88V192a12,12,0,0,1-12,12H88a12,12,0,0,1,0-24h75L55.51,72.48a12,12,0,0,1,17-17L180,163V88a12,12,0,0,1,24,0Z"/></svg>Como foi usado · <?= $a ?></span>
      <h2 class="h2">O que voltou para a cidade em <span class="im-ytag"><?= $a ?></span></h2>
      <p class="lead">Em <?= $a ?>, a Prefeitura gastou <b><?= $mi($DT, true) ?></b>. Dividido pelos <?= number_format($pop, 0, ',', '.') ?> moradores, dá <b><?= $rs($DT / max(1, $pop)) ?> por pessoa</b> no ano. Veja por área:</p>
    </div>
    <ol class="im-areas">
<?php foreach ($princ as $cod => $v): ?>
      <li>
        <span class="im-a-ic"><?= icon(IM_ICONES[$cod] ?? 'circles-four') ?></span>
        <div class="im-a-b">
          <p class="im-a-n"><?= e(IM_FUNCOES[$cod] ?? 'Função ' . $cod) ?></p>
          <span class="im-bar"><i style="width:<?= max(1, round($v / $maxA * 100)) ?>%"></i></span>
        </div>
        <p class="im-a-v"><b><?= $mi($v) ?></b><small><?= $rs($v / max(1, $pop)) ?> por morador</small></p>
      </li>
<?php endforeach; ?>
<?php if ($resto > 0): ?>
      <li>
        <span class="im-a-ic"><?= icon('circles-four') ?></span>
        <div class="im-a-b"><p class="im-a-n">Outras áreas</p><span class="im-bar"><i style="width:<?= max(1, round($resto / $maxA * 100)) ?>%"></i></span></div>
        <p class="im-a-v"><b><?= $mi($resto) ?></b><small><?= $rs($resto / max(1, $pop)) ?> por morador</small></p>
      </li>
<?php endif; ?>
    </ol>

    <h3 class="im-h3">Em que tipo de gasto</h3>
    <div class="im-tipos">
      <div class="im-t"><p class="im-t-k">Salários e encargos dos servidores</p><p class="im-t-v"><?= $pct($tp['pessoal'], $DT) ?>%</p><p class="im-t-s"><?= $mi($tp['pessoal']) ?> · professores, profissionais de saúde e demais servidores, ativos e aposentados</p></div>
      <div class="im-t"><p class="im-t-k">Serviços, materiais e contratos</p><p class="im-t-v"><?= $pct($tp['custeio'], $DT) ?>%</p><p class="im-t-s"><?= $mi($tp['custeio']) ?> · remédios, merenda, combustível, empresas contratadas, contas de luz e água</p></div>
      <div class="im-t im-t--hi"><p class="im-t-k">Obras e equipamentos</p><p class="im-t-v"><?= $pct($tp['obras'], $DT) ?>%</p><p class="im-t-s"><?= $mi($tp['obras']) ?> · <?= $rs($tp['obras'] / max(1, $pop)) ?> por morador no ano</p></div>
      <div class="im-t"><p class="im-t-k">Pagamento de dívidas</p><p class="im-t-v"><?= $pct($tp['divida'], $DT) ?>%</p><p class="im-t-s"><?= $mi($tp['divida']) ?> · juros e parcelas de empréstimos</p></div>
    </div>
    <p class="im-note"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm0,192a88,88,0,1,1,88-88A88.1,88.1,0,0,1,128,216Zm16-40a8,8,0,0,1-8,8,16,16,0,0,1-16-16V128a8,8,0,0,1,0-16,16,16,0,0,1,16,16v40A8,8,0,0,1,144,176ZM112,84a12,12,0,1,1,12,12A12,12,0,0,1,112,84Z"/></svg><span>Estes números mostram <b>para onde o dinheiro foi</b>, conforme declarado pela Prefeitura. Eles não medem a qualidade dos serviços nem dizem se cada gasto foi bem ou mal feito. Contamos o valor <b>liquidado</b>: quando o serviço foi entregue ou a obra foi medida.</span></p>
  </div>
</section>
</div>
<?php endforeach; ?>
</div>

<section class="sec im-sec">
  <div class="wrap">
    <div class="im-hd">
      <span class="im-eyb"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M204,88V192a12,12,0,0,1-12,12H88a12,12,0,0,1,0-24h75L55.51,72.48a12,12,0,0,1,17-17L180,163V88a12,12,0,0,1,24,0Z"/></svg>Ano a ano</span>
      <h2 class="h2">Como a arrecadação mudou</h2>
      <p class="lead">Total recebido pela Prefeitura e a parte paga direto pelos friburguenses, em valores da época (sem correção pela inflação).</p>
    </div>
<?php $hist = array_reverse($imAnos, true); $maxH = max(array_map(function ($y) { return $y['receita']['total']; }, $hist)); ?>
    <p class="im-legend"><span><i class="im-h-tot"></i>Total recebido</span><span><i class="im-h-prop"></i>Pago direto pelos friburguenses</span><span>Em R$ milhões, valores da época</span></p>
    <div class="im-chart" role="img" aria-label="Total recebido pela Prefeitura e parte paga pelos friburguenses, por ano">
<?php foreach ($hist as $a => $y): ?>
      <div class="im-col">
        <b class="im-yr"><?= $a ?></b>
        <div class="im-bars">
<?php foreach ([['im-h-tot', 'Total', $y['receita']['total']], ['im-h-prop', 'Pago direto', $y['receita']['proprios_total']]] as [$cls, $nm, $v]): ?>          <div class="im-b"><i class="<?= $cls ?>" style="--v:<?= max(1, round($v / $maxH * 100)) ?>%"></i><span class="s"><?= number_format($v / 1e6, 0, ',', '.') ?></span><span class="l"><?= $nm ?>: <b><?= $mi($v) ?></b></span></div>
<?php endforeach; ?>
        </div>
      </div>
<?php endforeach; ?>
    </div>

  </div>
</section>
<?php endif; ?>

<?php if ($imAno):
$imF = (int) array_key_last($imAnos); $imL = $imAno;
$imSeries = [
    'iptu' => ['n' => 'IPTU pago pelos friburguenses', 'curto' => 'IPTU', 'c' => 'prop', 'f' => function ($y) { return $y['receita']['proprios']['iptu']; }],
    'urb' => ['n' => 'Urbanismo (manutenção da cidade e obras urbanas)', 'curto' => 'Urbanismo', 'c' => 'uni', 'f' => function ($y) { return $y['despesa']['areas']['15'] ?? 0; }],
    'obras' => ['n' => 'Obras e equipamentos (todas as áreas)', 'curto' => 'Obras', 'c' => 'fun', 'f' => function ($y) { return $y['despesa']['tipo']['obras']; }],
];
$imReal = [];
foreach ($imSeries as $k => $s) foreach (array_reverse($imAnos, true) as $a => $y) $imReal[$k][(int) $a] = im_real($imD, (float) $s['f']($y), (int) $a, $imL);
$imMaxR = max(array_map('max', $imReal));
$imDem = im_demandas();
?>
<section class="sec sec--mist im-sec" id="ruas">
  <div class="wrap">
    <div class="im-hd">
      <span class="im-eyb"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M204,88V192a12,12,0,0,1-12,12H88a12,12,0,0,1,0-24h75L55.51,72.48a12,12,0,0,1,17-17L180,163V88a12,12,0,0,1,24,0Z"/></svg>Ruas e obras</span>
      <h2 class="h2">O que a cidade paga e o que vai para a rua</h2>
      <p class="lead">O IPTU comparado ao que a Prefeitura declarou em urbanismo e em obras, de <?= $imF ?> a <?= $imL ?>. Tudo corrigido pela inflação, em reais de <?= $imL ?>, para mostrar o crescimento de verdade.</p>
    </div>
    <div class="im-cmp">
<?php foreach ($imSeries as $k => $s): $v0 = $imReal[$k][$imF]; $v1 = $imReal[$k][$imL]; $ch = $v0 > 0 ? ($v1 / $v0 - 1) * 100 : 0; ?>
      <div class="im-cmp-c im-cmp-<?= $k ?>">
        <p class="im-cmp-k"><i class="im-dot im-c-<?= $s['c'] ?>"></i><?= $s['n'] ?></p>
        <p class="im-cmp-v<?= $ch < 0 ? ' is-down' : '' ?>"><?= ($ch >= 0 ? '+' : '−') . number_format(abs($ch), 0, ',', '.') ?>%</p>
        <p class="im-cmp-s">de <?= $imF ?> a <?= $imL ?>, já descontada a inflação</p>
        <p class="im-cmp-r"><span><?= $imF ?>: <b><?= $mi($v0) ?></b></span><span><?= $imL ?>: <b><?= $mi($v1) ?></b></span></p>
      </div>
<?php endforeach; ?>
    </div>
    <p class="im-legend"><?php foreach ($imSeries as $s): ?><span><i class="im-c-<?= $s['c'] ?>"></i><?= $s['n'] ?></span><?php endforeach; ?><span>Em R$ milhões de <?= $imL ?></span></p>
    <div class="im-chart im-chart--3" role="img" aria-label="IPTU, urbanismo e obras por ano, corrigidos pela inflação">
<?php foreach (array_keys($imReal['iptu']) as $a): ?>
      <div class="im-col">
        <b class="im-yr"><?= $a ?></b>
        <div class="im-bars">
<?php foreach ($imSeries as $k => $s): $v = $imReal[$k][$a]; ?>          <div class="im-b"><i class="im-c-<?= $s['c'] ?>" style="--v:<?= max(1, round($v / $imMaxR * 100)) ?>%"></i><span class="s"><?= number_format($v / 1e6, 0, ',', '.') ?></span><span class="l"><?= $s['curto'] ?>: <b><?= $mi($v) ?></b></span></div>
<?php endforeach; ?>
        </div>
      </div>
<?php endforeach; ?>
    </div>

    <p class="im-note"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm0,192a88,88,0,1,1,88-88A88.1,88.1,0,0,1,128,216Zm16-40a8,8,0,0,1-8,8,16,16,0,0,1-16-16V128a8,8,0,0,1,0-16,16,16,0,0,1,16,16v40A8,8,0,0,1,144,176ZM112,84a12,12,0,1,1,12,12A12,12,0,0,1,112,84Z"/></svg><span>"Urbanismo" é como a Prefeitura classifica os gastos com manutenção da cidade e obras urbanas. Parte do gasto com ruas pode aparecer em outras áreas, como Transporte, ou ser feita pelo Estado. "Obras e equipamentos" soma as obras e as compras de equipamentos de todas as áreas: ruas, escolas, postos de saúde. Correção pelo IPCA médio de cada ano (IBGE).</span></p>

<?php if ($imDem && ($imDem['abertas'] + $imDem['resolvidas']) > 0): ?>
    <div class="im-map">
      <div class="im-map-hd">
        <span class="im-eyb"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M128,60a44,44,0,1,0,44,44A44.05,44.05,0,0,0,128,60Zm0,64a20,20,0,1,1,20-20A20,20,0,0,1,128,124Zm0-112a92.1,92.1,0,0,0-92,92c0,77.36,81.64,135.4,85.12,137.83a12,12,0,0,0,13.76,0,259,259,0,0,0,42.18-39C205.15,170.57,220,136.37,220,104A92.1,92.1,0,0,0,128,12Zm31.3,174.71A249.35,249.35,0,0,1,128,216.89a249.35,249.35,0,0,1-31.3-30.18C80,167.37,60,137.31,60,104a68,68,0,0,1,136,0C196,137.31,176,167.37,159.3,186.71Z"/></svg>Friburgo no Mapa</span>
        <h3>Na sua rua: o que os moradores registraram</h3>
        <p>Pedidos de buraco, asfalto, calçada, iluminação, drenagem e encostas enviados pelos moradores, conferidos pelo gabinete e encaminhados oficialmente à Prefeitura.</p>
      </div>
      <div class="im-map-n">
        <div><b><?= number_format($imDem['abertas'], 0, ',', '.') ?></b><span><?= $imDem['abertas'] === 1 ? 'pedido aguardando' : 'pedidos aguardando' ?> a Prefeitura</span></div>
<?php if ($imDem['abertas']): ?>        <div><b><?= number_format($imDem['media_dias'], 0, ',', '.') ?></b><span><?= $imDem['media_dias'] === 1 ? 'dia' : 'dias' ?> de espera, em média</span></div>
<?php endif; ?>        <div><b><?= number_format($imDem['resolvidas'], 0, ',', '.') ?></b><span><?= $imDem['resolvidas'] === 1 ? 'já resolvido' : 'já resolvidos' ?></span></div>
      </div>
<?php if ($imDem['cats']): ?>      <ul class="im-map-cats"><?php foreach (array_slice($imDem['cats'], 0, 6) as $c): ?><li><?= e($c['n']) ?> <b><?= $c['q'] ?></b></li><?php endforeach; ?></ul>
<?php endif; ?>
      <a class="btn btn--orange btn--sm" href="<?= B ?>/friburgo-no-mapa/"><span>Ver no mapa e enviar a sua</span><span class="btn-i"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M224.49,136.49l-72,72a12,12,0,0,1-17-17L187,140H40a12,12,0,0,1,0-24H187L135.51,64.48a12,12,0,0,1,17-17l72,72A12,12,0,0,1,224.49,136.49Z"/></svg><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M224.49,136.49l-72,72a12,12,0,0,1-17-17L187,140H40a12,12,0,0,1,0-24H187L135.51,64.48a12,12,0,0,1,17-17l72,72A12,12,0,0,1,224.49,136.49Z"/></svg></span></a>
    </div>
<?php endif; ?>
  </div>
</section>
<?php endif; ?>

<section class="sec im-sec" id="como-ler">
  <div class="wrap im-read">
    <div class="im-hd">
      <span class="im-eyb"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M204,88V192a12,12,0,0,1-12,12H88a12,12,0,0,1,0-24h75L55.51,72.48a12,12,0,0,1,17-17L180,163V88a12,12,0,0,1,24,0Z"/></svg>Transparência</span>
      <h2 class="h2">Como ler estes números</h2>
    </div>
    <ul class="im-faq">
      <li><strong class="q">De onde vêm os dados?</strong> Do que a própria Prefeitura de Nova Friburgo declara ao Tesouro Nacional, no sistema público Siconfi. O gabinete não altera nenhum número: só organiza e explica. A população é a estimativa oficial do IBGE.</li>
      <li><strong class="q">Por que tem atraso?</strong> A Prefeitura entrega um relatório a cada dois meses, até 30 dias depois do fim do bimestre, e o balanço completo do ano até 30 de abril do ano seguinte. Por isso, o ano atual aparece só até o último relatório entregue, e os detalhes por área são do último ano fechado.</li>
      <li><strong class="q">Como funciona o contador?</strong> Ele parte do último número oficial do ano e segue o mesmo ritmo de arrecadação do ano anterior até hoje. É uma <b>estimativa</b>: quando o próximo relatório sai, o contador se ajusta ao número real.</li>
      <li><strong class="q">O que entra em "pago direto pelos friburguenses"?</strong> Os impostos e taxas que a Prefeitura cobra: IPTU, ISS, ITBI, taxas, contribuição de iluminação pública e o Imposto de Renda que ela retém de quem recebe dela (servidores e fornecedores), que por lei fica com a cidade. Impostos federais e estaduais aparecem só na parte que é repassada à cidade.</li>
      <li><strong class="q">"O que voltou" mede a qualidade dos serviços?</strong> Não. Mostra quanto foi gasto em cada área. Gastar mais ou menos não quer dizer, sozinho, que o serviço é melhor ou pior.</li>
      <li><strong class="q">Os valores são corrigidos pela inflação?</strong> Na parte "Ruas e obras", sim: usamos o IPCA (IBGE), a inflação oficial do país, para comparar os anos em reais de hoje. Nas outras partes, cada ano aparece com os valores da época.</li>
      <li><strong class="q">Viu algum número diferente?</strong> Os dados podem ser retificados pela Prefeitura. A página confere o Tesouro Nacional toda semana. Se encontrar algo estranho, <?php if ($imWa): ?><a href="https://wa.me/<?= e($imWa) ?>?text=<?= rawurlencode('Olá! Vi um número no Impostômetro de Nova Friburgo que gostaria de conferir:') ?>" target="_blank" rel="noopener">fale com o gabinete</a><?php else: ?>fale com o gabinete<?php endif; ?>.</li>
    </ul>
    <p class="im-src"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M208,32H184V24a8,8,0,0,0-16,0v8H88V24a8,8,0,0,0-16,0v8H48A16,16,0,0,0,32,48V208a16,16,0,0,0,16,16H208a16,16,0,0,0,16-16V48A16,16,0,0,0,208,32ZM72,48v8a8,8,0,0,0,16,0V48h80v8a8,8,0,0,0,16,0V48h24V80H48V48ZM208,208H48V96H208V208Z"/></svg><span>Dados conferidos em <?= $upd ?>. Fontes: <a href="https://siconfi.tesouro.gov.br/" target="_blank" rel="noopener">Tesouro Nacional – Siconfi</a> (Declaração de Contas Anuais e Relatório Resumido da Execução Orçamentária de Nova Friburgo) e <a href="https://www.ibge.gov.br/cidades-e-estados/rj/nova-friburgo.html" target="_blank" rel="noopener">IBGE</a>.</span></p>
  </div>
</section>
</main>
<?php if ($imCont['ok']): ?>
<script>
(function () {
  var D = <?= json_encode(['ano' => $imCont['ano'], 'pop' => $imCont['pop'], 'dia' => $imCont['base_dia'], 'imp' => $imCont['impostos'], 'tot' => $imCont['total']]) ?>;
  var vEl = document.getElementById('im-v'), pcEl = document.getElementById('im-pc'), totEl = document.getElementById('im-tot');
  function curva(pts, d) { // acumulado do ano anterior no dia d (linear entre os bimestres)
    if (d <= 0) return 0;
    for (var i = 1; i < pts.length; i++) if (d <= pts[i][0]) { var a = pts[i - 1], b = pts[i]; return a[1] + (b[1] - a[1]) * (d - a[0]) / (b[0] - a[0]); }
    return pts[pts.length - 1][1];
  }
  function est(s, d) {
    if (!s.base) return curva(s.curva, d);
    var c0 = curva(s.curva, D.dia), c = curva(s.curva, Math.max(d, D.dia));
    return c0 > 0 ? s.base * c / c0 : s.base;
  }
  function hoje() { var n = new Date(), j = new Date(D.ano, 0, 1); return Math.min(365, (n - j) / 864e5); }
  var fmt = new Intl.NumberFormat('pt-BR', { maximumFractionDigits: 0 });
  var fmtM = function (v) { return 'R$ ' + (v / 1e6).toLocaleString('pt-BR', { minimumFractionDigits: 1, maximumFractionDigits: 1 }) + ' milhões'; };
  var t0 = performance.now(), intro = window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 1600;
  function draw(now) {
    var d = hoje(), v = est(D.imp, d), k = intro ? Math.min(1, (now - t0) / intro) : 1;
    var shown = v * (1 - Math.pow(1 - k, 3));
    vEl.textContent = 'R$ ' + fmt.format(shown);
    pcEl.textContent = 'R$ ' + fmt.format(v / Math.max(1, D.pop));
    totEl.textContent = fmtM(est(D.tot, d));
    if (k < 1) requestAnimationFrame(draw); else setTimeout(function () { requestAnimationFrame(draw); }, 100);
  }
  requestAnimationFrame(draw);
})();
</script>
<?php endif; ?>
<script>
(function () { // troca de ano: setas, lista e botões; deixa bem claro qual ano está na tela
  var bar = document.querySelector('.im-years'); if (!bar) return;
  var wrap = document.querySelector('.im-yw'), sel = document.getElementById('im-sel'), flash = document.getElementById('im-flash');
  var chips = [].slice.call(document.querySelectorAll('.im-chip')), panels = [].slice.call(document.querySelectorAll('.im-year'));
  var anos = [].slice.call(sel.options).map(function (o) { return o.value; }); // do mais novo para o mais antigo
  var prev = bar.querySelector('.im-arr--prev'), next = bar.querySelector('.im-arr--next'), t;
  var hd = document.getElementById('hd');
  function topo() { var b = hd && hd.querySelector('.hd-bar'); var h = b ? Math.round(b.getBoundingClientRect().bottom) + 8 : 0; bar.style.top = h + 'px'; return h; }
  topo(); addEventListener('resize', topo);
  function estado(ano) {
    var i = anos.indexOf(ano);
    prev.disabled = i >= anos.length - 1; next.disabled = i <= 0;
    prev.querySelector('span').textContent = prev.disabled ? 'Ano anterior' : 'Ver ' + anos[i + 1];
    next.querySelector('span').textContent = next.disabled ? 'Ano seguinte' : 'Ver ' + anos[i - 1];
  }
  // pontos de referência de cada ano (a estrutura é igual em todos), para manter a pessoa no mesmo lugar
  var MARCOS = '.im-sec, .im-hd, .im-all, .im-all-list li, .im-stack, .im-groups, .im-g, .im-note, .im-areas, .im-areas li, .im-h3, .im-tipos, .im-t';
  function marco(painel) { // o bloco que está logo abaixo da barra fixa
    var lim = bar.getBoundingClientRect().bottom + 4, lista = painel.querySelectorAll(MARCOS), achou = null;
    for (var i = 0; i < lista.length; i++) { if (lista[i].getBoundingClientRect().top <= lim) achou = i; else break; }
    return achou === null ? null : { i: achou, d: lista[achou].getBoundingClientRect().top };
  }
  function mostra(ano) {
    var atual = panels.filter(function (p) { return !p.hidden; })[0], m = atual ? marco(atual) : null;
    sel.value = ano;
    chips.forEach(function (c) { var on = c.getAttribute('data-year') === ano; c.classList.toggle('is-on', on); c.setAttribute('aria-selected', on ? 'true' : 'false'); });
    var novo = null;
    panels.forEach(function (p) { var on = p.getAttribute('data-year') === ano; p.hidden = !on; if (on) novo = p; });
    if (m && novo) { // mesmo bloco do novo ano na mesma altura da tela: só os números mudam
      var lista = novo.querySelectorAll(MARCOS), alvo = lista[Math.min(m.i, lista.length - 1)];
      if (alvo) scrollBy({ top: alvo.getBoundingClientRect().top - m.d, behavior: 'instant' });
    }
    if (novo) { novo.classList.remove('is-in'); void novo.offsetWidth; novo.classList.add('is-in'); }
    estado(ano);
    bar.classList.remove('is-changed'); void bar.offsetWidth; bar.classList.add('is-changed');
    flash.textContent = 'Pronto! Agora a página mostra os números de ' + ano + '.';
    flash.classList.add('is-on'); clearTimeout(t); t = setTimeout(function () { flash.classList.remove('is-on'); }, 3500);
  }
  chips.forEach(function (c) { c.addEventListener('click', function () { mostra(c.getAttribute('data-year')); }); });
  sel.addEventListener('change', function () { mostra(sel.value); });
  [prev, next].forEach(function (b) { b.addEventListener('click', function () { var i = anos.indexOf(sel.value) + Number(b.getAttribute('data-dir')); if (anos[i]) mostra(anos[i]); }); });
  estado(sel.value);
  // sombra quando a barra está grudada no topo
  addEventListener('scroll', function () { bar.classList.toggle('is-stuck', bar.getBoundingClientRect().top <= parseInt(bar.style.top || 0, 10) + 1 && wrap.getBoundingClientRect().top < 0); }, { passive: true });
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
