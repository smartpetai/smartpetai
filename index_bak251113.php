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
			transition:background-color .15s ease;
		}
		.vn-hero-btn i{ font-size:min(18vw,44px); }
		.vn-hero-caption{ margin-top:10px; font-weight:900; color:#222; font-size:clamp(13px,3.6vw,15px); }
		.vn-hero-hint{ margin-top:4px; color:#777; font-size:clamp(11px,3.2vw,13px); }
		/* 듣는 중 → 파랑 */
		.vn-hero-btn.listening{ background:#2563eb; }

		/* 추천 종 결과 카드 (음성 탭 전용) */
		#vn-result{ margin-top:14px; }
		.vn-card{ border:1px solid #e5e7eb; border-radius:14px; overflow:hidden; background:#fff; }
		.vn-card .head{ padding:12px; display:flex; align-items:center; gap:8px; font-weight:900; }
		.vn-card .imgbox{ width:100%; background:#000; display:flex; align-items:center; justify-content:center; }
		.vn-card .imgbox img{ width:100%; height:auto; display:block; max-height:340px; object-fit:cover; }
		.vn-card .body{ padding:12px; display:flex; flex-direction:column; gap:8px; }
		.vn-cta{ margin-top:10px; display:grid; grid-template-columns:1fr 1fr; gap:10px; }
		.vn-cta a{ text-align:center; text-decoration:none; }

		@media (max-width:640px){
			.vn-row{ flex-direction:column; align-items:stretch; gap:3.5vw; }
			.vn-input{ width:100%; padding:3.2vw 3.6vw; font-size:clamp(14px,3.6vw,16px); }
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
		.sp-muted{ color:#777; }
		.sp-livecard{ background:#fff; border:1px solid var(--sp-border); border-radius:16px; padding:12px; }
		.sp-bars .row{ display:flex; align-items:center; gap:10px; margin:8px 0; }
		.sp-bars .label{ width:64px; text-transform:lowercase; font-weight:700; }
		.sp-bars .track{ flex:1; height:14px; background:#f3f4f6; border-radius:8px; overflow:hidden; position:relative; }
		.sp-bars .fill{ position:absolute; left:0; top:0; bottom:0; width:0%; opacity:.35; }
		.sp-bars .pct{ width:46px; text-align:right; font-size:12px; color:#6b7280; }
		.sp-bars .row.top .fill{ opacity:1; }
		.sp-panel-sep{ height:12px; }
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
				</div>

				<div class="vn-hero">
					<button id="vn-hero-mic" class="vn-hero-btn" type="button" title="말해서 입력하기">
						<i class="fa-solid fa-microphone"></i>
					</button>
					<div class="vn-hero-caption">말해서 검색</div>
					<div class="vn-hero-hint">예) “조용한 고양이”, “왕관앵무 추천”, “엔젤피쉬 보여줘”</div>
				</div>

				<!-- 음성 결과 카드(추천 종 + 관련 이미지 + CTA 2개) -->
				<div id="vn-result"></div>

				<div id="vn-chips" style="margin-top:10px;display:flex;gap:6px;flex-wrap:wrap"></div>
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

		/* ---------------- 음성 기반 검색 (토글 + 즉시 분석 + 음성 탭에만 결과 표시) ---------------- */
		(()=>{
			/* 품종 맵 & 유틸 */
			const MAP={'강아지':['전체','골든리트리버','닥스훈트','라보라도 리트리버','말티즈','말티푸','미니핀','보더콜리','보스톤테리어','비글','비숑프라제','시바견','시베리안 허스키','시츄','아메리카 코카스파니엘','요크셔테리어','웰쉬코기 카디건','잉글리쉬 코카스파니엘','스피츠','진돗개','치와와','토이푸들','퍼그','포메라니안','푸들','프랜치불독'],
			'고양이':['전체','노르웨이 숲','러시안 블루','렉돌','먼치킨','뱅갈','브리티쉬 숏헤어','샴','스코티쉬 폴드','아메리칸 숏헤어','아비시니안','페르시안','기타'],
			'앵무새':['전체','사랑앵무','왕관앵무','모란앵무','목도리앵무','미성앵무','카이큐','카나리아','카카리키','코뉴어','퀘이커','아프리카 회색앵무','기타'],
			'물고기':['전체','엔젤피쉬','니그로','블루볼 라미네지','알비노풀레드 구피','디스커스','기타열대어','레드크로우 가재','블루크로우 가재','관상새우','기타갑각류','수초','기타'],
			'파충류':['전체','육지거북','거북이','도마뱀','게코 도마뱀','스네이크','거미','전갈','팩맨','기타파충류','기타양서류','기타절지류','기타등각류'],
			'기타':['전체','햄스터','페럿','토끼','다람쥐','기니피그','고슴도치','닭','병아리','라쿤','미어캣','여우','기타']};

			const $=(s,r=document)=>r.querySelector(s);
			const ipt=$('#vn-input'), heroMic=$('#vn-hero-mic'), chipBox=$('#vn-chips'), vnResult=$('#vn-result');

			function findBreed(species,txt){
				const list=MAP[species]||[];
				for(const b of list){ if(b!=='전체'&&txt.includes(b)) return b; }
				return '전체';
			}
			function renderChips(c1,c2){
				chipBox.innerHTML=
					`<span style="border:1px solid #ddd;border-radius:999px;padding:5px 10px;font-size:13px;display:inline-flex;align-items:center;gap:6px"><i class="fa-solid fa-tag"></i>${c1}</span>
					 <span style="border:1px solid #ddd;border-radius:999px;padding:5px 10px;font-size:13px;display:inline-flex;align-items:center;gap:6px"><i class="fa-solid fa-hashtag"></i>${c2}</span>`;
			}
			function makeCTA(species,breed){
				const qs=new URLSearchParams();
				qs.set('c_etcOp1', species||'기타');
				qs.set('c_etcOp2', breed||'전체');
				const qstr=qs.toString();
				return `
					<div class="vn-cta">
						<a class="sp-btn sp-accent" href="/mobile/search/individual_area.php?${qstr}" onclick="try{sessionStorage.setItem('spai_c1','${species}');sessionStorage.setItem('spai_c2','${breed}')}catch(_){}"><i class="fa-solid fa-paw"></i>&nbsp;분양/입양 보기</a>
						<a class="sp-btn" href="/mobile/search/find_area.php?${qstr}" onclick="try{sessionStorage.setItem('spai_c1','${species}');sessionStorage.setItem('spai_c2','${breed}')}catch(_){}"><i class="fa-solid fa-magnifying-glass-location"></i>&nbsp;실종찾기</a>
					</div>`;
			}
			function renderVoiceCard(species,breed,traitsText=''){
				const q = encodeURIComponent([species, breed==='전체'?'':breed].filter(Boolean).join(','));
				const img = `https://source.unsplash.com/600x400/?${q}`;
				vnResult.innerHTML = `
					<div class="vn-card">
						<div class="head"><i class="fa-solid fa-bone"></i> 추천 종</div>
						<div class="imgbox"><img src="${img}" alt="${species} ${breed} 관련 이미지" loading="lazy"></div>
						<div class="body">
							<div><b>${species}</b> · <b>${breed || '전체'}</b></div>
							${traitsText ? `<div style="color:#374151;line-height:1.6">${traitsText}</div>` : ``}
							${makeCTA(species, breed)}
						</div>
					</div>
				`;
			}

			/* ===== 입력창에 글자가 들어오면 디바운스로 즉시 분석 ===== */
			let analyzeTimer=null, inFlight=false, lastKey='';
			function scheduleAnalyzeNow(text){
				if(!text) return;
				clearTimeout(analyzeTimer);
				analyzeTimer=setTimeout(()=>doAnalyze(text), 600); // 0.6s 디바운스
			}
			async function doAnalyze(text){
				const key=text.trim();
				if(!key || inFlight || key===lastKey) return;
				inFlight=true;
				lastKey=key;

				try{
					const fd=new FormData();
					fd.append('query', key);
					fd.append('prompt','사용자 음성에서 동물 종류와 품종을 추출하여 JSON만 반환');

					vnResult.innerHTML = `<div class="vn-card"><div class="body">분석 중...</div></div>`;

					const r = await fetch('./analyze_text.php',{method:'POST',body:fd});
					const body = await r.text();
					let parsed=null; try{ parsed=JSON.parse(body); }catch(_){}

					let species='기타', breed='전체', traitsText='';
					if(parsed){
						const p=parsed?.parsed||parsed;
						species = normalizeSpecies(p?.species_ko||key);
						breed   = (p?.breed_top?.name||'').trim() || findBreed(species,key);
						traitsText = (p?.traits_text||'').trim();
					}else{
						species = normalizeSpecies(key);
						breed   = findBreed(species,key);
					}
					renderChips(species, breed);
					renderVoiceCard(species, breed, traitsText);
				}catch(e){
					console.warn('analyze_text.php 실패', e);
					const species=normalizeSpecies(key);
					const breed=findBreed(species,key);
					renderChips(species,breed);
					renderVoiceCard(species,breed,'(로컬 규칙으로 추정 결과입니다)');
				}finally{
					inFlight=false;
				}
			}
			ipt.addEventListener('input', e=>{
				const v = e.target.value.trim();
				if(v) scheduleAnalyzeNow(v);
			});

			/* ===== 권한 한 번만 요청: single-prompt strategy ===== */
			let micState='unknown'; // granted|denied|prompt|unknown
			async function initMicPermission(){
				try{
					if(location.protocol!=='https:'){ micState='denied'; return; }
					if(!('permissions' in navigator)){ micState='prompt'; return; }
					const perm = await navigator.permissions.query({name:'microphone'});
					micState = perm.state;
					perm.onchange = ()=>{ micState = perm.state; };
				}catch(_){ micState='prompt'; }
			}
			initMicPermission();
			async function preflightMic(){
				if(location.protocol!=='https:') return false;
				return micState !== 'denied';
			}

			/* ===== 마이크 토글(중복 start 방지) ===== */
			const SR=window.SpeechRecognition||window.webkitSpeechRecognition;
			let recog=null, isListening=false, starting=false, endHandled=false, lastClickAt=0;

			function ensureRecog(){
				if(!SR){ heroMic.disabled=true; heroMic.title='이 브라우저는 음성인식을 지원하지 않습니다.'; return null; }
				if(recog) return recog;

				recog=new SR();
				recog.lang='ko-KR';
				recog.continuous=false;
				recog.interimResults=true;
				recog.maxAlternatives=1;

				let finalText='', interimText='';

				recog.onstart=()=>{
					isListening=true; starting=false; endHandled=false;
					heroMic.classList.add('listening'); // 파랑
					finalText=''; interimText='';
				};
				recog.onresult=(e)=>{
					interimText='';
					for(let i=e.resultIndex;i<e.results.length;i++){
						const r=e.results[i];
						if(r.isFinal) finalText=r[0].transcript.trim();
						else interimText=r[0].transcript.trim();
					}
					const live=finalText||interimText;
					if(live){
						ipt.value=live;             // 인풋에 바로 표시
						scheduleAnalyzeNow(live);   // 실시간 분석(디바운스)
					}
				};
				recog.onerror=(e)=>{ console.warn('SR error:', e.error); };
				recog.onend=()=>{
					if(endHandled) return;
					endHandled=true;
					isListening=false;
					heroMic.classList.remove('listening'); // 빨강 복귀
					// 종료 순간에도 마지막 텍스트가 있으면 분석 보장
					const text=(finalText||interimText||ipt.value||'').trim();
					if(text) scheduleAnalyzeNow(text);
				};
				return recog;
			}

			heroMic.addEventListener('click', async ()=>{
				const now=Date.now();
				if(now-lastClickAt<300) return; // 연타 방지
				lastClickAt=now;

				const r=ensureRecog(); if(!r) return;

				if(!isListening && !starting){
					starting=true;
					if(!await preflightMic()){
						starting=false;
						alert('마이크 권한이 거부되었습니다. 브라우저 설정에서 허용해 주세요.');
						return;
					}
					try{ r.start(); }catch(_){ starting=false; }
				}else if(isListening){
					try{ r.stop(); }catch(_){}
				}
			});
		})();

		/* ---------------- SmartPetAI + TM (이미지 분석: 기존 유지) ---------------- */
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

				if (topName){
					html += `
					<div style="padding:12px;border:1px solid #eee;border-radius:12px">
						<div style="font-weight:800;margin-bottom:6px">대표 추정</div>
						<div><b>${species}</b> · <b>${topName}</b> <span style="color:#6b7280">(${topConf}%)</span></div>
					</div>`;
				}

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
			const fileInput=$('#sp-file'), analyzeBtn=$('#sp-analyze');
			const previewImg=$('#sp-preview-img'), emptyMsg=$('#sp-empty'), resultBox=$('#sp-result-box'), rawBox=$('#sp-raw');
			const camModal=$('#sp-cam-modal'), videoEl=$('#sp-video'), canvasEl=$('#sp-canvas');
			const btnOpen=$('#sp-open-cam'), btnClose=$('#sp-cam-close'), btnSnap=$('#sp-snap'), btnSwitch=$('#sp-switch');
			const barsWrap=$('#sp-bars'), liveTopEl=$('#sp-liveTop'), ctaWrap=$('#sp-cta-wrap');

			/* 상태 */
			let model=null, labels=[], rafId=null, stream=null, usingEnv=true;
			const EMA_ALPHA=0.35, INFER_FPS=10;
			let smooth={};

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

					const row = barsWrap.querySelector('.row[data-label="'+lab+'"]');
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
					barsWrap.querySelector('.row[data-label="'+topLab+'"]')?.classList.add('top');
					liveTopEl.textContent = `실시간 예측(Teachable Machine): ${topLab} (${pctText(smooth[topLab])})`;
				}else{
					liveTopEl.textContent = '대기 중…';
				}
			}

			previewImg.crossOrigin = "anonymous";
			fileInput?.addEventListener('change',e=>{
				const f=e.target.files?.[0]; if(!f) return;
				const url=URL.createObjectURL(f);
				previewImg.src=url; previewImg.style.display='block'; emptyMsg.style.display='none';
				previewImg.onload=async()=>{ URL.revokeObjectURL(url); if(await loadModel()) { try{ const preds=await model.predict(previewImg); updateBarsFromPreds(preds); }catch(_){/* noop */} } };
			});
			previewImg.addEventListener('load', async ()=>{
				if(await loadModel()){
					try{ const preds=await model.predict(previewImg); updateBarsFromPreds(preds); }catch(_){}
				}
			});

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

			function renderCTA(breed, speciesRaw){
				ctaWrap.innerHTML = '';
				if(!breed) return;

				const species = normalizeSpecies(speciesRaw);
				const qs = new URLSearchParams();
				qs.set('c_etcOp1', species);
				qs.set('c_etcOp2', breed);
				const qstr = qs.toString();

				const box = document.createElement('div');
				box.style.display = 'grid';
				box.style.gridTemplateColumns = '1fr 1fr';
				box.style.gap = '10px';

				const btn1 = document.createElement('a');
				btn1.className = 'sp-btn sp-accent';
				btn1.style.justifyContent = 'center';
				btn1.href = `/mobile/search/individual_area.php?${qstr}`;
				btn1.innerHTML = '<i class="fa-solid fa-paw"></i> 분양/입양 보기';
				btn1.addEventListener('click', () => {
					try{
						sessionStorage.setItem('spai_c1', species);
						sessionStorage.setItem('spai_c2', breed);
					}catch(_){}
				});

				const btn2 = document.createElement('a');
				btn2.className = 'sp-btn';
				btn2.style.justifyContent = 'center';
				btn2.href = `/mobile/search/find_area.php?${qstr}`;
				btn2.innerHTML = '<i class="fa-solid fa-magnifying-glass-location"></i> 실종찾기';
				btn2.addEventListener('click', () => {
					try{
						sessionStorage.setItem('spai_c1', species);
						sessionStorage.setItem('spai_c2', breed);
					}catch(_){}
				});

				box.appendChild(btn1);
				box.appendChild(btn2);
				ctaWrap.appendChild(box);
			}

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

				if(!dataUrl && !f){
					resultBox.innerHTML='<b style="color:#c33">이미지가 필요합니다.</b>';
					return;
				}

				try{
					const fd=new FormData();
					if(dataUrl){ fd.append('image_base64', dataUrl); }
					else if(f){ fd.append('file', f); }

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

					const clientHtml = renderParsedResult(parsed);
					resultBox.innerHTML = clientHtml;
					rawBox.textContent = JSON.stringify(parsed, null, 2);

					let breed = '';
					let speciesRaw = '';
					const p = parsed?.parsed || parsed;
					if (p) {
						speciesRaw = p?.species_ko || '';
						breed = (p?.breed_top?.name || '').trim()
							|| (Array.isArray(p?.breed_candidates) && p.breed_candidates.length
								? (p.breed_candidates[0]?.name || '').trim()
								: '');
					}
					renderCTA(breed, speciesRaw);

				}catch(err){
					resultBox.innerHTML='<b style="color:#c33">분석 요청 실패 (JS)</b>';
					rawBox.textContent=String(err);
				}
			});

			ensureBars();
			document.addEventListener('visibilitychange',()=>{ if(document.hidden) closeCamera(); });
		})();
	</script>
</body>
</html>
