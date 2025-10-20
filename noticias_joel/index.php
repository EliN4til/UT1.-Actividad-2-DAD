<!DOCTYPE html>
<html>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php bloginfo('name'); ?></title>
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

  <!-- HEADER -->
  <header>
    <div class="container">
      <div class="logo">
        <a href="<?php echo home_url(); ?>">
          <img src="<?php echo get_template_directory_uri(); ?>/images/logo.png" alt="Logo">
        </a>
      </div>

      <nav>
        <?php
          wp_nav_menu(array(
            'theme_location' => 'menu_principal',
            'container' => false
          ));
        ?>
      </nav>
    </div>
  </header>

  <!-- CONTENIDO PRINCIPAL -->
  <main class="container">
    <h1>Últimas Noticias</h1>
    <?php
    if ( have_posts() ) {
      echo '<div class="posts">';
      while ( have_posts() ) {
        the_post(); ?>
        <article class="post">
          <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
          <p class="meta"><?php the_time('d/m/Y'); ?> - <?php the_author(); ?></p>
          <?php if ( has_post_thumbnail() ) { the_post_thumbnail('medium'); } ?>
          <p><?php the_excerpt(); ?></p>
        </article>
      <?php }
      echo '</div>'; // .posts
    } else {
      echo "<p>No hay noticias publicadas todavía.</p>";
    }
    ?>
  </main>

  <!-- FOOTER -->
  <footer>
    <div class="container footer">
      <div>
        <h3>Redes Sociales</h3>
        <?php
          wp_nav_menu(array(
            'theme_location' => 'menu_redes',
            'container' => false,
            'fallback_cb' => 'noticias_joel_social_menu_fallback'
          ));
        ?>
      </div>

      <div>
        <h3>Enlaces Legales</h3>
        <?php
          wp_nav_menu(array(
            'theme_location' => 'menu_legales',
            'container' => false,
            'fallback_cb' => 'noticias_joel_legal_menu_fallback'
          ));
        ?>
      </div>
    </div>

    <p class="copy">&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?></p>
  </footer>

  <?php wp_footer(); ?>
</body>
</html>