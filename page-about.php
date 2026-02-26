<?php get_header(); ?>
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

  <main class="container">
    <div class="breadcrumb"><a href="<?php echo home_url(); ?>">Home</a> <span></span> <span><?php the_title(); ?></span></div>

    <h2 class="section-title"><?php the_title(); ?></h2>

    <div class="split">
      <section class="panel">
        <div class="kicker"><span class="dot" aria-hidden="true"></span> (Sito demo per esercitazione)</div>
        <h1 style="margin-top:14px">Alessia R.</h1>
        <p class="muted">
          Fashion creator con focus su capsule wardrobe, pezzi timeless e styling “editoriale” ma portabile.
          Creo contenuti (foto, reels, guide) e racconto outfit con dettagli su fit, tessuti e abbinamenti.
        </p>
        <p class="muted">
          Questo sito è pensato per essere trasformato in tema WordPress (metodo classico): page + archive + single.
        </p>
        <div class="actions" style="margin-top:12px">
          <a class="btn primary" href="<?php echo get_permalink(get_page_by_path('media-kit')); ?>">Media kit</a>
          <a class="btn" href="<?php echo get_permalink(get_page_by_path('contatti')); ?>">Contatti</a>
        </div>
      </section>

      <aside class="panel">
        <h3 style="margin:0 0 10px">Contenuti</h3>
        <ul class="muted" style="margin:0; padding-left:18px; display:grid; gap:8px">
          <li>Outfit reels + foto editoriali</li>
          <li>Capsule e guide di styling</li>
          <li>Beauty notes e travel outfits</li>
          <li>Collab e UGC (demo)</li>
        </ul>
        <hr class="sep" />
        <div class="pill">IG (demo)</div>
        <p class="muted" style="margin-top:10px">@alessiar.style</p>
      </aside>
    </div>
  </main> 
  <?php endwhile; endif ?>

<?php get_footer(); ?>