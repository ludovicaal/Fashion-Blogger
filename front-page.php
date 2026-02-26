<?php get_header(); ?>

  <section class="hero" aria-label="Hero">
    <div class="container hero-grid">
      <div class="hero-copy">
        <div class="kicker"><span class="dot" aria-hidden="true"></span> style diaries · reels · collabs</div>
        <h1>Outfit editoriali, dettagli curati, note di stile.</h1>
        <p class="lead">
          Benvenutə nel mio fashion diary (demo): lookbook, guide e post ispirazionali.
          Struttura perfetta per esercitazione WordPress: archive blog + single, pagina lookbook, media kit.
        </p>
        <div class="actions">
          <a class="btn primary" href="<?php echo get_permalink(get_page_by_path('lookbook')); ?>">Apri lookbook</a>
          <a class="btn" href="<?php echo get_permalink(get_page_by_path('blog')); ?>">Leggi il blog</a>
          <a class="btn" href="<?php echo get_permalink(get_page_by_path('media-kit')); ?>">Media kit</a>
        </div>
      </div>

      <aside class="hero-media" aria-label="Immagine hero e highlights">
        <div class="img">
          <?php the_post_thumbnail(); ?>
        </div>
        <div class="meta">
          <div class="pill">Highlights</div>
          <div>✨ capsule wardrobe & styling</div>
          <div>📸 #ootd & reels (demo)</div>
          <div>💄 beauty notes</div>
        </div>
      </aside>
    </div>
  </section>

  <main class="container">
    <h2 class="section-title">Ultimi post</h2>
    <p class="muted" style="margin-top:0">Idee pratiche + ispirazione “wearable”.</p>
    <div class="grid" aria-label="Ultimi post">
    <?php
      $query = new WP_Query( ['posts_per_page' => 3 ] );
      ?>

      <?php if ( $query->have_posts() ) : ?>
          <?php 
          while ( $query->have_posts() ): $query->the_post(); 
             get_template_part('partials/post');
          endwhile; 
          ?>
      <?php else : ?>
        <p>Nessun articolo pubblicato.</p>
      <?php endif; ?>
    </div>
    <div style="margin-top:16px">
      <a class="btn" href="<?php echo get_permalink(get_page_by_path('blog')); ?>">Vai al blog →</a>
    </div>

    <h2 class="section-title">Lookbook</h2>
    <p class="muted" style="margin-top:0">Mini gallery demo (ottima per WP: CPT “look”).</p>
    <div class="grid" aria-label="Lookbook preview">
      <div class="card" aria-label="Lookbook 01">
  <div class="feature">
    <img src="assets/lookbook/look-1.svg" alt="Lookbook 01" />
    <div class="tag">📸 Look</div>
    <div class="date">★</div>
  </div>
  <div class="pad">
    <h3>Lookbook 01</h3>
    <p class="muted">Cream + gold accents (demo)</p>
    <div class="meta-line">
      <span class="chip">#ootd</span>
      <span class="chip">reels</span>
    </div>
  </div>
</div>
<div class="card" aria-label="Lookbook 02">
  <div class="feature">
    <img src="assets/lookbook/look-2.svg" alt="Lookbook 02" />
    <div class="tag">📸 Look</div>
    <div class="date">★</div>
  </div>
  <div class="pad">
    <h3>Lookbook 02</h3>
    <p class="muted">Street layers (demo)</p>
    <div class="meta-line">
      <span class="chip">#ootd</span>
      <span class="chip">reels</span>
    </div>
  </div>
</div>
<div class="card" aria-label="Lookbook 03">
  <div class="feature">
    <img src="assets/lookbook/look-3.svg" alt="Lookbook 03" />
    <div class="tag">📸 Look</div>
    <div class="date">★</div>
  </div>
  <div class="pad">
    <h3>Lookbook 03</h3>
    <p class="muted">Evening minimal (demo)</p>
    <div class="meta-line">
      <span class="chip">#ootd</span>
      <span class="chip">reels</span>
    </div>
  </div>
</div>
    </div>
  </main>

<?php get_footer(); ?>