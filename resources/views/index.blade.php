<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Kelengkapan Fasilitas</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    :root{
      --bg: #f6f7f9;
      --card: #ffffff;
      --muted: #6b7280;
      --text: #111827;
      --primary: #e11d48; /* merah progress */
      --primary-weak:#fce7ee;
      --shadow: 0 8px 24px rgba(16,24,40,.08);
      --radius: 14px;
    }
    *{box-sizing:border-box}
    html,body{height:100%}
    body{
      margin:0;
      font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, "Helvetica Neue", Arial, "Noto Sans", "Apple Color Emoji","Segoe UI Emoji", "Segoe UI Symbol", sans-serif;
      color:var(--text);
      background: radial-gradient(1200px 300px at 50% -80px, #eef2ff 0%, rgba(238,242,255,0) 60%) , var(--bg);
      line-height:1.45;
    }

    /* Layout */
    .container{
      max-width: 1240px;
      margin: 32px auto 48px;
      padding: 0 20px;
    }

    .page-title{font-weight:700;font-size:20px;margin:6px 0 2px}
    .page-sub{color:var(--muted);font-size:14px}
    .page-sub a{color:#6f7dbb;text-decoration:none}

    /* Filter bar */
    .filters{
      margin:18px 0 20px;
      display:flex;
      gap:12px;
      flex-wrap:wrap;
    }
    .chip{
      display:inline-flex;align-items:center;gap:10px;
      background:#fff;border:1px solid #eceef3;border-radius:12px;
      padding:10px 14px;font-size:14px;color:#374151;
      box-shadow: 0 1px 0 rgba(16,24,40,.04);
      cursor:default;
    }
    .chip .chev{
      width:9px;height:9px;border-right:2px solid #9aa3b2;border-bottom:2px solid #9aa3b2;
      transform: rotate(45deg); display:inline-block; margin-left:2px;
    }
    .chip.search{
      gap:8px; padding:10px 12px 10px 12px; min-width:220px; justify-content:space-between;
    }
    .chip .search-ico{
      width:16px;height:16px;border:2px solid #9aa3b2;border-radius:50%;
      position:relative;display:inline-block;margin-right:6px;
    }
    .chip .search-ico::after{
      content:'';position:absolute;right:-5px;bottom:-5px;width:8px;height:2px;background:#9aa3b2;transform:rotate(45deg);border-radius:2px;
    }

    /* Panels grid */
    .grid{
      display:grid;
      grid-template-columns:1fr;
      gap:20px;
    }
    @media (min-width: 1024px){
      .grid{ grid-template-columns: 1fr 1fr; }
    }

    .panel{
      background:var(--card);
      border:1px solid #edf0f5;
      border-radius:var(--radius);
      box-shadow: var(--shadow);
      padding:18px 18px 10px;
    }
    .panel-header{
      display:flex;align-items:center;gap:12px;margin-bottom:10px;
    }
    .panel-ico{
      width:42px;height:42px;border-radius:50%;
      background:linear-gradient(135deg,#eef2ff,#e0e7ff);
      display:grid;place-items:center;border:1px solid #e5e7eb;
    }
    .panel-ico svg{width:22px;height:22px;opacity:.7}
    .panel-title{font-weight:700}
    .panel-sub{font-size:13px;color:var(--muted);margin-top:2px}

    /* Scroll area */
    .list{
      max-height: 420px;
      overflow:auto;
      padding-right:4px;
      margin-top:12px;
    }
    .list::-webkit-scrollbar{width:8px}
    .list::-webkit-scrollbar-thumb{background:#e5e7eb;border-radius:8px}
    .list::-webkit-scrollbar-track{background:transparent}

    /* Item card */
    .item{
      background:#fff;border:1px solid #eef1f6;border-radius:12px;
      padding:12px; display:flex; gap:14px; align-items:center;
      margin-bottom:12px; box-shadow: 0 1px 0 rgba(16,24,40,.04);
    }
    .thumb{
      flex:0 0 88px; height:66px; border-radius:10px; overflow:hidden;
      background: radial-gradient(28px 28px at 62px 18px, #ffd4a6 0 60%, transparent 61%) ,
                  linear-gradient(180deg, #0f172a, #1f2937 55%, #334155);
      position:relative;
    }
    .thumb:before{
      content:''; position:absolute; inset:0;
      background:
        radial-gradient(60px 50px at 20px 56px, rgba(255,255,255,.15) 0 60%, transparent 61%),
        radial-gradient(24px 20px at 68px 52px, rgba(255,255,255,.08) 0 55%, transparent 56%),
        repeating-linear-gradient( to right, rgba(255,255,255,.08), rgba(255,255,255,.08) 2px, transparent 2px, transparent 6px);
      mix-blend-mode: screen;
      opacity:.6;
    }

    .meta{flex:1 1 auto; min-width:0}
    .name{font-weight:700;font-size:15px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
    .loc{font-size:13px;color:var(--muted);margin-top:2px}
    .label{font-size:12px;color:#64748b;margin-top:8px}

    .right{
      flex:0 0 120px;display:flex;flex-direction:column;align-items:flex-end;gap:8px;
      min-width:120px;
    }

    /* Progress */
    .progress{
      --h: 8px;
      --p: 75; /* default */
      position:relative;
      width:100%;
      height:var(--h);
      background:#f1f3f7;border-radius:999px; overflow:hidden;
    }
    .progress::before{
      content:""; position:absolute; inset:0;
      width: calc(var(--p) * 1%); background: var(--primary);
      border-radius:999px;
    }
    .percent{
      font-size:13px; color:#9aa3b2; font-variant-numeric: tabular-nums;
    }

    .panel-footer{
      display:flex;justify-content:center;margin:6px 0 2px;
    }
    .panel-footer a{
      color:#5b6cc9;text-decoration:none;font-weight:600;font-size:14px;
    }
  </style>
</head>
<body>
  <div class="container">

    <div>
      <div class="page-title">Kelengkapan Fasilitas</div>
      <div class="page-sub">Kelengkapan fasilitas masjid / mushalla (Jatim, Bali, Nusra)</div>

      <!-- Filter bar -->
      <div class="filters">
        <div class="chip">Provinsi: Jawa Timur <span class="chev"></span></div>
        <div class="chip">Surabaya <span class="chev"></span></div>
        <div class="chip">Kelengkapan <span class="chev"></span></div>
        <div class="chip search">
          <span style="display:flex;align-items:center;gap:8px;color:#9aa3b2">
            <span class="search-ico"></span>Cari data
          </span>
        </div>
      </div>
    </div>

    <div class="grid">
      <!-- Panel kiri -->
      <section class="panel">
        <header class="panel-header">
          <div class="panel-ico" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="#111827" stroke-width="1.5">
              <path d="M4 11h16M6 11V8a6 6 0 0 1 12 0v3"/>
              <path d="M3 11v8a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-8z"/>
              <path d="M9 21v-6a3 3 0 0 1 6 0v6"/>
            </svg>
          </div>
          <div>
            <div class="panel-title">Data Masjid TREG 3</div>
            <div class="panel-sub">Informasi semua masjid di TREG 3</div>
          </div>
        </header>

        <div class="list">
          <!-- Item -->
          <article class="item">
            <div class="thumb"></div>
            <div class="meta">
              <div class="name">Masjid Takkhobbar</div>
              <div class="loc">SBU Ketintang</div>
              <div class="label">Fasilitas</div>
            </div>
            <div class="right">
              <div class="progress" style="--p:90;"></div>
              <div class="percent">90%</div>
            </div>
          </article>

          <article class="item">
            <div class="thumb"></div>
            <div class="meta">
              <div class="name">Masjid Al-Ikhlas</div>
              <div class="loc">Witel Malang</div>
              <div class="label">Fasilitas</div>
            </div>
            <div class="right">
              <div class="progress" style="--p:75;"></div>
              <div class="percent">75%</div>
            </div>
          </article>

          <article class="item">
            <div class="thumb"></div>
            <div class="meta">
              <div class="name">Masjid Baiturrahman</div>
              <div class="loc">STO Banyuwangi</div>
              <div class="label">Fasilitas</div>
            </div>
            <div class="right">
              <div class="progress" style="--p:100;"></div>
              <div class="percent">100%</div>
            </div>
          </article>

          <article class="item">
            <div class="thumb"></div>
            <div class="meta">
              <div class="name">Masjid Al-Muttaqin</div>
              <div class="loc">SBU Sidoarjo</div>
              <div class="label">Fasilitas</div>
            </div>
            <div class="right">
              <div class="progress" style="--p:65;"></div>
              <div class="percent">65%</div>
            </div>
          </article>

          <article class="item">
            <div class="thumb"></div>
            <div class="meta">
              <div class="name">Masjid Nurul Huda</div>
              <div class="loc">Witel Kediri</div>
              <div class="label">Fasilitas</div>
            </div>
            <div class="right">
              <div class="progress" style="--p:82;"></div>
              <div class="percent">82%</div>
            </div>
          </article>

          <article class="item">
            <div class="thumb"></div>
            <div class="meta">
              <div class="name">Masjid Al-Falah</div>
              <div class="loc">Witel Madiun</div>
              <div class="label">Fasilitas</div>
            </div>
            <div class="right">
              <div class="progress" style="--p:88;"></div>
              <div class="percent">88%</div>
            </div>
          </article>

          <article class="item">
            <div class="thumb"></div>
            <div class="meta">
              <div class="name">Masjid Darussalam</div>
              <div class="loc">SBU Mojokerto</div>
              <div class="label">Fasilitas</div>
            </div>
            <div class="right">
              <div class="progress" style="--p:74;"></div>
              <div class="percent">74%</div>
            </div>
          </article>
        </div>

        <div class="panel-footer"><a href="#">Lihat Lebih Lengkap</a></div>
      </section>

      <!-- Panel kanan -->
      <section class="panel">
        <header class="panel-header">
          <div class="panel-ico" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="#111827" stroke-width="1.5">
              <path d="M4 11h16M6 11V8a6 6 0 0 1 12 0v3"/>
              <path d="M3 11v8a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-8z"/>
              <path d="M9 21v-6a3 3 0 0 1 6 0v6"/>
            </svg>
          </div>
          <div>
            <div class="panel-title">Data Mushalla TREG 3</div>
            <div class="panel-sub">Informasi semua mushalla di TREG 3</div>
          </div>
        </header>

        <div class="list">
          <!-- Contoh daftar sama seperti kiri -->
          <article class="item">
            <div class="thumb"></div>
            <div class="meta">
              <div class="name">Masjid Takkhobbar</div>
              <div class="loc">SBU Ketintang</div>
              <div class="label">Fasilitas</div>
            </div>
            <div class="right">
              <div class="progress" style="--p:90;"></div>
              <div class="percent">90%</div>
            </div>
          </article>

          <article class="item">
            <div class="thumb"></div>
            <div class="meta">
              <div class="name">Masjid Al-Ikhlas</div>
              <div class="loc">Witel Malang</div>
              <div class="label">Fasilitas</div>
            </div>
            <div class="right">
              <div class="progress" style="--p:75;"></div>
              <div class="percent">75%</div>
            </div>
          </article>

          <article class="item">
            <div class="thumb"></div>
            <div class="meta">
              <div class="name">Masjid Baiturrahman</div>
              <div class="loc">STO Banyuwangi</div>
              <div class="label">Fasilitas</div>
            </div>
            <div class="right">
              <div class="progress" style="--p:100;"></div>
              <div class="percent">100%</div>
            </div>
          </article>

          <article class="item">
            <div class="thumb"></div>
            <div class="meta">
              <div class="name">Masjid Al-Muttaqin</div>
              <div class="loc">SBU Sidoarjo</div>
              <div class="label">Fasilitas</div>
            </div>
            <div class="right">
              <div class="progress" style="--p:65;"></div>
              <div class="percent">65%</div>
            </div>
          </article>

          <article class="item">
            <div class="thumb"></div>
            <div class="meta">
              <div class="name">Masjid Nurul Huda</div>
              <div class="loc">Witel Kediri</div>
              <div class="label">Fasilitas</div>
            </div>
            <div class="right">
              <div class="progress" style="--p:82;"></div>
              <div class="percent">82%</div>
            </div>
          </article>

          <article class="item">
            <div class="thumb"></div>
            <div class="meta">
              <div class="name">Masjid Al-Falah</div>
              <div class="loc">Witel Madiun</div>
              <div class="label">Fasilitas</div>
            </div>
            <div class="right">
              <div class="progress" style="--p:88;"></div>
              <div class="percent">88%</div>
            </div>
          </article>

          <article class="item">
            <div class="thumb"></div>
            <div class="meta">
              <div class="name">Masjid Darussalam</div>
              <div class="loc">SBU Mojokerto</div>
              <div class="label">Fasilitas</div>
            </div>
            <div class="right">
              <div class="progress" style="--p:70;"></div>
              <div class="percent">70%</div>
            </div>
          </article>
        </div>

        <div class="panel-footer"><a href="#">Lihat Lebih Lengkap</a></div>
      </section>
    </div>
  </div>


</body>
</html>
