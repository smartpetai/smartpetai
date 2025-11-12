<?php
// /mobile/smartpetai/ai_test/recommend.php
?>
<!DOCTYPE html>
<html lang="ko"><head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>SmartPetAI 추천</title>
<style>
 body{font-family:system-ui,Roboto,'Noto Sans KR',sans-serif;margin:0;padding:20px;background:#fafafa}
 .wrap{max-width:860px;margin:0 auto}
 .card{background:#fff;border:1px solid #e5e7eb;border-radius:16px;padding:16px;margin-bottom:14px}
 .h{margin:0 0 8px}
 .tag{display:inline-block;padding:4px 8px;border:1px solid #e5e7eb;border-radius:999px;margin-right:6px;margin-bottom:6px}
 .btn{padding:10px 14px;border-radius:10px;border:1px solid #ddd;background:#111;color:#fff}
</style>
</head>
<body>
<div class="wrap">
  <h1 class="h">🐕 SmartPetAI 스타일 추천</h1>
  <div class="card">
    <form id="f" onsubmit="return false">
      <input type="file" id="file" name="file" accept="image/*">
      <button class="btn" id="go">추천 보기</button>
    </form>
  </div>

  <div class="card" id="out">이미지를 업로드하고 “추천 보기”를 누르세요.</div>
</div>

<script>
const out = document.getElementById('out');
document.getElementById('go').addEventListener('click', async ()=>{
  const fd = new FormData(document.getElementById('f'));
  if(!(fd.get('file') instanceof File) || !fd.get('file').size){
    out.textContent = '파일을 선택하세요.'; return;
  }
  out.textContent = '분석 중…';
  const r = await fetch('detect.php', {method:'POST', body:fd});
  const t = await r.text();
  let data; try{ data=JSON.parse(t);}catch{ out.textContent=t; return; }
  if(!r.ok){ out.textContent = '오류: '+t; return; }
  const d = data.result || data.raw || data;
  const rec = d.recommendations || {};
  out.innerHTML = `
    <div><b>종/품종</b> : ${d.species ?? '—'} / ${d.breed ?? '—'}</div>
    <div style="margin:8px 0">
      ${(rec.style||[]).map(x=>`<span class="tag">${x}</span>`).join('') || '—'}
    </div>
    <div><b>그루밍</b><br>${(rec.grooming||[]).map(x=>'• '+x).join('<br>') || '—'}</div>
    <div style="margin-top:8px"><b>활동</b><br>${(rec.activities||[]).map(x=>'• '+x).join('<br>') || '—'}</div>
  `;
});
</script>
</body></html>
