<?php
defined('APP') or exit;
$meta = ($meta ?? []) + ['title' => 'Natal em Nova Friburgo: quanto custou cada peça e o evento inteiro | Vereador Maicon Gonçalves', 'description' => 'Quanto custou o Natal em Nova Friburgo de 2023 a 2026, com dados do Diário Oficial: o preço de cada peça da decoração, a compra de 2023 e todos os contratos do Encanto de Natal.', 'page' => 'natal'];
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
<link rel="stylesheet" href="<?= B ?>/site.css?v=05f788fd">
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
// Natal em Nova Friburgo, 2023 a 2026: decoração (preço por peça em 2026), compra das peças em 2023 e todos os contratos do evento. Página temporária.
$ntAnos = require ROOT . '/app/natal_anos.php';
$ntAno = (int) ($_GET['ano'] ?? 2026);
if (!isset($ntAnos[$ntAno])) $ntAno = 2026;
$ntA = $ntAnos[$ntAno];
$ntP = require ROOT . '/app/natal_dados.php';
$ntM = function ($v, $c = true) { return 'R$ ' . number_format((float) $v, $c ? 2 : 0, ',', '.'); };
$ntTot = 0; $ntEst = 0; $ntUn = 0; $ntRest = 0; $ntMont = 0;
foreach ($ntP as &$p) {
    $p['unit'] = round($p['rest'] + $p['mont'], 2);
    $p['tot'] = round($p['qtd'] * $p['rest'], 2) + round($p['qtd'] * $p['mont'], 2);
    $p['etot'] = round($p['qtd'] * $p['erest'], 2) + round($p['qtd'] * $p['emont'], 2);
    $p['eunit'] = round($p['erest'] + $p['emont'], 2);
    $ntTot += $p['tot']; $ntEst += $p['etot']; $ntUn += $p['qtd'];
    $ntRest += round($p['qtd'] * $p['rest'], 2); $ntMont += round($p['qtd'] * $p['mont'], 2);
}
unset($p);
$ntTop = $ntP; usort($ntTop, function ($x, $y) { return $y['tot'] <=> $x['tot']; });
$ntTop = array_slice($ntTop, 0, 10);
$ntMax = $ntTop[0]['tot'];
$ntDesc = 1 - $ntTot / $ntEst;
$ntK = function ($v) { return $v >= 1e6 ? 'R$ ' . number_format($v / 1e6, 2, ',', '.') . ' mi' : 'R$ ' . number_format($v / 1e3, 0, ',', '.') . ' mil'; };
$ntCode = function ($n) { return str_pad((string) $n, 2, '0', STR_PAD_LEFT); };
$ntEx = null; foreach ($ntP as $p) if ($p['a'] === 29) $ntEx = $p;
// 2026 nos mesmos grupos dos anos anteriores: restauração da fibra, restauração dos luminosos e o resto (transporte, montagem, manutenção e desmontagem)
$ntG = [2026 => [0, 0, round($ntMont, 2)]];
foreach ($ntP as $p) $ntG[2026][$p['tipo'] === 'fibra' ? 0 : 1] += round($p['qtd'] * $p['rest'], 2);
foreach ([2024, 2025] as $y) { $it = $ntAnos[$y]['itens']; $ntG[$y] = [$it[0][1], $it[1][1], $it[2][1] + $it[3][1] + $it[4][1] + $it[5][1]]; }
ksort($ntG);
$ntGMax = max(array_map('array_sum', $ntG));
$ntDescA = 1 - $ntA['total'] / $ntA['estimativa'];
$ntYs = [2023, 2024, 2025, 2026];
// Varal de luzes de Natal com defeito: on = acesa, fl = piscando, off = queimada, br = quebrada (solta do fio)
$ntGarland = function ($states, $swags = 3, $sag = 26, $cls = '') {
    $n = strlen($states); $cols = ['r', 'g', 'y', 'v'];
    $pts = []; for ($i = 0; $i <= 120; $i++) { $x = $i / 120; $pts[] = round($x * 1000, 1) . ',' . round(6 + $sag * sin(M_PI * fmod($x * $swags, 1)), 1); }
    $o = '<div class="nt-gar ' . $cls . '" aria-hidden="true" style="--sag:' . $sag . 'px"><svg viewBox="0 0 1000 ' . ($sag + 12) . '" preserveAspectRatio="none"><polyline points="' . implode(' ', $pts) . '"/></svg>';
    for ($i = 0; $i < $n; $i++) {
        $x = ($i + .5) / $n; $y = 6 + $sag * sin(M_PI * fmod($x * $swags, 1));
        $st = ['o' => 'b-on', 'f' => 'b-fl', 'x' => 'b-off', 'b' => 'b-br'][$states[$i]];
        $o .= '<i class="nt-bulb ' . $st . ' c-' . $cols[$i % 4] . '" style="left:' . round($x * 100, 2) . '%;top:' . round($y, 1) . 'px;--d:' . (($i * 37) % 23) / 10 . 's"></i>';
    }
    return $o . '</div>';
};
// Evento inteiro: soma dos contratos por grupo
$ntCat = ['deco' => 'Decoração (peças e montagem)', 'show' => 'Espetáculo e apresentações', 'carros' => 'Carros alegóricos', 'ceno' => 'Cenografia', 'outros' => 'Artistas, direitos autorais e apoio', 'infra' => 'Sem detalhamento publicado'];
$ntEv = [];
foreach ($ntYs as $y) { $ntEv[$y] = array_fill_keys(array_keys($ntCat), 0.0); foreach ($ntAnos[$y]['evento'] as $c) $ntEv[$y][$c[0]] += $c[4]; }
$ntEvMax = max(array_map('array_sum', $ntEv));
$ntEvA = $ntAnos[$ntAno]['evento']; usort($ntEvA, function ($x, $y) { return $y[4] <=> $x[4]; });
// 2023: compra das peças e comparação com o contrato de 2026 (mesma descrição e medidas nos dois editais)
$ntC23 = $ntAnos[2023]['compra'];
$ntC23e = array_sum(array_column($ntC23, 5));
$ntMB = array_filter($ntC23, function ($c) { return strpos($c[6], 'Magic Box') === 0; });
$ntPa = []; foreach ($ntP as $p) $ntPa[$p['a']] = $p;
$ntCi = []; foreach ($ntC23 as $c) $ntCi[$c[0]] = $c;
$ntSame = [];
foreach ([[30, 143], [5, 89], [31, 137], [15, 71], [16, 73], [6, 69], [2, 131], [3, 133], [29, 29], [14, 51], [19, 39]] as [$i23, $i26]) {
    $p = $ntPa[$i26]; $ntSame[] = ['nome' => $ntCi[$i23][1], 'n26' => $p['nome'], 'foto' => $p['foto'], 'compra' => $ntCi[$i23][3], 'rest' => $p['rest'], 'mont' => $p['mont'], 'unit' => $p['unit']];
}
$ntShare = 'https://wa.me/?text=' . rawurlencode('Quanto custou o Natal em Nova Friburgo, ano a ano, com dados do Diário Oficial: ' . abs_url('/natal/' . ($ntAno !== 2026 ? '?ano=' . $ntAno : '')));
?>
<main class="im nt">
<section class="ph-hero ph-hero--c im-hero nt-hero">
  <div class="hero-bg" aria-hidden="true"><span class="orb orb-1"></span><span class="orb orb-2"></span></div>
  <?= $ntGarland('oofoxoooboofooxoooofoob', 4, 30, 'nt-gar--top') ?>
  <div class="nt-snow" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
  <div class="wrap ph-hero-in">
    <span class="chip" data-h><i></i>Natal em Nova Friburgo · dados do Diário Oficial</span>
    <h1 class="h1" data-split><?php if ($ntAno === 2026): ?>Quanto custou cada peça do <span class="scr">Natal<svg viewBox="0 0 300 26" preserveAspectRatio="none" aria-hidden="true"><path d="M4 15C62 4 124 6 182 10s86 0 114 3"/><path d="M34 22c58-6 132-6 214-2"/></svg><svg class="spark" viewBox="0 0 40 40" aria-hidden="true"><path d="M8 30L4 12"/><path d="M20 28l8-22"/><path d="M30 34l8-6"/></svg></span><?php elseif ($ntAno === 2023): ?>As peças do <span class="scr">Natal<svg viewBox="0 0 300 26" preserveAspectRatio="none" aria-hidden="true"><path d="M4 15C62 4 124 6 182 10s86 0 114 3"/><path d="M34 22c58-6 132-6 214-2"/></svg><svg class="spark" viewBox="0 0 40 40" aria-hidden="true"><path d="M8 30L4 12"/><path d="M20 28l8-22"/><path d="M30 34l8-6"/></svg></span> compradas em 2023<?php else: ?>Quanto custou o <span class="scr">Natal<svg viewBox="0 0 300 26" preserveAspectRatio="none" aria-hidden="true"><path d="M4 15C62 4 124 6 182 10s86 0 114 3"/><path d="M34 22c58-6 132-6 214-2"/></svg><svg class="spark" viewBox="0 0 40 40" aria-hidden="true"><path d="M8 30L4 12"/><path d="M20 28l8-22"/><path d="M30 34l8-6"/></svg></span> de <?= $ntAno ?><?php endif; ?></h1>
    <p class="lead" data-h>A Prefeitura comprou as peças da decoração do Encanto de Natal em 2021, 2022 e 2023. Desde 2024, contrata todo ano uma empresa para restaurar, montar e cuidar delas, além do espetáculo e das apresentações. Escolha o ano e veja os valores como estão nos documentos oficiais.</p>
    <div class="nt-ysel" data-h>
      <span class="nt-ysel-l"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M208,28H188V24a12,12,0,0,0-24,0v4H92V24a12,12,0,0,0-24,0v4H48A20,20,0,0,0,28,48V208a20,20,0,0,0,20,20H208a20,20,0,0,0,20-20V48A20,20,0,0,0,208,28ZM68,52a12,12,0,0,0,24,0h72a12,12,0,0,0,24,0h16V76H52V52ZM52,204V100H204V204Z"/></svg>Escolha o ano</span>
      <nav class="nt-years" aria-label="Escolha o ano">
<?php foreach ($ntYs as $y): ?>
        <a href="<?= B ?>/natal/<?= $y !== 2026 ? '?ano=' . $y : '' ?>"<?= $y === $ntAno ? ' class="is-on" aria-current="page"' : '' ?>><?= $y ?></a>
<?php endforeach; ?>
      </nav>
    </div>
    <div class="nt-hero-tot" id="ano" data-h>
      <div class="nt-hero-dec">
        <span><?= $ntAno === 2023 ? 'Compra das peças em 2023' : 'Contrato da decoração em ' . $ntAno ?></span>
        <b><?= e($ntM($ntA['total'])) ?></b>
        <small><?= e($ntA['empresa']) ?> · <?= e($ntA['pregao']) ?></small>
      </div>
      <a class="nt-hero-ev" href="#evento"><span>Evento inteiro em <?= $ntAno ?> (<?= isset($ntA['oficial']) ? 'valor oficial' : 'todos os contratos' ?>)</span><b><?= e($ntM(array_sum($ntEv[$ntAno]))) ?></b></a>
      <a class="nt-hero-hl" href="#destaques">O que mais chama atenção em <?= $ntAno ?><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M208.49,152.49l-72,72a12,12,0,0,1-17,0l-72-72a12,12,0,0,1,17-17L116,187V40a12,12,0,0,1,24,0V187l51.51-51.52a12,12,0,0,1,17,17Z"/></svg></a>
    </div>
  </div>
</section>

<?php if ($ntAno === 2026): ?>
<section class="sec mp-nums-sec" aria-labelledby="nt-n">
  <div class="wrap">
    <h2 class="sr" id="nt-n">O contrato em números</h2>
    <ul class="mp-nums">
      <li><span class="gu-ic"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M230.32,187.09l-46-59.09H208a8,8,0,0,0,6.34-12.88l-80-104a8,8,0,0,0-12.68,0l-80,104A8,8,0,0,0,48,128H71.64l-46,59.09A8,8,0,0,0,32,200h88v40a8,8,0,0,0,16,0V200h88a8,8,0,0,0,6.32-12.91ZM48.36,184l46-59.09A8,8,0,0,0,88,112H64.25L128,29.12,191.75,112H168a8,8,0,0,0-6.31,12.91L207.64,184Z"/></svg></span><b><?= count($ntP) ?></b><span>tipos de peça na decoração</span></li>
      <li><span class="gu-ic"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M223.68,66.15,135.68,18a15.88,15.88,0,0,0-15.36,0l-88,48.17a16,16,0,0,0-8.32,14v95.64a16,16,0,0,0,8.32,14l88,48.17a15.88,15.88,0,0,0,15.36,0l88-48.17a16,16,0,0,0,8.32-14V80.18A16,16,0,0,0,223.68,66.15ZM128,32l80.34,44-29.77,16.3-80.35-44ZM128,120,47.66,76l33.9-18.56,80.34,44ZM40,90l80,43.78v85.79L40,175.82Zm176,85.78h0l-80,43.79V133.82l32-17.51V152a8,8,0,0,0,16,0V107.55L216,90v85.77Z"/></svg></span><b><?= e(number_format($ntUn, 0, ',', '.')) ?></b><span>unidades, sendo 1.000 tubos de luz "snowfall"</span></li>
      <li><span class="gu-ic"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M224,128a8,8,0,0,1-8,8H104a8,8,0,0,1,0-16H216A8,8,0,0,1,224,128ZM104,72H216a8,8,0,0,0,0-16H104a8,8,0,0,0,0,16ZM216,184H104a8,8,0,0,0,0,16H216a8,8,0,0,0,0-16ZM43.58,55.16,48,52.94V104a8,8,0,0,0,16,0V40a8,8,0,0,0-11.58-7.16l-16,8a8,8,0,0,0,7.16,14.32ZM79.77,156.72a23.73,23.73,0,0,0-9.6-15.95,24.86,24.86,0,0,0-34.11,4.7,23.63,23.63,0,0,0-3.57,6.46,8,8,0,1,0,15,5.47,7.84,7.84,0,0,1,1.18-2.13,8.76,8.76,0,0,1,12-1.59A7.91,7.91,0,0,1,63.93,159a7.64,7.64,0,0,1-1.57,5.78,1,1,0,0,0-.08.11L33.59,203.21A8,8,0,0,0,40,216H72a8,8,0,0,0,0-16H56l19.08-25.53A23.47,23.47,0,0,0,79.77,156.72Z"/></svg></span><b>144</b><span>itens no contrato (2 por peça)</span></li>
      <li><span class="gu-ic"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M80,120h96a8,8,0,0,0,8-8V64a8,8,0,0,0-8-8H80a8,8,0,0,0-8,8v48A8,8,0,0,0,80,120Zm8-48h80v32H88ZM200,24H56A16,16,0,0,0,40,40V216a16,16,0,0,0,16,16H200a16,16,0,0,0,16-16V40A16,16,0,0,0,200,24Zm0,192H56V40H200ZM100,148a12,12,0,1,1-12-12A12,12,0,0,1,100,148Zm40,0a12,12,0,1,1-12-12A12,12,0,0,1,140,148Zm40,0a12,12,0,1,1-12-12A12,12,0,0,1,180,148Zm-80,40a12,12,0,1,1-12-12A12,12,0,0,1,100,188Zm40,0a12,12,0,1,1-12-12A12,12,0,0,1,140,188Zm40,0a12,12,0,1,1-12-12A12,12,0,0,1,180,188Z"/></svg></span><b><?= e(number_format($ntDesc * 100, 1, ',', '.')) ?>%</b><span>abaixo da estimativa do edital (<?= e($ntM($ntEst)) ?>)</span></li>
    </ul>
  </div>
</section>

<?php elseif ($ntAno === 2023): ?>
<section class="sec mp-nums-sec" aria-labelledby="nt-n">
  <div class="wrap">
    <h2 class="sr" id="nt-n">A compra em números</h2>
    <ul class="mp-nums">
      <li><span class="gu-ic"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M230.14,58.87A8,8,0,0,0,224,56H62.68L56.6,22.57A8,8,0,0,0,48.73,16H24a8,8,0,0,0,0,16h18L67.56,172.29a24,24,0,0,0,5.33,11.27,28,28,0,1,0,44.4,8.44h45.42A27.75,27.75,0,0,0,160,204a28,28,0,1,0,28-28H91.17a8,8,0,0,1-7.87-6.57L80.13,152h116a24,24,0,0,0,23.61-19.71l12.16-66.86A8,8,0,0,0,230.14,58.87ZM104,204a12,12,0,1,1-12-12A12,12,0,0,1,104,204Zm96,0a12,12,0,1,1-12-12A12,12,0,0,1,200,204Zm4-74.57A8,8,0,0,1,196.1,136H77.22L65.59,72H214.41Z"/></svg></span><b><?= count($ntC23) ?></b><span>itens comprados, de peças gigantes a cordões de luz</span></li>
      <li><span class="gu-ic"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M240,208H224V96a16,16,0,0,0-16-16H144V32a16,16,0,0,0-24.88-13.32L39.12,72A16,16,0,0,0,32,85.34V208H16a8,8,0,0,0,0,16H240a8,8,0,0,0,0-16ZM208,96V208H144V96ZM48,85.34,128,32V208H48ZM112,112v16a8,8,0,0,1-16,0V112a8,8,0,1,1,16,0Zm-32,0v16a8,8,0,0,1-16,0V112a8,8,0,1,1,16,0Zm0,56v16a8,8,0,0,1-16,0V168a8,8,0,0,1,16,0Zm32,0v16a8,8,0,0,1-16,0V168a8,8,0,0,1,16,0Z"/></svg></span><b><?= count(array_unique(array_column($ntC23, 6))) ?></b><span>empresas vencedoras</span></li>
      <li><span class="gu-ic"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M230.32,187.09l-46-59.09H208a8,8,0,0,0,6.34-12.88l-80-104a8,8,0,0,0-12.68,0l-80,104A8,8,0,0,0,48,128H71.64l-46,59.09A8,8,0,0,0,32,200h88v40a8,8,0,0,0,16,0V200h88a8,8,0,0,0,6.32-12.91ZM48.36,184l46-59.09A8,8,0,0,0,88,112H64.25L128,29.12,191.75,112H168a8,8,0,0,0-6.31,12.91L207.64,184Z"/></svg></span><b><?= e($ntK(array_sum(array_column($ntMB, 4)))) ?></b><span>com uma só empresa, a Magic Box, em <?= count($ntMB) ?> itens</span></li>
      <li><span class="gu-ic"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M239.18,97.26A16.38,16.38,0,0,0,224.92,86l-59-4.76L143.14,26.15a16.36,16.36,0,0,0-30.27,0L90.11,81.23,31.08,86a16.46,16.46,0,0,0-9.37,28.86l45,38.83L53,211.75a16.38,16.38,0,0,0,24.5,17.82L128,198.49l50.53,31.08A16.4,16.4,0,0,0,203,211.75l-13.76-58.07,45-38.83A16.43,16.43,0,0,0,239.18,97.26Zm-15.34,5.47-48.7,42a8,8,0,0,0-2.56,7.91l14.88,62.8a.37.37,0,0,1-.17.48c-.18.14-.23.11-.38,0l-54.72-33.65a8,8,0,0,0-8.38,0L69.09,215.94c-.15.09-.19.12-.38,0a.37.37,0,0,1-.17-.48l14.88-62.8a8,8,0,0,0-2.56-7.91l-48.7-42c-.12-.1-.23-.19-.13-.5s.18-.27.33-.29l63.92-5.16A8,8,0,0,0,103,91.86l24.62-59.61c.08-.17.11-.25.35-.25s.27.08.35.25L153,91.86a8,8,0,0,0,6.75,4.92l63.92,5.16c.15,0,.24,0,.33.29S224,102.63,223.84,102.73Z"/></svg></span><b><?= e($ntK($ntCi[30][4])) ?></b><span>em 30 arcos personalizados, <?= e($ntM($ntCi[30][3], false)) ?> cada</span></li>
    </ul>
  </div>
</section>

<?php else: ?>
<section class="sec mp-nums-sec" aria-labelledby="nt-n">
  <div class="wrap">
    <h2 class="sr" id="nt-n">O contrato em números</h2>
    <ul class="mp-nums">
      <li><span class="gu-ic"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M224,128a8,8,0,0,1-8,8H104a8,8,0,0,1,0-16H216A8,8,0,0,1,224,128ZM104,72H216a8,8,0,0,0,0-16H104a8,8,0,0,0,0,16ZM216,184H104a8,8,0,0,0,0,16H216a8,8,0,0,0,0-16ZM43.58,55.16,48,52.94V104a8,8,0,0,0,16,0V40a8,8,0,0,0-11.58-7.16l-16,8a8,8,0,0,0,7.16,14.32ZM79.77,156.72a23.73,23.73,0,0,0-9.6-15.95,24.86,24.86,0,0,0-34.11,4.7,23.63,23.63,0,0,0-3.57,6.46,8,8,0,1,0,15,5.47,7.84,7.84,0,0,1,1.18-2.13,8.76,8.76,0,0,1,12-1.59A7.91,7.91,0,0,1,63.93,159a7.64,7.64,0,0,1-1.57,5.78,1,1,0,0,0-.08.11L33.59,203.21A8,8,0,0,0,40,216H72a8,8,0,0,0,0-16H56l19.08-25.53A23.47,23.47,0,0,0,79.77,156.72Z"/></svg></span><b>6</b><span>serviços no contrato, sem preço por peça</span></li>
      <li><span class="gu-ic"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M128,64a40,40,0,1,0,40,40A40,40,0,0,0,128,64Zm0,64a24,24,0,1,1,24-24A24,24,0,0,1,128,128Zm0-112a88.1,88.1,0,0,0-88,88c0,31.4,14.51,64.68,42,96.25a254.19,254.19,0,0,0,41.45,38.3,8,8,0,0,0,9.18,0A254.19,254.19,0,0,0,174,200.25c27.45-31.57,42-64.85,42-96.25A88.1,88.1,0,0,0,128,16Zm0,206c-16.53-13-72-60.75-72-118a72,72,0,0,1,144,0C200,161.23,144.53,209,128,222Z"/></svg></span><b><?= count($ntA['locais']) ?></b><span>locais com a lista de peças no edital</span></li>
      <li><span class="gu-ic"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M80,120h96a8,8,0,0,0,8-8V64a8,8,0,0,0-8-8H80a8,8,0,0,0-8,8v48A8,8,0,0,0,80,120Zm8-48h80v32H88ZM200,24H56A16,16,0,0,0,40,40V216a16,16,0,0,0,16,16H200a16,16,0,0,0,16-16V40A16,16,0,0,0,200,24Zm0,192H56V40H200ZM100,148a12,12,0,1,1-12-12A12,12,0,0,1,100,148Zm40,0a12,12,0,1,1-12-12A12,12,0,0,1,140,148Zm40,0a12,12,0,1,1-12-12A12,12,0,0,1,180,148Zm-80,40a12,12,0,1,1-12-12A12,12,0,0,1,100,188Zm40,0a12,12,0,1,1-12-12A12,12,0,0,1,140,188Zm40,0a12,12,0,1,1-12-12A12,12,0,0,1,180,188Z"/></svg></span><b><?= e(number_format($ntDescA * 100, 1, ',', '.')) ?>%</b><span>abaixo da estimativa do edital (<?= e($ntM($ntA['estimativa'])) ?>)</span></li>
      <li><span class="gu-ic"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M239.43,133l-32-80h0a8,8,0,0,0-9.16-4.84L136,62V40a8,8,0,0,0-16,0V65.58L54.26,80.19A8,8,0,0,0,48.57,85h0v.06L16.57,165a7.92,7.92,0,0,0-.57,3c0,23.31,24.54,32,40,32s40-8.69,40-32a7.92,7.92,0,0,0-.57-3L66.92,93.77,120,82V208H104a8,8,0,0,0,0,16h48a8,8,0,0,0,0-16H136V78.42L187,67.1,160.57,133a7.92,7.92,0,0,0-.57,3c0,23.31,24.54,32,40,32s40-8.69,40-32A7.92,7.92,0,0,0,239.43,133ZM56,184c-7.53,0-22.76-3.61-23.93-14.64L56,109.54l23.93,59.82C78.76,180.39,63.53,184,56,184Zm144-32c-7.53,0-22.76-3.61-23.93-14.64L200,77.54l23.93,59.82C222.76,148.39,207.53,152,200,152Z"/></svg></span><b>+<?= e(number_format(($ntAnos[2026]['total'] - $ntA['total']) / 1000, 0, ',', '.')) ?> mil</b><span>reais a mais no contrato de 2026 (<?= e($ntM($ntAnos[2026]['total'] - $ntA['total'])) ?>)</span></li>
    </ul>
  </div>
</section>
<?php endif; ?>

<nav class="nt-ybar" id="nt-ybar" aria-label="Trocar o ano" hidden>
  <span>Ano</span>
<?php foreach ($ntYs as $y): ?>
  <a href="<?= B ?>/natal/<?= $y !== 2026 ? '?ano=' . $y : '' ?>"<?= $y === $ntAno ? ' class="is-on" aria-current="page"' : '' ?>><?= $y ?></a>
<?php endforeach; ?>
</nav>

<section class="sec im-sec nt-hl" id="destaques" aria-labelledby="nt-hl">
  <div class="wrap">
    <div class="im-hd">
      <span class="im-eyb"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M128,20A108,108,0,1,0,236,128,108.12,108.12,0,0,0,128,20Zm0,192a84,84,0,1,1,84-84A84.09,84.09,0,0,1,128,212Zm-12-80V80a12,12,0,0,1,24,0v52a12,12,0,0,1-24,0Zm28,40a16,16,0,1,1-16-16A16,16,0,0,1,144,172Z"/></svg>Destaques de <?= $ntAno ?></span>
      <h2 class="h2" id="nt-hl">O que mais chama atenção em <?= $ntAno ?></h2>
    </div>
    <ol class="nt-hl-l">
<?php foreach ($ntA['destaques'] as $i => [$big, $tt, $tx]): ?>
      <li>
        <span class="nt-hl-n"><?= $i + 1 ?></span>
        <b class="nt-hl-big"><?= e($big) ?></b>
        <h3><?= e($tt) ?></h3>
        <p><?= e($tx) ?></p>
      </li>
<?php endforeach; ?>
    </ol>
  </div>
</section>

<section class="sec sec--mist im-sec nt-ev" id="evento" aria-labelledby="nt-ev">
  <div class="wrap">
    <div class="im-hd">
      <span class="im-eyb"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M114.32,49.8A19.79,19.79,0,0,0,81.72,57L29.22,201.41A19.82,19.82,0,0,0,47.75,228a20,20,0,0,0,6.84-1.22L199,174.28a19.79,19.79,0,0,0,7.24-32.6ZM104.19,183.21l-31.4-31.4L82.94,123.9l49.16,49.16Zm-52.42,26.4Zm12-32.91L79.3,192.26l-24.45,8.89ZM157,164,92,99l10-27.58L184.57,154ZM128,40V16a12,12,0,0,1,24,0V40a12,12,0,0,1-24,0Zm116.48,83.51a12,12,0,0,1-17,17l-16-16a12,12,0,0,1,17-17Zm-.69-40.13-24,8a12,12,0,0,1-7.59-22.77l24-8a12,12,0,1,1,7.59,22.77ZM156.6,65.93C159.83,47.47,173.39,36,192,36c6.45,0,8.69-2.49,10-4.92a18,18,0,0,0,2-7.22V24a12,12,0,0,1,24,0c0,14.47-9.59,36-36,36-4.94,0-10.21,1.19-11.76,10.06A12,12,0,0,1,168.43,80a12.35,12.35,0,0,1-2.08-.18A12,12,0,0,1,156.6,65.93Z"/></svg>O evento inteiro</span>
      <h2 class="h2" id="nt-ev">Quanto custou o Encanto de Natal inteiro</h2>
      <p class="lead">A decoração é só uma parte. Aqui estão todos os contratos do evento que encontramos no Diário Oficial e no site de licitações da Prefeitura, ano a ano.</p>
    </div>
    <ul class="nt-yrs nt-yrs--ev">
<?php foreach ($ntEv as $y => $g): $gt = array_sum($g); ?>
      <li class="<?= $y === $ntAno ? 'is-on' : '' ?>">
        <a class="nt-yrs-y" href="<?= B ?>/natal/<?= $y !== 2026 ? '?ano=' . $y : '' ?>#evento"><?= $y ?></a>
        <div class="nt-yrs-b">
          <div class="nt-yrs-bar" style="width:<?= round($gt / $ntEvMax * 100, 1) ?>%">
<?php foreach ($ntCat as $k => $lab): if ($g[$k] <= 0) continue; ?>
            <i class="ev-<?= $k ?>" style="width:<?= round($g[$k] / $gt * 100, 2) ?>%" title="<?= e($lab) ?>: <?= e($ntM($g[$k])) ?>"></i>
<?php endforeach; ?>
          </div>
          <p><?= e($ntAnos[$y]['edicao']) ?> · <?= count(array_filter($ntAnos[$y]['evento'], function ($c) { return $c[0] !== 'infra'; })) ?> contratos<?= isset($ntAnos[$y]['oficial']) ? ' · valor oficial da Prefeitura' : '' ?></p>
        </div>
        <strong><?= e($ntM($gt)) ?></strong>
      </li>
<?php endforeach; ?>
    </ul>
    <div class="nt-yrs-leg">
<?php foreach ($ntCat as $k => $lab): ?>
      <span><i class="ev-<?= $k ?>"></i><?= e($lab) ?></span>
<?php endforeach; ?>
    </div>
    <h3 class="nt-ev-h">Os contratos de <?= $ntAno ?> · <?= e($ntAnos[$ntAno]['edicao']) ?></h3>
    <ul class="nt-ev-l">
<?php foreach ($ntEvA as $c): ?>
      <li>
        <span class="nt-ev-k ev-<?= $c[0] ?>"><?= e($ntCat[$c[0]]) ?></span>
        <div class="nt-ev-b">
          <h4><?= e($c[1]) ?></h4>
          <p><?php $vt = preg_match('/^Painel/', $c[5]) ? 'Valor informado pela Prefeitura' : (preg_match('/^Extrato/', $c[5]) ? 'Valor contratado' : (preg_match('/^Homologa/', $c[5]) ? 'Valor homologado' : (preg_match('/^Ratifica/', $c[5]) ? 'Valor ratificado' : 'Valor reconhecido'))); ?><span class="nt-vt"><?= $vt ?></span> <?= e($c[2]) ?><?= $c[3] ? ' · ' . e($c[3]) : '' ?></p>
          <a href="<?= e($c[6]) ?>" target="_blank" rel="noopener"><?= e($c[5]) ?><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M228,104a12,12,0,0,1-24,0V69l-59.51,59.51a12,12,0,0,1-17-17L187,52H152a12,12,0,0,1,0-24h64a12,12,0,0,1,12,12Zm-44,24a12,12,0,0,0-12,12v64H52V84h64a12,12,0,0,0,0-24H48A20,20,0,0,0,28,80V208a20,20,0,0,0,20,20H176a20,20,0,0,0,20-20V140A12,12,0,0,0,184,128Z"/></svg></a>
        </div>
        <strong><?= e($ntM($c[4])) ?></strong>
      </li>
<?php endforeach; ?>
      <li class="nt-ev-tot"><span><?= isset($ntA['oficial']) ? 'Total do evento em ' . $ntAno . ', igual ao valor oficial informado pela Prefeitura' : 'Total dos contratos de ' . $ntAno ?></span><strong><?= e($ntM(array_sum($ntEv[$ntAno]))) ?></strong></li>
    </ul>
    <div class="nt-ev-notes">
      <p><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M108,84a16,16,0,1,1,16,16A16,16,0,0,1,108,84Zm128,44A108,108,0,1,1,128,20,108.12,108.12,0,0,1,236,128Zm-24,0a84,84,0,1,0-84,84A84.09,84.09,0,0,0,212,128Zm-72,36.68V132a20,20,0,0,0-20-20,12,12,0,0,0-4,23.32V168a20,20,0,0,0,20,20,12,12,0,0,0,4-23.32Z"/></svg><span>Em 2026, o total é o "valor total do investimento público direto" que a própria Prefeitura informa no painel do evento, exigido pela Lei Municipal nº 5.101/2025: <?= e($ntM($ntAnos[2026]['oficial'])) ?>. Os contratos publicados explicam <?= e($ntM($ntAnos[2026]['oficial'] - $ntEv[2026]['infra'])) ?> desse valor; os outros <?= e($ntM($ntEv[2026]['infra'])) ?> não têm contrato do evento publicado nem detalhamento.</span></p>
      <p><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M108,84a16,16,0,1,1,16,16A16,16,0,0,1,108,84Zm128,44A108,108,0,1,1,128,20,108.12,108.12,0,0,1,236,128Zm-24,0a84,84,0,1,0-84,84A84.09,84.09,0,0,0,212,128Zm-72,36.68V132a20,20,0,0,0-20-20,12,12,0,0,0-4,23.32V168a20,20,0,0,0,20,20,12,12,0,0,0,4-23.32Z"/></svg><span>De 2023 a 2025, não encontramos um valor oficial do evento inteiro, e o total é a soma dos contratos publicados, sem gastos que não têm contrato próprio do evento, como os feitos pelas atas de registro de preços anuais. Por isso, nesses anos o custo real do evento pode ser maior. Cada valor traz o tipo de documento de onde saiu: contratado (extrato do contrato), homologado (resultado da licitação), ratificado (contratação sem licitação) ou informado pela Prefeitura. Nenhum deles é o valor pago: empenhos e pagamentos não foram consultados. Não entram o cartão de Natal dos servidores, a ceia de Natal da assistência social e eventos de outras secretarias, como o "Natal na Usina".</span></p>
    </div>
  </div>
</section>

<section class="sec im-sec nt-cmpy" aria-labelledby="nt-cy">
  <div class="wrap">
    <div class="im-hd">
      <span class="im-eyb"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M243.14,131.54l-32-80h0a12,12,0,0,0-13.73-7.25L140,57V40a12,12,0,0,0-24,0V62.37L53.4,76.29a12,12,0,0,0-8.54,7.25h0l0,0v0l-32,79.92A12,12,0,0,0,12,168c0,12.13,6.2,22.43,17.45,29A55,55,0,0,0,56,204a55,55,0,0,0,26.55-7C93.8,190.43,100,180.13,100,168a12,12,0,0,0-.86-4.46L72.38,96.65,116,87V204H104a12,12,0,0,0,0,24h48a12,12,0,0,0,0-24H140V81.63l40.42-9-23.56,58.9A12,12,0,0,0,156,136c0,12.13,6.2,22.43,17.45,29a53.78,53.78,0,0,0,53.1,0C237.8,158.43,244,148.13,244,136A12,12,0,0,0,243.14,131.54ZM56,180c-3.71,0-18-1.87-19.81-10.18L56,120.31l19.81,49.51C74,178.13,59.71,180,56,180Zm144-32c-3.71,0-18-1.87-19.81-10.18L200,88.31l19.81,49.51C218,146.13,203.71,148,200,148Z"/></svg>Ano a ano</span>
      <h2 class="h2" id="nt-cy">Três anos de contratos da decoração</h2>
      <p class="lead">Separamos os valores nos três grupos que dá para comparar entre os anos. Em 2026, o transporte, a montagem, a manutenção e a desmontagem vêm juntos no mesmo item de cada peça.</p>
    </div>
    <ul class="nt-yrs">
<?php foreach ($ntG as $y => $g): $gt = array_sum($g); ?>
      <li class="<?= $y === $ntAno ? 'is-on' : '' ?>">
        <a class="nt-yrs-y" href="<?= B ?>/natal/<?= $y !== 2026 ? '?ano=' . $y : '' ?>"><?= $y ?></a>
        <div class="nt-yrs-b">
          <div class="nt-yrs-bar" style="width:<?= round($gt / $ntGMax * 100, 1) ?>%">
            <i class="g1" style="width:<?= round($g[0] / $gt * 100, 2) ?>%" title="Restauração de peças de fibra: <?= e($ntM($g[0])) ?>"></i><i class="g2" style="width:<?= round($g[1] / $gt * 100, 2) ?>%" title="Restauração de itens luminosos: <?= e($ntM($g[1])) ?>"></i><i class="g3" style="width:<?= round($g[2] / $gt * 100, 2) ?>%" title="Transporte, montagem, manutenção e desmontagem: <?= e($ntM($g[2])) ?>"></i>
          </div>
          <p><?= e($ntAnos[$y]['empresa']) ?> · estimativa do edital: <?= e($ntM($ntAnos[$y]['estimativa'], false)) ?></p>
        </div>
        <strong><?= e($ntM($gt)) ?></strong>
      </li>
<?php endforeach; ?>
    </ul>
    <div class="nt-yrs-leg">
      <span><i class="g1"></i>Restauração de peças de fibra</span>
      <span><i class="g2"></i>Restauração de itens luminosos</span>
      <span><i class="g3"></i>Transporte, montagem, manutenção e desmontagem</span>
    </div>
    <div class="nt-yrs-tab">
      <table class="nt-table">
        <thead><tr><th>Grupo</th><?php foreach ($ntG as $y => $g): ?><th class="r"><?= $y ?></th><?php endforeach; ?></tr></thead>
        <tbody>
<?php foreach (['Restauração de peças de fibra', 'Restauração de itens luminosos', 'Transporte, montagem, manutenção e desmontagem'] as $k => $lab): ?>
          <tr><td><?= e($lab) ?></td><?php foreach ($ntG as $g): ?><td class="r"><?= e($ntM($g[$k])) ?></td><?php endforeach; ?></tr>
<?php endforeach; ?>
        </tbody>
        <tfoot><tr><td>Total contratado</td><?php foreach ($ntG as $g): ?><td class="r"><?= e($ntM(array_sum($g))) ?></td><?php endforeach; ?></tr></tfoot>
      </table>
    </div>
    <p class="nt-why-foot"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M108,84a16,16,0,1,1,16,16A16,16,0,0,1,108,84Zm128,44A108,108,0,1,1,128,20,108.12,108.12,0,0,1,236,128Zm-24,0a84,84,0,1,0-84,84A84.09,84.09,0,0,0,212,128Zm-72,36.68V132a20,20,0,0,0-20-20,12,12,0,0,0-4,23.32V168a20,20,0,0,0,20,20,12,12,0,0,0,4-23.32Z"/></svg><span>2023 não entra nesta comparação: naquele ano, a Prefeitura fez uma nova compra de peças (<?= e($ntM($ntAnos[2023]['total'])) ?>), e a montagem entrou no contrato de cenografia (R$ 900.000,00), que também incluía outros cenários. <a href="<?= B ?>/natal/?ano=2023#compra">Ver a compra de 2023</a>.</span></p>
  </div>
</section>

<?php if ($ntAno === 2026): ?>
<section class="sec sec--mist im-sec nt-why" aria-labelledby="nt-why">
  <div class="wrap">
    <div class="im-hd">
      <span class="im-eyb"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M56.88,31.93A12,12,0,1,0,39.12,48.07l16,17.65C20.67,88.66,5.72,121.58,5,123.13a12.08,12.08,0,0,0,0,9.75c.37.82,9.13,20.26,28.49,39.61C59.37,198.34,92,212,128,212a131.34,131.34,0,0,0,51-10l20.09,22.1a12,12,0,0,0,17.76-16.14ZM128,188c-29.59,0-55.47-10.73-76.91-31.88A130.69,130.69,0,0,1,29.52,128c5.27-9.31,18.79-29.9,42-44.29l90.09,99.11A109.33,109.33,0,0,1,128,188Zm123-55.12c-.36.81-9,20-28,39.16a12,12,0,1,1-17-16.9A130.48,130.48,0,0,0,226.48,128a130.36,130.36,0,0,0-21.57-28.12C183.46,78.73,157.59,68,128,68c-3.35,0-6.7.14-10,.42a12,12,0,1,1-2-23.91c3.93-.34,8-.51,12-.51,36,0,68.63,13.67,94.49,39.52,19.35,19.35,28.11,38.8,28.48,39.61A12.08,12.08,0,0,1,251,132.88Z"/></svg>Por que não deu para conferir</span>
      <h2 class="h2" id="nt-why">Este ano, o contrato não diz onde cada peça vai ficar</h2>
      <p class="lead">No ano passado, foi possível ir praça por praça e contar a decoração. Em 2026, não.</p>
    </div>
    <div class="nt-cmp">
      <article class="nt-cmp-c">
        <span class="nt-cmp-y">2025</span>
        <h3>O edital dizia quantas peças iam para cada lugar</h3>
        <p>O edital de 2025 trazia um anexo chamado <b>"Projeto de instalação das peças"</b>, com a lista de cada praça. Por exemplo, na praça de Olaria: 1 urso, 2 quebra-nozes, 1 ajudante do Noel, 3 cogumelos, entre outras peças.</p>
        <p>Com essa lista, o gabinete foi aos locais e contou: <b>dos 687 itens previstos, 465 estavam instalados</b>.</p>
        <a class="nt-cmp-lk" href="<?= B ?>/natal/?ano=2025#locais">Ver a lista de 2025 por local <svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M224.49,136.49l-72,72a12,12,0,0,1-17-17L187,140H40a12,12,0,0,1,0-24H187L135.51,64.48a12,12,0,0,1,17-17l72,72A12,12,0,0,1,224.49,136.49Z"/></svg></a>
      </article>
      <article class="nt-cmp-c nt-cmp-c--now">
        <span class="nt-cmp-y">2026</span>
        <h3>Só a lista de localidades, sem as quantidades</h3>
        <p>O edital deste ano cita apenas as localidades: Lumiar, São Pedro da Serra, Amparo, Conselheiro Paulino, Riograndina, Centro, Campo do Coelho, Olaria e Cônego. Ele não diz quais peças nem quantas vão para cada uma.</p>
        <blockquote>"A definição específica da distribuição das peças ornamentais em cada praça (...) será realizada posteriormente pela empresa contratada."<cite>Estudo Técnico Preliminar do edital</cite></blockquote>
      </article>
    </div>
    <p class="nt-why-foot"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M108,84a16,16,0,1,1,16,16A16,16,0,0,1,108,84Zm128,44A108,108,0,1,1,128,20,108.12,108.12,0,0,1,236,128Zm-24,0a84,84,0,1,0-84,84A84.09,84.09,0,0,0,212,128Zm-72,36.68V132a20,20,0,0,0-20-20,12,12,0,0,0-4,23.32V168a20,20,0,0,0,20,20,12,12,0,0,0,4-23.32Z"/></svg>Sem saber o que deveria estar em cada lugar, não há como fazer a contagem que fizemos no ano passado. Por isso, publicamos o preço de cada peça: o contrato prevê pagamento por unidade, e cada morador pode olhar a praça do seu bairro.</p>
  </div>
</section>

<section class="sec im-sec" aria-labelledby="nt-top">
  <div class="wrap">
    <div class="im-hd">
      <span class="im-eyb"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M128,20A108,108,0,1,0,236,128,108.12,108.12,0,0,0,128,20Zm0,192a84,84,0,1,1,84-84A84.09,84.09,0,0,1,128,212Zm44-64a32,32,0,0,1-32,32v4a12,12,0,0,1-24,0v-4H104a12,12,0,0,1,0-24h36a8,8,0,0,0,0-16H116a32,32,0,0,1,0-64V72a12,12,0,0,1,24,0v4h12a12,12,0,0,1,0,24H116a8,8,0,0,0,0,16h24A32,32,0,0,1,172,148Z"/></svg>Onde está o dinheiro</span>
      <h2 class="h2" id="nt-top">As 10 peças que mais pesam no contrato</h2>
      <p class="lead">Juntas, somam <?= e($ntM(array_sum(array_column($ntTop, 'tot')), false)) ?>, <?= e(number_format(array_sum(array_column($ntTop, 'tot')) / $ntTot * 100, 0, ',', '.')) ?>% do valor total.</p>
    </div>
    <ol class="nt-rank">
<?php foreach ($ntTop as $i => $p): ?>
      <li>
        <span class="nt-rank-n"><?= $i + 1 ?></span>
        <?php if ($p['foto']): ?><img src="<?= B ?>/img/natal/<?= e($p['foto']) ?>" alt="" loading="lazy" width="56" height="56"><?php else: ?><span class="nt-noimg"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M216,72H180.92c.39-.33.79-.65,1.17-1A29.53,29.53,0,0,0,192,49.57,32.62,32.62,0,0,0,158.44,16,29.53,29.53,0,0,0,137,25.91a54.94,54.94,0,0,0-9,14.48,54.94,54.94,0,0,0-9-14.48A29.53,29.53,0,0,0,97.56,16,32.62,32.62,0,0,0,64,49.57,29.53,29.53,0,0,0,73.91,71c.38.33.78.65,1.17,1H40A16,16,0,0,0,24,88v32a16,16,0,0,0,16,16v64a16,16,0,0,0,16,16H200a16,16,0,0,0,16-16V136a16,16,0,0,0,16-16V88A16,16,0,0,0,216,72ZM149,36.51a13.69,13.69,0,0,1,10-4.5h.49A16.62,16.62,0,0,1,176,49.08a13.69,13.69,0,0,1-4.5,10c-9.49,8.4-25.24,11.36-35,12.4C137.7,60.89,141,45.5,149,36.51Zm-64.09.36A16.63,16.63,0,0,1,96.59,32h.49a13.69,13.69,0,0,1,10,4.5c8.39,9.48,11.35,25.2,12.39,34.92-9.72-1-25.44-4-34.92-12.39a13.69,13.69,0,0,1-4.5-10A16.6,16.6,0,0,1,84.87,36.87ZM40,88h80v32H40Zm16,48h64v64H56Zm144,64H136V136h64Zm16-80H136V88h80v32Z"/></svg></span><?php endif; ?>
        <div class="nt-rank-b">
          <p><b><?= e($p['nome']) ?></b><span><?= e(number_format($p['qtd'], 0, ',', '.')) ?> × <?= e($ntM($p['unit'])) ?></span></p>
          <div class="nt-rank-bar"><i style="width:<?= round($p['tot'] / $ntMax * 100, 1) ?>%"></i></div>
        </div>
        <strong><?= e($ntM($p['tot'])) ?><small><?= e(number_format($p['tot'] / $ntTot * 100, 1, ',', '.')) ?>% do total</small></strong>
      </li>
<?php endforeach; ?>
    </ol>
  </div>
</section>

<section class="sec im-sec nt-same nt-same--26" id="mesmas-pecas" aria-labelledby="nt-same">
  <div class="wrap">
    <div class="im-hd">
      <span class="im-eyb"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M228,48V96a12,12,0,0,1-12,12H168a12,12,0,0,1,0-24h19l-7.8-7.8a75.55,75.55,0,0,0-53.32-22.26h-.43A75.49,75.49,0,0,0,72.39,75.57,12,12,0,1,1,55.61,58.41a99.38,99.38,0,0,1,69.87-28.47H126A99.42,99.42,0,0,1,196.2,59.23L204,67V48a12,12,0,0,1,24,0ZM183.61,180.43a75.49,75.49,0,0,1-53.09,21.63h-.43A75.55,75.55,0,0,1,76.77,179.8L69,172H88a12,12,0,0,0,0-24H40a12,12,0,0,0-12,12v48a12,12,0,0,0,24,0V189l7.8,7.8A99.42,99.42,0,0,0,130,226.06h.56a99.38,99.38,0,0,0,69.87-28.47,12,12,0,0,0-16.78-17.16Z"/></svg>Compra x restauração</span>
      <h2 class="h2" id="nt-same">Peças compradas em 2023 e o que custam em 2026</h2>
      <p class="lead">Estas peças têm a mesma descrição e as mesmas medidas no edital da compra de 2023 e no contrato de 2026. Os valores são por unidade.</p>
    </div>
    <div class="nt-table-sc">
      <table class="nt-table nt-table--same">
        <thead><tr><th>Peça</th><th class="r">Preço de compra em 2023</th><th class="r">Restauração em 2026</th><th class="r">Montagem e manutenção em 2026</th><th class="r">Total em 2026</th><th class="r">2026 em relação à compra</th></tr></thead>
        <tbody>
<?php foreach ($ntSame as $m): $pc = $m['unit'] / $m['compra'] * 100; ?>
          <tr<?= $m['rest'] > $m['compra'] ? ' class="is-hi"' : '' ?>>
            <td><span class="nt-same-n"><?php if ($m['foto']): ?><img src="<?= B ?>/img/natal/<?= e($m['foto']) ?>" alt="" loading="lazy" width="40" height="40"><?php else: ?><span class="nt-same-ni"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M216,72H180.92c.39-.33.79-.65,1.17-1A29.53,29.53,0,0,0,192,49.57,32.62,32.62,0,0,0,158.44,16,29.53,29.53,0,0,0,137,25.91a54.94,54.94,0,0,0-9,14.48,54.94,54.94,0,0,0-9-14.48A29.53,29.53,0,0,0,97.56,16,32.62,32.62,0,0,0,64,49.57,29.53,29.53,0,0,0,73.91,71c.38.33.78.65,1.17,1H40A16,16,0,0,0,24,88v32a16,16,0,0,0,16,16v64a16,16,0,0,0,16,16H200a16,16,0,0,0,16-16V136a16,16,0,0,0,16-16V88A16,16,0,0,0,216,72ZM149,36.51a13.69,13.69,0,0,1,10-4.5h.49A16.62,16.62,0,0,1,176,49.08a13.69,13.69,0,0,1-4.5,10c-9.49,8.4-25.24,11.36-35,12.4C137.7,60.89,141,45.5,149,36.51Zm-64.09.36A16.63,16.63,0,0,1,96.59,32h.49a13.69,13.69,0,0,1,10,4.5c8.39,9.48,11.35,25.2,12.39,34.92-9.72-1-25.44-4-34.92-12.39a13.69,13.69,0,0,1-4.5-10A16.6,16.6,0,0,1,84.87,36.87ZM40,88h80v32H40Zm16,48h64v64H56Zm144,64H136V136h64Zm16-80H136V88h80v32Z"/></svg></span><?php endif; ?><b><?= e($m['nome']) ?></b></span></td>
            <td class="r"><?= e($ntM($m['compra'])) ?></td>
            <td class="r"><?= e($ntM($m['rest'])) ?></td>
            <td class="r"><?= e($ntM($m['mont'])) ?></td>
            <td class="r"><b><?= e($ntM($m['unit'])) ?></b></td>
            <td class="r"><span class="nt-pct"><i><em style="width:<?= min(100, round($pc / 2.5, 1)) ?>%"></em><u></u></i><?= e(number_format($pc, 0, ',', '.')) ?>%</span></td>
          </tr>
<?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <p class="nt-why-foot"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M108,84a16,16,0,1,1,16,16A16,16,0,0,1,108,84Zm128,44A108,108,0,1,1,128,20,108.12,108.12,0,0,1,236,128Zm-24,0a84,84,0,1,0-84,84A84.09,84.09,0,0,0,212,128Zm-72,36.68V132a20,20,0,0,0-20-20,12,12,0,0,0-4,23.32V168a20,20,0,0,0,20,20,12,12,0,0,0,4-23.32Z"/></svg>A última coluna compara o custo de 2026 (restauração mais montagem) com o preço pago na compra: 100% quer dizer que, em 2026, a peça custou o mesmo que custou nova (a linha fina na barra marca os 100%). Em destaque, as peças cuja restauração em 2026, sozinha, custa mais que o preço de compra. Os documentos não dizem se cada unidade de 2026 é a mesma comprada em 2023; a comparação é pela descrição e pelas medidas.</p>
  </div>
</section>

<section class="sec sec--mist im-sec" id="pecas" aria-labelledby="nt-all">
  <div class="wrap">
    <div class="im-hd">
      <span class="im-eyb"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M216,68H190.06A33.82,33.82,0,0,0,196,49.69,36.62,36.62,0,0,0,158.31,12,33.44,33.44,0,0,0,134,23.25a54.65,54.65,0,0,0-6,8.3,54.65,54.65,0,0,0-6-8.3A33.44,33.44,0,0,0,97.69,12,36.62,36.62,0,0,0,60,49.69,33.82,33.82,0,0,0,65.94,68H40A20,20,0,0,0,20,88v32a20,20,0,0,0,16,19.6V200a20,20,0,0,0,20,20H200a20,20,0,0,0,20-20V139.6A20,20,0,0,0,236,120V88A20,20,0,0,0,216,68Zm-4,48H140V92h72ZM152,39.17A9.59,9.59,0,0,1,159,36h.35A12.62,12.62,0,0,1,172,49,9.59,9.59,0,0,1,168.83,56c-6.9,6.12-18.25,9.26-27.63,10.76C142.7,57.42,145.84,46.07,152,39.17ZM87.7,39.7A12.8,12.8,0,0,1,96.61,36H97A9.59,9.59,0,0,1,104,39.17c6.12,6.9,9.26,18.24,10.75,27.61C105.45,65.27,94,62.13,87.17,56A9.59,9.59,0,0,1,84,49,12.72,12.72,0,0,1,87.7,39.7ZM44,92h72v24H44Zm16,48h56v56H60Zm80,56V140h56v56Z"/></svg>Todas as peças</span>
      <h2 class="h2" id="nt-all">O preço de cada uma das <?= count($ntP) ?> peças</h2>
      <p class="lead">Fotos e descrições do próprio edital. O valor por unidade soma a restauração e a montagem da peça.</p>
    </div>
    <div class="nt-tools">
      <label class="nt-search"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M232.49,215.51,185,168a92.12,92.12,0,1,0-17,17l47.53,47.54a12,12,0,0,0,17-17ZM44,112a68,68,0,1,1,68,68A68.07,68.07,0,0,1,44,112Z"/></svg><input type="search" id="nt-q" placeholder="Buscar peça (ex.: rena, anjo, árvore)" autocomplete="off"></label>
      <div class="nt-fil" role="group" aria-label="Tipo de peça">
        <button type="button" class="ob-f is-on" data-t="">Todas</button>
        <button type="button" class="ob-f" data-t="fibra">Fibra de vidro</button>
        <button type="button" class="ob-f" data-t="luz">Metálicas e luminosas</button>
      </div>
      <label class="nt-sort"><span>Ordenar</span>
        <select id="nt-o">
          <option value="tot">Maior valor total</option>
          <option value="unit">Maior preço por unidade</option>
          <option value="qtd">Maior quantidade</option>
          <option value="a">Ordem do contrato</option>
        </select>
      </label>
    </div>
    <p class="nt-count" id="nt-c" aria-live="polite"></p>
    <ul class="nt-grid" id="nt-grid">
<?php foreach ($ntP as $p): $rp = $p['unit'] > 0 ? round($p['rest'] / $p['unit'] * 100, 1) : 50; ?>
      <li class="nt-card" data-t="<?= e($p['tipo']) ?>" data-tot="<?= $p['tot'] ?>" data-unit="<?= $p['unit'] ?>" data-qtd="<?= $p['qtd'] ?>" data-a="<?= $p['a'] ?>" data-n="<?= e(mb_strtolower($p['nome'] . ' ' . $p['desc'])) ?>">
        <div class="nt-ph"><?php if ($p['foto']): ?><img src="<?= B ?>/img/natal/<?= e($p['foto']) ?>" alt="<?= e($p['nome']) ?>, foto do edital" loading="lazy"><?php else: ?><span class="nt-noimg"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M216,72H180.92c.39-.33.79-.65,1.17-1A29.53,29.53,0,0,0,192,49.57,32.62,32.62,0,0,0,158.44,16,29.53,29.53,0,0,0,137,25.91a54.94,54.94,0,0,0-9,14.48,54.94,54.94,0,0,0-9-14.48A29.53,29.53,0,0,0,97.56,16,32.62,32.62,0,0,0,64,49.57,29.53,29.53,0,0,0,73.91,71c.38.33.78.65,1.17,1H40A16,16,0,0,0,24,88v32a16,16,0,0,0,16,16v64a16,16,0,0,0,16,16H200a16,16,0,0,0,16-16V136a16,16,0,0,0,16-16V88A16,16,0,0,0,216,72ZM149,36.51a13.69,13.69,0,0,1,10-4.5h.49A16.62,16.62,0,0,1,176,49.08a13.69,13.69,0,0,1-4.5,10c-9.49,8.4-25.24,11.36-35,12.4C137.7,60.89,141,45.5,149,36.51Zm-64.09.36A16.63,16.63,0,0,1,96.59,32h.49a13.69,13.69,0,0,1,10,4.5c8.39,9.48,11.35,25.2,12.39,34.92-9.72-1-25.44-4-34.92-12.39a13.69,13.69,0,0,1-4.5-10A16.6,16.6,0,0,1,84.87,36.87ZM40,88h80v32H40Zm16,48h64v64H56Zm144,64H136V136h64Zm16-80H136V88h80v32Z"/></svg><small>O edital não traz foto desta peça</small></span><?php endif; ?>
          <span class="nt-qtd"><?= e(number_format($p['qtd'], 0, ',', '.')) ?> <?= $p['qtd'] === 1 ? 'unidade' : 'unidades' ?></span></div>
        <div class="nt-bd">
          <h3><?= e($p['nome']) ?></h3>
          <p class="nt-unit"><b><?= e($ntM($p['unit'])) ?></b><span>por unidade</span></p>
          <div class="nt-split" aria-hidden="true"><i style="width:<?= $rp ?>%"></i></div>
          <dl class="nt-dl">
            <div><dt><span class="nt-dot nt-dot--r"></span>Restauração</dt><dd><?= e($ntM($p['rest'])) ?></dd></div>
            <div><dt><span class="nt-dot nt-dot--m"></span>Montagem e manutenção</dt><dd><?= e($ntM($p['mont'])) ?></dd></div>
            <div class="nt-dl-tot"><dt>Total<small><?= e(number_format($p['qtd'], 0, ',', '.')) ?> × <?= e($ntM($p['unit'])) ?></small></dt><dd><?= e($ntM($p['tot'])) ?></dd></div>
          </dl>
          <details class="nt-more"><summary>Ver detalhes da peça</summary>
            <?php if ($p['desc']): ?><p><?= e($p['desc']) ?></p><?php endif; ?>
            <?php if ($p['tam']): ?><p><b>Tamanho:</b> <?= e($p['tam']) ?></p><?php endif; ?>
            <p><b>Estimativa do edital:</b> <?= e($ntM($p['eunit'])) ?> por unidade (<?= e($ntM($p['etot'])) ?> no total)</p>
            <p><b>No contrato:</b> itens <?= $ntCode($p['a']) ?> (restauração) e <?= $ntCode($p['b']) ?> (montagem e manutenção)</p>
          </details>
        </div>
      </li>
<?php endforeach; ?>
    </ul>
    <p class="nt-empty" id="nt-e" hidden>Nenhuma peça encontrada com essa busca.</p>
  </div>
</section>

<section class="sec im-sec nt-how" id="como-ler" aria-labelledby="nt-how">
  <div class="wrap">
    <div class="im-hd">
      <span class="im-eyb"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M180,232a12,12,0,0,1-12,12H88a12,12,0,0,1,0-24h80A12,12,0,0,1,180,232Zm40-128a91.51,91.51,0,0,1-35.17,72.35A12.26,12.26,0,0,0,180,186v2a20,20,0,0,1-20,20H96a20,20,0,0,1-20-20v-2a12,12,0,0,0-4.7-9.51A91.57,91.57,0,0,1,36,104.52C35.73,54.69,76,13.2,125.79,12A92,92,0,0,1,220,104Zm-24,0a68,68,0,0,0-69.65-68C89.56,36.88,59.8,67.55,60,104.38a67.71,67.71,0,0,0,26.1,53.19A35.87,35.87,0,0,1,100,184h56.1A36.13,36.13,0,0,1,170,157.49,67.68,67.68,0,0,0,196,104Zm-20.07-5.32a48.5,48.5,0,0,0-31.91-40,12,12,0,0,0-8,22.62,24.31,24.31,0,0,1,16.09,20,12,12,0,0,0,23.86-2.64Z"/></svg>Como ler estes dados</span>
      <h2 class="h2" id="nt-how">Entenda os números</h2>
    </div>
<?php if ($ntEx): ?>
    <div class="nt-ex">
      <div class="nt-ex-card">
        <img src="<?= B ?>/img/natal/<?= e($ntEx['foto']) ?>" alt="" width="120" height="120">
        <div>
          <span class="nt-ex-k">Exemplo</span>
          <h3><?= e($ntEx['nome']) ?></h3>
          <ol class="nt-ex-steps">
            <li><span>Item <?= $ntCode($ntEx['a']) ?> · restauração</span><b><?= e($ntM($ntEx['rest'])) ?></b></li>
            <li><span>Item <?= $ntCode($ntEx['b']) ?> · montagem e manutenção</span><b>+ <?= e($ntM($ntEx['mont'])) ?></b></li>
            <li class="is-sum"><span>Custo de cada soldado</span><b>= <?= e($ntM($ntEx['unit'])) ?></b></li>
            <li><span>Quantidade no contrato</span><b>× <?= (int) $ntEx['qtd'] ?></b></li>
            <li class="is-tot"><span>Total para os <?= (int) $ntEx['qtd'] ?> soldados</span><b>= <?= e($ntM($ntEx['tot'])) ?></b></li>
          </ol>
        </div>
      </div>
    </div>
<?php endif; ?>
    <ol class="nt-how-l">
      <li><span>1</span><div><h3>Cada peça aparece duas vezes no contrato</h3><p>Um item paga a <b>restauração</b> (reforma, limpeza e pintura). O outro paga o <b>transporte, a montagem, a manutenção durante o evento, a desmontagem</b> e a volta da peça ao galpão. Somando os dois, você tem o custo de cada unidade.</p></div></li>
      <li><span>2</span><div><h3>As peças já são da Prefeitura</h3><p>O edital descreve as peças como parte do acervo da Secretaria de Turismo. Elas foram compradas em 2021, 2022 e 2023; só as compras de 2022 e 2023 somam R$ 4,58 milhões (<a href="<?= B ?>/natal/?ano=2023#compra">veja as compras</a>). Os 144 itens são de serviço: o contrato não compra peças, paga para restaurar, instalar, manter e guardar as que já existem.</p></div></li>
      <li><span>3</span><div><h3>"Estimativa do edital" é o preço de referência</h3><p>Antes do pregão, a Prefeitura calculou quanto esperava pagar: <?= e($ntM($ntEst)) ?>. A empresa venceu com <?= e($ntM($ntTot)) ?>, cerca de <?= e(number_format($ntDesc * 100, 1, ',', '.')) ?>% a menos. O desconto foi parecido em quase todos os itens.</p></div></li>
      <li><span>4</span><div><h3>Valor contratado não é o mesmo que valor pago</h3><p>Os números desta página são os preços que a Prefeitura se comprometeu a pagar. O contrato foi publicado (extrato no Diário Oficial de 24/09/2026), mas até 17/12/2026 as medições e os pagamentos não estavam publicados. O valor pago depende do que for executado e medido.</p></div></li>
      <li><span>5</span><div><h3>Sem o local de cada peça, não dá para conferir na rua</h3><p>O contrato diz quantas unidades de cada peça devem ser montadas, mas não em qual praça. Se você conhece a decoração do seu bairro, compare com as quantidades daqui.</p></div></li>
      <li><span>6</span><div><h3>Fotos e descrições vêm do edital</h3><p>As imagens e os tamanhos são os do Apêndice A do edital, que descreve o acervo. Algumas peças não têm foto no documento. A foto é ilustrativa e pode não mostrar a peça exatamente como foi montada.</p></div></li>
    </ol>
    <div class="nt-split-leg">
      <p><span class="nt-dot nt-dot--r"></span>Restauração: <b><?= e($ntM($ntRest)) ?></b> no total</p>
      <p><span class="nt-dot nt-dot--m"></span>Montagem e manutenção: <b><?= e($ntM($ntMont)) ?></b> no total</p>
    </div>
  </div>
</section>

<section class="sec sec--mist im-sec" aria-labelledby="nt-tab">
  <div class="wrap">
    <div class="im-hd">
      <span class="im-eyb"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M216.49,79.52l-56-56A12,12,0,0,0,152,20H56A20,20,0,0,0,36,40V216a20,20,0,0,0,20,20H200a20,20,0,0,0,20-20V88A12,12,0,0,0,216.49,79.52ZM160,57l23,23H160ZM60,212V44h76V92a12,12,0,0,0,12,12h48V212Zm112-80a12,12,0,0,1-12,12H96a12,12,0,0,1,0-24h64A12,12,0,0,1,172,132Zm0,40a12,12,0,0,1-12,12H96a12,12,0,0,1,0-24h64A12,12,0,0,1,172,172Z"/></svg>Os 144 itens</span>
      <h2 class="h2" id="nt-tab">O contrato item por item, como no Diário Oficial</h2>
      <p class="lead">Para quem quer conferir linha a linha com o documento oficial.</p>
    </div>
    <details class="nt-table-w">
      <summary><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M228,128a12,12,0,0,1-12,12H116a12,12,0,0,1,0-24H216A12,12,0,0,1,228,128ZM116,76H216a12,12,0,0,0,0-24H116a12,12,0,0,0,0,24ZM216,180H116a12,12,0,0,0,0,24H216a12,12,0,0,0,0-24ZM44,59.31V104a12,12,0,0,0,24,0V40A12,12,0,0,0,50.64,29.27l-16,8a12,12,0,0,0,9.36,22Zm39.73,96.86a27.7,27.7,0,0,0-11.2-18.63A28.89,28.89,0,0,0,32.9,143a27.71,27.71,0,0,0-4.17,7.54,12,12,0,0,0,22.55,8.21,4,4,0,0,1,.58-1,4.78,4.78,0,0,1,6.5-.82,3.82,3.82,0,0,1,1.61,2.6,3.63,3.63,0,0,1-.77,2.77l-.13.17L30.39,200.82A12,12,0,0,0,40,220H72a12,12,0,0,0,0-24H64l14.28-19.11A27.48,27.48,0,0,0,83.73,156.17Z"/></svg>Abrir a tabela com os 144 itens</summary>
      <div class="nt-table-sc">
        <table class="nt-table">
          <thead><tr><th>Item</th><th>Peça</th><th>Serviço</th><th class="r">Qtd.</th><th class="r">Preço unitário</th><th class="r">Total</th><th class="r">Estimativa unit.</th></tr></thead>
          <tbody>
<?php foreach ($ntP as $p): foreach ([[$p['a'], 'Restauração', $p['rest'], $p['erest']], [$p['b'], 'Montagem e manutenção', $p['mont'], $p['emont']]] as [$it, $sv, $pu, $eu]): ?>
            <tr><td><?= $ntCode($it) ?></td><td><?= e($p['nome']) ?></td><td><?= e($sv) ?></td><td class="r"><?= e(number_format($p['qtd'], 0, ',', '.')) ?></td><td class="r"><?= e($ntM($pu)) ?></td><td class="r"><?= e($ntM(round($p['qtd'] * $pu, 2))) ?></td><td class="r"><?= e($ntM($eu)) ?></td></tr>
<?php endforeach; endforeach; ?>
          </tbody>
          <tfoot><tr><td colspan="5">Total contratado</td><td class="r"><?= e($ntM($ntTot)) ?></td><td class="r"></td></tr></tfoot>
        </table>
      </div>
    </details>
  </div>
</section>

<?php elseif ($ntAno === 2023): ?>
<section class="sec sec--mist im-sec" id="compra" aria-labelledby="nt-c23">
  <div class="wrap">
    <div class="im-hd">
      <span class="im-eyb"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M233.21,56.31A12,12,0,0,0,224,52H66L60.53,21.85A12,12,0,0,0,48.73,12H24a12,12,0,0,0,0,24H38.71L63.62,173a28,28,0,0,0,4.07,10.21A32,32,0,1,0,123,196h34a32,32,0,1,0,31-24H91.17a4,4,0,0,1-3.93-3.28L84.92,156H196.1a28,28,0,0,0,27.55-23l12.16-66.86A12,12,0,0,0,233.21,56.31ZM100,204a8,8,0,1,1-8-8A8,8,0,0,1,100,204Zm88,8a8,8,0,1,1,8-8A8,8,0,0,1,188,212Zm12-83.28A4,4,0,0,1,196.1,132H80.56L70.38,76H209.62Z"/></svg>A compra de 2023</span>
      <h2 class="h2" id="nt-c23">O que a Prefeitura comprou para o Natal de 2023</h2>
      <p class="lead">Pregão de compra de peças ornamentais natalinas, item por item, com o preço pago e a empresa que vendeu. Muitas dessas peças voltam todo ano nos contratos de restauração e montagem.</p>
    </div>
    <div class="nt-table-w nt-table-w--open">
      <div class="nt-table-sc">
        <table class="nt-table nt-table--c23">
          <thead><tr><th>Item</th><th>Peça</th><th class="r">Qtd.</th><th class="r">Preço unitário</th><th class="r">Total</th><th class="r">Estimativa do edital</th><th>Empresa</th></tr></thead>
          <tbody>
<?php $c23 = $ntC23; usort($c23, function ($x, $y) { return $y[4] <=> $x[4]; }); foreach ($c23 as $c): ?>
            <tr><td><?= $ntCode($c[0]) ?></td><td><?= e($c[1]) ?></td><td class="r"><?= e(number_format($c[2], 0, ',', '.')) ?></td><td class="r"><?= e($ntM($c[3])) ?></td><td class="r"><b><?= e($ntM($c[4])) ?></b></td><td class="r"><?= e($ntM($c[5])) ?></td><td><?= e($c[6]) ?></td></tr>
<?php endforeach; ?>
          </tbody>
          <tfoot><tr><td colspan="4">Total comprado</td><td class="r"><?= e($ntM($ntAnos[2023]['total'])) ?></td><td class="r"><?= e($ntM($ntC23e)) ?></td><td></td></tr></tfoot>
        </table>
      </div>
    </div>
    <ul class="nt-notes">
      <li><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M108,84a16,16,0,1,1,16,16A16,16,0,0,1,108,84Zm128,44A108,108,0,1,1,128,20,108.12,108.12,0,0,1,236,128Zm-24,0a84,84,0,1,0-84,84A84.09,84.09,0,0,0,212,128Zm-72,36.68V132a20,20,0,0,0-20-20,12,12,0,0,0-4,23.32V168a20,20,0,0,0,20,20,12,12,0,0,0,4-23.32Z"/></svg>Nos <?= count($ntMB) ?> itens vendidos pela Magic Box Decorações Temáticas (<?= e($ntM(array_sum(array_column($ntMB, 4)))) ?>), o preço contratado foi igual à estimativa do edital, centavo por centavo.</li>
      <li><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M108,84a16,16,0,1,1,16,16A16,16,0,0,1,108,84Zm128,44A108,108,0,1,1,128,20,108.12,108.12,0,0,1,236,128Zm-24,0a84,84,0,1,0-84,84A84.09,84.09,0,0,0,212,128Zm-72,36.68V132a20,20,0,0,0-20-20,12,12,0,0,0-4,23.32V168a20,20,0,0,0,20,20,12,12,0,0,0,4-23.32Z"/></svg><?= count($ntAnos[2023]['frustrados']) ?> itens previstos no edital não tiveram vencedor e não foram comprados: <?= e(implode(', ', array_map('mb_strtolower', $ntAnos[2023]['frustrados']))) ?>.</li>
    </ul>
    <h3 class="nt-ev-h">Antes de 2023: as outras compras de peças</h3>
    <ul class="nt-ev-l">
<?php foreach ($ntAnos[2023]['antes'] as [$ay, $apg, $av, $aemp, $afo, $alk]): ?>
      <li>
        <span class="nt-ev-k ev-deco">Compra de peças · <?= $ay ?></span>
        <div class="nt-ev-b">
          <h4>Peças ornamentais natalinas, <?= e($apg) ?></h4>
          <p><?= e($aemp) ?></p>
          <a href="<?= e($alk) ?>" target="_blank" rel="noopener"><?= e($afo) ?><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M228,104a12,12,0,0,1-24,0V69l-59.51,59.51a12,12,0,0,1-17-17L187,52H152a12,12,0,0,1,0-24h64a12,12,0,0,1,12,12Zm-44,24a12,12,0,0,0-12,12v64H52V84h64a12,12,0,0,0,0-24H48A20,20,0,0,0,28,80V208a20,20,0,0,0,20,20H176a20,20,0,0,0,20-20V140A12,12,0,0,0,184,128Z"/></svg></a>
        </div>
        <strong><?= e($ntM($av)) ?></strong>
      </li>
<?php endforeach; ?>
      <li class="nt-ev-tot"><span>Total em peças de 2021 a 2023</span><strong><?= e($ntM($ntAnos[2023]['total'] + array_sum(array_column($ntAnos[2023]['antes'], 2)))) ?></strong></li>
    </ul>
  </div>
</section>

<section class="sec im-sec nt-same" id="mesmas-pecas" aria-labelledby="nt-same">
  <div class="wrap">
    <div class="im-hd">
      <span class="im-eyb"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M228,48V96a12,12,0,0,1-12,12H168a12,12,0,0,1,0-24h19l-7.8-7.8a75.55,75.55,0,0,0-53.32-22.26h-.43A75.49,75.49,0,0,0,72.39,75.57,12,12,0,1,1,55.61,58.41a99.38,99.38,0,0,1,69.87-28.47H126A99.42,99.42,0,0,1,196.2,59.23L204,67V48a12,12,0,0,1,24,0ZM183.61,180.43a75.49,75.49,0,0,1-53.09,21.63h-.43A75.55,75.55,0,0,1,76.77,179.8L69,172H88a12,12,0,0,0,0-24H40a12,12,0,0,0-12,12v48a12,12,0,0,0,24,0V189l7.8,7.8A99.42,99.42,0,0,0,130,226.06h.56a99.38,99.38,0,0,0,69.87-28.47,12,12,0,0,0-16.78-17.16Z"/></svg>Compra x restauração</span>
      <h2 class="h2" id="nt-same">Peças compradas em 2023 e o que custam em 2026</h2>
      <p class="lead">Estas peças têm a mesma descrição e as mesmas medidas no edital da compra de 2023 e no contrato de 2026. Os valores são por unidade.</p>
    </div>
    <div class="nt-table-sc">
      <table class="nt-table nt-table--same">
        <thead><tr><th>Peça</th><th class="r">Preço de compra em 2023</th><th class="r">Restauração em 2026</th><th class="r">Montagem e manutenção em 2026</th><th class="r">Total em 2026</th><th class="r">2026 em relação à compra</th></tr></thead>
        <tbody>
<?php foreach ($ntSame as $m): $pc = $m['unit'] / $m['compra'] * 100; ?>
          <tr<?= $m['rest'] > $m['compra'] ? ' class="is-hi"' : '' ?>>
            <td><span class="nt-same-n"><?php if ($m['foto']): ?><img src="<?= B ?>/img/natal/<?= e($m['foto']) ?>" alt="" loading="lazy" width="40" height="40"><?php else: ?><span class="nt-same-ni"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M216,72H180.92c.39-.33.79-.65,1.17-1A29.53,29.53,0,0,0,192,49.57,32.62,32.62,0,0,0,158.44,16,29.53,29.53,0,0,0,137,25.91a54.94,54.94,0,0,0-9,14.48,54.94,54.94,0,0,0-9-14.48A29.53,29.53,0,0,0,97.56,16,32.62,32.62,0,0,0,64,49.57,29.53,29.53,0,0,0,73.91,71c.38.33.78.65,1.17,1H40A16,16,0,0,0,24,88v32a16,16,0,0,0,16,16v64a16,16,0,0,0,16,16H200a16,16,0,0,0,16-16V136a16,16,0,0,0,16-16V88A16,16,0,0,0,216,72ZM149,36.51a13.69,13.69,0,0,1,10-4.5h.49A16.62,16.62,0,0,1,176,49.08a13.69,13.69,0,0,1-4.5,10c-9.49,8.4-25.24,11.36-35,12.4C137.7,60.89,141,45.5,149,36.51Zm-64.09.36A16.63,16.63,0,0,1,96.59,32h.49a13.69,13.69,0,0,1,10,4.5c8.39,9.48,11.35,25.2,12.39,34.92-9.72-1-25.44-4-34.92-12.39a13.69,13.69,0,0,1-4.5-10A16.6,16.6,0,0,1,84.87,36.87ZM40,88h80v32H40Zm16,48h64v64H56Zm144,64H136V136h64Zm16-80H136V88h80v32Z"/></svg></span><?php endif; ?><b><?= e($m['nome']) ?></b></span></td>
            <td class="r"><?= e($ntM($m['compra'])) ?></td>
            <td class="r"><?= e($ntM($m['rest'])) ?></td>
            <td class="r"><?= e($ntM($m['mont'])) ?></td>
            <td class="r"><b><?= e($ntM($m['unit'])) ?></b></td>
            <td class="r"><span class="nt-pct"><i><em style="width:<?= min(100, round($pc / 2.5, 1)) ?>%"></em><u></u></i><?= e(number_format($pc, 0, ',', '.')) ?>%</span></td>
          </tr>
<?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <p class="nt-why-foot"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M108,84a16,16,0,1,1,16,16A16,16,0,0,1,108,84Zm128,44A108,108,0,1,1,128,20,108.12,108.12,0,0,1,236,128Zm-24,0a84,84,0,1,0-84,84A84.09,84.09,0,0,0,212,128Zm-72,36.68V132a20,20,0,0,0-20-20,12,12,0,0,0-4,23.32V168a20,20,0,0,0,20,20,12,12,0,0,0,4-23.32Z"/></svg>A última coluna compara o custo de 2026 (restauração mais montagem) com o preço pago na compra: 100% quer dizer que, em 2026, a peça custou o mesmo que custou nova (a linha fina na barra marca os 100%). Em destaque, as peças cuja restauração em 2026, sozinha, custa mais que o preço de compra. Os documentos não dizem se cada unidade de 2026 é a mesma comprada em 2023; a comparação é pela descrição e pelas medidas.</p>
  </div>
</section>

<?php else: ?>
<section class="sec sec--mist im-sec" aria-labelledby="nt-sv">
  <div class="wrap">
    <div class="im-hd">
      <span class="im-eyb"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M216.49,79.52l-56-56A12,12,0,0,0,152,20H56A20,20,0,0,0,36,40V216a20,20,0,0,0,20,20H200a20,20,0,0,0,20-20V88A12,12,0,0,0,216.49,79.52ZM160,57l23,23H160ZM60,212V44h76V92a12,12,0,0,0,12,12h48V212Zm112-80a12,12,0,0,1-12,12H96a12,12,0,0,1,0-24h64A12,12,0,0,1,172,132Zm0,40a12,12,0,0,1-12,12H96a12,12,0,0,1,0-24h64A12,12,0,0,1,172,172Z"/></svg>O contrato de <?= $ntAno ?></span>
      <h2 class="h2" id="nt-sv">Em <?= $ntAno ?>, o contrato não tinha preço por peça</h2>
      <p class="lead">O contrato foi dividido em 6 serviços, cada um valendo para toda a decoração. Por isso não dá para saber quanto custou cada peça. Em compensação, o edital dizia onde cada peça ia ficar.</p>
    </div>
    <div class="nt-table-w nt-table-w--open">
      <div class="nt-table-sc">
        <table class="nt-table nt-table--sv">
          <thead><tr><th>Item</th><th>Serviço</th><th class="r">Contratado</th><th class="r">Estimativa do edital</th></tr></thead>
          <tbody>
<?php foreach ($ntA['itens'] as $i => $it): ?>
            <tr><td><?= $ntCode($i + 1) ?></td><td><?= e($it[0]) ?></td><td class="r"><b><?= e($ntM($it[1])) ?></b></td><td class="r"><?= e($ntM($it[2])) ?></td></tr>
<?php endforeach; ?>
          </tbody>
          <tfoot><tr><td colspan="2">Total</td><td class="r"><?= e($ntM($ntA['total'])) ?></td><td class="r"><?= e($ntM($ntA['estimativa'])) ?></td></tr></tfoot>
        </table>
      </div>
    </div>
<?php if ($ntAno === 2025): ?>
    <p class="nt-why-foot"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M108,84a16,16,0,1,1,16,16A16,16,0,0,1,108,84Zm128,44A108,108,0,1,1,128,20,108.12,108.12,0,0,1,236,128Zm-24,0a84,84,0,1,0-84,84A84.09,84.09,0,0,0,212,128Zm-72,36.68V132a20,20,0,0,0-20-20,12,12,0,0,0-4,23.32V168a20,20,0,0,0,20,20,12,12,0,0,0,4-23.32Z"/></svg>Com a lista de locais deste ano, o gabinete foi às praças em 2025 e contou: dos 687 itens previstos, 465 estavam instalados.</p>
<?php endif; ?>
  </div>
</section>

<section class="sec im-sec" id="locais" aria-labelledby="nt-loc">
  <div class="wrap">
    <div class="im-hd">
      <span class="im-eyb"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M128,60a44,44,0,1,0,44,44A44.05,44.05,0,0,0,128,60Zm0,64a20,20,0,1,1,20-20A20,20,0,0,1,128,124Zm0-112a92.1,92.1,0,0,0-92,92c0,77.36,81.64,135.4,85.12,137.83a12,12,0,0,0,13.76,0,259,259,0,0,0,42.18-39C205.15,170.57,220,136.37,220,104A92.1,92.1,0,0,0,128,12Zm31.3,174.71A249.35,249.35,0,0,1,128,216.89a249.35,249.35,0,0,1-31.3-30.18C80,167.37,60,137.31,60,104a68,68,0,0,1,136,0C196,137.31,176,167.37,159.3,186.71Z"/></svg>Peças por local</span>
      <h2 class="h2" id="nt-loc">Onde cada peça ia ficar em <?= $ntAno ?></h2>
      <p class="lead">A lista do anexo "Projeto de instalação das peças" do edital, local por local, do jeito que está no documento. Em 2026, esse anexo não existe.</p>
    </div>
    <label class="nt-search nt-search--loc"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M232.49,215.51,185,168a92.12,92.12,0,1,0-17,17l47.53,47.54a12,12,0,0,0,17-17ZM44,112a68,68,0,1,1,68,68A68.07,68.07,0,0,1,44,112Z"/></svg><input type="search" id="nt-lq" placeholder="Buscar local ou peça (ex.: Lumiar, rena)" autocomplete="off"></label>
    <ul class="nt-locs" id="nt-locs">
<?php foreach ($ntA['locais'] as [$lc, $its]): ?>
      <li class="nt-loc" data-n="<?= e(mb_strtolower($lc . ' ' . implode(' ', $its))) ?>">
        <h3><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M128,60a44,44,0,1,0,44,44A44.05,44.05,0,0,0,128,60Zm0,64a20,20,0,1,1,20-20A20,20,0,0,1,128,124Zm0-112a92.1,92.1,0,0,0-92,92c0,77.36,81.64,135.4,85.12,137.83a12,12,0,0,0,13.76,0,259,259,0,0,0,42.18-39C205.15,170.57,220,136.37,220,104A92.1,92.1,0,0,0,128,12Zm31.3,174.71A249.35,249.35,0,0,1,128,216.89a249.35,249.35,0,0,1-31.3-30.18C80,167.37,60,137.31,60,104a68,68,0,0,1,136,0C196,137.31,176,167.37,159.3,186.71Z"/></svg><?= e($lc) ?></h3>
        <ul>
<?php foreach ($its as $it): $m = preg_match('/^([\d.]+)\s+(.*)$/u', $it, $mm); ?>
          <li><?php if ($m): ?><b><?= e($mm[1]) ?></b><span><?= e($mm[2]) ?></span><?php else: ?><b>·</b><span><?= e($it) ?></span><?php endif; ?></li>
<?php endforeach; ?>
        </ul>
      </li>
<?php endforeach; ?>
    </ul>
    <p class="nt-empty" id="nt-le" hidden>Nenhum local encontrado com essa busca.</p>
  </div>
</section>
<?php endif; ?>

<section class="sec im-sec nt-src" aria-labelledby="nt-src">
  <div class="wrap">
    <div class="im-hd">
      <span class="im-eyb"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M243.14,131.54l-32-80h0a12,12,0,0,0-13.73-7.25L140,57V40a12,12,0,0,0-24,0V62.37L53.4,76.29a12,12,0,0,0-8.54,7.25h0l0,0v0l-32,79.92A12,12,0,0,0,12,168c0,12.13,6.2,22.43,17.45,29A55,55,0,0,0,56,204a55,55,0,0,0,26.55-7C93.8,190.43,100,180.13,100,168a12,12,0,0,0-.86-4.46L72.38,96.65,116,87V204H104a12,12,0,0,0,0,24h48a12,12,0,0,0,0-24H140V81.63l40.42-9-23.56,58.9A12,12,0,0,0,156,136c0,12.13,6.2,22.43,17.45,29a53.78,53.78,0,0,0,53.1,0C237.8,158.43,244,148.13,244,136A12,12,0,0,0,243.14,131.54ZM56,180c-3.71,0-18-1.87-19.81-10.18L56,120.31l19.81,49.51C74,178.13,59.71,180,56,180Zm144-32c-3.71,0-18-1.87-19.81-10.18L200,88.31l19.81,49.51C218,146.13,203.71,148,200,148Z"/></svg>Fontes</span>
      <h2 class="h2" id="nt-src">De onde vêm os números</h2>
      <p class="lead">Todos os valores foram conferidos item por item com os documentos oficiais da Prefeitura e do Diário Oficial. Os documentos dos outros contratos do evento estão linkados na lista de cada ano, em "Quanto custou o Encanto de Natal inteiro".</p>
    </div>
    <ul class="nt-src-l">
<?php foreach (array_merge([$ntAno], array_values(array_diff([2026, 2025, 2024, 2023], [$ntAno]))) as $y): $sy = $ntAnos[$y]; ?>
      <?php if ($sy['link_do']): ?><li><a href="<?= e($sy['link_do']) ?>" target="_blank" rel="noopener"><b><?= $y === 2023 ? 'Homologação da compra das peças' : 'Termo de Adjudicação e Homologação da decoração' ?> · Natal <?= $y ?></b><span><?= e($sy['do']) ?>. <?= $y === 2023 ? 'Total comprado de ' . e($ntM($sy['total'])) . ', com 9 empresas' : 'Valor contratado de ' . e($ntM($sy['total'])) . ' com a ' . e($sy['empresa']) ?>.</span><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M228,104a12,12,0,0,1-24,0V69l-59.51,59.51a12,12,0,0,1-17-17L187,52H152a12,12,0,0,1,0-24h64a12,12,0,0,1,12,12Zm-44,24a12,12,0,0,0-12,12v64H52V84h64a12,12,0,0,0,0-24H48A20,20,0,0,0,28,80V208a20,20,0,0,0,20,20H176a20,20,0,0,0,20-20V140A12,12,0,0,0,184,128Z"/></svg></a></li><?php endif; ?>
      <li><a href="<?= e($sy['link_pregao']) ?>" target="_blank" rel="noopener"><b><?= e($sy['pregao']) ?> · Natal <?= $y ?></b><span>Edital e anexos (planilha orçamentária, termo de referência e apêndices).</span><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M228,104a12,12,0,0,1-24,0V69l-59.51,59.51a12,12,0,0,1-17-17L187,52H152a12,12,0,0,1,0-24h64a12,12,0,0,1,12,12Zm-44,24a12,12,0,0,0-12,12v64H52V84h64a12,12,0,0,0,0-24H48A20,20,0,0,0,28,80V208a20,20,0,0,0,20,20H176a20,20,0,0,0,20-20V140A12,12,0,0,0,184,128Z"/></svg></a></li>
<?php endforeach; ?>
    </ul>
    <div class="nt-share">
      <p>Ajude mais gente a ver para onde vai o dinheiro do Natal.</p>
      <a class="btn btn--orange" href="<?= e($ntShare) ?>" target="_blank" rel="noopener">Compartilhar no WhatsApp<span class="btn-i"><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M187.3,159.06A36.09,36.09,0,0,1,152,188a84.09,84.09,0,0,1-84-84A36.09,36.09,0,0,1,96.94,68.7,12,12,0,0,1,110,75.1l11.48,23a12,12,0,0,1-.75,12l-8.52,12.78a44.56,44.56,0,0,0,20.91,20.91l12.78-8.52a12,12,0,0,1,12-.75l23,11.48A12,12,0,0,1,187.3,159.06ZM236,128A108,108,0,0,1,78.77,224.15L46.34,235A20,20,0,0,1,21,209.66l10.81-32.43A108,108,0,1,1,236,128Zm-24,0A84,84,0,1,0,55.27,170.06a12,12,0,0,1,1,9.81l-9.93,29.79,29.79-9.93a12.1,12.1,0,0,1,3.8-.62,12,12,0,0,1,6,1.62A84,84,0,0,0,212,128Z"/></svg><svg class="ic" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M187.3,159.06A36.09,36.09,0,0,1,152,188a84.09,84.09,0,0,1-84-84A36.09,36.09,0,0,1,96.94,68.7,12,12,0,0,1,110,75.1l11.48,23a12,12,0,0,1-.75,12l-8.52,12.78a44.56,44.56,0,0,0,20.91,20.91l12.78-8.52a12,12,0,0,1,12-.75l23,11.48A12,12,0,0,1,187.3,159.06ZM236,128A108,108,0,0,1,78.77,224.15L46.34,235A20,20,0,0,1,21,209.66l10.81-32.43A108,108,0,1,1,236,128Zm-24,0A84,84,0,1,0,55.27,170.06a12,12,0,0,1,1,9.81l-9.93,29.79,29.79-9.93a12.1,12.1,0,0,1,3.8-.62,12,12,0,0,1,6,1.62A84,84,0,0,0,212,128Z"/></svg></span></a>
    </div>
    <p class="nt-upd">Dados conferidos em 17/12/2026.</p>
  </div>
</section>
</main>
<script>
(function () {
  var yb = document.getElementById('nt-ybar'), hs = document.querySelector('.nt-ysel');
  if (yb && hs && 'IntersectionObserver' in window) {
    yb.hidden = false;
    new IntersectionObserver(function (en) { yb.classList.toggle('is-on', !en[0].isIntersecting && en[0].boundingClientRect.top < 0); }).observe(hs);
  }
  var lq = document.getElementById('nt-lq');
  if (lq) {
    var fl = function (s) { return (s || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, ''); };
    var ls = [].slice.call(document.querySelectorAll('.nt-loc'));
    lq.addEventListener('input', function () {
      var q = fl(lq.value.trim()), n = 0;
      ls.forEach(function (el) { var ok = !q || fl(el.dataset.n).indexOf(q) > -1; el.hidden = !ok; if (ok) n++; });
      document.getElementById('nt-le').hidden = n > 0;
    });
  }
  var g = document.getElementById('nt-grid'); if (!g) return;
  var cards = [].slice.call(g.children), q = document.getElementById('nt-q'), o = document.getElementById('nt-o'),
      c = document.getElementById('nt-c'), em = document.getElementById('nt-e'), t = '';
  var fold = function (s) { return (s || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, ''); };
  var fmt = function (v) { return 'R$ ' + v.toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); };
  var run = function () {
    var k = o.value, s = fold(q.value.trim()), n = 0, sum = 0;
    cards.sort(function (a, b) { return k === 'a' ? (+a.dataset.a - +b.dataset.a) : (+b.dataset[k] - +a.dataset[k]); });
    cards.forEach(function (el) {
      var ok = (!t || el.dataset.t === t) && (!s || fold(el.dataset.n).indexOf(s) > -1);
      el.hidden = !ok; if (ok) { n++; sum += +el.dataset.tot; }
      g.appendChild(el);
    });
    c.textContent = n + (n === 1 ? ' peça' : ' peças') + ' · ' + fmt(sum) + ' no total';
    em.hidden = n > 0;
  };
  document.querySelectorAll('.nt-fil .ob-f').forEach(function (b) {
    b.addEventListener('click', function () {
      document.querySelectorAll('.nt-fil .ob-f').forEach(function (x) { x.classList.toggle('is-on', x === b); });
      t = b.dataset.t; run();
    });
  });
  q.addEventListener('input', run); o.addEventListener('change', run);
  run();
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
