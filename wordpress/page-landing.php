<?php
/**
 * Template Name: MarketingTeraz — Landing
 *
 * Szablon strony dla WordPressa. Skopiuj ten plik do katalogu aktywnego
 * motywu (np. wp-content/themes/twoj-motyw/page-landing.php), a następnie
 * w panelu WordPressa utwórz nową stronę i w sekcji "Atrybuty strony"
 * wybierz szablon "MarketingTeraz — Landing".
 *
 * Pliki CSS/JS/obrazki wgraj do katalogu motywu w folderze:
 *   wp-content/themes/twoj-motyw/assets/
 * (struktura identyczna jak w repozytorium: assets/css, assets/js, assets/images)
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

// Wczytaj czcionki i style tylko na tej stronie
add_action( 'wp_enqueue_scripts', function () {
    if ( is_page_template( 'page-landing.php' ) ) {
        wp_enqueue_style(
            'mt-google-fonts',
            'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Caveat:wght@500;600;700&display=swap',
            array(),
            null
        );
        wp_enqueue_style(
            'mt-landing',
            get_stylesheet_directory_uri() . '/assets/css/style.css',
            array(),
            '1.0.0'
        );
        wp_enqueue_script(
            'mt-landing',
            get_stylesheet_directory_uri() . '/assets/js/main.js',
            array(),
            '1.0.0',
            true
        );
    }
}, 20 );

get_header();

// Bazowy URL do zasobów motywu
$assets = get_stylesheet_directory_uri() . '/assets';
?>

<main id="mt-landing">

  <!-- HERO -->
  <section class="hero" id="home">
    <div class="container">
      <div class="grid">
        <div class="hero-copy">
          <span class="eyebrow">Agencja marketingowa</span>
          <h1>Marketing,<br/>który działa <span class="accent">teraz.</span></h1>
          <p class="lead">Pomagamy firmom rosnąć dzięki skutecznym strategiom marketingowym, które przyniosą realne efekty.</p>
          <div class="hero-ctas">
            <a href="#kontakt" class="btn btn-primary btn-arrow">Bezpłatna konsultacja</a>
            <a href="#case-studies" class="btn btn-ghost">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
              Zobacz, jak działamy
            </a>
          </div>
          <div class="hero-features">
            <div class="feature">
              <div class="icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.5" fill="currentColor"/></svg></div>
              <div><h4>Skuteczne strategie</h4><p>Plany dopasowane do Twojego biznesu</p></div>
            </div>
            <div class="feature">
              <div class="icon green"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 17l6-6 4 4 8-8"/><path d="M14 7h7v7"/></svg></div>
              <div><h4>Wymierne efekty</h4><p>Skupiamy się na wynikach, które mają znaczenie</p></div>
            </div>
            <div class="feature">
              <div class="icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="8" cy="8" r="3"/><circle cx="17" cy="10" r="2.5"/><path d="M2 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/><path d="M14 20c0-2.5 1.8-4.5 4-4.5s4 2 4 4.5"/></svg></div>
              <div><h4>Zespół ekspertów</h4><p>Doświadczenie, kreatywność i zaangażowanie</p></div>
            </div>
          </div>
        </div>
        <div class="hero-visual">
          <div class="hero-blob small"></div>
          <div class="hero-dots"></div>
          <div class="hero-photo">
            <div class="hero-blob"></div>
            <?php
              // Podstaw tu swoje zdjęcie z biblioteki mediów lub pole ACF:
              // echo '<img src="'.esc_url( get_field('hero_image') ).'" alt="">';
            ?>
          </div>
          <div class="hero-badge top-left">
            <div class="badge-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M3 17l6-6 4 4 8-8"/></svg></div>
            <div><div class="label">Wzrost ruchu</div><div class="value">+240%</div></div>
          </div>
          <div class="hero-badge bottom-right">
            <div class="badge-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 2 L15 9 22 10 17 15 18 22 12 18 6 22 7 15 2 10 9 9 Z"/></svg></div>
            <div><div class="label">Leady</div><div class="value">+180%</div></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- USŁUGI -->
  <section class="services" id="uslugi">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">Nasze usługi</span>
        <h2>Kompleksowy marketing dla Twojej firmy</h2>
        <p>Od strategii po realizację — wszystko, czego potrzebujesz w jednym miejscu.</p>
      </div>
      <div class="cards">
        <?php
        $services = array(
          array('Strategia marketingowa', 'Tworzymy strategie, które przekładają się na realne wyniki.'),
          array('SEO / Pozycjonowanie',   'Zwiększamy widoczność Twojej strony w Google.'),
          array('Social Media',           'Budujemy zaangażowanie i społeczności wokół marek.'),
          array('Kampanie reklamowe',     'Skuteczne kampanie, które przynoszą klientów.'),
          array('Analityka i raportowanie','Mierzymy, analizujemy i optymalizujemy działania.'),
        );
        foreach ( $services as $s ) :
        ?>
          <div class="service-card">
            <div class="ic">
              <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="1.5" fill="currentColor"/></svg>
            </div>
            <h3><?php echo esc_html( $s[0] ); ?></h3>
            <p><?php echo esc_html( $s[1] ); ?></p>
            <a href="#" class="more">Dowiedz się więcej →</a>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- CASE STUDIES -->
  <section class="case-studies" id="case-studies">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">Case studies</span>
        <h2>Zobacz, jakie wyniki osiągamy<br/><span class="script">dla naszych klientów</span></h2>
        <p>Realne liczby. Realne biznesy. Realne efekty.</p>
      </div>

      <div class="case-cards">
        <?php
        $cases = array(
          array(
            'tag' => 'E-commerce',
            'title' => 'Sklep z akcesoriami premium',
            'desc' => 'Kompleksowe działania reklamowe w Meta Ads i Google Ads oraz optymalizacja sklepu.',
            'stats' => array(array('+320%','wzrost przychodu',false),array('-28%','niższy CPA',true),array('2,5x','więcej transakcji',false)),
          ),
          array(
            'tag' => 'Usługi',
            'title' => 'Firma usługowa (B2B)',
            'desc' => 'Strategia leadowa w Google Ads, nowa strona i automatyzacja procesu sprzedaży.',
            'stats' => array(array('+180%','więcej zapytań',false),array('-42%','niższy koszt leada',true),array('65%','wzrost konwersji',false)),
          ),
          array(
            'tag' => 'B2B',
            'title' => 'Producent rozwiązań przemysłowych',
            'desc' => 'Działania SEO, content marketing i kampanie lead generation w LinkedIn Ads.',
            'stats' => array(array('+230%','ruch organiczny',false),array('3x','więcej leadów z LinkedIn',false),array('+75%','wzrost widoczności',true)),
          ),
        );
        foreach ( $cases as $c ) : ?>
          <article class="case-card">
            <div class="case-card-top">
              <div class="ic"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="8"/></svg></div>
              <span class="case-tag"><?php echo esc_html( $c['tag'] ); ?></span>
            </div>
            <h3><?php echo esc_html( $c['title'] ); ?></h3>
            <p><?php echo esc_html( $c['desc'] ); ?></p>
            <div class="case-stats">
              <?php foreach ( $c['stats'] as $st ) : ?>
                <div class="stat">
                  <div class="s-ic"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M3 17l6-6 4 4 8-8"/></svg></div>
                  <div class="v <?php echo $st[2] ? 'green' : ''; ?>"><?php echo esc_html( $st[0] ); ?></div>
                  <div class="l"><?php echo esc_html( $st[1] ); ?></div>
                </div>
              <?php endforeach; ?>
            </div>
            <a href="#" class="view-more">Zobacz szczegóły →</a>
          </article>
        <?php endforeach; ?>
      </div>

      <div class="cta-banner" id="kontakt">
        <div class="cta-logo">
          <svg viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
            <path d="M20 44 C20 36 22 28 30 28 C34 28 36 32 36 36 L36 44 M36 36 C36 32 40 28 44 28 C50 28 52 34 52 42 L52 44" stroke="#fff" stroke-width="5" fill="none" stroke-linecap="round"/>
          </svg>
        </div>
        <div><h3>Chcesz podobne wyniki<br/>dla <span class="underline-green">swojego biznesu?</span></h3></div>
        <p class="cta-sub">Porozmawiajmy o Twoich celach i sprawdźmy, jak możemy Ci pomóc.</p>
        <div>
          <a href="mailto:<?php echo antispambot( get_option('admin_email') ); ?>" class="btn btn-primary btn-arrow">Umów bezpłatną konsultację</a>
          <div class="free-note">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2.5"><circle cx="12" cy="12" r="9"/><path d="M8 12l3 3 5-6"/></svg>
            Bezpłatnie i bez zobowiązań
          </div>
        </div>
      </div>
    </div>
  </section>

</main>

<?php get_footer(); ?>
