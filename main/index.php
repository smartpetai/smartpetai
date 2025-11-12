<?php
	// -------------------------------------------------
	// 공통 헤더
	// -------------------------------------------------
	include "../inc/header.php";

	// (헤더에 없다면) 폰트어썸 로드 - 중복 로드되어도 무해
	echo '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">';

	// 현재 URL (활성 탭 표시에 사용)
	$__uri = $_SERVER['REQUEST_URI'] ?? '';
?>
<style>
	*,
	*:before,
	*:after{ box-sizing: border-box; }

	.container{ max-width: 100%; margin: 0 auto; }

	/*hover style*/
	.mList2 a:hover{ text-decoration:none; color:#cf3a3a; }
</style>

<!-- GNB -->
<?php include "../inc/gnb.php"; ?>
<!-- //GNB -->

<!-- GNB와 컨텐츠 겹침 방지용 스페이서: JS가 GNB 실제 높이를 측정해 --gnb-h에 넣어줍니다 -->
<div class="gnb-spacer" aria-hidden="true"></div>

<div id="content">
	<style>
		:root{
			--accent:#CF3A3A;    /* 메인 레드 */
			--accent-sub:#F4A307;/* 포인트 옐로우 */
			--radius:20px;
			--gnb-h: 64px;       /* 초기값(실측 전). JS가 실제 값으로 덮어씀 */
		}

		/* ===== 겹침 방지 핵심 ===== */
		.gnb-spacer{
			height: calc(var(--gnb-h) + env(safe-area-inset-top, 0px));
		}

		#content{ position:relative; overflow-x:clip; }
		#content *{ box-sizing:border-box; }
		#content a{ color:inherit; text-decoration:none; }

		/* ▼ homeWrap: 메인 컨테이너 */
		#content .homeWrap{
			width:min(980px,100%);
			max-width:980px;
			margin-inline:auto;
			/* GNB와 하단 탭 모두 고려한 패딩 */
			padding:16px 16px calc(250px + env(safe-area-inset-bottom));
			position:relative;
		}
		#content .homeWrap::after{ content:""; display:block; clear:both; }

		/* ▼ homeGrid: 2열 그리드 */
		#content .homeGrid{
			display:grid;
			grid-template-columns:repeat(2,minmax(0,1fr));
			gap:14px;
			width:100%;
			overflow:visible;
		}
		@media(min-width:720px){ #content .homeGrid{ gap:18px; } }
		@media(max-width:350px){ #content .homeGrid{ grid-template-columns:repeat(1,minmax(0,1fr)); } }

		/* ▼ homeCard */
		#content .homeCard{
			display:block;
			border:1px solid #f0dada;
			border-radius:var(--radius);
			padding:28px 16px 22px;
			text-align:center;
			position:relative;
			overflow:hidden;
			background:none;
			transition:transform .18s ease,border-color .18s ease,background-color .18s ease;
			cursor:pointer;
			transform-origin:center;
			will-change:transform;
		}
		#content .homeCard:hover{
			transform:scale(1.01) translateY(-2px);
			border-color:#f7cfcf;
			background:rgba(244,163,7,.06);
		}
		#content .homeCard:active{ transform:scale(0.995) translateY(0); }

		#content .homeCard::before{
			content:"";
			position:absolute;
			inset:-2px -2px auto -2px;
			height:4px;
			background:linear-gradient(90deg,var(--accent),var(--accent-sub));
			border-radius:20px 20px 0 0;
		}
		#content .homeCard .icon{
			font-size:28px;
			color:var(--accent);
			margin-bottom:12px;
			transition:transform .18s ease,color .18s ease;
		}
		#content .homeCard:hover .icon{ color:var(--accent-sub); transform:translateY(-1px); }
		#content .homeCard .title{
			font-size:17px; font-weight:900; color:var(--accent); margin:0 0 6px;
		}
		#content .homeCard .desc{
			font-size:13px; color:#5b4545; margin:0;
		}

		/* ▼ 하단 탭바 */
		#content .homeTabbar{
			position:fixed; bottom:0; left:0; right:0; z-index:9999;
			display:grid; grid-template-columns:repeat(4,1fr);
			border-top:1px solid rgba(0,0,0,.06);
			background:rgba(255,255,255,.9);
			backdrop-filter:saturate(160%) blur(10px);
			-webkit-backdrop-filter:saturate(160%) blur(10px);
		}
		#content .homeTabbar a{
			display:flex; flex-direction:column; align-items:center; justify-content:center;
			padding:10px 6px;
			color:#8b6666; font-size:12.5px; text-decoration:none;
			transition:color .2s,transform .15s;
		}
		#content .homeTabbar a .ico{ font-size:20px; line-height:1; }
		#content .homeTabbar .lbl{ margin-top:2px; font-weight:600; }
		#content .homeTabbar a.on{ color:var(--accent); font-weight:700; position:relative; }
		#content .homeTabbar a.on::after{
			content:"";
			position:absolute; bottom:4px; left:50%; transform:translateX(-50%);
			width:24px; height:2px; border-radius:2px;
			background:linear-gradient(90deg,var(--accent),var(--accent-sub));
		}
		@supports(padding:max(0px)){
			#content .homeTabbar{ padding-bottom:max(env(safe-area-inset-bottom),0px); }
		}
		footer, .footer{ position:static !important; }

		/* ====== 높이/오버플로우 제한 해제 패치 ====== */
		html, body{
			height:auto !important;
			overflow-y:auto !important;
		}
		#content{
			display:block !important;
			height:auto !important;
			max-height:none !important;
			min-height:0 !important;
			overflow-y:visible !important;
		}
		#content .homeWrap{
			height:auto !important;
			max-height:none !important;
			min-height:0 !important;
			overflow:visible !important;
		}
		main, .container, .content, .contents, .page-wrap{
			height:auto !important;
			max-height:none !important;
			min-height:0 !important;
			overflow:visible !important;
		}
		#content .homeGrid{ overflow:visible !important; }
	</style>

	<!-- 메인 6카드 -->
	<div class="homeWrap">
		<section class="homeGrid" aria-label="핵심 메뉴">
			<a class="homeCard" href="../ai/index.php">
				<i class="fa-solid fa-robot icon"></i>
				<h2 class="title">AI 분석</h2>
				<p class="desc">AI가 사진으로<br>반려동물을 추천합니다.</p>
			</a>
			<a class="homeCard" href="../ai/mbti.php">
				<i class="fa-solid fa-brain icon"></i>
				<h2 class="title">AI 성격분석</h2>
				<p class="desc">견종 선택으로<br>성격 유형을 분석합니다.</p>
			</a>
			<a class="homeCard" href="../search/individual_area.php">
				<i class="fa-solid fa-magnifying-glass icon"></i>
				<h2 class="title">압양·분양</h2>
				<p class="desc">반려동물을<br>빠르게 찾아보세요.</p>
			</a>
			<a class="homeCard" href="../mobile_register/m_registration_individual.php">
				<i class="fa-solid fa-plus icon"></i>
				<h2 class="title">분양·입양등록</h2>
				<p class="desc">분양·입양 정보를<br>등록할 수 있습니다.</p>
			</a>
			<a class="homeCard" href="../mobile_register/m_registration_find.php">
				<i class="fa-solid fa-plus icon"></i>
				<h2 class="title">실종·찾기등록</h2>
				<p class="desc">실종·찾기 정보를<br>등록할 수 있습니다.</p>
			</a>
			<a class="homeCard" href="../community/community_main.php">
				<i class="fa-solid fa-comments icon"></i>
				<h2 class="title">커뮤니티</h2>
				<p class="desc">반려인들이 소통하고<br>정보를 나눕니다.</p>
			</a>
		</section>
	</div>
</div>

<?php include "../ai/inc/footer.php"; ?>

<script>
	// ---- GNB 실제 높이를 읽어와 --gnb-h를 갱신(겹침 방지의 핵심) ----
	(function(){
		const pickGnb = () =>
			document.querySelector('#gnb') ||
			document.querySelector('.gnb') ||
			document.querySelector('.mGnbWrap') ||
			document.querySelector('.mGnb') ||
			document.querySelector('header') ||
			null;

		const setVar = () => {
			const g = pickGnb();
			const h = g ? g.offsetHeight : 64; // fallback
			document.documentElement.style.setProperty('--gnb-h', h + 'px');
		};

		// 초기 2회(레이아웃 안정화용) + 리사이즈/오리엔테이션/폰 UI 변화 대응
		setVar();
		window.addEventListener('load', setVar, { passive:true });
		window.addEventListener('resize', setVar, { passive:true });
		window.addEventListener('orientationchange', setVar, { passive:true });

		// GNB 내부 동적 변화에도 대응
		const gnbEl = pickGnb();
		if (window.ResizeObserver && gnbEl) {
			const ro = new ResizeObserver(() => setVar());
			ro.observe(gnbEl);
		}
	})();
</script>
