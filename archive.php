<?php get_header(); ?>

  <main class="container">
    <div class="breadcrumb"><a href="<?php echo home_url(); ?>">Home</a> <span>›</span> <span>Lookbook</span></div>

    <h2 class="section-title">Lookbook</h2>
    <p class="muted" style="margin-top:0">Archivio post (demo): immagini in evidenza + pagine singole.</p>

    <div class="grid" aria-label="Elenco post">
     <?php if (have_posts()): ?>

          <?php 
          while ( have_posts() ) : the_post(); 
            get_template_part('partials/lookbook');
          endwhile; 
          ?>
      <?php else : ?>
        <p>Nessun articolo pubblicato.</p>
      <?php endif; ?>
    </div>
  </main>

<?php get_footer(); ?>