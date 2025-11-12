<?php
	// -------------------------------------------------
	// 공통 헤더
	// -------------------------------------------------
	include "../inc/header.php";

	// (헤더에 없다면) 폰트어썸 로드 - 중복 로드되어도 무해
	echo '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">';
?>
<style>
	*,
	*:before,
	*:after{ box-sizing: border-box; }

	.container{ max-width: 100%; margin: 0 auto; }

	/*hover style*/
	.mList2 a:hover{ text-decoration:none; color:#cf3a3a; }
</style>

<!-- ===== SmartPetAI: 이미지 업로드 + 카메라 촬영 ===== -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">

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

      <input id="sp-url" class="sp-input" type="url" placeholder="image_url 붙여넣기 (선택)" inputmode="url">
      <button id="sp-analyze" class="sp-btn sp-accent" type="button">
        분석하기
      </button>

      <small class="sp-hint">※ 서버에는 <b>image_base64</b> (또는 file/url)로 전송 + <b>실시간 얼굴형 분포</b> 같이 전송됩니다.</small>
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

        <!-- 실시간 막대 게이지 -->
        <div class="sp-livecard">
          <div id="sp-liveTop" class="sp-muted">대기 중…</div>
          <div id="sp-bars" class="sp-bars"></div>
        </div>

        <!-- 서버 분석 결과 HTML 카드 -->
        <div class="sp-panel-sep"></div>
        <div class="sp-panel-title" style="margin-top:0">서버 결과</div>
        <div class="sp-result-box" id="sp-result-box">
          <em class="sp-muted">아직 결과가 없습니다.</em>
        </div>
      </div>
    </div>

    <details class="sp-raw">
      <summary>RAW 응답 보기</summary>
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

<style>
/* ===== 네임스페이스 sp- (전역 충돌 방지) ===== */
:root{
  --sp-accent:#CF3A3A;
  --sp-accent-sub:#F4A307;
  --sp-radius:16px;
  --sp-bg:#f6f7f9;
  --sp-panel:#fff;
  --sp-border:#e6e6e6;
  --sp-muted:#777;
}
.sp-wrap{
  width:min(1080px,100%);
  margin-inline:auto;
  padding:16px;
}
.sp-uploader{display:block}

/* 컨트롤 바 */
.sp-controls{display:flex;flex-wrap:wrap;gap:10px;align-items:center;margin-bottom:14px}
.sp-btn{
  appearance:none;border:1px solid var(--sp-border);background:#fff;border-radius:10px;
  padding:10px 12px;font-weight:700;cursor:pointer;display:inline-flex;gap:8px;align-items:center;
}
.sp-btn:hover{border-color:#d9d9d9}
.sp-btn.sp-accent{background:var(--sp-accent);color:#fff;border-color:var(--sp-accent)}
.sp-input{
  min-width:260px;flex:1 1 260px;border:1px solid var(--sp-border);border-radius:10px;padding:10px 12px;
  background:#fff;outline:none;
}
.sp-input:focus{border-color:#ccc}
.sp-hint{color:var(--sp-muted)}

/* 2열 레이아웃 (이미지/결과) */
.sp-grid2{
  display:grid !important; /* 전역 규칙 무력화 */
  grid-template-columns:repeat(2, minmax(0,1fr));
  gap:16px;
  width:100%;
  align-items:start;
}
@media (max-width: 900px){
  .sp-grid2{grid-template-columns:1fr}
}

/* 패널 */
.sp-panel{
  float:none !important; /* 전역 float 방지 */
  background:var(--sp-panel);
  border:1px solid var(--sp-border);
  border-radius:20px;
  padding:14px;
  box-shadow:0 1px 2px rgba(0,0,0,.03);
}
.sp-panel-title{font-weight:900;margin:6px 0 12px}

/* 미리보기/결과 박스 */
.sp-preview-box, .sp-result-box{
  background:#0f1115; border-radius:16px; color:#eee; min-height:220px;
  display:flex; align-items:center; justify-content:center; position:relative; overflow:hidden;
}
#sp-preview-img{max-width:100%;max-height:420px;display:none}
#sp-empty{color:#b5bac1}
.sp-result-box{background:#fff; color:#333; min-height:220px; padding:14px}

/* RAW */
.sp-raw{margin-top:12px}
.sp-raw pre{white-space:pre-wrap;word-break:break-word;background:#0f1115;color:#cdd9e5;border-radius:12px;padding:14px}

/* 모달 */
.sp-modal{position:fixed;inset:0;background:rgba(0,0,0,.45);display:none;z-index:9999}
.sp-modal[aria-hidden="false"]{display:block}
.sp-modal-sheet{
  position:absolute;left:50%;top:50%;transform:translate(-50%,-50%);
  width:min(720px,92%);background:#fff;border-radius:16px;overflow:hidden;
  display:flex;flex-direction:column;
}
.sp-modal-head{display:flex;justify-content:space-between;align-items:center;padding:10px 12px;border-bottom:1px solid var(--sp-border)}
.sp-modal-body{padding:10px;display:flex;justify-content:center;align-items:center;background:#000}
#sp-video{width:100%;height:auto;max-height:70vh;background:#000}
.sp-modal-foot{display:flex;gap:10px;justify-content:flex-end;padding:10px;border-top:1px solid var(--sp-border)}
.sp-x{appearance:none;background:#fff;border:1px solid var(--sp-border);border-radius:8px;padding:8px;cursor:pointer}
.sp-hide{display:none}
.sp-muted{color:var(--sp-muted)}

/* ===== 실시간 막대 게이지 ===== */
.sp-livecard{background:#fff;border:1px solid var(--sp-border);border-radius:16px;padding:12px}
.sp-bars .row{display:flex;align-items:center;gap:10px;margin:8px 0}
.sp-bars .label{width:64px;text-transform:lowercase;font-weight:700}
.sp-bars .track{flex:1;height:14px;background:#f3f4f6;border-radius:8px;overflow:hidden;position:relative}
.sp-bars .fill{position:absolute;left:0;top:0;bottom:0;width:0%;opacity:.35}
.sp-bars .pct{width:46px;text-align:right;font-size:12px;color:#6b7280}
.sp-bars .row.top .fill{opacity:1}
.sp-panel-sep{height:12px}
</style>

<!-- TF.js + Teachable Machine Image -->
<script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs@4.20.0/dist/tf.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@teachablemachine/image@0.8/dist/teachablemachine-image.min.js"></script>

<script>
(() => {
  const $ = (sel, root=document) => root.querySelector(sel);

  // ===== 설정 =====
  const MODEL_DIR   = ".";                     // 같은 폴더
  const MODEL_URL   = MODEL_DIR + "/model.json";
  const META_URL    = MODEL_DIR + "/metadata.json";
  const ANALYZE_URL = "/mobile/ai/analyze.php"; // 서버 분석 엔드포인트
  const EMA_ALPHA   = 0.35;                    // 실시간 스무딩
  const INFER_FPS   = 10;                      // 초당 추론

  // ===== 엘리먼트 =====
  const fileInput   = $('#sp-file');
  const urlInput    = $('#sp-url');
  const analyzeBtn  = $('#sp-analyze');
  const previewImg  = $('#sp-preview-img');
  const emptyMsg    = $('#sp-empty');
  const resultBox   = $('#sp-result-box');
  const rawBox      = $('#sp-raw');

  // 카메라
  const camModal  = $('#sp-cam-modal');
  const videoEl   = $('#sp-video');
  const canvasEl  = $('#sp-canvas');
  const btnOpen   = $('#sp-open-cam');
  const btnClose  = $('#sp-cam-close');
  const btnSnap   = $('#sp-snap');
  const btnSwitch = $('#sp-switch');

  // 실시간 막대
  const barsWrap  = $('#sp-bars');
  const liveTopEl = $('#sp-liveTop');

  let stream = null;
  let usingEnv = true; // 후면 우선

  // Teachable Machine
  let model = null;
  let labels = [];
  let rafId = null;
  let lastTime = 0;
  let smooth = {};            // 라벨별 확률(EMA)
  let lastPreds = [];         // 마지막 원시 예측

  // 라벨 색상 (요청 5종 우선)
  const COLORS = { heart:"#e67e22", long:"#e57373", oval:"#64b5f6", round:"#90caf9", square:"#ffcc80" };
  const FALLBACK = ["#8b5cf6","#22c55e","#06b6d4","#f59e0b","#ef4444","#10b981"];

  // ---------- 레이아웃 보정 ----------
  const grid = document.querySelector('.sp-grid2');
  if (grid) grid.style.overflow = 'hidden';

  // ---------- 프리뷰 ----------
  function showPreviewFromFile(file){
    const url = URL.createObjectURL(file);
    previewImg.src = url;
    previewImg.onload = () => URL.revokeObjectURL(url);
    previewImg.style.display = 'block';
    emptyMsg.style.display = 'none';
  }
  function showPreviewFromUrl(url){
    previewImg.src = url;
    previewImg.style.display = 'block';
    emptyMsg.style.display = 'none';
  }
  fileInput.addEventListener('change', e => {
    const f = e.target.files && e.target.files[0];
    if (f) showPreviewFromFile(f);
  });
  urlInput.addEventListener('input', () => {
    const v = urlInput.value.trim();
    if (v) showPreviewFromUrl(v);
  });

  // ---------- 모델/막대 ----------
  async function loadModel(){
    if (model) return;
    model = await tmImage.load(MODEL_URL, META_URL);
    labels = model.getClassLabels ? model.getClassLabels() : (model?.metadata?.labels || []);
    if (!labels || !labels.length) throw new Error("라벨 정보를 찾을 수 없습니다.");
    createBars();
  }
  function colorFor(label, idx){ return COLORS[label] || FALLBACK[idx % FALLBACK.length]; }
  function pct(n){ const p = Math.round(n*100); return isFinite(p)?p:0; }

  function createBars(){
    barsWrap.innerHTML = '';
    smooth = {};
    labels.forEach((lab, i) => {
      const row = document.createElement('div');
      row.className = 'row';
      row.dataset.label = lab;

      const labEl = document.createElement('div');
      labEl.className = 'label';
      labEl.textContent = lab;
      labEl.style.color = colorFor(lab, i);

      const track = document.createElement('div');
      track.className = 'track';

      const fill = document.createElement('div');
      fill.className  = 'fill';
      fill.style.background = colorFor(lab, i);
      fill.style.width = '0%';
      track.appendChild(fill);

      const pctEl = document.createElement('div');
      pctEl.className = 'pct';
      pctEl.textContent = '0%';

      row.appendChild(labEl);
      row.appendChild(track);
      row.appendChild(pctEl);
      barsWrap.appendChild(row);

      smooth[lab] = 0;
    });
  }

  function updateBars(preds){
    // preds: [{className, probability}]
    let topLabel = '';
    let topVal = -1;

    preds.forEach(p => {
      const lab = p.className;
      const val = p.probability;
      const s   = (EMA_ALPHA*val) + (1-EMA_ALPHA)*(smooth[lab] ?? 0);
      smooth[lab] = s;
      if (s > topVal){ topVal = s; topLabel = lab; }
    });

    labels.forEach(lab => {
      const row  = barsWrap.querySelector(`.row[data-label="${lab}"]`);
      if (!row) return;
      const fill = row.querySelector('.fill');
      const pctE = row.querySelector('.pct');
      const s    = Math.max(0, Math.min(1, smooth[lab] ?? 0));
      const p    = pct(s);
      fill.style.width = p + '%';
      pctE.textContent = p + '%';
      if (lab === topLabel) row.classList.add('top'); else row.classList.remove('top');
    });

    if (topLabel) {
      liveTopEl.textContent = `실시간 예측: ${topLabel} (${pct(topVal)}%)`;
    }
  }

  // ---------- 카메라 열기/닫기 ----------
  async function openCamera(){
    try {
      await loadModel();
      stream = await navigator.mediaDevices.getUserMedia({
        video: { facingMode: usingEnv ? 'environment' : 'user' },
        audio: false
      });
      videoEl.srcObject = stream;
      camModal.setAttribute('aria-hidden','false');
      startInferLoop();
    } catch (e) {
      alert('카메라 접근을 허용해 주세요. (또는 파일 선택을 이용하세요)');
    }
  }
  function stopInferLoop(){
    if (rafId){ cancelAnimationFrame(rafId); rafId = null; }
    lastPreds = [];
    labels.forEach(l => smooth[l]=0);
    updateBars(labels.map(l => ({className:l, probability:0})));
    liveTopEl.textContent = '대기 중…';
  }
  function closeCamera(){
    stopInferLoop();
    camModal.setAttribute('aria-hidden','true');
    if (stream) { stream.getTracks().forEach(t => t.stop()); stream = null; }
  }

  btnOpen.addEventListener('click', openCamera);
  btnClose.addEventListener('click', closeCamera);
  btnSwitch.addEventListener('click', async () => {
    usingEnv = !usingEnv;
    if (stream) { stream.getTracks().forEach(t => t.stop()); stream=null; }
    await openCamera();
  });

  // ---------- 실시간 추론 루프 ----------
  function startInferLoop(){
    lastTime = 0;
    const loop = async (ts=0) => {
      rafId = requestAnimationFrame(loop);
      if (!model || !videoEl.videoWidth) return;
      if (ts - lastTime < 1000/INFER_FPS) return;
      lastTime = ts;
      const preds = await model.predict(videoEl);
      lastPreds = preds;
      updateBars(preds);
    };
    loop();
  }

  // ---------- 스냅샷/DataURL ----------
  function snapshotDataURL(quality=0.92){
    if (videoEl.videoWidth) {
      canvasEl.width = videoEl.videoWidth;
      canvasEl.height= videoEl.videoHeight;
      const ctx = canvasEl.getContext('2d');
      ctx.drawImage(videoEl, 0, 0, canvasEl.width, canvasEl.height);
      return canvasEl.toDataURL('image/jpeg', quality);
    }
    // 비상: 프리뷰 이미지에서 캡쳐
    if (previewImg.naturalWidth) {
      const w = previewImg.naturalWidth, h = previewImg.naturalHeight;
      canvasEl.width = w; canvasEl.height = h;
      const ctx = canvasEl.getContext('2d');
      ctx.drawImage(previewImg, 0, 0, w, h);
      return canvasEl.toDataURL('image/jpeg', quality);
    }
    return '';
  }

  // ---------- 얼굴형 분포 패킹 ----------
  function packFaceShapeScores(){
    // 라벨 → 확률(EMA) 맵
    const map = {};
    labels.forEach(l => map[l] = +(smooth[l] ?? 0));
    // 합 1.0 보정
    const sum = Object.values(map).reduce((a,b)=>a+b,0) || 1;
    Object.keys(map).forEach(k => map[k] = +(map[k]/sum));
    // top
    let topKey = '', topVal = -1;
    for (const [k,v] of Object.entries(map)) { if (v>topVal){ topVal=v; topKey=k; } }
    return {scores: map, top: topKey, topProb: topVal};
  }

  // ---------- 촬영(미리보기 + 파일인풋 주입) ----------
  btnSnap.addEventListener('click', async () => {
    if (!videoEl.videoWidth) return;
    canvasEl.width  = videoEl.videoWidth;
    canvasEl.height = videoEl.videoHeight;
    const ctx = canvasEl.getContext('2d');
    ctx.drawImage(videoEl, 0, 0, canvasEl.width, canvasEl.height);
    canvasEl.toBlob(async (blob) => {
      if (!blob) return;
      const file = new File([blob], `camera_${Date.now()}.jpg`, { type: 'image/jpeg' });
      showPreviewFromFile(file);
      // 파일 input에도 주입(선택사항)
      const dt = new DataTransfer();
      dt.items.add(file);
      fileInput.files = dt.files;
      closeCamera();
    }, 'image/jpeg', 0.92);
  });

  // ---------- 분석 버튼 ----------
  analyzeBtn.addEventListener('click', async () => {
    resultBox.innerHTML = '<span class="sp-muted">분석 중...</span>';
    rawBox.textContent  = '';

    // 우선순위: 카메라/프리뷰 스냅샷 → 파일 → URL
    let dataUrl = snapshotDataURL(0.92);
    const f = fileInput.files && fileInput.files[0];
    const imageUrl = urlInput.value.trim();

    try {
      const fd = new FormData();
      if (dataUrl) {
        fd.append('image_base64', dataUrl);
      } else if (f) {
        fd.append('file', f);
      } else if (imageUrl) {
        fd.append('image_url', imageUrl);
      } else {
        resultBox.innerHTML = '<span style="color:#c33;font-weight:700">분석 실패: 이미지가 필요합니다.</span>';
        return;
      }

      // 실시간 얼굴형 분포/탑 같이 전송 → 서버 프롬프트에서 참고하여 추천 생성
      const {scores, top} = packFaceShapeScores();
      fd.append('face_shape_scores', JSON.stringify(scores));
      fd.append('face_shape_top', top);
      fd.append('prompt', `이미지 속 반려동물 분석 + 얼굴형 추천을 JSON으로.
설명 없이 JSON만:
{"species_ko":"개|고양이|조류|파충류|물고기|기타","breed_top":{"name":"품종","confidence":0.82},"breed_candidates":[{"name":"품종","confidence":0.82}],"care":["..."],"activities":["..."],"tags":["..."],"face_shape_scores":${JSON.stringify(scores)},"face_shape_top":"${top}","face_shape_reco":["얼굴형 맞춤 미용/사진각/관리 팁 3~6개"]}`);

      const r = await fetch(ANALYZE_URL, { method:'POST', body: fd });
      const j = await r.json();

      rawBox.textContent = JSON.stringify(j, null, 2);
      resultBox.innerHTML = j?.html ?? '<em class="sp-muted">서버가 html 응답을 제공하지 않았습니다.</em>';
    } catch (err) {
      resultBox.innerHTML = '<span style="color:#c33;font-weight:700">분석 요청 실패</span>';
      rawBox.textContent  = String(err);
    }
  });

  // 페이지 숨김 시 카메라 정지(배터리 절약)
  document.addEventListener('visibilitychange', () => {
    if (document.hidden) {
      closeCamera();
    }
  });
})();
</script>
