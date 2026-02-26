 <a class="card"  aria-label="<?php the_title(); ?>">
  <div class="feature">
    <?php the_post_thumbnail(); ?>
    <div class="tag">
    <?php $cats = get_the_category();
    if ( $cats ) : ?>
    📸 <?php echo esc_html( $cats[0]->name ); ?>
    <?php endif; ?>
    </div>
    <div class="date">★ </div>
  </div>
  <div class="pad">
    <h3><?php the_title(); ?></h3>
    <?php echo esc_html( wp_trim_words( get_the_excerpt(), 25 ) ); ?>
    <div class="meta-line">
      <span class="chip">#ootd</span>
      <span class="chip">reels</span>
    </div>
  </div>
</a>