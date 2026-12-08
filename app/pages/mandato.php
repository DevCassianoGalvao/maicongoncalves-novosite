<?php
defined('APP') or exit;
$meta = ($meta ?? []) + ['title' => 'O mandato em números | Vereador Maicon Gonçalves', 'description' => '', 'page' => ''];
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
<link rel="stylesheet" href="<?= B ?>/site.css?v=4ecf30de">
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
// O mandato em números (/mandato/) e a página de cada proposta com a consulta pública (/mandato/slug/).
$mpP = $mpSlug !== '' ? $mpProjeto : null;
?>
<main class="im mp">
<?php if (!$mpP): $mpN = mp_numeros(); $mpL = mp_list($mpLogged); $mpAte = mp_cfg('numeros_ate'); ?>
<section class="ph-hero ph-hero--c im-hero mp-hero">
  <div class="hero-bg" aria-hidden="true"><span class="orb orb-1"></span><span class="orb orb-2"></span></div>
  <div class="wrap ph-hero-in">
    <span class="chip" data-h><i></i>Prestação de contas</span>
    <h1 class="h1" data-split>O mandato em <span class="scr">números<svg viewBox="0 0 300 26" preserveAspectRatio="none" aria-hidden="true"><path d="M4 15C62 4 124 6 182 10s86 0 114 3"/><path d="M34 22c58-6 132-6 214-2"/></svg><svg class="spark" viewBox="0 0 40 40" aria-hidden="true"><path d="M8 30L4 12"/><path d="M20 28l8-22"/><path d="M30 34l8-6"/></svg></span></h1>
    <p class="lead" data-h>O que o vereador Maicon Gonçalves apresentou na Câmara, em que fase está cada proposta e onde a sua opinião conta.</p>
  </div>
</section>

<section class="sec mp-nums-sec" aria-labelledby="mp-n">
  <div class="wrap">
    <h2 class="sr" id="mp-n">Números do mandato</h2>
    <ul class="mp-nums">
<?php foreach ($mpN as [$lab, $val, $ic]): ?>
      <li><span class="gu-ic"><?= icon($ic) ?></span><b><?= e(is_numeric($val) ? number_format((float) $val, 0, ',', '.') : $val) ?></b><span><?= e($lab) ?></span></li>
<?php endforeach; ?>
    </ul>
    <p class="im-src"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm0,192a88,88,0,1,1,88-88A88.1,88.1,0,0,1,128,216Zm16-40a8,8,0,0,1-8,8,16,16,0,0,1-16-16V128a8,8,0,0,1,0-16,16,16,0,0,1,16,16v40A8,8,0,0,1,144,176ZM112,84a12,12,0,1,1,12,12A12,12,0,0,1,112,84Z"/></svg><span>Fonte: <?= e(mp_cfg('numeros_fonte')) ?><?= $mpAte ? ', atualizado em ' . e(date('d/m/Y', strtotime($mpAte))) : '' ?>. Ofícios e demandas resolvidas são contados automaticamente pelo Friburgo no Mapa.</span></p>
  </div>
</section>

<section class="sec sec--mist im-sec" id="propostas">
  <div class="wrap">
    <div class="im-hd">
      <span class="im-eyb"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M216.49,79.52l-56-56A12,12,0,0,0,152,20H56A20,20,0,0,0,36,40V216a20,20,0,0,0,20,20H200a20,20,0,0,0,20-20V88A12,12,0,0,0,216.49,79.52ZM160,57l23,23H160ZM60,212V44h76V92a12,12,0,0,0,12,12h48V212Zm112-80a12,12,0,0,1-12,12H96a12,12,0,0,1,0-24h64A12,12,0,0,1,172,132Zm0,40a12,12,0,0,1-12,12H96a12,12,0,0,1,0-24h64A12,12,0,0,1,172,172Z"/></svg>Propostas</span>
      <h2 class="h2">Projetos de lei do mandato</h2>
      <p class="lead">Toque em uma proposta para ver o que ela muda, em que fase está e, quando a consulta estiver aberta, dar a sua opinião.</p>
    </div>
<?php $mpPL = array_values(array_filter($mpL, function ($p) { return $p['tipo'] !== 'requerimento'; })); $mpReq = array_values(array_filter($mpL, function ($p) { return $p['tipo'] === 'requerimento'; })); ?>
<?php if (!$mpPL): ?>
    <p class="mp-empty">As propostas estão sendo cadastradas e aparecem aqui em breve.</p>
<?php else: ?>
    <ul class="mp-list">
<?php foreach ($mpPL as $p): $open = mp_consulta_aberta($p); $tot = (int) $p['v_apoio'] + (int) $p['v_contra']; ?>
      <li>
        <a class="mp-card<?= $open ? ' is-open' : '' ?>" href="<?= B ?>/mandato/<?= e($p['slug']) ?>/">
          <span class="mp-card-top"><span class="mp-tipo"><?= e(mp_tipo($p['tipo'])) ?><?= $p['numero'] ? ' nº ' . e($p['numero']) : '' ?></span><?= $p['tema'] ? '<span class="mp-card-tema">' . e($p['tema']) . '</span>' : '' ?><?= $p['status'] === 'rascunho' ? '<span class="mp-draft">rascunho</span>' : '' ?></span>
          <span class="mp-card-t"><?= e($p['titulo']) ?></span>
          <span class="mp-card-r"><?= e(str_limit((string) $p['resumo'], 170)) ?></span>
          <span class="mp-card-ft">
            <span class="mp-fase mp-fase--<?= e($p['fase']) ?>"><?= e(mp_fase($p['fase'])) ?></span>
            <?php if ($open): ?><span class="mp-opine"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M172,108a12,12,0,0,1-12,12H96a12,12,0,0,1,0-24h64A12,12,0,0,1,172,108Zm-12,28H96a12,12,0,0,0,0,24h64a12,12,0,0,0,0-24Zm76-8A108,108,0,0,1,78.77,224.15L46.34,235A20,20,0,0,1,21,209.66l10.81-32.43A108,108,0,1,1,236,128Zm-24,0A84,84,0,1,0,55.27,170.06a12,12,0,0,1,1,9.81l-9.93,29.79,29.79-9.93a12.1,12.1,0,0,1,3.8-.62,12,12,0,0,1,6,1.62A84,84,0,0,0,212,128Z"/></svg>Dê sua opinião</span><?php elseif ($tot): ?><span class="mp-votos"><?= $tot ?> opiniões</span><?php endif; ?>
          </span>
        </a>
      </li>
<?php endforeach; ?>
    </ul>
<?php endif; ?>
<?php if ($mpReq): ?>
    <div class="mp-req" id="requerimentos">
      <h3 class="h3">Pedidos de informação à Prefeitura</h3>
      <p class="mp-req-h">Requerimentos aprovados pela Câmara em que o vereador cobra explicações e documentos da Prefeitura. Toque para ver o pedido completo no sistema da Câmara.</p>
      <ul class="mp-req-list">
<?php foreach ($mpReq as $p): ?>
        <li><a href="<?= e($p['sapl_url'] ?: '#') ?>" target="_blank" rel="noopener">
          <span class="mp-req-n">Nº <?= e($p['numero']) ?><?= $p['apresentado_em'] ? ' · ' . e(date('d/m/Y', strtotime($p['apresentado_em']))) : '' ?></span>
          <span class="mp-req-t"><?= e($p['titulo']) ?></span>
          <span class="mp-fase mp-fase--<?= e($p['fase']) ?>"><?= e(mp_fase($p['fase'])) ?></span>
        </a></li>
<?php endforeach; ?>
      </ul>
    </div>
<?php endif; ?>
  </div>
</section>
<?php else:
  $open = mp_consulta_aberta($mpP); $a = (int) $mpP['v_apoio']; $c = (int) $mpP['v_contra']; $tot = $a + $c;
  $pa = $tot ? round($a * 100 / $tot) : 0; $meu = mp_meu_voto((int) $mpP['id']); $coms = mp_comentarios((int) $mpP['id']);
  $muda = array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string) $mpP['o_que_muda']))));
  $fim = in_array($mpP['fase'], ['vetado', 'arquivado'], true); $idx = array_search($mpP['fase'], MP_CAMINHO, true);
?>
<section class="ph-hero im-hero mpd-hero">
  <div class="hero-bg" aria-hidden="true"><span class="orb orb-1"></span><span class="orb orb-2"></span></div>
  <div class="wrap ph-hero-in">
    <nav class="mpd-bc" aria-label="Você está em"><a href="<?= B ?>/mandato/"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M228,128a12,12,0,0,1-12,12H69l51.52,51.51a12,12,0,0,1-17,17l-72-72a12,12,0,0,1,0-17l72-72a12,12,0,0,1,17,17L69,116H216A12,12,0,0,1,228,128Z"/></svg>O mandato em números</a></nav>
    <span class="chip"><i></i><?= e(mp_tipo($mpP['tipo'])) ?><?= $mpP['numero'] ? ' nº ' . e($mpP['numero']) : '' ?><?= $mpP['tema'] ? ' · ' . e($mpP['tema']) : '' ?></span>
    <h1 class="h2 mpd-t"><?= e($mpP['titulo']) ?></h1>
    <?php if ($mpP['resumo']): ?><p class="lead"><?= e($mpP['resumo']) ?></p><?php endif; ?>
    <div class="mpd-meta">
      <span class="mp-fase mp-fase--<?= e($mpP['fase']) ?>"><?= e(mp_fase($mpP['fase'])) ?></span>
      <?php if ($mpP['apresentado_em']): ?><span><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M208,32H184V24a8,8,0,0,0-16,0v8H88V24a8,8,0,0,0-16,0v8H48A16,16,0,0,0,32,48V208a16,16,0,0,0,16,16H208a16,16,0,0,0,16-16V48A16,16,0,0,0,208,32ZM72,48v8a8,8,0,0,0,16,0V48h80v8a8,8,0,0,0,16,0V48h24V80H48V48ZM208,208H48V96H208V208Zm-96-88v64a8,8,0,0,1-16,0V132.94l-4.42,2.22a8,8,0,0,1-7.16-14.32l16-8A8,8,0,0,1,112,120Zm59.16,30.45L152,176h16a8,8,0,0,1,0,16H136a8,8,0,0,1-6.4-12.8l28.78-38.37A8,8,0,1,0,145.07,132a8,8,0,1,1-13.85-8A24,24,0,0,1,176,136,23.76,23.76,0,0,1,171.16,150.45Z"/></svg>Apresentado em <?= e(date('d/m/Y', strtotime($mpP['apresentado_em']))) ?></span><?php endif; ?>
      <?php if ($open): ?><a href="#opiniao" class="mpd-opine"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M172,108a12,12,0,0,1-12,12H96a12,12,0,0,1,0-24h64A12,12,0,0,1,172,108Zm-12,28H96a12,12,0,0,0,0,24h64a12,12,0,0,0,0-24Zm76-8A108,108,0,0,1,78.77,224.15L46.34,235A20,20,0,0,1,21,209.66l10.81-32.43A108,108,0,1,1,236,128Zm-24,0A84,84,0,1,0,55.27,170.06a12,12,0,0,1,1,9.81l-9.93,29.79,29.79-9.93a12.1,12.1,0,0,1,3.8-.62,12,12,0,0,1,6,1.62A84,84,0,0,0,212,128Z"/></svg>Consulta aberta: dê sua opinião</a><?php endif; ?>
    </div>
    <?php if ($mpP['status'] === 'rascunho'): ?><p class="mp-prev">Rascunho: só aparece para quem está logado no painel.</p><?php endif; ?>
  </div>
</section>

<section class="sec mpd-body">
  <div class="wrap">
    <div class="mpd-steps-card">
      <p class="mpd-k">Caminho da proposta na Câmara</p>
      <ol class="mp-steps<?= $fim ? ' is-end' : '' ?>" aria-label="Fase da proposta">
<?php foreach (MP_CAMINHO as $i => $fk): $st = $idx === false ? ($fim ? 'done' : '') : ($i < $idx ? 'done' : ($i === $idx ? 'now' : '')); ?>
        <li class="<?= $st ? 'is-' . $st : '' ?>"><span><?= e(MP_FASES[$fk]) ?></span></li>
<?php endforeach; ?>
      </ol>
      <?php if ($fim || $mpP['fase_data']): ?><p class="mpd-stepnote"><?= $fim ? e(mp_fase($mpP['fase'])) : 'Fase atual desde' ?><?= $mpP['fase_data'] ? ($fim ? ' em ' : ' ') . e(date('d/m/Y', strtotime($mpP['fase_data']))) : '' ?>.</p><?php endif; ?>
    </div>

    <div class="mpd-grid">
      <div class="mpd-main">
<?php if ($muda): ?>
        <h2 class="h3">O que muda</h2>
        <ul class="mpd-muda">
<?php foreach ($muda as $i => $m): ?>
          <li><span class="mpd-n"><?= $i + 1 ?></span><span><?= e($m) ?></span></li>
<?php endforeach; ?>
        </ul>
<?php endif; ?>
      </div>
      <aside class="mpd-side">
        <h2 class="h3">Documentos</h2>
        <ul class="gu-contacts">
<?php if ($mpP['documento_url']): ?>
          <li><a href="<?= e($mpP['documento_url']) ?>" target="_blank" rel="noopener"><span class="gu-c-l">Texto completo (PDF)</span><span class="gu-c-v mpd-lk">Ler o projeto <svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M216.49,79.52l-56-56A12,12,0,0,0,152,20H56A20,20,0,0,0,36,40V216a20,20,0,0,0,20,20H200a20,20,0,0,0,20-20V88A12,12,0,0,0,216.49,79.52ZM160,57l23,23H160ZM60,212V44h76V92a12,12,0,0,0,12,12h48V212Zm112-80a12,12,0,0,1-12,12H96a12,12,0,0,1,0-24h64A12,12,0,0,1,172,132Zm0,40a12,12,0,0,1-12,12H96a12,12,0,0,1,0-24h64A12,12,0,0,1,172,172Z"/></svg></span></a></li>
<?php endif; ?>
<?php if ($mpP['sapl_url']): ?>
          <li><a href="<?= e($mpP['sapl_url']) ?>" target="_blank" rel="noopener"><span class="gu-c-l">Andamento oficial</span><span class="gu-c-v mpd-lk">Acompanhar na Câmara <svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M228,104a12,12,0,0,1-24,0V69l-59.51,59.51a12,12,0,0,1-17-17L187,52H152a12,12,0,0,1,0-24h64a12,12,0,0,1,12,12Zm-44,24a12,12,0,0,0-12,12v64H52V84h64a12,12,0,0,0,0-24H48A20,20,0,0,0,28,80V208a20,20,0,0,0,20,20H176a20,20,0,0,0,20-20V140A12,12,0,0,0,184,128Z"/></svg></span></a></li>
<?php endif; ?>
<?php if ($mpP['slug'] === 'remicao-do-foro'): ?>
          <li><a href="<?= B ?>/simulador-remicao-foro/"><span class="gu-c-l">Para o morador</span><span class="gu-c-v mpd-lk">Simular quanto custa <svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M200,20H56A20,20,0,0,0,36,40V216a20,20,0,0,0,20,20H200a20,20,0,0,0,20-20V40A20,20,0,0,0,200,20Zm-4,192H60V44H196ZM80,76A12,12,0,0,1,92,64h72a12,12,0,0,1,0,24H92A12,12,0,0,1,80,76Zm40,52a16,16,0,1,1-16-16A16,16,0,0,1,120,128Zm48,0a16,16,0,1,1-16-16A16,16,0,0,1,168,128Zm-48,48a16,16,0,1,1-16-16A16,16,0,0,1,120,176Zm48,0a16,16,0,1,1-16-16A16,16,0,0,1,168,176Z"/></svg></span></a></li>
<?php endif; ?>
        </ul>
      </aside>
    </div>
  </div>
</section>

<section class="sec sec--mist im-sec mpd-op" id="opiniao">
  <div class="wrap">
    <div class="im-hd">
      <span class="im-eyb"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M172,108a12,12,0,0,1-12,12H96a12,12,0,0,1,0-24h64A12,12,0,0,1,172,108Zm-12,28H96a12,12,0,0,0,0,24h64a12,12,0,0,0,0-24Zm76-8A108,108,0,0,1,78.77,224.15L46.34,235A20,20,0,0,1,21,209.66l10.81-32.43A108,108,0,1,1,236,128Zm-24,0A84,84,0,1,0,55.27,170.06a12,12,0,0,1,1,9.81l-9.93,29.79,29.79-9.93a12.1,12.1,0,0,1,3.8-.62,12,12,0,0,1,6,1.62A84,84,0,0,0,212,128Z"/></svg><?= $open ? 'Consulta pública' : 'Opiniões' ?></span>
      <h2 class="h2"><?= $open ? 'O que você acha desta proposta?' : 'O que a população disse' ?></h2>
      <?php if ($open): ?><p class="lead">Vote e deixe sua sugestão. As opiniões ajudam o vereador a ajustar o texto antes da votação.<?= $mpP['consulta_ate'] ? ' Consulta aberta até ' . e(date('d/m/Y', strtotime($mpP['consulta_ate']))) . '.' : '' ?></p><?php endif; ?>
    </div>

    <div class="mp-vote mpd-vote" id="mp-vote" data-projeto="<?= e($mpP['slug']) ?>">
      <div class="mpd-vote-q">
        <h3 class="h3"><?= $open ? 'Você apoia esta proposta?' : 'Resultado da consulta' ?></h3>
<?php if ($open): ?>
        <div class="mp-vote-btns">
          <button type="button" class="mp-vb mp-vb--apoio<?= $meu === 'apoio' ? ' is-on' : '' ?>" data-voto="apoio"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M237,77.47A28,28,0,0,0,216,68H164V56a44.05,44.05,0,0,0-44-44,12,12,0,0,0-10.73,6.63L72.58,92H32a20,20,0,0,0-20,20v88a20,20,0,0,0,20,20H204a28,28,0,0,0,27.78-24.53l12-96A28,28,0,0,0,237,77.47ZM36,116H68v80H36ZM220,96.5l-12,96a4,4,0,0,1-4,3.5H92V106.83L126.82,37.2A20,20,0,0,1,140,56V80a12,12,0,0,0,12,12h64a4,4,0,0,1,4,4.5Z"/></svg>Apoio</button>
          <button type="button" class="mp-vb mp-vb--contra<?= $meu === 'contra' ? ' is-on' : '' ?>" data-voto="contra"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M243.78,156.53l-12-96A28,28,0,0,0,204,36H32A20,20,0,0,0,12,56v88a20,20,0,0,0,20,20H72.58l36.69,73.37A12,12,0,0,0,120,244a44.05,44.05,0,0,0,44-44V188h52a28,28,0,0,0,27.78-31.47ZM68,140H36V60H68Zm151,22.65a4,4,0,0,1-3,1.35H152a12,12,0,0,0-12,12v24a20,20,0,0,1-13.18,18.8L92,149.17V60H204a4,4,0,0,1,4,3.5l12,96A4,4,0,0,1,219,162.65Z"/></svg>Não apoio</button>
        </div>
<?php endif; ?>
      </div>
      <div class="mp-bar" aria-live="polite">
        <div class="mp-bar-t<?= $tot ? '' : ' is-empty' ?>"><i style="width:<?= $pa ?>%"></i></div>
        <p class="mp-bar-p"><?= $tot ? '<b class="mp-n-a">' . $a . '</b> apoiam · <b class="mp-n-c">' . $c . '</b> não apoiam' : ($open ? '<span class="mp-n-z">Seja o primeiro a votar.</span><b class="mp-n-a" hidden>0</b><b class="mp-n-c" hidden>0</b>' : 'Sem votos registrados.') ?></p>
      </div>
      <p class="mp-vote-msg" hidden></p>
    </div>

    <div class="mpd-op-grid<?= $open ? '' : ' is-closed' ?>">
<?php if ($open): ?>
      <form class="mp-form" id="mp-form" novalidate>
        <h3 class="h3">Deixe sua opinião</h3>
        <input type="hidden" name="acao" value="comentario"><input type="hidden" name="projeto" value="<?= e($mpP['slug']) ?>"><input type="hidden" name="t" value="">
        <div class="fv-hp" aria-hidden="true"><label>Site <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
        <div class="mpd-row">
          <div class="fd"><label for="mp-nome">Seu nome</label><input id="mp-nome" name="nome" maxlength="120" autocomplete="name" required></div>
          <div class="fd"><label for="mp-bairro">Bairro <small>(opcional)</small></label><input id="mp-bairro" name="bairro" maxlength="120"></div>
        </div>
        <div class="fd"><label for="mp-texto">Sua opinião ou sugestão</label><textarea id="mp-texto" name="texto" maxlength="1500" required></textarea></div>
        <div class="fd"><label for="mp-contato">E-mail ou WhatsApp <small>(opcional, não aparece no site)</small></label><input id="mp-contato" name="contato" maxlength="190"></div>
        <label class="fva-chk fva-ok-chk"><input type="checkbox" name="aceite" value="1"><span>Concordo que meu primeiro nome, bairro e opinião apareçam nesta página depois de revisados. Li a <a href="<?= B ?>/privacidade/" target="_blank">Política de Privacidade</a>.</span></label>
        <p class="fva-msg" id="mp-msg" role="alert" hidden></p>
        <button class="btn btn--orange" type="submit"><span>Enviar opinião</span><span class="btn-i"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M230.14,25.86a20,20,0,0,0-19.57-5.11l-.22.07L18.44,79a20,20,0,0,0-3.06,37.25L99,157l40.71,83.65a19.81,19.81,0,0,0,18,11.38c.57,0,1.15,0,1.73-.07A19.82,19.82,0,0,0,177,237.56L235.18,45.65a1.42,1.42,0,0,0,.07-.22A20,20,0,0,0,230.14,25.86ZM156.91,221.07l-34.37-70.64,46-45.95a12,12,0,0,0-17-17l-46,46L34.93,99.09,210,46Z"/></svg><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M230.14,25.86a20,20,0,0,0-19.57-5.11l-.22.07L18.44,79a20,20,0,0,0-3.06,37.25L99,157l40.71,83.65a19.81,19.81,0,0,0,18,11.38c.57,0,1.15,0,1.73-.07A19.82,19.82,0,0,0,177,237.56L235.18,45.65a1.42,1.42,0,0,0,.07-.22A20,20,0,0,0,230.14,25.86ZM156.91,221.07l-34.37-70.64,46-45.95a12,12,0,0,0-17-17l-46,46L34.93,99.09,210,46Z"/></svg></span></button>
        <p class="fva-h">As opiniões passam por uma revisão rápida antes de aparecer. Ofensas e propaganda não são publicadas.</p>
      </form>
<?php endif; ?>
      <div class="mp-coms" id="opinioes">
        <h3 class="h3">Opiniões publicadas <?= $coms ? '<small>(' . count($coms) . ')</small>' : '' ?></h3>
<?php if (!$coms): ?>
        <div class="mpd-empty"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M168,112a8,8,0,0,1-8,8H96a8,8,0,0,1,0-16h64A8,8,0,0,1,168,112Zm-8,24H96a8,8,0,0,0,0,16h64a8,8,0,0,0,0-16Zm72-8A104,104,0,0,1,79.12,219.82L45.07,231.17a16,16,0,0,1-20.24-20.24l11.35-34.05A104,104,0,1,1,232,128Zm-16,0A88,88,0,1,0,51.81,172.06a8,8,0,0,1,.66,6.54L40,216,77.4,203.53a7.85,7.85,0,0,1,2.53-.42,8,8,0,0,1,4,1.08A88,88,0,0,0,216,128Z"/></svg><p><?= $open ? 'Ainda não há opiniões publicadas. A sua pode ser a primeira.' : 'Nenhuma opinião publicada.' ?></p></div>
<?php endif; ?>
<?php foreach ($coms as $cm): ?>
        <article class="mp-com">
          <header><span class="mp-av"><?= e(mb_strtoupper(mb_substr(first_name($cm['nome']), 0, 1, 'UTF-8'), 'UTF-8')) ?></span><b><?= e(first_name($cm['nome'])) ?></b><?= $cm['bairro'] ? '<span>' . e($cm['bairro']) . '</span>' : '' ?><?= $cm['voto'] ? '<span class="mp-com-v mp-com-v--' . e($cm['voto']) . '">' . ($cm['voto'] === 'apoio' ? 'apoia' : 'não apoia') . '</span>' : '' ?><time><?= e(date('d/m/Y', strtotime($cm['criado_em']))) ?></time></header>
          <p><?= nl2br(e($cm['texto'])) ?></p>
<?php if ($cm['resposta']): ?>
          <div class="mp-resp"><b>Resposta do gabinete</b><p><?= nl2br(e($cm['resposta'])) ?></p></div>
<?php endif; ?>
        </article>
<?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>
</main>
<?php if ($mpP && mp_consulta_aberta($mpP)): ?>
<script>
(function () {
  var base = document.documentElement.getAttribute('data-base') + '/api/mandato-opiniao.php';
  var box = document.getElementById('mp-vote'), msg = box.querySelector('.mp-vote-msg'), bar = box.querySelector('.mp-bar');
  box.querySelectorAll('.mp-vb').forEach(function (b) {
    b.addEventListener('click', function () {
      var fd = new FormData(); fd.append('acao', 'voto'); fd.append('projeto', box.getAttribute('data-projeto')); fd.append('voto', b.getAttribute('data-voto'));
      box.querySelectorAll('.mp-vb').forEach(function (x) { x.disabled = true; });
      fetch(base, { method: 'POST', body: fd, credentials: 'same-origin' }).then(function (r) { return r.json(); }).then(function (j) {
        if (!j.ok) { msg.hidden = false; msg.textContent = j.error || 'Não foi possível registrar agora.'; return; }
        box.querySelectorAll('.mp-vb').forEach(function (x) { x.classList.toggle('is-on', x.getAttribute('data-voto') === j.voto); });
        var t = j.apoio + j.contra; var z = bar.querySelector('.mp-n-z'); if (z) { z.remove(); bar.querySelector('.mp-bar-p').innerHTML = '<b class="mp-n-a"></b> apoiam · <b class="mp-n-c"></b> não apoiam'; } bar.querySelector('.mp-bar-t').classList.remove('is-empty');
        bar.querySelector('i').style.width = (t ? Math.round(j.apoio * 100 / t) : 0) + '%';
        bar.querySelector('.mp-n-a').textContent = j.apoio; bar.querySelector('.mp-n-c').textContent = j.contra;
        msg.hidden = false; msg.textContent = 'Voto registrado. Você pode mudar quando quiser.';
        var fv = document.querySelector('#mp-form'); if (fv) fv.dataset.voto = j.voto;
      }).catch(function () { msg.hidden = false; msg.textContent = 'Sem conexão no momento. Tente de novo.'; })
        .then(function () { box.querySelectorAll('.mp-vb').forEach(function (x) { x.disabled = false; }); });
    });
  });
  var f = document.getElementById('mp-form'), m = document.getElementById('mp-msg');
  if (!f) return;
  f.t.value = Date.now();
  f.addEventListener('submit', function (ev) {
    ev.preventDefault();
    var show = function (ok, t) { m.hidden = false; m.className = 'fva-msg' + (ok ? ' is-ok' : ''); m.textContent = t; };
    if (f.nome.value.trim().length < 2) { show(false, 'Escreva seu nome.'); f.nome.focus(); return; }
    if (f.texto.value.trim().length < 10) { show(false, 'Escreva sua opinião (pelo menos uma frase).'); f.texto.focus(); return; }
    if (!f.aceite.checked) { show(false, 'Marque que concorda com a publicação.'); return; }
    var fd = new FormData(f); if (f.dataset.voto) fd.append('voto', f.dataset.voto);
    var btn = f.querySelector('button[type=submit]'); btn.disabled = true;
    fetch(base, { method: 'POST', body: fd, credentials: 'same-origin' }).then(function (r) { return r.json(); }).then(function (j) {
      if (j.ok) { show(true, 'Recebemos sua opinião, obrigado! Ela aparece aqui depois da revisão.'); f.reset(); f.t.value = Date.now(); }
      else show(false, j.error || 'Não foi possível enviar agora.');
    }).catch(function () { show(false, 'Sem conexão no momento. Tente de novo.'); }).then(function () { btn.disabled = false; });
  });
  var meu = box.querySelector('.mp-vb.is-on'); if (meu) f.dataset.voto = meu.getAttribute('data-voto');
})();
</script>
<?php endif; ?>

<div class="ft-top " aria-hidden="true">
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
