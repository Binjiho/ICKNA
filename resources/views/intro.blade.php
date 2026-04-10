<!DOCTYPE html>
<html lang="ko">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ICKNA 2026 - International Congress</title>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

  <style>
    :root{
      --navy-dark:#1a2b50;
      --blue:#0056b3;
      --blue-light:#4dabf7;
      --sky-bg:#eef7fd;
      --text-main:#111;
      --text-sub:#555;
      --white:#fff;
      --point-yellow:#fff200;
      --container-width:1300px;

      --header-h: 100px;
      --gnb-h: 70px;

      --drawer-w: 320px;
      --shadow: 0 10px 30px rgba(0,0,0,.15);
    }

    *{margin:0;padding:0;box-sizing:border-box;}
    html{scroll-behavior:smooth;}
    body{
      font-family:'Outfit',sans-serif;
      color:var(--text-main);
      background:#fff;
      line-height:1.5;
      overflow-x:hidden;
    }
    a{text-decoration:none;color:inherit;}
    ul,li{list-style:none;}
    img{max-width:100%;display:block;}

    .container{
      max-width:var(--container-width);
      margin:0 auto;
      padding:0 20px;
      position:relative;
    }
    @media (min-width:1301px){
      .container{padding:0;}
    }

    /* ===== Header Top (PC) ===== */
    .header-top{
      background:var(--white);
      position:relative;
      z-index:200;
      border-bottom:1px solid rgba(0,0,0,.06);
    }

    /* 핵심: 배지를 absolute로 띄우지 않고 "레이아웃의 한 칸"으로 넣음 */
    .header-inner{
      height:var(--header-h);
      display:grid;
      grid-template-columns: auto 1fr auto;
      align-items:center;
      gap:24px;
    }

    /* D-Day Badge (PC only) */
    .d-day-badge{
      display:flex;
      align-items:center;
      gap:12px;
      padding:12px 18px;
      border-radius:16px;
      color:#fff;
      background:linear-gradient(135deg,#ff9966,#ff5e62,#9a4eff);
      box-shadow:0 8px 20px rgba(154,78,255,.35);
      min-width: 220px;
      justify-self:start;
    }
    .d-day-icon{
      width:44px;height:44px;flex:0 0 44px;
      filter: drop-shadow(2px 6px 8px rgba(0,0,0,.25));
    }
    .d-day-icon img{width:100%;height:100%;object-fit:contain;}
    .d-day-text span{display:block;font-weight:900;font-size:22px;line-height:1.05;}
    .d-day-text small{display:block;font-size:12px;opacity:.95;font-weight:500;margin-top:4px;}

    .logo{
      justify-self:center;
      text-align:center;
    }
    .logo img{max-height:60px;width:auto;height:auto;}

    .util-menu{justify-self:end;}
    .util-menu ul{
      display:flex;
      gap:16px;
      align-items:center;
      font-size:15px;
      font-weight:500;
      color:var(--text-sub);
      white-space:nowrap;
    }
    .util-menu a:hover{color:var(--blue);text-decoration:underline;}
    .util-menu .admin{color:#e03131;font-weight:800;}

    /* Mobile header: logo + hamburger only */
    .mobile-toggle{
      display:none;
      width:44px;height:44px;
      border:0;background:transparent;
      cursor:pointer;
      border-radius:10px;
      justify-self:end;
    }
    .mobile-toggle i{font-size:22px;color:#222;}
    .mobile-toggle:active{transform:scale(.98);}

    /* ===== GNB (PC) ===== */
    .gnb-wrapper{
      background:linear-gradient(to right,#226db2,#229bd8,#715a89);
      color:#fff;
      position:relative;
      z-index:100;
    }
    .gnb-depth1{
      display:flex;
      height:var(--gnb-h);
      align-items:center;
      justify-content:space-between;
    }
    .gnb-depth1 > li{
      flex:1;
      text-align:center;
      height:100%;
      position:relative;
    }
    .gnb-depth1 > li::after{
      content:'';
      position:absolute;
      top:50%;right:0;
      transform:translateY(-50%);
      width:1px;height:20px;
      background:rgba(255,255,255,.3);
    }
    .gnb-depth1 > li:last-child::after{display:none;}
    .gnb-depth1 > li > a{
      display:flex;
      align-items:center;
      justify-content:center;
      width:100%;
      height:100%;
      font-size:19px;
      font-weight:700;
      transition:.25s;
      line-height:1.1;
      padding:0 8px;
    }
    .gnb-depth1 > li:hover > a{
      color:var(--point-yellow);
      background:rgba(0,0,0,.15);
    }

    /* Dropdown (PC hover) */
    .gnb-bg{
      position:absolute; top:var(--gnb-h); left:0;
      width:100%; height:0;
      background:var(--sky-bg);
      overflow:hidden;
      transition:height .25s ease-in-out;
      z-index:90;
      box-shadow:0 10px 20px rgba(0,0,0,.1);
    }
    .gnb-sub-panel{
      position:absolute; top:var(--gnb-h); left:0;
      width:100%; height:0;
      overflow:hidden;
      transition:height .25s ease-in-out;
      z-index:91;
      pointer-events:none;
    }
    .gnb-wrapper:hover .gnb-bg,
    .gnb-wrapper:hover .gnb-sub-panel{height:280px;}
    .gnb-wrapper:hover .gnb-sub-panel{pointer-events:auto;}

    .sub-menu-grid{display:flex;height:100%;padding-top:28px;}
    .sub-menu-col{flex:1;text-align:center;padding:0 6px;border-right:1px solid rgba(0,0,0,.06);}
    .sub-menu-col:last-child{border-right:none;}
    .sub-menu-col li{margin-bottom:12px;}
    .sub-menu-col a{font-size:15px;color:#444;font-weight:500;transition:.2s;}
    .sub-menu-col a:hover{color:var(--blue);text-decoration:underline;font-weight:800;}
    .sub-menu-col a.highlight{color:var(--blue);font-weight:800;}

    /* ===== Hero (반응형: 1920 고정 제거) ===== */
    .hero{
      width:100%;
      height:clamp(420px, 55vw, 750px);
      position:relative;
      overflow:hidden;
      background:#fff;
    }
    .slider-wrap{
      width:100%;
      height:100%;
      position:absolute;
      left:0;top:0;
    }
    .slide-item{
      position:absolute; inset:0;
      opacity:0;
      transition:opacity 1.1s ease-in-out;
      background-position:center;
      background-repeat:no-repeat;
      background-size:cover;
    }
    .slide-item.active{opacity:1;z-index:2;}

    .slider-dots{
      position:absolute;
      left:50%;
      transform:translateX(-50%);
      bottom:clamp(110px, 16vw, 230px);
      z-index:10;
      display:flex;
      gap:12px;
    }
    .dot{
      width:12px;height:12px;
      background:rgba(255,255,255,.6);
      border-radius:999px;
      cursor:pointer;
      transition:.25s;
      box-shadow:0 2px 5px rgba(0,0,0,.2);
    }
    .dot.active{
      width:30px;
      background:var(--blue-light);
    }

    .hero-overlay-content{
      position:absolute;
      left:50%;
      transform:translateX(-50%);
      bottom:24px;
      width:100%;
      max-width:var(--container-width);
      padding:0 20px;
      z-index:20;
    }

    .deadline-grid{
      display:grid;
      grid-template-columns:repeat(3,1fr);
      gap:24px;
    }
    .deadline-card{
      background:#fff;
      border-radius:16px;
      padding:24px;
      box-shadow:var(--shadow);
      position:relative;
      border:1px solid rgba(0,0,0,.06);
      transition:transform .25s ease;
      cursor:pointer;
      overflow:hidden;
    }
    .deadline-card:hover{transform:translateY(-4px);}
    .dc-title{display:block;font-size:15px;font-weight:600;margin-bottom:8px;color:#555;}
    .dc-date{
      display:block;
      font-weight:900;
      font-size:26px;
      margin-bottom:20px;
      background-clip:text;
      -webkit-background-clip:text;
      -webkit-text-fill-color:transparent;
    }
    .dc-d-day{
      position:absolute; right:18px; bottom:18px;
      font-weight:900;
      font-size:16px;
      padding:4px 12px;
      border-radius:999px;
      background:transparent;
    }
    .deadline-card:nth-child(1){background:#e9f8ff;border-color:rgba(31,148,199,.15);}
    .deadline-card:nth-child(1) .dc-title{color:#1f94c7;}
    .deadline-card:nth-child(1) .dc-date{background-image:linear-gradient(90deg,#0056b3,#00a8cc);}
    .deadline-card:nth-child(1) .dc-d-day{color:#1f94c7;border:1px solid #1f94c7;}
    .deadline-card:nth-child(1):hover{background:#1f94c7;border-color:#1f94c7;box-shadow:0 15px 35px rgba(31,148,199,.35);}

    .deadline-card:nth-child(2){background:#cdd5f0;border-color:rgba(49,82,198,.15);}
    .deadline-card:nth-child(2) .dc-title{color:#3152c6;}
    .deadline-card:nth-child(2) .dc-date{background-image:linear-gradient(90deg,#2e3b8f,#5c7cfa);}
    .deadline-card:nth-child(2) .dc-d-day{color:#3152c6;border:1px solid #3152c6;}
    .deadline-card:nth-child(2):hover{background:#3152c6;border-color:#3152c6;box-shadow:0 15px 35px rgba(49,82,198,.35);}

    .deadline-card:nth-child(3){background:#c8e3e7;border-color:rgba(17,135,153,.15);}
    .deadline-card:nth-child(3) .dc-title{color:#118799;}
    .deadline-card:nth-child(3) .dc-date{background-image:linear-gradient(90deg,#0b7285,#22b8cf);}
    .deadline-card:nth-child(3) .dc-d-day{color:#118799;border:1px solid #118799;}
    .deadline-card:nth-child(3):hover{background:#118799;border-color:#118799;box-shadow:0 15px 35px rgba(17,135,153,.35);}

    .deadline-card:hover .dc-title,
    .deadline-card:hover .dc-d-day{color:#fff;border-color:#fff;background:rgba(255,255,255,.18);}
    .deadline-card:hover .dc-date{-webkit-text-fill-color:#fff;}

    /* ===== Quick / Notice / Sponsors / Footer (원본 유지에 가까운 기본) ===== */
    .quick-menu-section{background:#edf6fd;}
    .quick-container{display:flex;align-items:stretch;}
    .quick-header{
      background:var(--blue);
      width:250px;
      display:flex;align-items:center;justify-content:center;
      flex-shrink:0;
    }
    .quick-header h2{color:#fff;font-size:24px;font-weight:900;}
    .quick-grid{
      flex:1;
      display:grid;
      grid-template-columns:repeat(4,1fr);
    }
    .quick-item{
      padding:20px 30px;
      border-right:1px solid rgba(0,0,0,.06);
      display:flex;align-items:center;justify-content:space-between;
      cursor:pointer;transition:.25s;
      min-height:100px;
    }
    .quick-item:last-child{border-right:none;}
    .quick-item h3{font-size:18px;font-weight:900;}
    .quick-icon-box{
      font-size:50px;
      background-clip:text;-webkit-background-clip:text;
      -webkit-text-fill-color:transparent;
      filter: drop-shadow(1px 2px 3px rgba(0,0,0,.1));
    }
    .quick-item:nth-child(1) .quick-icon-box{background-image:linear-gradient(135deg,#8cbbf1,#2193b0);}
    .quick-item:nth-child(2) .quick-icon-box{background-image:linear-gradient(135deg,#6dd5ed,#2193b0);}
    .quick-item:nth-child(3) .quick-icon-box{background-image:linear-gradient(135deg,#ffc3a0,#ffafbd);}
    .quick-item:nth-child(4) .quick-icon-box{background-image:linear-gradient(135deg,#ff9a9e,#fecfef);}

    .quick-item:hover{color:#fff;}
    .quick-item:nth-child(1):hover{background:linear-gradient(135deg,#4dabf7,#1c7ed6);}
    .quick-item:nth-child(2):hover{background:linear-gradient(135deg,#20c997,#0ca678);}
    .quick-item:nth-child(3):hover{background:linear-gradient(135deg,#ff922b,#f76707);}
    .quick-item:nth-child(4):hover{background:linear-gradient(135deg,#faa2c1,#d6336c);}
    .quick-item:hover .quick-icon-box{-webkit-text-fill-color:#fff;}

    .notice-section{background:#fff;padding:60px 0;}
    .content-wrap{display:grid;grid-template-columns:2fr 1fr;gap:30px;}
    .notice-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;border-bottom:2px solid var(--text-main);padding-bottom:10px;}
    .notice-header h2{font-size:28px;font-weight:900;}
    .notice-controls{display:flex;gap:10px;}
    .notice-btn{width:30px;height:30px;border:1px solid #ddd;border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:.2s;}
    .notice-btn:hover{background:var(--text-main);color:#fff;}
    .notice-list{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;}
    .notice-item{border:1px solid #eee;padding:20px;min-height:220px;display:flex;flex-direction:column;justify-content:space-between;transition:.25s;}
    .notice-item:hover{border-color:var(--blue);background:var(--sky-bg);}
    .notice-title{font-weight:900;font-size:18px;margin-bottom:10px;line-height:1.4;}
    .notice-desc{font-size:15px;color:var(--text-sub);display:-webkit-box;-webkit-line-clamp:4;-webkit-box-orient:vertical;overflow:hidden;}
    .notice-date{font-size:14px;color:#999;text-align:right;margin-top:10px;font-style:italic;}

    .ickna-integrated-box{
      display:flex;flex-direction:column;
      width:100%;
      background:linear-gradient(135deg,#56628c,#429fd1,#2c3582);
      border-radius:15px;
      overflow:hidden;
      box-shadow:0 4px 10px rgba(0,0,0,.15);
    }
    .ickna-link-item{
      display:flex;justify-content:space-between;align-items:center;
      padding:26px 26px;
      color:#fff;
      position:relative;
      cursor:pointer;
    }
    .ickna-link-item::after{
      content:'\f067';
      font-family:"Font Awesome 6 Free";
      font-weight:900;
      position:absolute;inset:0;
      background:rgba(0,0,0,.4);
      display:flex;align-items:center;justify-content:center;
      font-size:30px;
      opacity:0;
      transition:.25s;
    }
    .ickna-link-item:hover::after{opacity:1;}
    .text-group{position:relative;z-index:1;display:flex;flex-direction:column;gap:6px;}
    .sub-txt{font-size:16px;font-weight:600;opacity:.9;}
    .main-txt{font-size:28px;font-weight:900;}
    .banner-icon{position:relative;z-index:1;}
    .divider-line{height:1px;background:rgba(255,255,255,.2);}

    .sponsors-area{background:#f8f9fa;padding:40px 0;}
    .sponsors-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;}
    .sponsors-title{font-size:24px;font-weight:900;}
    .sponsors-grid{display:grid;grid-template-columns:repeat(5,1fr);gap:15px;}
    .sponsor-box{background:#fff;border:1px solid #ddd;height:80px;display:flex;align-items:center;justify-content:center;color:#ccc;font-weight:800;transition:.2s;}
    .sponsor-box:hover{border-color:var(--blue);color:var(--blue);}

    footer{
      background:#1e2634;
      color:#b8bdc7;
      padding:50px 0;
      font-size:14px;
      position:relative;
    }
    .footer-inner{display:flex;align-items:center;gap:110px;position:relative;}
    .footer-info h4{color:#fff;font-size:16px;margin-bottom:10px;}
    .footer-info p{margin-bottom:5px;}
    .footer-copy{margin-top:15px;font-size:13px;color:#8b95a5;}
    .scroll-top-btn{
      position:absolute;right:0;bottom:50%;
      transform:translateY(50%);
      width:50px;height:50px;border-radius:50%;
      background:#2c3582;color:#fff;
      display:flex;align-items:center;justify-content:center;
      font-size:20px;cursor:pointer;
      transition:.2s;
      box-shadow:0 4px 8px rgba(0,0,0,.3);
    }
    .scroll-top-btn:hover{background:#429fd1;transform:translateY(50%) scale(1.08);}

    /* ===== Mobile Drawer (사이드 메뉴) ===== */
    .drawer-overlay{
      position:fixed; inset:0;
      background:rgba(0,0,0,.45);
      opacity:0; pointer-events:none;
      transition:.2s;
      z-index:9990;
    }
    .drawer{
      position:fixed;
      top:0; right:0;
      height:100vh;
      width:min(var(--drawer-w), 88vw);
      background:#fff;
      transform:translateX(100%);
      transition:.25s ease;
      z-index:9991;
      display:flex; flex-direction:column;
      box-shadow:-10px 0 30px rgba(0,0,0,.2);
    }
    body.drawer-open .drawer-overlay{opacity:1;pointer-events:auto;}
    body.drawer-open .drawer{transform:translateX(0);}

    .drawer-header{
      padding:16px 16px 10px;
      display:flex;
      align-items:center;
      justify-content:space-between;
      border-bottom:1px solid rgba(0,0,0,.08);
    }
    .drawer-title{font-weight:900;font-size:16px;color:#222;}
    .drawer-close{
      width:40px;height:40px;
      border:0;background:#f2f4f7;
      border-radius:10px;cursor:pointer;
    }
    .drawer-close i{font-size:18px;color:#222;}

    .drawer-body{
      padding:16px;
      overflow:auto;
    }
    .drawer-badge{
      margin-bottom:16px;
    }
    .drawer-badge .d-day-badge{
      width:100%;
      min-width:0;
      justify-content:flex-start;
      border-radius:14px;
      box-shadow:0 6px 16px rgba(154,78,255,.25);
    }

    .drawer-section-title{
      font-size:13px;
      font-weight:900;
      color:#777;
      margin:18px 0 10px;
      text-transform:uppercase;
      letter-spacing:.6px;
    }

    .drawer-util{
      display:flex;
      flex-wrap:wrap;
      gap:10px;
    }
    .drawer-util a{
      padding:10px 12px;
      border:1px solid rgba(0,0,0,.1);
      border-radius:12px;
      font-weight:800;
      font-size:13px;
      background:#fff;
    }
    .drawer-util a.admin{border-color:rgba(224,49,49,.3);color:#e03131;}

    .drawer-nav details{
      border:1px solid rgba(0,0,0,.08);
      border-radius:14px;
      overflow:hidden;
      margin-bottom:10px;
      background:#fff;
    }
    .drawer-nav summary{
      cursor:pointer;
      padding:14px 14px;
      font-weight:900;
      display:flex;
      align-items:center;
      justify-content:space-between;
      list-style:none;
    }
    .drawer-nav summary::-webkit-details-marker{display:none;}
    .drawer-nav .sub-links{
      padding:0 14px 12px;
      border-top:1px solid rgba(0,0,0,.06);
    }
    .drawer-nav .sub-links a{
      display:block;
      padding:10px 0;
      color:#333;
      font-weight:700;
      border-bottom:1px dashed rgba(0,0,0,.08);
    }
    .drawer-nav .sub-links a:last-child{border-bottom:none;}
    .drawer-nav .sub-links a.highlight{color:var(--blue);font-weight:900;}

    /* ===== Responsive Rules ===== */
    @media (max-width:1024px){
	@media (max-width:1024px){
  /* ✅ 비주얼 위로 겹치는 원인 제거: 모바일에서만 overlay를 비주얼 아래로 내림 */
  .hero{
    height:auto;               /* 비주얼 높이 고정 해제 */
    overflow:visible;          /* 아래 콘텐츠가 잘리지 않도록 */
    padding-bottom: 16px;      /* 약간 여백 */
  }

  .slider-wrap{
    position:relative;         /* absolute 제거 효과 */
    height: 56vw;              /* 모바일 비주얼 높이 */
    min-height: 260px;
    max-height: 420px;
  }

  .hero-overlay-content{
    position:static;           /* ✅ absolute 해제 */
    transform:none;
    left:auto;
    bottom:auto;
    max-width:none;
    padding: 16px 15px 0;      /* 비주얼 아래 간격 */
    z-index:auto;
  }

  .deadline-grid{
    margin-top: 0;
  }

  .deadline-card{
    padding:18px;
    border-radius:14px;
  }

  .dc-title{font-size:14px;}
  .dc-date{font-size:18px;margin-bottom:10px;}
}

      /* 모바일에서는 "로고 + 햄버거만" */
 .header-inner{
    display:flex;              /* ✅ grid 대신 flex로 고정 */
    align-items:center;
    justify-content:space-between;
    height:80px;
    gap:10px;
  }

.header-inner > .d-day-badge{display:none;}  /* ✅ 헤더에 있는 것만 숨김 */

  .util-menu{display:none;}

  .logo{margin:0;}
  .mobile-toggle{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    flex:0 0 auto;
  }
      /* 모바일에서는 GNB 자체 숨김 (드로어로 대체) */
      .gnb-wrapper{display:none;}

      /* hero overlay는 아래로 자연스럽게 밀어도 되지만, 기존 유지 */
      .deadline-grid{grid-template-columns:1fr;gap:14px;}
      .hero-overlay-content{padding:0 15px;}
      .dc-date{font-size:20px;}
      .dc-d-day{position:static;display:inline-block;margin-top:6px;}

      .quick-container{flex-direction:column;}
      .quick-header{width:100%;padding:18px 10px;}
      .quick-grid{grid-template-columns:1fr 1fr;}
      .quick-item{border-right:none;border-bottom:1px solid rgba(0,0,0,.06);}

      .content-wrap{grid-template-columns:1fr;}
      .notice-list{grid-template-columns:1fr;}
      .sponsors-grid{grid-template-columns:repeat(2,1fr);}

      .footer-inner{flex-direction:column;text-align:center;gap:24px;}
      .scroll-top-btn{position:static;transform:none;margin:18px auto 0;}
      .scroll-top-btn:hover{transform:scale(1.08);}
    }

    @media (prefers-reduced-motion: reduce){
      *{scroll-behavior:auto !important;}
      .slide-item{transition:none !important;}
    }
  </style>
</head>

<body id="top">
  <!-- Overlay + Drawer (Mobile) -->
  <div class="drawer-overlay" id="drawerOverlay" aria-hidden="true"></div>

  <aside class="drawer" id="drawer" aria-hidden="true" aria-label="Mobile navigation">
    <div class="drawer-header">
      <div class="drawer-title">Menu</div>
      <button class="drawer-close" type="button" id="drawerClose" aria-label="Close menu">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    <div class="drawer-body">
      <div class="drawer-badge">
        <div class="d-day-badge">
          <div class="d-day-icon">
            <img src="draft/img/ic_calendar.png" alt="Calendar Icon" />
          </div>
          <div class="d-day-text">
            <span>D-100</span>
            <small>Today 2026-01-12</small>
          </div>
        </div>
      </div>

      <div class="drawer-section-title">Account</div>
      <div class="drawer-util">
        <a href="#">HOME</a>
        <a href="#">LOGIN</a>
        <a href="#">SIGN-UP</a>
        <a href="#" class="admin">ADMIN</a>
      </div>

      <div class="drawer-section-title">Navigation</div>
      <nav class="drawer-nav">
        <details>
          <summary>About <i class="fa-solid fa-chevron-down"></i></summary>
          <div class="sub-links">
            <a class="highlight" href="#">Welcome Message</a>
            <a href="#">Overview</a>
            <a href="#">Committee</a>
            <a href="#">Notice</a>
          </div>
        </details>

        <details>
          <summary>Program <i class="fa-solid fa-chevron-down"></i></summary>
          <div class="sub-links">
            <a href="#">Program at a Glance</a>
            <a href="#">Scientific Program</a>
            <a href="#">Invited Speakers</a>
            <a href="#">Social Program</a>
          </div>
        </details>

        <details>
          <summary>Call for Abstracts <i class="fa-solid fa-chevron-down"></i></summary>
          <div class="sub-links">
            <a href="#">Submission Guidelines</a>
            <a href="#">Abstract Submission</a>
            <a href="#">Presentation Guidelines</a>
            <a href="#">Awards & Grant</a>
          </div>
        </details>

        <details>
          <summary>Registration <i class="fa-solid fa-chevron-down"></i></summary>
          <div class="sub-links">
            <a href="#">Registration Guidelines</a>
            <a href="#">Online Registration</a>
            <a href="#">평점안내 (Only for Koreans)</a>
          </div>
        </details>

        <details>
          <summary>Invited Speaker Submission Portal <i class="fa-solid fa-chevron-down"></i></summary>
          <div class="sub-links">
            <a href="#">Submission Portal</a>
            <a href="#">Guidelines</a>
          </div>
        </details>

        <details>
          <summary>Sponsorship <i class="fa-solid fa-chevron-down"></i></summary>
          <div class="sub-links">
            <a href="#">Sponsorship Opportunities</a>
            <a href="#">Our Sponsors</a>
          </div>
        </details>

        <details>
          <summary>Information <i class="fa-solid fa-chevron-down"></i></summary>
          <div class="sub-links">
            <a href="#">Venue & Transportation</a>
            <a href="#">Accommodation</a>
            <a href="#">Seoul, Korea</a>
            <a href="#">Useful Information</a>
            <a href="#">Visa & K-ETA</a>
          </div>
        </details>
      </nav>
    </div>
  </aside>

  <header>
    <div class="header-top">
      <div class="container header-inner">
        <!-- PC: D-day 보임 / Mobile: 숨김 -->
        <div class="d-day-badge" aria-label="D-day">
          <div class="d-day-icon">
            <img src="draft/img/ic_calendar.png" alt="Calendar Icon" />
          </div>
          <div class="d-day-text">
            <span>D-100</span>
            <small>Today 2026-01-12</small>
          </div>
        </div>

        <div class="logo">
          <a href="#"><img src="draft/img/header_logo.png" alt="ICKNA 2026 Logo" /></a>
        </div>

        <!-- PC: util 보임 / Mobile: 숨김 -->
        <div class="util-menu">
          <ul>
            <li><a href="#">HOME</a></li>
            <li>|</li>
            <li><a href="#">LOGIN</a></li>
            <li>|</li>
            <li><a href="#">SIGN-UP</a></li>
            <li>|</li>
            <li><a href="#" class="admin">ADMIN</a></li>
          </ul>
        </div>

        <!-- Mobile: 햄버거 보임 -->
        <button class="mobile-toggle" type="button" id="drawerOpen" aria-label="Open menu">
          <i class="fa-solid fa-bars"></i>
        </button>
      </div>
    </div>

    <!-- PC only GNB -->
    <nav class="gnb-wrapper" aria-label="Primary">
      <div class="container">
        <ul class="gnb-depth1">
          <li><a href="#">About</a></li>
          <li><a href="#">Program</a></li>
          <li><a href="#">Call for Abstracts</a></li>
          <li><a href="#">Registration</a></li>
          <li><a href="#">Invited Speaker<br/>Submission Portal</a></li>
          <li><a href="#">Sponsorship</a></li>
          <li><a href="#">Information</a></li>
        </ul>
      </div>

      <div class="gnb-bg"></div>

      <div class="gnb-sub-panel" aria-hidden="true">
        <div class="container">
          <ul class="sub-menu-grid">
            <li class="sub-menu-col">
              <ul>
                <li><a href="#" class="highlight">Welcome Message</a></li>
                <li><a href="#">Overview</a></li>
                <li><a href="#">Committee</a></li>
                <li><a href="#">Notice</a></li>
              </ul>
            </li>
            <li class="sub-menu-col">
              <ul>
                <li><a href="#">Program at a Glance</a></li>
                <li><a href="#">Scientific Program</a></li>
                <li><a href="#">Invited Speakers</a></li>
                <li><a href="#">Social Program</a></li>
              </ul>
            </li>
            <li class="sub-menu-col">
              <ul>
                <li><a href="#">Submission Guidelines</a></li>
                <li><a href="#">Abstract Submission</a></li>
                <li><a href="#">Presentation Guidelines</a></li>
                <li><a href="#">Awards & Grant</a></li>
              </ul>
            </li>
            <li class="sub-menu-col">
              <ul>
                <li><a href="#">Registration Guidelines</a></li>
                <li><a href="#">Online Registration</a></li>
                <li><a href="#">평점안내<br/>(Only for Koreans)</a></li>
              </ul>
            </li>
            <li class="sub-menu-col">
              <ul>
                <li><a href="#">Sponsorship Opportunities</a></li>
                <li><a href="#">Our Sponsors</a></li>
              </ul>
            </li>
            <li class="sub-menu-col">
              <ul>
                <li><a href="#">Venue & Transportation</a></li>
                <li><a href="#">Accommodation</a></li>
                <li><a href="#">Seoul, Korea</a></li>
                <li><a href="#">Useful Information</a></li>
                <li><a href="#">Visa & K-ETA</a></li>
              </ul>
            </li>
            <li class="sub-menu-col">
              <ul>
                <li><a href="#">Transportation</a></li>
                <li><a href="#">Accommodation</a></li>
                <li><a href="#">Visa Information</a></li>
                <li><a href="#">Useful Information</a></li>
              </ul>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <section class="hero">
    <div class="slider-wrap">
      <div class="slide-item active" style="background-image:url('draft/img/main_visual.png');"></div>
      <div class="slide-item" style="background-image:url('draft/img/main_visual.png');"></div>
      <div class="slide-item" style="background-image:url('draft/img/main_visual.png');"></div>

      <div class="slider-dots">
        <div class="dot active" data-slide="0"></div>
        <div class="dot" data-slide="1"></div>
        <div class="dot" data-slide="2"></div>
      </div>
    </div>

    <div class="hero-overlay-content">
      <div class="deadline-grid">
        <div class="deadline-card">
          <span class="dc-title">Deadline for Abstract Submission</span>
          <span class="dc-date">May 31(Sun), 2026</span>
          <div class="dc-d-day">D-123</div>
        </div>
        <div class="deadline-card">
          <span class="dc-title">Notification of Abstract Acceptance</span>
          <span class="dc-date">May 31(Sun), 2026</span>
          <div class="dc-d-day">D-123</div>
        </div>
        <div class="deadline-card">
          <span class="dc-title">Pre-Registration Deadline</span>
          <span class="dc-date">May 31(Sun), 2026</span>
          <div class="dc-d-day">D-123</div>
        </div>
      </div>
    </div>
  </section>

  <section class="quick-menu-section">
    <div class="container">
      <div class="quick-container">
        <div class="quick-header"><h2>Quick Menu</h2></div>
        <div class="quick-grid">
          <div class="quick-item">
            <h3>Registration</h3>
            <div class="quick-icon-box"><i class="fa-regular fa-id-card"></i></div>
          </div>
          <div class="quick-item">
            <h3>Program</h3>
            <div class="quick-icon-box"><i class="fa-regular fa-calendar-days"></i></div>
          </div>
          <div class="quick-item">
            <h3>Abstract<br/>Submission</h3>
            <div class="quick-icon-box"><i class="fa-solid fa-file-pen"></i></div>
          </div>
          <div class="quick-item">
            <h3>Sponsorship</h3>
            <div class="quick-icon-box"><i class="fa-solid fa-handshake"></i></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="notice-section">
    <div class="container content-wrap">
      <div class="notice-area">
        <div class="notice-header">
          <h2>Notice</h2>
          <div class="notice-controls">
            <div class="notice-btn"><i class="fa-solid fa-chevron-left"></i></div>
            <div class="notice-btn"><i class="fa-solid fa-chevron-right"></i></div>
            <div class="notice-btn"><i class="fa-solid fa-plus"></i></div>
          </div>
        </div>

        <div class="notice-list">
          <div class="notice-item">
            <div>
              <h4 class="notice-title">ICKNA 2026 Website OPEN!</h4>
              <p class="notice-desc">ICKNA 2026의 새로운 웹사이트가 오픈되었습니다. 많은 관심 부탁드립니다.</p>
            </div>
            <span class="notice-date">2026-01-12</span>
          </div>
          <div class="notice-item">
            <div>
              <h4 class="notice-title">Call for Abstract Submission</h4>
              <p class="notice-desc">초록 접수가 시작되었습니다. 기한 내에 접수를 완료해주시기 바랍니다.</p>
            </div>
            <span class="notice-date">2026-02-01</span>
          </div>
          <div class="notice-item">
            <div>
              <h4 class="notice-title">Registration Guideline</h4>
              <p class="notice-desc">사전 등록 안내입니다. 조기 등록 혜택을 놓치지 마세요.</p>
            </div>
            <span class="notice-date">2026-03-15</span>
          </div>
        </div>
      </div>

      <div class="ickna-integrated-box">
        <a href="#" class="ickna-link-item">
          <div class="text-group">
            <span class="sub-txt">ICKNA 2026</span>
            <span class="main-txt">Poster</span>
          </div>
          <div class="banner-icon">
            <img src="draft/img/bn_01.png" alt="Poster Icon" />
          </div>
        </a>
        <div class="divider-line"></div>
        <a href="#" class="ickna-link-item">
          <div class="text-group">
            <span class="sub-txt">ICKNA 2026</span>
            <span class="main-txt">Proceedings</span>
          </div>
          <div class="banner-icon">
            <img src="draft/img/bn_02.png" alt="Proceedings Icon" />
          </div>
        </a>
      </div>
    </div>
  </section>

  <section class="sponsors-area">
    <div class="container">
      <div class="sponsors-header">
        <h2 class="sponsors-title">SPONSORS</h2>
        <div class="notice-controls">
          <div class="notice-btn"><i class="fa-solid fa-chevron-left"></i></div>
          <div class="notice-btn"><i class="fa-solid fa-chevron-right"></i></div>
        </div>
      </div>

      <div class="sponsors-grid">
        <div class="sponsor-box">Banner</div>
        <div class="sponsor-box">Banner</div>
        <div class="sponsor-box">Banner</div>
        <div class="sponsor-box">Banner</div>
        <div class="sponsor-box">Banner</div>
      </div>
    </div>
  </section>

  <footer>
    <div class="container footer-inner">
      <div class="footer-left">
        <img src="draft/img/footer_logo.png" alt="Footer Logo">
      </div>
      <div class="footer-info">
        <h4>Korean Neurological Association (KNA)</h4>
        <p>Address. [03163] #1111 Daeil Building, 43 Insa-dong, Jongno-gu, Seoul (1111 Insa-dong-gil 12, Jongno-gu)</p>
        <p>Tel. +82-2-737-6530 ｜ Email. kna@neuro.or.kr</p>
        <p class="footer-copy">COPYRIGHTⓒ ICKNA2026. All Rights Reserved.</p>
      </div>
      <div class="scroll-top-btn" onclick="scrollToTop()">
        <i class="fa-solid fa-arrow-up"></i>
      </div>
    </div>
  </footer>

  <script>
  let currentSlide = 0;
  const slides = document.querySelectorAll('.slide-item');
  const dots = document.querySelectorAll('.dot');
  const slideCount = slides.length;
  let slideInterval;

  function moveSlide(index) {
    currentSlide = index;
    updateSlider();
    resetInterval();
  }

  function nextSlide() {
    currentSlide = (currentSlide + 1) % slideCount;
    updateSlider();
  }

  function updateSlider() {
    slides.forEach(slide => slide.classList.remove('active'));
    dots.forEach(dot => dot.classList.remove('active'));
    slides[currentSlide].classList.add('active');
    dots[currentSlide].classList.add('active');
  }

  function resetInterval() {
    clearInterval(slideInterval);
    slideInterval = setInterval(nextSlide, 4000);
  }
  resetInterval();

  // dot 클릭 (data-slide)
  dots.forEach(dot => {
    dot.addEventListener('click', () => moveSlide(Number(dot.dataset.slide)));
  });

  // ===== Scroll to top =====
  function scrollToTop() {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  // ===== Mobile Drawer (FIXED) =====
  const openBtn  = document.getElementById('drawerOpen');     // ✅ HTML id
  const drawer   = document.getElementById('drawer');         // ✅ HTML id
  const overlay  = document.getElementById('drawerOverlay');  // ✅ HTML id
  const closeBtn = document.getElementById('drawerClose');    // ✅ HTML id

  function openDrawer() {
    document.body.classList.add('drawer-open');
    drawer?.setAttribute('aria-hidden', 'false');
    overlay?.setAttribute('aria-hidden', 'false');
  }

  function closeDrawer() {
    document.body.classList.remove('drawer-open');
    drawer?.setAttribute('aria-hidden', 'true');
    overlay?.setAttribute('aria-hidden', 'true');
  }

  openBtn?.addEventListener('click', openDrawer);
  closeBtn?.addEventListener('click', closeDrawer);
  overlay?.addEventListener('click', closeDrawer);

  // ESC 닫기
  window.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeDrawer();
  });

  // 드로어 내부 링크 클릭 시 닫기(선택)
  drawer?.addEventListener('click', (e) => {
    if (e.target.closest('a')) closeDrawer();
  });

  </script>
</body>
</html>
