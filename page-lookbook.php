<?php get_header(); ?>

  <main class="container">
    <div class="breadcrumb"><a href="<?php echo home_url(); ?>">Home</a> <span>›</span> <span>Lookbook</span></div>

    <h2 class="section-title">Lookbook</h2>
    <p class="muted" style="margin-top:0">Gallery demo. In WordPress: CPT “look” + tassonomie (stagione, palette).</p>

    <div class="grid" aria-label="Lookbook">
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

    <div class="callout" style="margin-top:16px">
      Tip: collega ogni look a un post “shopping list” o “how to style”.
    </div>
  </main>

<?php get_footer(); ?>