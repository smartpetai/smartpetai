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
		/* ---------------- 공통 탭 스타일(단일 탭만 표시) ---------------- */
		.an-panel{ display:block; background:#fff; box-sizing:border-box; }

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
		.sp-auto{ display:inline-flex; gap:6px; align-items:center; margin-left:6px; font-size:13px; color:#6b7280; }
	</style>
</head>

<!-- GNB -->
<?php include "../inc/gnb.php"; ?>
<!-- //GNB -->

<body>

	<!-- ================= 사진 탭(단일) ================= -->
	<div id="panel-photo" class="an-panel" role="tabpanel" aria-labelledby="tab-photo">
		<div id="photo-slot">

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

						<label class="sp-auto" title="촬영 직후 자동으로 서버 분석 실행">
							<input type="checkbox" id="sp-auto-analyze" checked>
							촬영 후 자동 분석
						</label>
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

	<!-- ========== 라이브러리(사진 분석용) ========== -->
	<script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs@4.20.0/dist/tf.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/@teachablemachine/image@0.8/dist/teachablemachine-image.min.js"></script>

	<script>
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

		/* ---------------- 응답 파서 & 에러 카드 ---------------- */
		async function readBodySmart(res){
			const ctype = res.headers.get('content-type') || '';
			if (ctype.includes('application/json')) {
				try { return { json: await res.json(), text: null }; } catch(_){}
			}
			const text = await res.text();
			try { return { json: JSON.parse(text), text }; } catch(_){}
			const m = text.match(/<pre[^>]*>([\s\S]*?)<\/pre>/i);
			if (m) {
				const decoded = m[1]
					.replaceAll('&quot;','"')
					.replaceAll('&#039;',"'")
					.replaceAll('&lt;','<')
					.replaceAll('&gt;','>')
					.replaceAll('&amp;','&');
				try { return { json: JSON.parse(decoded), text }; } catch(_){}
			}
			return { json: null, text };
		}

		function renderServerErrorLike(payload, fallbackText){
			const resultBox = document.getElementById('sp-result-box');
			const rawBox = document.getElementById('sp-raw');
			const err = payload?.error || '분석 실패';
			const raw = (payload?.raw_text || fallbackText || '').trim();
			const html = payload?.html;

			if (html) {
				resultBox.innerHTML = html;
			} else {
				resultBox.innerHTML =
					`<div class="card" style="background:#fff;border:1px solid #fca5a5;border-radius:16px;padding:16px;margin-bottom:14px">
						<h3 style="margin:0 0 8px;color:#b91c1c">분석 실패</h3>
						<div style="font-size:14px;line-height:1.6;color:#374151">원인: ${err}</div>
						${raw ? `<pre style="white-space:pre-wrap;font-size:12px;color:#6b7280;margin-top:8px">${raw}</pre>` : ``}
					</div>`;
			}
			rawBox.textContent = JSON.stringify(payload || { note:'no payload' }, null, 2);
		}

		/* ---------------- 메인 로직 ---------------- */
		(() => {
			const $ = (sel, root=document) => root.querySelector(sel);

			/* 경로/엔드포인트 */
			const MODEL_DIR   = ".";
			const MODEL_URL   = MODEL_DIR + "/model.json";
			const META_URL    = MODEL_DIR + "/metadata.json";
			const ANALYZE_URL = "./analyze.php"; // 동일 폴더

			/* DOM */
			const fileInput=$('#sp-file'), analyzeBtn=$('#sp-analyze'), autoAnalyzeChk=$('#sp-auto-analyze');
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

			/* ========= 업로드/미리보기 ========= */
			previewImg.crossOrigin = "anonymous";

			async function setPreviewFromFile(file){
				if(!file) return;
				const url=URL.createObjectURL(file);
				previewImg.src=url;
				previewImg.style.display='block';
				emptyMsg.style.display='none';
				previewImg.onload=async()=>{
					URL.revokeObjectURL(url);
					if(await loadModel()){
						try{
							const preds=await model.predict(previewImg);
							updateBarsFromPreds(preds);
						}catch(_){}
					}
				};
			}

			fileInput?.addEventListener('change',async e=>{
				const f=e.target.files?.[0]; if(!f) return;
				await setPreviewFromFile(f);
			});

			previewImg.addEventListener('load', async ()=>{
				if(await loadModel()){
					try{ const preds=await model.predict(previewImg); updateBarsFromPreds(preds); }catch(_){}
				}
			});

			/* ========= 카메라 ========= */
			async function openCamera(){
				await loadModel();
				try{
					stream=await navigator.mediaDevices.getUserMedia({video:{facingMode:usingEnv?'environment':'user'},audio:false});
					videoEl.srcObject=stream;
					camModal.setAttribute('aria-hidden','false');
					startInferLoop();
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
			function closeCamera(){
				if(rafId){cancelAnimationFrame(rafId);rafId=null}
				camModal.setAttribute('aria-hidden','true');
				stream?.getTracks().forEach(t=>t.stop());
				stream=null;
			}
			btnOpen?.addEventListener('click',openCamera);
			btnClose?.addEventListener('click',closeCamera);
			btnSwitch?.addEventListener('click',async()=>{
				usingEnv=!usingEnv;
				stream?.getTracks().forEach(t=>t.stop());
				await openCamera();
			});

			/* ▶ 촬영 후: 실제 File 로 만들어 input[type=file]에 주입 (업로드와 동일 경로) */
			btnSnap?.addEventListener('click',async()=>{
				if(!videoEl.videoWidth) return;
				canvasEl.width=videoEl.videoWidth; canvasEl.height=videoEl.videoHeight;
				canvasEl.getContext('2d').drawImage(videoEl,0,0,canvasEl.width,canvasEl.height);
				canvasEl.toBlob(async b=>{
					if(!b) return;
					const f=new File([b],`camera_${Date.now()}.jpg`,{type:'image/jpeg',lastModified:Date.now()});
					const dt=new DataTransfer(); dt.items.add(f);
					fileInput.files=dt.files; // ★ 업로드와 동일한 파일 필드로 주입
					await setPreviewFromFile(f);
					closeCamera();

					// 옵션: 촬영 직후 자동 분석
					if(autoAnalyzeChk?.checked){ analyze(); }
				},'image/jpeg',0.92);
			});

			/* ========= CTA ========= */
			function renderCTA(breed, speciesRaw){
				const wrap = ctaWrap;
				wrap.innerHTML = '';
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

				const btn2 = document.createElement('a');
				btn2.className = 'sp-btn';
				btn2.style.justifyContent = 'center';
				btn2.href = `/mobile/search/find_area.php?${qstr}`;
				btn2.innerHTML = '<i class="fa-solid fa-magnifying-glass-location"></i> 실종찾기';

				box.appendChild(btn1);
				box.appendChild(btn2);
				wrap.appendChild(box);
			}

			/* ========= 유틸: File → base64(헤더 제거) ========= */
			function fileToBase64NoHeader(file){
				return new Promise((resolve,reject)=>{
					const fr=new FileReader();
					fr.onload=()=>{
						const durl=String(fr.result||'');
						const idx=durl.indexOf(',');
						resolve(idx>-1? durl.slice(idx+1) : durl);
					};
					fr.onerror=e=>reject(e);
					fr.readAsDataURL(file);
				});
			}

			/* ========= 분석 공통 함수 ========= */
			async function analyze(){
				ensureBars();
				ctaWrap.innerHTML='';
				resultBox.innerHTML='<span class="sp-muted">분석 중...</span>';
				rawBox.textContent='';

				await loadModel();
				if(model && previewImg.naturalWidth){
					try{
						const preds=await model.predict(previewImg);
						updateBarsFromPreds(preds);
					}catch(_){}
				}

				const f = fileInput.files?.[0];
				if(!f){
					resultBox.innerHTML='<b style="color:#c33">이미지가 필요합니다.</b>';
					return;
				}

				try{
					/* 항상 file + base64 동시 전송 (서버 호환 최대화) */
					const fd=new FormData();
					fd.append('file', f); // 1) 표준 파일 경로

					try{
						const base64 = await fileToBase64NoHeader(f);
						fd.append('image_base64', base64); // 2) 예전 서버 호환
						fd.append('image_mime', f.type || 'image/jpeg');
						fd.append('source', 'camera_or_upload'); // 참고용
					}catch(_){ /* base64 실패해도 파일만으로 진행 */ }

					/* 프롬프트: 안전 서술 + 품종 후보(거절 완화) */
					fd.append('prompt', `이미지에 담긴 반려견의 특징을 설명하고, 아래 '강아지 표준 목록'에서 일치할 수 있는 후보 품종을 JSON으로만 반환하세요.
- 인물/개인 식별을 시도하지 마세요.
- breed_top 1개, breed_candidates 상위 4개(총 5개) 확률값(0~1, 합계≈1.0)
- traits_text, temperament_text 한국어 3~6문장
- 약칭은 표준명으로 매핑

[강아지 표준 목록]
골든리트리버, 닥스훈트, 라보라도 리트리버, 말티즈, 말티푸, 미니핀, 보더콜리, 보스톤테리어, 비글,
비숑프라제, 시바견, 시베리안 허스키, 시츄, 아메리카 코카스파니엘, 요크셔테리어, 웰쉬코기 카디건,
잉글리쉬 코카스파니엘, 스피츠, 진돗개, 치와와, 토이푸들, 퍼그, 포메라니안, 푸들, 프랜치불독

응답 스키마:
{"species_ko":"강아지","breed_top":{"name":"<표준 품종명>","confidence":0.0},"breed_candidates":[{"name":"<표준 품종명>","confidence":0.0}],"traits_text":"문단형 한국어 설명","temperament_text":"문단형 한국어 설명","traits":["특징1","특징2"],"temperament":["성격1","성격2"]}`);

					/* 서버 호출 */
					const r=await fetch(ANALYZE_URL,{method:'POST',body:fd});
					const { json: payload, text: bodyText } = await readBodySmart(r);

					/* HTTP 오류 */
					if (!r.ok) {
						resultBox.innerHTML = `<div style="color:#b91c1c"><b>HTTP ${r.status}</b> - 분석 요청 실패</div>`;
						rawBox.textContent = bodyText || `status=${r.status}`;
						return;
					}
					/* JSON 파싱 실패 */
					if (!payload) {
						resultBox.innerHTML = `<div style="color:#b91c1c"><b>응답 파싱 실패</b></div>`;
						rawBox.textContent = bodyText || '';
						return;
					}
					/* 서버 포맷의 실패(or 거절) → TM 대체 */
					const refusal = (payload?.raw?.choices?.[0]?.message?.refusal || '').toLowerCase();
					if (payload.ok === false || refusal.includes("can't help") || refusal.includes("cannot help")) {
						renderServerErrorLike(payload, bodyText);
						try{
							const preds = model ? await model.predict(previewImg) : [];
							const top = preds?.[0];
							const fallJson = {
								parsed: {
									species_ko: '강아지',
									breed_top: { name: top?.className || '알 수 없음', confidence: Number(top?.probability||0) },
									breed_candidates: preds.slice(0,4).map(p=>({ name:p.className, confidence:Number(p.probability||0) })),
									traits_text: '서버 거절로 로컬 모델(Teachable Machine) 추정값을 표시합니다.',
									temperament_text: '',
									traits: [],
									temperament: []
								}
							};
							resultBox.innerHTML = renderParsedResult(fallJson);
							rawBox.textContent   = JSON.stringify({note:'fallback_tm', preds}, null, 2);
							const firstName = fallJson.parsed.breed_top.name || '';
							renderCTA(firstName, '강아지');
						}catch(_){}
						return;
					}

					/* 정상 표시 */
					resultBox.innerHTML = renderParsedResult(payload);
					rawBox.textContent  = JSON.stringify(payload, null, 2);

					let breed = '';
					let speciesRaw = '';
					const p = payload?.parsed || payload;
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
			}

			/* ========= 이벤트 ========= */
			analyzeBtn?.addEventListener('click', analyze);

			/* 초기화 */
			ensureBars();
			document.addEventListener('visibilitychange',()=>{ if(document.hidden) closeCamera(); });
			/* 카메라 버튼 */
			btnOpen?.addEventListener('click',openCamera);
		})();
	</script>
</body>
</html>
