<?php get_header(); ?>

  <main class="container">
    <div class="breadcrumb"><a href="<?php echo home_url(); ?>">Home</a> <span>›</span> <span>Contatti</span></div>

    <h2 class="section-title">Contatti</h2>
    <p class="muted" style="margin-top:0">Sito statico: il form usa <em>mailto</em>.</p>

    <div class="split">
      <section class="panel">
        <h3 style="margin:0 0 8px">Collab</h3>
        <div class="meta-line" style="margin-top:12px">
          <a class="chip" href="mailto:collab@alessiar.test?subject=Collab%20request">✉️ collab@alessiar.test</a>
          <span class="chip">📸 photo</span>
          <span class="chip">🎬 reels</span>
        </div>

        <hr class="sep" />

        <form class="form" action="mailto:collab@alessiar.test" method="post" enctype="text/plain">
          <div>
            <label for="nome">Nome</label>
            <input id="nome" name="Nome" placeholder="Es. Brand / PR" />
          </div>
          <div>
            <label for="tema">Richiesta</label>
            <input id="tema" name="Richiesta" placeholder="Es. gifting / campagne / UGC" />
          </div>
          <div>
            <label for="messaggio">Messaggio</label>
            <textarea id="messaggio" name="Messaggio" placeholder="Scrivi qui..."></textarea>
          </div>
          <button class="btn primary" type="submit">Apri email →</button>
        </form>
      </section>

      <aside class="panel">
        <h3 style="margin:0 0 8px">Info</h3>
        <p class="muted" style="margin-top:0">
          Base: Roma (demo) · Disponibile per travel e shooting (demo).<br/>
          IG: @alessiar.style
        </p>
        <hr class="sep" />
        <div class="pill">Nota</div>
        <p class="muted" style="margin-top:10px">Per richieste urgenti, scrivi con oggetto chiaro e tempistiche.</p>
      </aside>
    </div>
  </main>

<?php get_footer(); ?>