<?php
// SmartPetAI 공통 헤더 (component only) — 기존 CSS/커뮤니티 페이지 호환 포함
if (defined('M_HEADER_RENDERED')) return;
define('M_HEADER_RENDERED', true);

// 커뮤니티 메인 여부(기존 애니멀나라 리소스 필요)
$IS_COMMUNITY_MAIN = (strpos($_SERVER['PHP_SELF'] ?? '', '/community/community_main.php') !== false);
?>
<!-- ===== 기본 라이브러리 / 전역 CSS (중복 로드되어도 무해) ===== -->
<link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.6.0/css/all.min.css" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.6.0/css/v4-shims.min.css" crossorigin="anonymous">

<!-- 기존 사이트 공통 CSS (페이지 head에 없을 수 있어 여기서도 추가 로드) -->
<link rel="stylesheet" href="/css/general.css?v=20251105">
<link rel="stylesheet" href="/fonts/fontawesome/css/all.min.css"> <!-- 로컬 폴백(존재하면) -->
<?php if ($IS_COMMUNITY_MAIN): ?>
  <!-- 커뮤니티 메인에서 쓰는 기존 애니멀나라 리소스(필요 최소한) -->
  <link rel="stylesheet" href="/css/styles.css?ver=1.1">
  <link rel="stylesheet" href="/css/jquery.mCustomScrollbar.min.css">
  <script src="/js/jquery-3.7.1.min.js"></script>
  <script src="/js/menumaker.min.js"></script>
  <script src="/js/menu_script.js"></script>
<?php endif; ?>

<style>
  :root { --accent:#cf3a3a; }
  /* 스코프: 헤더 전용 */
  #m-header, #m-header *{
    box-sizing:border-box;
    font-family:'Pretendard','Noto Sans KR',system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;
  }
  #m-header{
    position:sticky; top:0; left:0; right:0; z-index:1000;
    background:linear-gradient(180deg,#f3f4f6 0%, #e5e7eb 100%);
    border-bottom:1px solid #d1d5db;
    padding-top:max(env(safe-area-inset-top),0px);
  }
  body.dark #m-header{
    background:linear-gradient(180deg,#1e293b 0%,#111827 100%);
    border-bottom-color:#374151;
  }
  #m-header::before{
    content:""; position:absolute; top:0; left:0; right:0; height:3px;
    background:var(--accent); border-radius:0 0 4px 4px; box-shadow:0 0 8px rgba(207,58,58,.4);
  }
  #m-header .bar{
    height:65px; display:grid; grid-template-columns:1fr auto;
    align-items:center; padding:0 15px; max-width:980px; margin:0 auto; column-gap:16px;
  }
  #m-header .logo{
    justify-self:start; display:inline-flex; align-items:center; text-decoration:none; min-width:0;
  }
  #m-header .logo img{ height:50px; width:auto; object-fit:contain; display:block; image-rendering:auto; }

  /* 등록 버튼: 외부 CSS가 숨겨도 보이도록 방어 */
  #m-header .cta-btn{
    justify-self:end; background:var(--accent); color:#fff;
    font-size:14px; font-weight:800; border:none; border-radius:14px;
    padding:9px 14px; display:inline-flex !important; visibility:visible !important; opacity:1 !important;
    align-items:center; gap:8px; line-height:1; cursor:pointer; text-decoration:none;
    box-shadow:0 0 6px rgba(207,58,58,.4),0 0 16px rgba(207,58,58,.35),0 0 24px rgba(207,58,58,.25);
    transition:all .25s ease; white-space:nowrap;
  }
  #m-header .cta-btn i{ font-size:16px; line-height:1; display:inline-block; }
  #m-header .cta-btn:hover{
    box-shadow:0 0 8px rgba(207,58,58,.55),0 0 18px rgba(207,58,58,.45),0 0 26px rgba(207,58,58,.35);
    transform:translateY(-1px);
  }
  #m-header .cta-btn:active{ transform:scale(.96); box-shadow:0 0 4px rgba(207,58,58,.4),0 0 12px rgba(207,58,58,.3); }

  @media (max-width:360px){
    #m-header .bar{ padding:0 10px; }
    #m-header .logo img{ height:46px; }
    #m-header .cta-btn{ padding:8px 12px; font-size:13px; border-radius:12px; }
  }
</style>



<!-- 헤더 HTML -->
<div id="m-header" role="banner" aria-label="상단 헤더">
  <div class="bar">
    <a href="/main.php" class="logo" aria-label="홈">
      <img src="/img/logo/pet_logo.png" alt="로고">
    </a>
    <a href="/adopt/adopt_write.php" class="cta-btn" aria-label="등록">
      <i class="fa fa-plus" aria-hidden="true"></i><span>등록</span>
    </a>
  </div>
</div>

<script>
/* ✅ 안전망: 페이지에 기본 CSS가 정말 없을 때만 한 번 더 삽입 */
(function(){
  var need =
    !document.querySelector('link[href*="/css/general.css"],link[href*="/general.css"],link[href*="/css/styles.css"]');
  if(need){
    var link=document.createElement('link');
    link.rel='stylesheet';
    link.href='/css/general.css?v=20251105';
    document.head.appendChild(link);
  }
})();
</script>
