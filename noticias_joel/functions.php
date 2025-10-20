<?php
function noticias_joel_setup() {
  register_nav_menus(array(
    'menu_principal' => 'Menú Principal',
    'menu_redes' => 'Menú Redes Sociales',
    'menu_legales' => 'Menú Enlaces Legales'
  ));
  add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'noticias_joel_setup');

function noticias_joel_estilos() {
  wp_enqueue_style('estilo-principal', get_stylesheet_uri());
}
add_action('wp_enqueue_scripts', 'noticias_joel_estilos');

function noticias_joel_social_menu_fallback() {
  ?>
  <ul class="menu social-menu">
    <li><a href="https://facebook.com/" target="_blank" rel="noopener">Facebook</a></li>
    <li><a href="https://twitter.com/" target="_blank" rel="noopener">Twitter</a></li>
    <li><a href="https://instagram.com/" target="_blank" rel="noopener">Instagram</a></li>
  </ul>
  <?php
}

function noticias_joel_legal_menu_fallback() {
  ?>
  <ul class="menu legal-menu">
    <li><a href="https://es.wikipedia.org/wiki/Pol%C3%ADtica_de_privacidad" target="_blank" rel="noopener">Política de privacidad</a></li>
    <li><a href="https://www.boe.es/buscar/pdf/2018/BOE-A-2018-16673-consolidado.pdf" target="_blank" rel="noopener">Ley orgánica de protección de datos</a></li>
  </ul>
  <?php
}
?>
