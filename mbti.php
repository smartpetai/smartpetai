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
		/* ====== SmartPetAI 내부 공통(네임스페이스 sp-) ====== */
		:root{ --sp-accent:#CF3A3A; --sp-accent-sub:#F4A307; --sp-radius:16px; --sp-bg:#f6f7f9; --sp-panel:#fff; --sp-border:#e6e6e6; --sp-muted:#777; }
		body{ background:#fff; }
		.sp-wrap{ width:min(1080px,100%); margin-inline:auto; padding:16px 0; }
		.sp-btn{
			appearance:none; border:1px solid var(--sp-border); background:#fff; border-radius:10px;
			padding:10px 12px; font-weight:700; cursor:pointer; display:inline-flex; gap:8px; align-items:center;
		}
		.sp-btn:hover{ border-color:#d9d9d9; }
		.sp-btn.sp-accent{ background:var(--sp-accent); color:#fff; border-color:var(--sp-accent); }
		.sp-grid2{ display:grid !important; grid-template-columns:repeat(2, minmax(0,1fr)); gap:16px; width:100%; align-items:start; }
		@media (max-width:900px){ .sp-grid2{ grid-template-columns:1fr; } }
		.sp-panel{ float:none !important; background:var(--sp-panel); border:1px solid var(--sp-border); border-radius:20px; padding:14px; box-shadow:0 1px 2px rgba(0,0,0,.03); }
		.sp-panel-title{ font-weight:900; margin:6px 0 12px; }
		.sp-result-box{ background:#fff; color:#333; min-height:220px; padding:14px; border:1px dashed #eee; border-radius:16px; }
		.sp-muted{ color:var(--sp-muted); }

		/* ===== MBTI(C-BARQ 스타일) ===== */
		.page-title{ font-weight:900; font-size:clamp(20px,4.4vw,28px); margin:4px 0 10px; }
		.page-sub{ color:#6b7280; margin-bottom:12px; }
		.mbti-wrap{ width:min(980px,100%); margin:10px auto; }
		.mbti-card{ border:1px solid var(--sp-border); border-radius:16px; padding:12px; background:#fff; }
		.mbti-q{ display:grid; grid-template-columns:1fr 220px; gap:12px; align-items:center; padding:10px 0; border-bottom:1px dashed #eee; }
		.mbti-q:last-child{ border-bottom:none; }
		.mbti-q label{ font-weight:700; line-height:1.4; }
		.mbti-q .hint{ color:#6b7280; font-size:12px; margin-top:4px; }
		.mbti-q .ctrl{ display:flex; align-items:center; gap:8px; }
		.mbti-q input[type="range"]{ width:100%; }
		.mbti-actions{ display:flex; gap:8px; justify-content:flex-end; margin-top:12px; }
		.mbti-help{ color:#6b7280; font-size:13px; margin:8px 0 14px; }
		@media (max-width:720px){
			.mbti-q{ grid-template-columns:1fr; }
		}
	</style>
</head>

<!-- GNB -->
<?php include "../inc/gnb.php"; ?>
<!-- //GNB -->

<body>
	<div class="sp-wrap">
		<div class="page-title">🧠 성향 테스트 (C-BARQ 영감, MBTI 스타일)</div>
		<div class="page-sub">1=전혀 아니다 ~ 5=매우 그렇다. 결과는 <b>강아지</b> 품종 추천으로 표시되며, 분양/입양 및 실종찾기 링크가 함께 제공됩니다.</div>

		<div class="mbti-wrap">
			<div class="mbti-help">* 이 테스트는 간이 도구이며, 실제 성향과 100% 일치하지 않을 수 있습니다.</div>
			<div class="mbti-card">
				<div class="mbti-q">
					<label for="q1">활동성 / 에너지 레벨</label>
					<div class="ctrl"><input id="q1" type="range" min="1" max="5" value="3"><span id="q1v">3</span></div>
				</div>
				<div class="mbti-q">
					<label for="q2">사람 친화력(낯선 사람 포함)</label>
					<div class="ctrl"><input id="q2" type="range" min="1" max="5" value="3"><span id="q2v">3</span></div>
				</div>
				<div class="mbti-q">
					<label for="q3">개-개 친화력(다른 개와의 사회성)</label>
					<div class="ctrl"><input id="q3" type="range" min="1" max="5" value="3"><span id="q3v">3</span></div>
				</div>
				<div class="mbti-q">
					<label for="q4">훈련 난이도(복종/집중)</label>
					<div class="ctrl"><input id="q4" type="range" min="1" max="5" value="3"><span id="q4v">3</span></div>
				</div>
				<div class="mbti-q">
					<label for="q5">분리불안 민감도</label>
					<div class="ctrl"><input id="q5" type="range" min="1" max="5" value="3"><span id="q5v">3</span></div>
				</div>
				<div class="mbti-q">
					<label for="q6">소음/놀람에 대한 민감도</label>
					<div class="ctrl"><input id="q6" type="range" min="1" max="5" value="3"><span id="q6v">3</span></div>
				</div>
				<div class="mbti-q">
					<label for="q7">낯선 사람/개에 대한 경계성</label>
					<div class="ctrl"><input id="q7" type="range" min="1" max="5" value="3"><span id="q7v">3</span></div>
				</div>
				<div class="mbti-q">
					<label for="q8">사냥 본능(작은 동물 추격 성향)</label>
					<div class="ctrl"><input id="q8" type="range" min="1" max="5" value="3"><span id="q8v">3</span></div>
				</div>
				<div class="mbti-q">
					<label for="q9">손질/그루밍 허용도</label>
					<div class="ctrl"><input id="q9" type="range" min="1" max="5" value="3"><span id="q9v">3</span></div>
				</div>
				<div class="mbti-q">
					<label for="q10">독립성(스스로 잘 지내는 편)</label>
					<div class="ctrl"><input id="q10" type="range" min="1" max="5" value="3"><span id="q10v">3</span></div>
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
					<div class="sp-result-box" style="min-height:auto">
						<ul style="margin:0;padding-left:18px;color:#374151;line-height:1.6">
							<li>이 테스트는 <b>강아지</b> 중심(C-BARQ 영감) 간이 도구입니다.</li>
							<li>점수가 높을수록 항목 설명에 더 부합합니다(예: 활동성 5 = 매우 활발).</li>
							<li>결과의 상위 5개 품종을 확률로 정규화하여 제시합니다.</li>
							<li>하단 버튼으로 바로 <b>분양/입양</b> 또는 <b>실종찾기</b> 검색으로 이동합니다.</li>
						</ul>
					</div>
				</div>
			</div>

		</div><!-- /mbti-wrap -->
	</div><!-- /sp-wrap -->

	<script>
		/* ---------- 공통 유틸 (결과 카드 렌더 재사용) ---------- */
		function normalizeSpecies(raw){
			const s = String(raw||'').toLowerCase();
			if(/개|강아지|dog|puppy/.test(s)) return '강아지';
			return '강아지'; // 이 페이지는 강아지 전용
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

				const species = normalizeSpecies(p?.species_ko || '강아지');
				const topName  = (p?.breed_top?.name || '').trim();
				const topConf  = normPct(p?.breed_top?.confidence);
				const cands = Array.isArray(p?.breed_candidates) ? p.breed_candidates.slice(0,4) : [];

				let html = '<div style="display:flex;flex-direction:column;gap:10px">';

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

		// 2) 각 축의 가중치(중요도)
		const W = [1.2, 1.0, 0.8, 1.1, 0.7, 0.6, 0.8, 0.7, 0.6, 0.8];

		// 3) 설명 빌더
		function makeDescriptions(vec){
			const [act, human, dog, train, sep, noise, guard, prey, groom, indep] = vec;
			const traits = [], temps = [];

			if(act>=4) temps.push('높은 에너지와 활동성을 지닌 반려견과 잘 어울립니다.');
			else if(act<=2) temps.push('차분하고 실내 생활 위주의 반려견을 선호합니다.');

			if(train>=4) temps.push('훈련과 트릭 학습에서 성취감을 느끼는 편입니다.');
			else if(train<=2) temps.push('훈련 난이도가 낮은 품종이 적합합니다.');

			if(human>=4) temps.push('사람 친화력이 높은 반려견과의 교감을 선호합니다.');
			if(dog>=4) temps.push('다른 반려견과도 잘 지내는 타입입니다.');
			if(guard>=4) traits.push('경계심이 있어 초보자에게는 일관된 사회화 훈련이 필요합니다.');

			if(prey>=4) traits.push('작은 동물에 대한 추격 성향이 있을 수 있어 산책 시 주의가 필요합니다.');
			if(groom<=2) traits.push('그루밍을 자주 하지 않아도 되는 품종을 선호합니다.');
			if(indep>=4) temps.push('독립성이 높은 반려견과 궁합이 좋습니다.');
			if(sep>=4) traits.push('분리불안 경향이 있어 혼자 두는 시간이 긴 경우 적합하지 않을 수 있습니다.');
			if(noise>=4) traits.push('소음에 민감할 수 있으므로 조용한 환경이 유리합니다.');

			if(!traits.length) traits.push('일상 관리가 비교적 수월한 중간 성향의 품종과 잘 맞습니다.');
			if(!temps.length) temps.push('가족과의 교감과 안정적인 생활 리듬을 선호합니다.');

			return { traits_text: traits.join(' '), temperament_text: temps.join(' ') };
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
			const diffToScore = (u,b) => {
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
			const top = items.slice(0,5);
			const sum = top.reduce((s,x)=>s+x.sim,0) || 1;
			return top.map(x=>({name:x.name, confidence: x.sim/sum}));
		}

		// 7) 결과 렌더
	function renderMbti(vec){
			const cands = scoreBreeds(vec);
			const top   = cands[0] || {name:'', confidence:0};

			const desc  = makeDescriptions(vec);
			const payload = {
				species_ko: '강아지',
				breed_top: { name: top.name, confidence: top.confidence },
				breed_candidates: cands.slice(1),
				traits_text: desc.traits_text,
				temperament_text: desc.temperament_text,
				traits: [],
				temperament: []
			};
			mbtiResultBox.innerHTML = renderParsedResult(payload);

			// === CTA 링크 (공백을 +로) ===
			mbtiCtaWrap.innerHTML = '';
			if(top.name){
				const base = (location && location.origin) ? location.origin : 'https://www.animalnara.com';
				const makeQS = (species, breed) => {
					const qs = new URLSearchParams();
					qs.set('c_etcOp1', species);     // '강아지'
					qs.set('c_etcOp2', breed);       // 예: '웰쉬코기 카디건'
					return qs.toString();            // 공백 -> '+'
				};
				const qs = makeQS('강아지', top.name);

				const box = document.createElement('div');
				box.style.display='grid';
				box.style.gridTemplateColumns='1fr 1fr';
				box.style.gap='10px';

				// 분양/입양
				const a1 = document.createElement('a');
				a1.className='sp-btn sp-accent';
				a1.style.justifyContent='center';
				a1.href = `${base}/mobile/search/individual_area.php?${qs}`;
				a1.innerHTML = '<i class="fa-solid fa-paw"></i> 분양/입양 보기';

				// 실종찾기
				const a2 = document.createElement('a');
				a2.className='sp-btn';
				a2.style.justifyContent='center';
				a2.href = `${base}/mobile/search/find_area.php?${qs}`;
				a2.innerHTML = '<i class="fa-solid fa-magnifying-glass-location"></i> 실종찾기';

				box.appendChild(a1);
				box.appendChild(a2);
				mbtiCtaWrap.appendChild(box);
			}
		}


		// 버튼
		document.getElementById('mbti-run')?.addEventListener('click',()=>{
			const vec = qs.map(el=>Number(el.value||3)).map(to5);
			renderMbti(vec);
		});
		document.getElementById('mbti-reset')?.addEventListener('click',()=>{
			qs.forEach((el,i)=>{ el.value=3; qvs[i].textContent='3'; });
			mbtiResultBox.innerHTML = '<em class="sp-muted">슬라이더를 조정하고 [결과 보기]를 눌러주세요.</em>';
			mbtiCtaWrap.innerHTML = '';
		});
	</script>
</body>
</html>
