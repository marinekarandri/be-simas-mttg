<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>MTTG</title>

  <!-- Bootstrap CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
    crossorigin="anonymous"
  />

  <!-- Kustom CSS (opsional) -->
  <!-- <link href="{{ asset('css/home.css') }}" rel="stylesheet"/> -->

  <style>
    :root{
      --bg: #f6f7fb;
      --text: #0f172a; /* slate-900 */
      --muted: #6b7280; /* gray-500 */
      --primary: #ef4444; /* red-500 */
      --primary-600: #dc2626;
      --card: #ffffff;
      --ring: rgba(239,68,68,.25);
      --shadow: 0 10px 25px rgba(2,6,23,.08);
      --radius: 16px;
    }
    *{box-sizing:border-box}
    html,body{height:100%}
    body{
      margin:0;
      font-family:'Poppins',system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,'Helvetica Neue',Arial,'Noto Sans',sans-serif;
      color:var(--text);
      background:var(--bg);
      -webkit-font-smoothing:antialiased; -moz-osx-font-smoothing:grayscale;
    }

    /* Container */
    .container{max-width:1200px;margin:0 auto;padding:24px}

    /* ====== LOGO KIRI ATAS (TERPISAH DARI NAVBAR) ====== */
    .logo-left{
      position: fixed;   /* selalu di pojok kiri */
      top: 30px;
      left: 75px;
      z-index: 50;

      display: flex;
      align-items: center;
      gap: 10px;

      background: var(--card, #fff);
      border-radius: 9999px;
      padding: 8px 14px;
      box-shadow: var(--shadow, 0 10px 30px rgba(15, 23, 42, .08));
    }
    .logo-left img{ height: 28px; width: 28px; }
    .logo-left .title{ font-weight: 700; color: #0f172a; }

    /* ====== NAVBAR ====== */
    .nav{
      position: sticky;
      top: 12px;
      z-index: 40;
      margin-left: auto;
      margin-right: 24px;
      width: clamp(640px, 55vw, 920px);
    }

    .nav-inner{
      position: relative;
      display: flex;
      align-items: center;
      justify-content: space-between;
      background: var(--card, #fff);
      border-radius: 9999px;
      padding: 10px 14px;
      box-shadow: var(--shadow, 0 10px 30px rgba(15, 23, 42, .08));
      gap: 16px;
    }

    /* MENU LIST */
    .nav ul{
      display: flex;
      gap: clamp(12px, 2vw, 24px);
      list-style: none;
      padding: 0;
      margin: 0;
      flex: 1 1 auto;
      min-width: 0;
      white-space: nowrap;
    }

    .nav a{
      color: #0f172a;
      text-decoration: none;
      font-weight: 600;
      opacity: .85;
      font-size: 14px;
    }
    .nav a:hover{ opacity: 1; }
    .nav a.active{ color: var(--primary, #ef4444); }

    /* LOGIN BUTTON */
    .login{
      background: var(--primary, #ef4444);
      color: #fff;
      border: none;
      font-weight: 700;
      padding: 10px 18px;
      border-radius: 9999px;
      cursor: pointer;
      box-shadow: 0 8px 22px rgba(239,68,68,.25);
      flex: 0 0 auto;
    }
    .login:active{ transform: translateY(1px); }

    /* ====== HAMBURGER BUTTON (hidden on desktop) ====== */
    .hamburger{
      display: none; /* tampilkan hanya di mobile */
      align-items: center;
      justify-content: center;
      width: 42px; height: 42px;
      border-radius: 9999px;
      border: 1px solid rgba(2,6,23,.08);
      background: #fff;
      cursor: pointer;
    }
    .hamburger svg{ width: 22px; height:22px; }
    .hamburger .icon-close{ display: none; }

    /* ====== HERO ====== */
    .hero{margin-top:16px}
    .hero-card{
      position:relative; overflow:hidden; border-radius:22px; min-height:420px;
      background:#0b1020; box-shadow:var(--shadow);
    }
    .hero-media{position:absolute;inset:0}
    .hero-media::before{ /* background image */
      content:""; position:absolute; inset:0;
      background-image:url('https://images.unsplash.com/photo-1558726116-0551a6f2e5d3?q=80&w=1974&auto=format&fit=crop');
      background-size:cover; background-position:center 35%; filter:brightness(.55);
      transform:scale(1.02);
    }
    .hero-media::after{ /* subtle vignette */
      content:""; position:absolute; inset:0; background:radial-gradient(100% 100% at 50% 0%, rgba(255,255,255,.06) 0%, rgba(0,0,0,.35) 65%, rgba(0,0,0,.55) 100%);
    }

    .hero-content{position:relative; z-index:1; padding:48px 36px; color:#fff}
    .hero h2{margin:0 0 8px; font-size:40px; line-height:1.2; font-weight:800}
    .hero h2 .accent{color:#fff}
    .hero .subtitle{margin-top:6px; font-size:16px; opacity:.9}

    /* Search Section - versi lebih kecil */
    .search-wrap { display:flex; align-items:center; gap:8px; margin-top:20px; max-width:600px; }
    .search { flex:1; display:flex; gap:6px; background:#fff; border-radius:10px; padding:6px 8px; box-shadow:0 6px 18px rgba(0,0,0,.08); }
    .search input { flex:1; border:none; padding:10px 10px; font-size:14px; border-radius:8px; outline:none; }
    .btn-search { display:flex; align-items:center; gap:6px; background:var(--primary); color:#fff; border:none; cursor:pointer; font-weight:600; font-size:14px; padding:8px 14px; border-radius:8px; box-shadow:0 6px 18px rgba(239,68,68,.25); }
    .btn-search:active { transform: translateY(1px); }
    .btn-search svg { width:16px; height:16px; }

    /* ====== RESPONSIF ====== */
    @media (max-width: 1024px){
      .nav{ width: min(92%, 860px); margin-right: 16px; }
    }

    /* ====== MOBILE NAV (<= 768px) ====== */
    @media (max-width: 768px){
      .nav{ width: 100%; margin-right: 0; padding-right: 12px; }

      /* tampilkan tombol hamburger */
      .hamburger{ display: inline-flex; }

      /* jadikan UL sebagai panel dropdown */
      .nav ul{
        position: absolute;
        top: calc(100% + 8px);
        right: 8px;
        left: 8px;
        background: var(--card, #fff);
        border-radius: 16px;
        padding: 12px;
        box-shadow: var(--shadow);
        flex-direction: column;
        gap: 6px;
        display: none;          /* hidden by default */
        opacity: 0;             /* for fade */
        transform: translateY(-4px);
        transition: opacity .18s ease, transform .18s ease;
      }

      /* buka panel saat nav memiliki class .is-open */
      .nav.is-open ul{ display: flex; opacity: 1; transform: translateY(0); }

      /* teks menu lebih besar sedikit di mobile */
      .nav a{ font-size: 15px; padding: 10px 8px; display:block; }

      /* login pindah ke kanan, tetap di bar */
      .login{ padding: 10px 16px; }

      /* ganti ikon menu → close saat terbuka */
      .nav.is-open .hamburger .icon-menu{ display:none; }
      .nav.is-open .hamburger .icon-close{ display:block; }

      /* sembunyikan scroll bar kalau menu panjang */
      .nav ul{ max-height: 60vh; overflow:auto; scrollbar-width:none; }
      .nav ul::-webkit-scrollbar{ display:none; }

      /* Hero */
      .hero-content{padding:36px 18px}
      .hero h2{font-size:28px}
      .search{padding:8px}
      .btn-search{padding:10px 14px}
    }
  </style>
</head>
<body>

  <!-- LOGO KIRI (dipisah dari navbar) -->
  <div class="logo-left d-flex align-items-center gap-2 shadow-sm">
    <img src="https://svgshare.com/i/14jG.svg" alt="Logo MTTG" onerror="this.style.display='none'">
    <span class="title">MTTG</span>
  </div>

  <!-- NAVBAR (dengan hamburger untuk mobile) -->
  <nav class="nav" role="navigation" aria-label="Menu utama">
    <div class="nav-inner">
      <!-- Tombol hamburger: tampil hanya di mobile -->
      <button class="hamburger" type="button" aria-label="Buka menu" aria-controls="primary-menu" aria-expanded="false">
        <!-- menu icon -->
        <svg class="icon-menu" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M3 6h18a1 1 0 0 0 0-2H3a1 1 0 1 0 0 2zm18 5H3a1 1 0 1 0 0 2h18a1 1 0 1 0 0-2zm0 7H3a1 1 0 1 0 0 2h18a1 1 0 1 0 0-2z"/></svg>
        <!-- close icon -->
        <svg class="icon-close" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.225 4.811a1 1 0 0 0-1.414 1.414L10.586 12l-5.775 5.775a1 1 0 1 0 1.414 1.414L12 13.414l5.775 5.775a1 1 0 0 0 1.414-1.414L13.414 12l5.775-5.775a1 1 0 1 0-1.414-1.414L12 10.586 6.225 4.811z"/></svg>
      </button>

      <ul id="primary-menu" class="d-flex align-items-center">
        <li><a class="active" href="#">Beranda</a></li>
        <li><a href="#">Masjid</a></li>
        <li><a href="#">Mushalla</a></li>
        <li><a href="#">Info Terkini</a></li>
        <li><a href="#">Unduh Data</a></li>
        <li><a href="#">Kontak Kami</a></li>
      </ul>
      <button class="login" type="button">Login</button>
    </div>
  </nav>
<br>
  <!-- HERO -->

  <section class="hero d-flex justify-content-center">
    <div class="hero-card">
      <div class="hero-media" aria-hidden="true"></div>
      <div class="hero-content text-center">
        <h2 class="mb-2 fw-bold">
          Sistem Informasi Majelis Taklim Telkom Group (MTTG)<br />
          <span class="accent">Majelis Taklim Telkom Group (MTTG)</span>
        </h2>
        <p class="subtitle mb-0">Telkom Regional 3 (Jawa Timur, Bali dan Nusa Tenggara)</p>

        <!-- SEARCH -->
        <div class="search-wrap mx-auto">
          <div class="search">
            <input type="text" placeholder="cari data masjid / musholla" aria-label="Cari data" />
            <button class="btn-search" type="button" aria-label="Cari Data">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M10 2a8 8 0 105.293 14.293l4.207 4.207a1 1 0 001.414-1.414l-4.207-4.207A8 8 0 0010 2zm0 2a6 6 0 110 12A6 6 0 0110 4z"/></svg>
              Cari Data
            </button>
          </div>
        </div>
      </div>
    </div>
  </section>


  <!-- Bootstrap JS (opsional, untuk komponen interaktif lain) -->
  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>

  <!-- Script kecil untuk toggle hamburger -->
  <script>
    (function(){
      const nav = document.querySelector('.nav');
      const btn = nav.querySelector('.hamburger');
      const menu = nav.querySelector('#primary-menu');

      function toggle(){
        const open = nav.classList.toggle('is-open');
        btn.setAttribute('aria-expanded', open);
      }

      btn.addEventListener('click', toggle);

      // Tutup saat klik di luar panel
      document.addEventListener('click', (e)=>{
        if(!nav.contains(e.target) && nav.classList.contains('is-open')){
          nav.classList.remove('is-open');
          btn.setAttribute('aria-expanded', 'false');
        }
      });

      // Tutup saat tekan Escape
      document.addEventListener('keydown', (e)=>{
        if(e.key === 'Escape' && nav.classList.contains('is-open')){
          nav.classList.remove('is-open');
          btn.setAttribute('aria-expanded', 'false');
          btn.focus();
        }
      });

      // Tutup setelah pilih menu
      menu.addEventListener('click', (e)=>{
        if(e.target.tagName === 'A' && nav.classList.contains('is-open')){
          nav.classList.remove('is-open');
          btn.setAttribute('aria-expanded', 'false');
        }
      });
    })();
  </script>
</body>
</html>
