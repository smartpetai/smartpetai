<?php
	// -------------------------------------------------
	// 공통 헤더
	// -------------------------------------------------
	include "../inc/header.php";

	// (헤더에 없다면) 폰트어썸 로드 - 중복 로드되어도 무해
	echo '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">';
?>
<!doctype html>
<html lang="ko">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">

	<style>
		/* ---------------- 공통 탭 스타일 ---------------- */
		.an-tabs{ display:flex; gap:6px; border-bottom:1px solid #eee; margin:8px 0 12px; }
		.an-tab{
			padding:10px 14px; border:1px solid #eee; border-bottom:none;
			border-radius:10px 10px 0 0;
			background:#f8f9fb; cursor:pointer; font-weight:800; color:#333;
			transition:background .2s;
		}
		.an-tab[aria-selected="true"]{ background:#fff; color:#CF3A3A; border-color:#ddd; }
		.an-panel{ display:none; background:#fff;  box-sizing:border-box; }
		.an-panel.is-open{ display:block; }
		@media (max-width:640px){
			.an-tabs{ flex-wrap:wrap; }
			.an-tab{ flex:1 1 auto; text-align:center; font-size:4vw; }
		}

		/* ---------------- 음성 위젯 ---------------- */
		#vn-pref.vn-wrap{
			width:100%; max-width:100%;
			margin:10px auto; padding:4vw;
			border:1px solid #e6e6e6; border-radius:14px; background:#fff; box-sizing:border-box;
		}
		.vn-row{ display:flex; gap:8px; align-items:center; width:100%; }
		.vn-input{
			flex:1 1 auto; min-width:0; width:100%;
			border:1px solid #e6e6e6; border-radius:12px;
			padding:12px 14px; font-size:15px; box-sizing:border-box;
		}
		.vn-btn{
			display:inline-flex; align-items:center; justify-content:center;
			gap:8px; padding:12px 14px; font-weight:800;
			border:1px solid #e6e6e6; border-radius:12px; background:#fff; cursor:pointer;
		}
		.vn-btn--accent{ background:#CF3A3A; color:#fff; border-color:#CF3A3A; }
		.vn-hero{
			margin-top:16px; padding:16px; width:100%;
			display:flex; flex-direction:column; align-items:center; justify-content:center;
			text-align:center; background:#fafafa; border:1px dashed #e6e6e6;
			border-radius:14px; overflow:hidden;
		}
		.vn-hero-btn{
			width:min(44vw,140px); aspect-ratio:1/1;
			border-radius:999px; border:none; cursor:pointer;
			background:#CF3A3A; color:#fff; display:grid; place-items:center;
			box-shadow:0 10px 24px rgba(207,58,58,.28);
		}
		.vn-hero-btn i{ font-size:min(18vw,44px); }
		.vn-hero-caption{ margin-top:10px; font-weight:900; color:#222; font-size:clamp(13px,3.6vw,15px); }
		.vn-hero-hint{ margin-top:4px; color:#777; font-size:clamp(11px,3.2vw,13px); }

		@media (max-width:640px){
			.vn-row{ flex-direction:column; align-items:stretch; gap:3.5vw; }
			.vn-input, .vn-btn{ width:100%; padding:3.2vw 3.6vw; font-size:clamp(14px,3.6vw,16px); }
			.vn-hero-btn{ width:min(52vw,120px); }
			.vn-hero-btn i{ font-size:min(20vw,40px); }
		}

		/* ====== SmartPetAI 내부 공통(네임스페이스 sp-) ====== */
		:root{ --sp-accent:#CF3A3A; --sp-accent-sub:#F4A307; --sp-radius:16px; --sp-bg:#f6f7f9; --sp-panel:#fff; --sp-border:#e6e6e6; --sp-muted:#777; }
		.sp-wrap{ width:min(1080px,100%); margin-inline:auto; padding:16px 0; }
		.sp-uploader{ display:block; }
		.sp-controls{ display:flex; flex-wrap:wrap; gap:10px; align-items:center; margin-bottom:14px; }
		.sp-btn{
			appearance:none; border:1px solid var(--sp-border); background:#fff; border-radius:10px;
			padding:10px 12px; font-weight:700; cursor:pointer; display:inline-flex; gap:8px; align-items:center;
		}
		.sp-btn:hover{ border-color:#d9d9d9; }
		.sp-btn.sp-accent{ background:var(--sp-accent); color:#fff; border-color:var(--sp-accent); }
		.sp-input{ min-width:260px; flex:1 1 260px; border:1px solid var(--sp-border); border-radius:10px; padding:10px 12px; background:#fff; outline:none; }
		.sp-input:focus{ border-color:#ccc; }
		.sp-hint{ color:var(--sp-muted); }
		.sp-grid2{ display:grid !important; grid-template-columns:repeat(2, minmax(0,1fr)); gap:16px; width:100%; align-items:start; }
		@media (max-width:900px){ .sp-grid2{ grid-template-columns:1fr; } }
		.sp-panel{ float:none !important; background:var(--sp-panel); border:1px solid var(--sp-border); border-radius:20px; padding:14px; box-shadow:0 1px 2px rgba(0,0,0,.03); }
		.sp-panel-title{ font-weight:900; margin:6px 0 12px; }
		.sp-preview-box, .sp-result-box{
			background:#0f1115; border-radius:16px; color:#eee; min-height:220px;
			display:flex; align-items:center; justify-content:center; position:relative; overflow:hidden;
		}
		#sp-preview-img{ max-width:100%; max-height:420px; display:none; }
		#sp-empty{ color:#b5bac1; }
		.sp-result-box{ background:#fff; color:#333; min-height:220px; padding:14px; }
		.sp-raw{ margin-top:12px; }
		.sp-raw pre{ white-space:pre-wrap; word-break:break-word; background:#0f1115; color:#cdd9e5; border-radius:12px; padding:14px; }
		.sp-modal{ position:fixed; inset:0; background:rgba(0,0,0,.45); display:none; z-index:9999; }
		.sp-modal[aria-hidden="false"]{ display:block; }
		.sp-modal-sheet{
			position:absolute; left:50%; top:50%; transform:translate(-50%,-50%);
			width:min(720px,92%); background:#fff; border-radius:16px; overflow:hidden; display:flex; flex-direction:column;
		}
		.sp-modal-head{ display:flex; justify-content:space-between; align-items:center; padding:10px 12px; border-bottom:1px solid var(--sp-border); }
		.sp-modal-body{ padding:10px; display:flex; justify-content:center; align-items:center; background:#000; }
		#sp-video{ width:100%; height:auto; max-height:70vh; background:#000; }
		.sp-modal-foot{ display:flex; gap:10px; justify-content:flex-end; padding:10px; border-top:1px solid var(--sp-border); }
		.sp-x{ appearance:none; background:#fff; border:1px solid var(--sp-border); border-radius:8px; padding:8px; cursor:pointer; }
		.sp-hide{ display:none; }
		.sp-muted{ color:var(--sp-muted); }
		.sp-livecard{ background:#fff; border:1px solid var(--sp-border); border-radius:16px; padding:12px; }
		.sp-bars .row{ display:flex; align-items:center; gap:10px; margin:8px 0; }
		.sp-bars .label{ width:64px; text-transform:lowercase; font-weight:700; }
		.sp-bars .track{ flex:1; height:14px; background:#f3f4f6; border-radius:8px; overflow:hidden; position:relative; }
		.sp-bars .fill{ position:absolute; left:0; top:0; bottom:0; width:0%; opacity:.35; }
		.sp-bars .pct{ width:46px; text-align:right; font-size:12px; color:#6b7280; }
		.sp-bars .row.top .fill{ opacity:1; }
		.sp-panel-sep{ height:12px; }

		/* ===== MBTI(C-BARQ 스타일) 탭 ===== */
		.mbti-wrap{ width:min(980px,100%); margin:10px auto; padding:14px; }
		.mbti-card{ border:1px solid var(--sp-border); border-radius:16px; padding:12px; background:#fff; }
		.mbti-q{ display:grid; grid-template-columns:1fr 220px; gap:12px; align-items:center; padding:10px 0; border-bottom:1px dashed #eee; }
		.mbti-q:last-child{ border-bottom:none; }
		.mbti-q label{ font-weight:700; line-height:1.4; }
		.mbti-q .hint{ color:#6b7280; font-size:12px; margin-top:4px; }
		.mbti-q .ctrl{ display:flex; align-items:center; gap:8px; }
		.mbti-q input[type="range"]{ width:100%; }
		.mbti-actions{ display:flex; gap:8px; justify-content:flex-end; margin-top:12px; }
		.mbti-help{ color:#6b7280; font-size:12px; margin-bottom:8px; }
		@media (max-width:720px){
			.mbti-q{ grid-template-columns:1fr; }
		}
	</style>
</head>

<!-- GNB -->
<?php include "../inc/gnb.php"; ?>
<!-- //GNB -->

<body>

	<!-- ================= 탭 컨테이너 ================= -->
	<div class="an-tabs" role="tablist" aria-label="입력 방식 선택">
		<button class="an-tab" id="tab-photo" role="tab" aria-controls="panel-photo" aria-selected="true">📷 사진 분석</button>
		<button class="an-tab" id="tab-voice" role="tab" aria-controls="panel-voice" aria-selected="false">🎤 음성 검색</button>
		<button class="an-tab" id="tab-mbti" role="tab" aria-controls="panel-mbti" aria-selected="false">🧠 성향 테스트</button>
	</div>

	<!-- ================= 사진 탭 ================= -->
	<div id="panel-photo" class="an-panel is-open" role="tabpanel" aria-labelledby="tab-photo">
		<div id="photo-slot">

			<!-- ===== SmartPetAI: 이미지 업로드 + 카메라 촬영 ===== -->
			<div class="sp-wrap">
				<section class="sp-uploader" aria-label="이미지 업로드/분석">
					<div class="sp-controls">
						<label class="sp-btn">
							<i class="fa-solid fa-upload"></i>
							<input id="sp-file" type="file" accept="image/*" capture="environment" hidden>
							파일 선택
						</label>

						<button class="sp-btn" type="button" id="sp-open-cam">
							<i class="fa-solid fa-camera"></i> 카메라
						</button>

<!--
						<input id="sp-url" class="sp-input" type="url" placeholder="image_url 붙여넣기 (선택)" inputmode="url">
-->
						<button id="sp-analyze" class="sp-btn sp-accent" type="button">분석하기</button>
					</div>

					<div class="sp-grid2">
						<div class="sp-panel" id="sp-preview">
							<div class="sp-panel-title">미리보기</div>
							<div class="sp-preview-box">
								<img id="sp-preview-img" alt="미리보기" />
								<div id="sp-empty">이미지를 업로드하거나 촬영하세요.</div>
							</div>
						</div>

						<div class="sp-panel" id="sp-result">
							<div class="sp-panel-title">출력/분석</div>

							<div class="sp-livecard">
								<div id="sp-liveTop" class="sp-muted">대기 중…</div>
								<div id="sp-bars" class="sp-bars"></div>
							</div>

							<div class="sp-panel-sep"></div>
							<div class="sp-panel-title" style="margin-top:0">서버 결과</div>
							<div class="sp-result-box" id="sp-result-box">
								<em class="sp-muted">아직 결과가 없습니다.</em>
							</div>

							<!-- CTA 버튼 들어갈 자리 -->
							<div id="sp-cta-wrap" style="margin-top:12px"></div>
						</div>
					</div>

					<details class="sp-raw">
						<summary>상세 결과 보기</summary>
						<pre id="sp-raw"></pre>
					</details>
				</section>
			</div>

			<!-- ===== 카메라 모달 ===== -->
			<div id="sp-cam-modal" class="sp-modal" aria-hidden="true">
				<div class="sp-modal-sheet">
					<div class="sp-modal-head">
						<strong>카메라</strong>
						<button type="button" class="sp-x" id="sp-cam-close"><i class="fa-solid fa-xmark"></i></button>
					</div>
					<div class="sp-modal-body">
						<video id="sp-video" autoplay playsinline muted></video>
						<canvas id="sp-canvas" class="sp-hide"></canvas>
					</div>
					<div class="sp-modal-foot">
						<button class="sp-btn" id="sp-switch">전/후면 전환</button>
						<button class="sp-btn sp-accent" id="sp-snap"><i class="fa-solid fa-circle-dot"></i> 촬영</button>
					</div>
				</div>
			</div>

		</div>
	</div>

	<!-- ================= 음성 탭 ================= -->
	<div id="panel-voice" class="an-panel" role="tabpanel" aria-labelledby="tab-voice">
		<div id="voice-slot">
			<div class="vn-wrap" id="vn-pref">
				<div class="vn-row">
					<input id="vn-input" class="vn-input" type="text" placeholder="예) 활발한 강아지, 닥스훈트 찾아줘">
					<button id="vn-go" class="vn-btn vn-btn--accent" type="button" title="추천 검색">
						<i class="fa-solid fa-paw"></i> 추천
					</button>
				</div>

				<div class="vn-hero">
					<button id="vn-hero-mic" class="vn-hero-btn" type="button" title="말해서 입력하기">
						<i class="fa-solid fa-microphone"></i>
					</button>
					<div class="vn-hero-caption">말해서 검색</div>
					<div class="vn-hero-hint">예) “조용한 고양이”, “왕관앵무 추천”, “엔젤피쉬 보여줘”</div>
				</div>

				<div id="vn-chips" style="margin-top:10px;display:flex;gap:6px;flex-wrap:wrap"></div>
			</div>
		</div>
	</div>

	<!-- ================= 성향(MBTI) 탭 ================= -->
	<div id="panel-mbti" class="an-panel" role="tabpanel" aria-labelledby="tab-mbti">
		<div class="mbti-wrap">
			<div class="mbti-help">C-BARQ 문항을 참고한 10개의 성향 지표(1=전혀 아니다 ~ 5=매우 그렇다)를 선택하면, 당신과 잘 맞는 <b>강아지 품종</b>을 추천해 드립니다.</div>
			<div class="mbti-card">
				<div class="mbti-q">
					<label for="q1">활동성 / 에너지 레벨</label>
					<div class="ctrl">
						<input id="q1" type="range" min="1" max="5" value="3"><span id="q1v">3</span>
					</div>
				</div>
				<div class="mbti-q">
					<label for="q2">사람 친화력(낯선 사람 포함)</label>
					<div class="ctrl">
						<input id="q2" type="range" min="1" max="5" value="3"><span id="q2v">3</span>
					</div>
				</div>
				<div class="mbti-q">
					<label for="q3">개-개 친화력(다른 개와의 사회성)</label>
					<div class="ctrl">
						<input id="q3" type="range" min="1" max="5" value="3"><span id="q3v">3</span>
					</div>
				</div>
				<div class="mbti-q">
					<label for="q4">훈련 난이도(복종/집중)</label>
					<div class="ctrl">
						<input id="q4" type="range" min="1" max="5" value="3"><span id="q4v">3</span>
					</div>
				</div>
				<div class="mbti-q">
					<label for="q5">분리불안 민감도</label>
					<div class="ctrl">
						<input id="q5" type="range" min="1" max="5" value="3"><span id="q5v">3</span>
					</div>
				</div>
				<div class="mbti-q">
					<label for="q6">소음/놀람에 대한 민감도</label>
					<div class="ctrl">
						<input id="q6" type="range" min="1" max="5" value="3"><span id="q6v">3</span>
					</div>
				</div>
				<div class="mbti-q">
					<label for="q7">낯선 사람/개에 대한 경계성</label>
					<div class="ctrl">
						<input id="q7" type="range" min="1" max="5" value="3"><span id="q7v">3</span>
					</div>
				</div>
				<div class="mbti-q">
					<label for="q8">사냥 본능(작은 동물 추격 성향)</label>
					<div class="ctrl">
						<input id="q8" type="range" min="1" max="5" value="3"><span id="q8v">3</span>
					</div>
				</div>
				<div class="mbti-q">
					<label for="q9">손질/그루밍 허용도</label>
					<div class="ctrl">
						<input id="q9" type="range" min="1" max="5" value="3"><span id="q9v">3</span>
					</div>
				</div>
				<div class="mbti-q">
					<label for="q10">독립성(스스로 잘 지내는 편)</label>
					<div class="ctrl">
						<input id="q10" type="range" min="1" max="5" value="3"><span id="q10v">3</span>
					</div>
				</div>

				<div class="mbti-actions">
					<button id="mbti-reset" class="sp-btn" type="button"><i class="fa-solid fa-rotate-left"></i> 초기화</button>
					<button id="mbti-run" class="sp-btn sp-accent" type="button"><i class="fa-solid fa-wand-magic-sparkles"></i> 결과 보기</button>
				</div>
			</div>

			<div style="margin-top:14px" class="sp-grid2">
				<div class="sp-panel">
					<div class="sp-panel-title">성향 기반 추천 결과</div>
					<div class="sp-result-box" id="mbti-result-box">
						<em class="sp-muted">슬라이더를 조정하고 [결과 보기]를 눌러주세요.</em>
					</div>
					<div id="mbti-cta-wrap" style="margin-top:12px"></div>
				</div>

				<div class="sp-panel">
					<div class="sp-panel-title">가이드</div>
					<div class="sp-livecard">
						<ul style="margin:0;padding-left:18px;color:#374151;line-height:1.6">
							<li>이 테스트는 <b>강아지</b> 중심(C-BARQ 영감) 간이 도구입니다.</li>
							<li>점수가 높을수록 항목 설명에 더 부합합니다(예: 활동성 5 = 매우 활발).</li>
							<li>결과의 상위 5개 품종을 확률로 정규화하여 제시합니다.</li>
							<li>하단 버튼으로 바로 <b>분양/입양</b> 또는 <b>실종찾기</b> 검색으로 이동합니다.</li>
						</ul>
					</div>
				</div>
			</div>

		</div>
	</div>

	<!-- ========== 라이브러리(사진 분석용) ========== -->
	<script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs@4.20.0/dist/tf.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/@teachablemachine/image@0.8/dist/teachablemachine-image.min.js"></script>

	<script>
		/* ---------------- 탭 스위치 ---------------- */
		const tabs=[...document.querySelectorAll('.an-tab')];
		const panels=[...document.querySelectorAll('.an-panel')];
		function openTab(id){
			tabs.forEach(t=>t.setAttribute('aria-selected',String(t.id===id)));
			panels.forEach(p=>p.classList.toggle('is-open','panel-'+id.split('tab-')[1]===p.id));
		}
		tabs.forEach(t=>t.addEventListener('click',()=>openTab(t.id)));
		document.querySelector('.an-tabs').addEventListener('keydown',e=>{
			if(!['ArrowRight','ArrowLeft'].includes(e.key))return;
			e.preventDefault();
			const i=tabs.findIndex(t=>t.getAttribute('aria-selected')==='true');
			const ni=(e.key==='ArrowRight'?i+1:i-1+tabs.length)%tabs.length;
			tabs[ni].focus();tabs[ni].click();
		});

		/* ---------------- 공통 정규화 ---------------- */
		function normalizeSpecies(raw){
			const s = String(raw||'').toLowerCase();
			if(/고양|cat|kitten/.test(s)) return '고양이';
			if(/앵무|조류|parrot|bird/.test(s)) return '앵무새';
			if(/물고기|열대어|fish|aqua/.test(s)) return '물고기';
			if(/파충|reptile|gecko|snake|도마뱀|거북/.test(s)) return '파충류';
			if(/개|강아지|dog|puppy/.test(s)) return '강아지';
			return '기타';
		}

		/* ---------------- 음성 기반 검색 ---------------- */
		(()=>{
			const MAP={'강아지':['전체','골든리트리버','닥스훈트','라보라도 리트리버','말티즈','말티푸','미니핀','보더콜리','보스톤테리어','비글','비숑프라제','시바견','시베리안 허스키','시츄','아메리카 코카스파니엘','요크셔테리어','웰쉬코기 카디건','잉글리쉬 코카스파니엘','스피츠','진돗개','치와와','토이푸들','퍼그','포메라니안','푸들','프랜치불독'],
			'고양이':['전체','노르웨이 숲','러시안 블루','렉돌','먼치킨','뱅갈','브리티쉬 숏헤어','샴','스코티쉬 폴드','아메리칸 숏헤어','아비시니안','페르시안','기타'],
			'앵무새':['전체','사랑앵무','왕관앵무','모란앵무','목도리앵무','미성앵무','카이큐','카나리아','카카리키','코뉴어','퀘이커','아프리카 회색앵무','기타'],
			'물고기':['전체','엔젤피쉬','니그로','블루볼 라미네지','알비노풀레드 구피','디스커스','기타열대어','레드크로우 가재','블루크로우 가재','관상새우','기타갑각류','수초','기타'],
			'파충류':['전체','육지거북','거북이','도마뱀','게코 도마뱀','스네이크','거미','전갈','팩맨','기타파충류','기타양서류','기타절지류','기타등각류'],
			'기타':['전체','햄스터','페럿','토끼','다람쥐','기니피그','고슴도치','닭','병아리','라쿤','미어캣','여우','기타']};
			const $=(s,r=document)=>r.querySelector(s);const ipt=$('#vn-input'),go=$('#vn-go'),heroMic=$('#vn-hero-mic'),chipBox=$('#vn-chips');
			function findSpecies(txt){return normalizeSpecies(txt)}
			function findBreed(species,txt){const list=MAP[species]||[];for(const b of list){if(b!=='전체'&&txt.includes(b))return b}return'전체'}
			function renderChips(c1,c2){chipBox.innerHTML=`<span style="border:1px solid #ddd;border-radius:999px;padding:5px 10px;font-size:13px;display:inline-flex;align-items:center;gap:6px"><i class="fa-solid fa-tag"></i>${c1}</span> <span style="border:1px solid #ddd;border-radius:999px;padding:5px 10px;font-size:13px;display:inline-flex;align-items:center;gap:6px"><i class="fa-solid fa-hashtag"></i>${c2}</span>`}
			function goSearch(c1,c2){
				const enc1 = encodeURIComponent(c1||'기타');
				const enc2 = encodeURIComponent(c2||'전체');
				const url  = `/mobile/search/individual_area.php/c_etcOp1/${enc1}/c_etcOp2/${enc2}?c_etcOp1=${enc1}&c_etcOp2=${enc2}`;
				try{ sessionStorage.setItem('spai_c1', enc1); sessionStorage.setItem('spai_c2', enc2);}catch(_){}
				location.href = url;
			}
			go.addEventListener('click',()=>{const val=ipt.value.trim();if(!val)return;const c1=findSpecies(val),c2=findBreed(c1,val);renderChips(c1,c2);goSearch(c1,c2)});
			let recog=null;if('webkitSpeechRecognition'in window){recog=new webkitSpeechRecognition();recog.lang='ko-KR';recog.continuous=false;recog.interimResults=false;recog.onstart=()=>heroMic.classList.add('is-active');recog.onend=()=>heroMic.classList.remove('is-active');recog.onresult=e=>{const txt=Array.from(e.results).map(r=>r[0].transcript).join(' ').trim();if(!txt)return;ipt.value=txt;const c1=findSpecies(txt),c2=findBreed(c1,txt);renderChips(c1,c2);goSearch(c1,c2)}}else{heroMic.disabled=true;heroMic.title='브라우저가 음성인식을 지원하지 않습니다.'}heroMic.addEventListener('click',()=>{if(recog){try{recog.start()}catch(_){}}})})();


		/* ---------------- SmartPetAI + TM ---------------- */
		function normPct(conf){
			let v = Number(conf);
			if (!isFinite(v) || v < 0) v = 0;
			if (v <= 1) v = v * 100;
			if (v > 0 && v < 1) return 1;
			return Math.round(Math.min(100, v));
		}

		function renderParsedResult(parsed){
			try{
				const p = parsed?.parsed || parsed;

				const species = normalizeSpecies(p?.species_ko || '');
				const topName  = (p?.breed_top?.name || '').trim();
				const topConf  = normPct(p?.breed_top?.confidence);

				const cands = Array.isArray(p?.breed_candidates) ? p.breed_candidates.slice(0,4) : [];

				let html = '';
				html += `<div style="display:flex;flex-direction:column;gap:10px">`;

				// 상단 대표 결과
				if (topName){
					html += `
					<div style="padding:12px;border:1px solid #eee;border-radius:12px">
						<div style="font-weight:800;margin-bottom:6px">대표 추정</div>
						<div><b>${species}</b> · <b>${topName}</b> <span style="color:#6b7280">(${topConf}%)</span></div>
					</div>`;
				}

				// 후보 리스트(상위 4)
				if (cands.length){
					html += `<div style="padding:12px;border:1px solid #eee;border-radius:12px">
						<div style="font-weight:800;margin-bottom:6px">다른 가능성(상위 4)</div>
						<ul style="margin:0;padding-left:18px">`;
					for (const it of cands){
						const n = (it?.name || '').trim();
						if(!n) continue;
						const pc = normPct(it?.confidence);
						html += `<li>${n} <span style="color:#6b7280">(${pc}%)</span></li>`;
					}
					html += `</ul></div>`;
				}

				// 긴 설명(특징/성격)
				const traitsText = (p?.traits_text || '').trim();
				const tempsText  = (p?.temperament_text || '').trim();
				const traitsArr  = Array.isArray(p?.traits) ? p.traits : [];
				const tempsArr   = Array.isArray(p?.temperament) ? p.temperament : [];

				if (traitsText){
					html += `<div style="padding:12px;border:1px solid #eee;border-radius:12px"><div style="font-weight:800;margin-bottom:6px">특징</div><div style="color:#374151;line-height:1.6">${traitsText}</div></div>`;
				}else if (traitsArr.length){
					html += `<div style="padding:12px;border:1px solid #eee;border-radius:12px"><div style="font-weight:800;margin-bottom:6px">특징</div><div>${traitsArr.map(t=>`<span class="tag" style="display:inline-block;border:1px solid #e5e7eb;border-radius:9999px;padding:2px 8px;margin:2px 6px 2px 0;font-size:12px">${t}</span>`).join('')}</div></div>`;
				}

				if (tempsText){
					html += `<div style="padding:12px;border:1px solid #eee;border-radius:12px"><div style="font-weight:800;margin-bottom:6px">성격</div><div style="color:#374151;line-height:1.6">${tempsText}</div></div>`;
				}else if (tempsArr.length){
					html += `<div style="padding:12px;border:1px solid #eee;border-radius:12px"><div style="font-weight:800;margin-bottom:6px">성격</div><div>${tempsArr.map(t=>`<span class="tag" style="display:inline-block;border:1px solid #e5e7eb;border-radius:9999px;padding:2px 8px;margin:2px 6px 2px 0;font-size:12px">${t}</span>`).join('')}</div></div>`;
				}

				html += `</div>`;
				return html || '<em class="sp-muted">파싱된 결과가 없습니다.</em>';
			}catch(_){
				return '<em class="sp-muted">파싱된 결과가 없습니다.</em>';
			}
		}

		(()=>{
			const $ = (sel, root=document) => root.querySelector(sel);

			/* 경로/엔드포인트 */
			const MODEL_DIR = ".";
			const MODEL_URL = MODEL_DIR + "/model.json";
			const META_URL  = MODEL_DIR + "/metadata.json";
			const ANALYZE_URL = "./analyze.php"; // 동일 폴더

			/* DOM */
			const fileInput=$('#sp-file'), urlInput=$('#sp-url'), analyzeBtn=$('#sp-analyze');
			const previewImg=$('#sp-preview-img'), emptyMsg=$('#sp-empty'), resultBox=$('#sp-result-box'), rawBox=$('#sp-raw');
			const camModal=$('#sp-cam-modal'), videoEl=$('#sp-video'), canvasEl=$('#sp-canvas');
			const btnOpen=$('#sp-open-cam'), btnClose=$('#sp-cam-close'), btnSnap=$('#sp-snap'), btnSwitch=$('#sp-switch');
			const barsWrap=$('#sp-bars'), liveTopEl=$('#sp-liveTop'), ctaWrap=$('#sp-cta-wrap');

			/* 상태 */
			let model=null, labels=[], rafId=null, stream=null, usingEnv=true;
			const EMA_ALPHA=0.35, INFER_FPS=10;
			let smooth={};

			/* 라벨/색상 */
			const KNOWN_LABELS=['heart','long','oval','round','square'];
			const COLORS={heart:"#e67e22",long:"#e57373",oval:"#64b5f6",round:"#90caf9",square:"#ffcc80"};
			const FALLBACK=["#8b5cf6","#22c55e","#06b6d4","#f59e0b","#ef4444","#10b981"];
			const colorFor=(lab,i)=>COLORS[lab]||FALLBACK[i%FALLBACK.length];

			const pctNum = n => Math.max(0, Math.min(1, n)) * 100;
			const pctText = n => {
				const v = pctNum(n);
				if (v > 0 && v < 1) return '1%';
				return Math.round(v) + '%';
			};

			/* 초기 막대 생성 */
			function ensureBars(){
				if(!labels?.length) labels=[...KNOWN_LABELS];
				if(barsWrap.childElementCount>0) return;
				barsWrap.innerHTML=''; smooth={};
				labels.forEach((lab,i)=>{
					const row=document.createElement('div'); row.className='row'; row.dataset.label=lab;
					const labEl=document.createElement('div'); labEl.className='label'; labEl.textContent=lab; labEl.style.color=colorFor(lab,i);
					const track=document.createElement('div'); track.className='track';
					const fill=document.createElement('div'); fill.className='fill'; fill.style.background=colorFor(lab,i); fill.style.width='0%';
					const p=document.createElement('div'); p.className='pct'; p.textContent='0%';
					track.appendChild(fill); row.appendChild(labEl); row.appendChild(track); row.appendChild(p);
					barsWrap.appendChild(row); smooth[lab]=0;
				});
				liveTopEl.textContent='대기 중…';
			}

			/* TM 로드 */
			async function loadModel(){
				if(model) return true;
				ensureBars();
				try{
					model=await tmImage.load(MODEL_URL, META_URL);
					const labs=model.getClassLabels?model.getClassLabels():(model?.metadata?.labels||[]);
					if(labs?.length){ labels=labs; barsWrap.innerHTML=''; ensureBars(); }
					return true;
				}catch(err){
					rawBox.textContent = 'TM 모델 로드 실패: ' + String(err);
					return false;
				}
			}

			/* 막대 업데이트 */
			function updateBarsFromPreds(preds){
				const predLabels = Array.isArray(preds) ? preds.map(p=>p.className) : [];
				const needRebuild = predLabels.length && predLabels.some(l=>!labels.includes(l));
				if(needRebuild){
					labels = [...predLabels];
					barsWrap.innerHTML = '';
					ensureBars();
				}

				let topLab = '';
				let topVal = -1;

				labels.forEach(lab=>{
					const p = preds.find(x=>x.className===lab);
					const val = p ? p.probability : 0;
					const s = EMA_ALPHA*val + (1-EMA_ALPHA)*(smooth[lab]??0);
					smooth[lab] = s;

					const row = barsWrap.querySelector(`.row[data-label="${lab}"]`);
					if(row){
						const fill = row.querySelector('.fill');
						const pctEl = row.querySelector('.pct');
						fill.style.width = pctNum(s).toFixed(1) + '%';
						pctEl.textContent = pctText(s);
					}
					if(s>topVal){ topVal=s; topLab=lab; }
				});

				[...barsWrap.querySelectorAll('.row')].forEach(r=>r.classList.remove('top'));
				if(topLab){
					barsWrap.querySelector(`.row[data-label="${topLab}"]`)?.classList.add('top');
					liveTopEl.textContent = `실시간 예측(Teachable Machine): ${topLab} (${pctText(smooth[topLab])})`;
				}else{
					liveTopEl.textContent = '대기 중…';
				}
			}

			/* 프리뷰 표시 */
			previewImg.crossOrigin = "anonymous";
			fileInput?.addEventListener('change',e=>{
				const f=e.target.files?.[0]; if(!f) return;
				const url=URL.createObjectURL(f);
				previewImg.src=url; previewImg.style.display='block'; emptyMsg.style.display='none';
				previewImg.onload=async()=>{ URL.revokeObjectURL(url); if(await loadModel()) { try{ const preds=await model.predict(previewImg); updateBarsFromPreds(preds); }catch(_){/* noop */} } };
			});
			urlInput?.addEventListener('input',()=>{
				const v=urlInput?.value?.trim?.()||''; if(!v) return;
				previewImg.src=v; previewImg.style.display='block'; emptyMsg.style.display='none';
			});
			previewImg.addEventListener('load', async ()=>{
				if(await loadModel()){
					try{ const preds=await model.predict(previewImg); updateBarsFromPreds(preds); }catch(_){}
				}
			});

			/* 카메라 */
			async function openCamera(){
				await loadModel();
				try{
					stream=await navigator.mediaDevices.getUserMedia({video:{facingMode:usingEnv?'environment':'user'},audio:false});
					videoEl.srcObject=stream; camModal.setAttribute('aria-hidden','false'); startInferLoop();
				}catch(e){ alert('카메라 접근을 허용해 주세요.'); }
			}
			function startInferLoop(){
				let last=0;
				const loop=async(ts=0)=>{
					rafId=requestAnimationFrame(loop);
					if(!videoEl.videoWidth || !model) return;
					if(ts-last<1000/INFER_FPS) return;
					last=ts;
					try{
						const preds=await model.predict(videoEl);
						updateBarsFromPreds(preds);
					}catch(_){}
				}; loop();
			}
			function closeCamera(){ if(rafId){cancelAnimationFrame(rafId);rafId=null} camModal.setAttribute('aria-hidden','true'); stream?.getTracks().forEach(t=>t.stop()); stream=null; }
			btnOpen?.addEventListener('click',openCamera);
			btnClose?.addEventListener('click',closeCamera);
			btnSwitch?.addEventListener('click',async()=>{usingEnv=!usingEnv; stream?.getTracks().forEach(t=>t.stop()); await openCamera();});
			btnSnap?.addEventListener('click',()=>{
				if(!videoEl.videoWidth) return;
				canvasEl.width=videoEl.videoWidth; canvasEl.height=videoEl.videoHeight;
				canvasEl.getContext('2d').drawImage(videoEl,0,0,canvasEl.width,canvasEl.height);
				canvasEl.toBlob(b=>{
					if(!b) return;
					const f=new File([b],`camera_${Date.now()}.jpg`,{type:'image/jpeg'});
					const dt=new DataTransfer(); dt.items.add(f); fileInput.files=dt.files;
					const url=URL.createObjectURL(f); previewImg.src=url; previewImg.style.display='block'; emptyMsg.style.display='none';
					previewImg.onload=()=>URL.revokeObjectURL(url);
					closeCamera();
				},'image/jpeg',0.92);
			});

			/* 스냅샷 dataURL */
			function snapshotDataURL(q=0.92){
				try{
					if(videoEl.videoWidth){
						canvasEl.width=videoEl.videoWidth; canvasEl.height=videoEl.videoHeight;
						canvasEl.getContext('2d').drawImage(videoEl,0,0,canvasEl.width,canvasEl.height);
						return canvasEl.toDataURL('image/jpeg',q);
					}
					if(previewImg.naturalWidth){
						canvasEl.width=previewImg.naturalWidth; canvasEl.height=previewImg.naturalHeight;
						canvasEl.getContext('2d').drawImage(previewImg,0,0,canvasEl.width,canvasEl.height);
						return canvasEl.toDataURL('image/jpeg',q);
					}
				}catch(_){ }
				return '';
			}

			/* CTA 버튼 (분양/입양 & 실종찾기) —— c_etcOp1 + c_etcOp2 */
			function renderCTA(breed, speciesRaw){
				const targetWrap = ctaWrap; // 사진탭 기본
				targetWrap.innerHTML='';
				if(!breed) return;

				const species = normalizeSpecies(speciesRaw);
				const enc1 = encodeURIComponent(species);
				const enc2 = encodeURIComponent(breed);

				const box=document.createElement('div');
				box.style.display='grid';
				box.style.gridTemplateColumns='1fr 1fr';
				box.style.gap='10px';

				const btn1=document.createElement('a');
				btn1.className='sp-btn sp-accent';
				btn1.style.justifyContent='center';
				btn1.href = `/mobile/search/individual_area.php/c_etcOp1/${enc1}/c_etcOp2/${enc2}?c_etcOp1=${enc1}&c_etcOp2=${enc2}`;
				btn1.innerHTML='<i class="fa-solid fa-paw"></i> 분양/입양 보기';
				btn1.addEventListener('click',()=>{ try{ sessionStorage.setItem('spai_c1', enc1); sessionStorage.setItem('spai_c2', enc2);}catch(_){}});

				const btn2=document.createElement('a');
				btn2.className='sp-btn';
				btn2.style.justifyContent='center';
				btn2.href = `/mobile/search/find_area.php/c_etcOp1/${enc1}/c_etcOp2/${enc2}?c_etcOp1=${enc1}&c_etcOp2=${enc2}`;
				btn2.innerHTML='<i class="fa-solid fa-magnifying-glass-location"></i> 실종찾기';
				btn2.addEventListener('click',()=>{ try{ sessionStorage.setItem('spai_c1', enc1); sessionStorage.setItem('spai_c2', enc2);}catch(_){}});

				box.appendChild(btn1);
				box.appendChild(btn2);
				targetWrap.appendChild(box);
			}

			/* ------------ 분석 버튼 ------------ */
			document.getElementById('sp-analyze')?.addEventListener('click', async ()=>{
				ensureBars();
				ctaWrap.innerHTML='';
				resultBox.innerHTML='<span class="sp-muted">분석 중...</span>';
				rawBox.textContent='';

				await loadModel();
				if(model && previewImg.naturalWidth){
					try{ updateBarsFromPreds(await model.predict(previewImg)); }catch(_){}
				}

				const dataUrl=snapshotDataURL(0.92);
				const f=fileInput.files?.[0];
				const imageUrl = urlInput?.value?.trim?.() || '';

				if(!dataUrl && !f && !imageUrl){
					resultBox.innerHTML='<b style="color:#c33">이미지가 필요합니다.</b>';
					return;
				}

				try{
					const fd=new FormData();
					if(dataUrl){ fd.append('image_base64', dataUrl); }
					else if(f){ fd.append('file', f); }
					else if(imageUrl){ fd.append('image_url', imageUrl); }

					// 정확도/설명 강화 스키마
					fd.append('prompt', `이미지 속 반려견의 품종을 아래 '강아지 표준 목록' 중에서만 추론해 JSON만 반환하세요.
- 반환은 반드시 JSON 하나만. 마크다운/문장 금지.
- breed_top은 최상위 1개, breed_candidates는 상위 4개(총 5개) 확률 합이 1.0이 되도록 확률값(0~1)로 주세요.
- traits_text, temperament_text에 각 3~6문장 수준의 한국어 설명을 자세하게 작성하세요(지식+시각근거 포함).
- 만약 "허스키", "코카스파니엘" 등 약칭/포괄어가 감지되면 아래 표준명으로 매핑하세요.

[강아지 표준 목록]
골든리트리버, 닥스훈트, 라보라도 리트리버, 말티즈, 말티푸, 미니핀, 보더콜리, 보스톤테리어, 비글,
비숑프라제, 시바견, 시베리안 허스키, 시츄, 아메리카 코카스파니엘, 요크셔테리어, 웰쉬코기 카디건,
잉글리쉬 코카스파니엘, 스피츠, 진돗개, 치와와, 토이푸들, 퍼그, 포메라니안, 푸들, 프랜치불독

응답 스키마:
{"species_ko":"강아지","breed_top":{"name":"<표준 품종명>","confidence":0.0},"breed_candidates":[{"name":"<표준 품종명>","confidence":0.0}],"traits_text":"문단형 한국어 설명","temperament_text":"문단형 한국어 설명","traits":["특징1","특징2"],"temperament":["성격1","성격2"]}`);

					const r=await fetch(ANALYZE_URL,{method:'POST',body:fd});

					const clone = r.clone();
					let bodyText = await clone.text();
					let parsed = null;
					try{ parsed = JSON.parse(bodyText); }catch(_){}
					if(!r.ok){
						resultBox.innerHTML = `<div style="color:#b91c1c"><b>HTTP ${r.status}</b> - 분석 요청 실패</div>`;
						rawBox.textContent = bodyText || `status=${r.status}`;
						return;
					}
					if(!parsed){
						resultBox.innerHTML = `<div style="color:#b91c1c"><b>응답 파싱 실패</b></div>`;
						rawBox.textContent = bodyText;
						return;
					}

					// 정상 처리
					const clientHtml = renderParsedResult(parsed);
					resultBox.innerHTML = clientHtml;

					rawBox.textContent = JSON.stringify(parsed, null, 2);

					// CTA
					let breed = '';
					let speciesRaw = '';
					const p = parsed?.parsed || parsed;
					if(p){
						speciesRaw = p?.species_ko || '';
						breed = (p?.breed_top?.name || '').trim()
							|| (Array.isArray(p?.breed_candidates) && p.breed_candidates.length ? (p.breed_candidates[0]?.name || '').trim() : '');
					}
					renderCTA(breed, speciesRaw);

				}catch(err){
					resultBox.innerHTML='<b style="color:#c33">분석 요청 실패 (JS)</b>';
					rawBox.textContent=String(err);
				}
			});

			ensureBars();
			document.addEventListener('visibilitychange',()=>{ if(document.hidden) closeCamera(); });

			/* ===================== MBTI(성향) 계산 로직 ===================== */

			// 1) 품종 프로파일(0~5 선호치). C-BARQ에서 흔한 축 몇 개를 간이 매핑.
			//    [활동성, 사람친화, 개친화, 훈련용이, 분리불안, 소음민감, 경계성, 사냥본능, 그루밍허용, 독립성]
			const BREED_PROFILES = {
				'골든리트리버':           [4, 5, 4, 5, 2, 2, 2, 2, 4, 2],
				'라보라도 리트리버':      [4, 5, 4, 5, 2, 2, 2, 3, 4, 2],
				'보더콜리':               [5, 4, 4, 5, 2, 3, 2, 3, 3, 2],
				'시베리안 허스키':        [5, 3, 4, 3, 3, 3, 3, 4, 3, 4],
				'웰쉬코기 카디건':        [4, 4, 3, 4, 3, 3, 3, 2, 3, 3],
				'비글':                   [4, 4, 4, 3, 3, 3, 2, 4, 3, 3],
				'프랜치불독':             [2, 4, 3, 3, 3, 2, 2, 2, 3, 3],
				'푸들':                   [3, 4, 4, 5, 3, 2, 2, 2, 4, 3],
				'토이푸들':               [3, 4, 4, 5, 3, 3, 2, 2, 4, 3],
				'비숑프라제':             [3, 4, 4, 4, 3, 3, 2, 2, 4, 3],
				'말티즈':                 [2, 4, 3, 4, 3, 3, 2, 1, 4, 3],
				'말티푸':                 [2, 4, 3, 4, 3, 3, 2, 1, 4, 3],
				'포메라니안':             [3, 4, 3, 4, 3, 4, 3, 2, 3, 3],
				'요크셔테리어':           [3, 4, 3, 3, 3, 3, 3, 3, 3, 3],
				'시츄':                   [2, 4, 3, 3, 2, 2, 2, 1, 4, 3],
				'닥스훈트':               [3, 3, 3, 3, 3, 3, 3, 4, 3, 4],
				'치와와':                 [2, 3, 3, 3, 3, 4, 3, 2, 3, 4],
				'스피츠':                 [3, 3, 3, 3, 3, 3, 3, 2, 3, 3],
				'진돗개':                 [4, 3, 3, 3, 2, 3, 4, 4, 3, 5],
				'시바견':                 [3, 3, 3, 3, 2, 3, 4, 3, 3, 5],
				'보스톤테리어':           [3, 4, 3, 4, 3, 2, 2, 2, 3, 3],
				'퍼그':                   [2, 4, 3, 3, 3, 3, 2, 1, 3, 3],
				'아메리카 코카스파니엘':   [3, 4, 4, 4, 3, 3, 2, 2, 3, 3],
				'잉글리쉬 코카스파니엘':   [3, 4, 4, 4, 3, 3, 2, 2, 3, 3]
			};

			// 2) 각 축의 가중치(중요도). 필요 시 조정.
			const W = [1.2, 1.0, 0.8, 1.1, 0.7, 0.6, 0.8, 0.7, 0.6, 0.8];

			// 3) 설명 빌더
			function makeDescriptions(vec){
				const [act, human, dog, train, sep, noise, guard, prey, groom, indep] = vec;
				const partsTrait = [];
				const partsTemp  = [];

				if(act>=4) partsTemp.push('높은 에너지와 활동성을 지닌 반려견과 잘 어울립니다.');
				else if(act<=2) partsTemp.push('차분하고 실내 생활 위주의 반려견을 선호합니다.');

				if(train>=4) partsTemp.push('훈련과 트릭 학습에서 성취감을 느끼는 편입니다.');
				else if(train<=2) partsTemp.push('훈련 난이도가 낮은 품종이 적합합니다.');

				if(human>=4) partsTemp.push('사람 친화력이 높은 반려견과의 교감을 선호합니다.');
				if(dog>=4) partsTemp.push('다른 반려견과도 잘 지내는 타입입니다.');
				if(guard>=4) partsTrait.push('경계심이 있어 초보자에게는 일관된 사회화 훈련이 필요합니다.');

				if(prey>=4) partsTrait.push('작은 동물에 대한 추격 성향이 있을 수 있어 산책 시 주의가 필요합니다.');
				if(groom<=2) partsTrait.push('그루밍을 자주 하지 않아도 되는 품종을 선호합니다.');
				if(indep>=4) partsTemp.push('독립성이 높은 반려견과 궁합이 좋습니다.');
				if(sep>=4) partsTrait.push('분리불안 경향이 있어 혼자 두는 시간이 긴 경우 적합하지 않을 수 있습니다.');
				if(noise>=4) partsTrait.push('소음에 민감할 수 있으므로 조용한 환경이 유리합니다.');

				if(!partsTrait.length) partsTrait.push('일상 관리가 비교적 수월한 중간 성향의 품종과 잘 맞습니다.');
				if(!partsTemp.length) partsTemp.push('가족과의 교감과 안정적인 생활 리듬을 선호합니다.');

				return {
					traits_text: partsTrait.join(' '),
					temperament_text: partsTemp.join(' ')
				};
			}

			// 4) 유틸
			const clamp=(v,min,max)=>Math.max(min,Math.min(max,v));
			const to5 = v => clamp(Math.round(v),1,5);

			// 5) DOM 참조
			const qs = Array.from({length:10},(_,i)=>document.getElementById('q'+(i+1)));
			const qvs= Array.from({length:10},(_,i)=>document.getElementById('q'+(i+1)+'v'));
			qs.forEach((el,i)=>el?.addEventListener('input',()=>{qvs[i].textContent=el.value}));

			const mbtiResultBox = document.getElementById('mbti-result-box');
			const mbtiCtaWrap   = document.getElementById('mbti-cta-wrap');

			// 6) 스코어 → 품종 점수
			function scoreBreeds(vec){
				// vec: [10축] 1~5
				const diffToScore = (u,b) => {
					// 가중 L1 거리 → 유사도
					let dist=0, wsum=0;
					for(let i=0;i<10;i++){
						dist += W[i]*Math.abs(u[i]-b[i]);
						wsum += W[i]*5; // 최대거리 5
					}
					const sim = 1 - (dist / wsum); // 0~1
					return clamp(sim, 0, 1);
				};

				const items = Object.entries(BREED_PROFILES).map(([name, prof])=>{
					const sim = diffToScore(vec, prof);
					return {name, sim};
				});
				items.sort((a,b)=>b.sim - a.sim);
				// 상위 5개 정규화
				const top = items.slice(0,5);
				const sum = top.reduce((s,x)=>s+x.sim,0) || 1;
				return top.map(x=>({name:x.name, confidence: x.sim/sum}));
			}

			// 7) 결과 렌더(사진탭과 동일 포맷 재사용)
			function renderMbti(vec){
				const cands = scoreBreeds(vec);
				const top   = cands[0];

				const desc  = makeDescriptions(vec);

				const payload = {
					species_ko: '강아지',
					breed_top: { name: top?.name || '', confidence: top?.confidence || 0 },
					breed_candidates: cands.slice(1),
					traits_text: desc.traits_text,
					temperament_text: desc.temperament_text,
					traits: [],
					temperament: []
				};

				mbtiResultBox.innerHTML = renderParsedResult(payload);

				// CTA(성향 탭 전용 컨테이너에 렌더)
				mbtiCtaWrap.innerHTML = '';
				if(top?.name){
					const enc1=encodeURIComponent('강아지');
					const enc2=encodeURIComponent(top.name);
					const box=document.createElement('div');
					box.style.display='grid'; box.style.gridTemplateColumns='1fr 1fr'; box.style.gap='10px';

					const a1=document.createElement('a');
					a1.className='sp-btn sp-accent'; a1.style.justifyContent='center';
					a1.href=`/mobile/search/individual_area.php/c_etcOp1/${enc1}/c_etcOp2/${enc2}?c_etcOp1=${enc1}&c_etcOp2=${enc2}`;
					a1.innerHTML='<i class="fa-solid fa-paw"></i> 분양/입양 보기';

					const a2=document.createElement('a');
					a2.className='sp-btn'; a2.style.justifyContent='center';
					a2.href=`/mobile/search/find_area.php/c_etcOp1/${enc1}/c_etcOp2/${enc2}?c_etcOp1=${enc1}&c_etcOp2=${enc2}`;
					a2.innerHTML='<i class="fa-solid fa-magnifying-glass-location"></i> 실종찾기';

					box.appendChild(a1); box.appendChild(a2);
					mbtiCtaWrap.appendChild(box);
				}
			}

			// 8) 버튼
			document.getElementById('mbti-run')?.addEventListener('click',()=>{
				const vec = qs.map(el=>Number(el.value||3)).map(to5);
				renderMbti(vec);
			});
			document.getElementById('mbti-reset')?.addEventListener('click',()=>{
				qs.forEach((el,i)=>{ el.value=3; qvs[i].textContent='3'; });
				mbtiResultBox.innerHTML = '<em class="sp-muted">슬라이더를 조정하고 [결과 보기]를 눌러주세요.</em>';
				mbtiCtaWrap.innerHTML = '';
			});
		})();
	</script>
</body>
</html>
