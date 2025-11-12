<?php
/**
 * /mobile/smartpetai/ai_test/analyze.php
 * 카메라/이미지 → OpenAI 비전 분석 → JSON(html 포함) 반환
 * - 정확도 우선: 표준 품종 리스트 강제 + 상위5 확률 합 1.0 요구
 * - 설명 강화: traits_text / temperament_text(문단형) 수신, 실패 시 내부 기본 제공
 * - 확률 없거나 0이면 보정/정규화
 */

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

function respond(array $arr) {
	echo json_encode($arr, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_PRETTY_PRINT);
	exit;
}
function fail(string $msg, array $extra = []) {
	$detail = htmlspecialchars($msg, ENT_QUOTES, 'UTF-8');
	$json   = htmlspecialchars(json_encode($extra, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_PRETTY_PRINT), ENT_QUOTES, 'UTF-8');
	$html = '
	<div class="card" style="background:#fff;border:1px solid #fca5a5;border-radius:16px;padding:16px;margin-bottom:14px">
	  <h3 style="margin:0 0 8px;color:#b91c1c">분석 실패</h3>
	  <div style="font-size:14px;line-height:1.6;color:#374151">원인: '.$detail.'</div>
	  <pre style="white-space:pre-wrap;font-size:12px;color:#6b7280;margin-top:8px">'.$json.'</pre>
	</div>';
	respond(array_merge(['ok'=>false, 'error'=>$msg, 'html'=>$html], $extra));
}

/* ----- 키 로드 ----- */
$CHECK_PATH = __DIR__ . '/check_key.php';
if (!is_file($CHECK_PATH)) fail('CHECK_KEY_NOT_FOUND', ['expect'=>$CHECK_PATH]);
ob_start(); include $CHECK_PATH; ob_end_clean();
if (empty($API_KEY) || strlen($API_KEY) < 20) fail('NO_API_KEY', ['hint'=>'check_key.php 의 $API_KEY 값을 설정하세요.']);

/* ----- 모델 선택(정확도↑) ----- */
$OPENAI_MODEL_PRIMARY   = 'gpt-4o';       // 정확도 우선
$OPENAI_MODEL_FALLBACK  = 'gpt-4o-mini';  // 불가 시 폴백

/* ====== 강아지 표준 품종 목록 ====== */
$DOG_BREEDS = [
	'골든리트리버','닥스훈트','라보라도 리트리버','말티즈','말티푸','미니핀','보더콜리','보스톤테리어','비글',
	'비숑프라제','시바견','시베리안 허스키','시츄','아메리카 코카스파니엘','요크셔테리어','웰쉬코기 카디건',
	'잉글리쉬 코카스파니엘','스피츠','진돗개','치와와','토이푸들','퍼그','포메라니안','푸들','프랜치불독'
];

/* ----- 약칭/동의어 → 표준명 ----- */
$DOG_SYNONYM = [
	'허스키' => '시베리안 허스키',
	'코카스파니엘' => '아메리카 코카스파니엘',
	'코카' => '아메리카 코카스파니엘',
	'코기' => '웰쉬코기 카디건',
	'프불' => '프랜치불독',
	'요키' => '요크셔테리어',
	'비숑' => '비숑프라제',
	'시바' => '시바견',
];

/* ----- 내부 기본 설명(폴백) ----- */
$FALLBACK_TEXT = [
	'시베리안 허스키' => [
		'traits_text' => '시베리안 허스키는 중대형의 이중모 코트를 가진 견종으로, 추운 기후에서 견딜 수 있도록 발달한 털과 지구력을 갖추고 있습니다. 직선적인 등선과 균형 잡힌 체형, 이후방의 각도가 좋은 움직임이 특징입니다.',
		'temperament_text' => '사회적이고 사람 및 다른 개와의 상호작용을 즐기는 편입니다. 독립적인 면이 있어 초보 보호자라면 일관된 훈련이 필요합니다. 충분한 운동과 활동을 제공하면 온화하고 친근한 성격을 보입니다.',
	],
	'푸들' => [
		'traits_text' => '푸들은 지능이 높고 알레르기 유발 털빠짐이 상대적으로 적은 것으로 알려져 있습니다. 사이즈(토이/미니어처/스탠다드)가 다양하며, 곱슬거리는 코트는 정기적인 미용 관리가 필요합니다.',
		'temperament_text' => '학습 능력과 문제 해결력이 우수해 복종 훈련에 강점을 보입니다. 사람 지향적이고 애정 표현이 풍부하며, 충분한 정신적 자극과 놀이가 제공될 때 안정적인 성격을 유지합니다.',
	],
];

/* ----- 유틸 ----- */
function _norm($s){ return mb_strtolower(preg_replace('/\s+/u','', (string)$s)); }

function canon_breed_dog(string $name, array $DOG_BREEDS, array $DOG_SYNONYM): string {
	$name = trim($name);
	if ($name === '') return '';
	$s1 = _norm($name);
	foreach($DOG_BREEDS as $it){
		$s2 = _norm($it);
		if (mb_strpos($s2,$s1)!==false || mb_strpos($s1,$s2)!==false) return $it;
	}
	foreach($DOG_SYNONYM as $k=>$v){
		if(mb_strpos($name,$k)!==false) return $v;
	}
	return '';
}

/* 확률 벡터 보정: 음수 제거, 합 0이면 균등, 그 외 정규화 */
function normalize_probs(array $items, int $limit): array {
	$items = array_values(array_slice($items, 0, $limit));
	$sum = 0.0;
	foreach($items as $it){ $sum += max(0.0, floatval($it['confidence'] ?? 0.0)); }
	if ($sum <= 0){
		$cnt = max(1, count($items));
		foreach($items as &$it){ $it['confidence'] = 1.0/$cnt; } unset($it);
		return $items;
	}
	foreach($items as &$it){ $it['confidence'] = max(0.0, floatval($it['confidence'] ?? 0.0)) / $sum; } unset($it);
	return $items;
}

/* ----- 후보 자동 생성(상위4 채우기) ----- */
function synth_candidates(string $top1, string $hint, array $DOG_BREEDS, int $need): array {
	$hintN = _norm($hint);
	$score = [];
	foreach($DOG_BREEDS as $b){
		if ($b === $top1) continue;
		$bN = _norm($b);
		$sc = 0;
		if ($hintN !== '' && (mb_strpos($bN,$hintN)!==false || mb_strpos($hintN,$bN)!==false)) $sc += 0.6;
		if (function_exists('similar_text')) { $t=0; similar_text($hintN,$bN,$t); $sc += 0.4*($t/100.0); }
		$score[$b] = $sc;
	}
	arsort($score,SORT_NUMERIC);
	$out=[];
	foreach($score as $name=>$sc){ $out[] = ['name'=>$name, 'confidence'=>0.0]; if(count($out)>=$need) break; }
	if (!$out){
		foreach($DOG_BREEDS as $b){ if($b===$top1) continue; $out[]=['name'=>$b,'confidence'=>0.0]; if(count($out)>=$need) break; }
	}
	return $out;
}

/* ----- 상위5 구성 (top1 + candidates4) ----- */
function build_top5(array $parsed, array $DOG_BREEDS, array $DOG_SYNONYM): array {
	$rawHint = (string)($parsed['breed_top']['name'] ?? $parsed['breed'] ?? $parsed['text'] ?? '');

	$topName = (string)($parsed['breed_top']['name'] ?? $parsed['breed'] ?? $rawHint);
	$canonTop = canon_breed_dog($topName, $DOG_BREEDS, $DOG_SYNONYM);
	if($canonTop==='') {
		foreach (($parsed['breed_candidates'] ?? []) as $c) {
			$cn = canon_breed_dog((string)($c['name'] ?? ''), $DOG_BREEDS, $DOG_SYNONYM);
			if($cn!==''){ $canonTop=$cn; break; }
		}
	}
	if($canonTop==='') $canonTop='푸들';

	$topConf = (float)($parsed['breed_top']['confidence'] ?? $parsed['confidence'] ?? 0.0);
	if ($topConf < 0) $topConf = 0.0;

	$candsIn = is_array($parsed['breed_candidates'] ?? null) ? $parsed['breed_candidates'] : [];
	$uniq = [$canonTop=>true];
	$cands=[];
	foreach($candsIn as $c){
		$cn = canon_breed_dog((string)($c['name'] ?? ''), $DOG_BREEDS, $DOG_SYNONYM);
		if($cn==='' || isset($uniq[$cn])) continue;
		$uniq[$cn]=true;
		$cands[]=['name'=>$cn,'confidence'=>floatval($c['confidence'] ?? 0.0)];
		if(count($cands)>=4) break;
	}
	if(count($cands)<4){
		$add = synth_candidates($canonTop, $rawHint, $DOG_BREEDS, 4-count($cands));
		foreach($add as $a){ if(!isset($uniq[$a['name']])){ $uniq[$a['name']]=true; $cands[]=$a; } }
	}

	$items = array_merge(
		[['name'=>$canonTop,'confidence'=>$topConf]],
		$cands
	);
	$items = normalize_probs($items, 5);

	return [
		'breed_top'        => $items[0],
		'breed_candidates' => array_slice($items,1,4)
	];
}

/* ----- 이미지 소스 감지 ----- */
function detect_image_source(): array {
	if (!empty($_FILES)) {
		foreach ($_FILES as $key => $info) {
			if (isset($info['tmp_name']) && is_uploaded_file($info['tmp_name'])) {
				$tmp = $info['tmp_name'];
				$mime = 'application/octet-stream';
				if (class_exists('finfo')) { $f = new finfo(FILEINFO_MIME_TYPE); $mime = $f->file($tmp) ?: $mime; }
				if (strpos($mime, 'image/') !== 0) continue;
				$bin = file_get_contents($tmp); if ($bin === false) return [false, 'READ_FAIL', ['via'=>'upload','key'=>$key]];
				$b64 = base64_encode($bin);
				return [true, 'data:'.$mime.';base64,'.$b64, ['via'=>'upload','key'=>$key,'mime'=>$mime,'size'=>strlen($bin)]];
			}
			if (is_array($info['tmp_name'])) {
				$n = count($info['tmp_name']);
				for ($i=0; $i<$n; $i++) {
					$tmpi = $info['tmp_name'][$i] ?? '';
					if (!$tmpi || !is_uploaded_file($tmpi)) continue;
					$mime = $info['type'][$i] ?? 'application/octet-stream';
					if (class_exists('finfo')) { $f = new finfo(FILEINFO_MIME_TYPE); $mime = $f->file($tmpi) ?: $mime; }
					if (strpos($mime, 'image/') !== 0) continue;
					$bin = file_get_contents($tmpi); if ($bin === false) continue;
					$b64 = base64_encode($bin);
					return [true, 'data:'.$mime.';base64,'.$b64, ['via'=>'upload[]','key'=>$key,'index'=>$i,'mime'=>$mime,'size'=>strlen($bin)]];
				}
			}
		}
	}
	$dataUrl = $_POST['image_base64'] ?? '';
	if (is_string($dataUrl) && preg_match('#^data:image/[^;]+;base64,#i', $dataUrl)) return [true, $dataUrl, ['via'=>'data_url']];
	$rawB64 = $_POST['image_b64'] ?? ''; $mime = $_POST['mime'] ?? 'image/jpeg';
	if (is_string($rawB64) && $rawB64 !== '') { $rawB64 = preg_replace('/\s+/', '', $rawB64); return [true, 'data:'.$mime.';base64,'.$rawB64, ['via'=>'b64','mime'=>$mime]]; }
	$url = $_POST['image_url'] ?? '';
	if (is_string($url) && $url !== '') {
		if (!preg_match('#^https?://#i', $url)) return [false, 'BAD_IMAGE_URL', ['url'=>$url]];
		return [true, $url, ['via'=>'url']];
	}
	return [false, 'NO_IMAGE_INPUT', ['files_keys'=>array_keys($_FILES), 'post_keys'=>array_keys($_POST)]];
}
list($okSrc, $imageSource, $srcDiag) = detect_image_source();
if (!$okSrc) fail($imageSource, ['diag'=>$srcDiag]);

/* ----- 프롬프트 ----- */
$prompt = trim((string)($_POST['prompt'] ?? ''));
if ($prompt === '') {
	$prompt =
'이미지 속 반려견의 품종을 아래 [표준 목록]에서만 선택해 JSON 하나로만 반환하세요.
- breed_top 1개 + breed_candidates 4개 = 총 5개, 확률(confidence)은 0~1 실수이며 합이 1.0이 되도록.
- traits_text, temperament_text는 각 3~6문장 한국어 문단으로 자세히 작성(시각적 근거 + 일반 특성).
- 약칭/비표준 명칭은 표준명으로 매핑하세요.

[표준 목록]
골든리트리버, 닥스훈트, 라보라도 리트리버, 말티즈, 말티푸, 미니핀, 보더콜리, 보스톤테리어, 비글,
비숑프라제, 시바견, 시베리안 허스키, 시츄, 아메리카 코카스파니엘, 요크셔테리어, 웰쉬코기 카디건,
잉글리쉬 코카스파니엘, 스피츠, 진돗개, 치와와, 토이푸들, 퍼그, 포메라니안, 푸들, 프랜치불독

스키마:
{"species_ko":"강아지","breed_top":{"name":"<표준 품종명>","confidence":0.0},"breed_candidates":[{"name":"<표준 품종명>","confidence":0.0}], "traits_text":"...", "temperament_text":"...", "traits":["..."], "temperament":["..."]}';
}

/* ----- OpenAI 호출 ----- */
function call_openai(string $model, string $api_key, string $imageSource, string $prompt, int $timeout = 45){
	$endpoint = 'https://api.openai.com/v1/chat/completions';
	$payload  = [
		'model' => $model,
		'temperature' => 0.0,
		'messages' => [[
			'role' => 'user',
			'content' => [
				['type'=>'text','text'=>$prompt."\n반드시 JSON만 반환."],
				['type'=>'image_url','image_url'=>['url'=>$imageSource]],
			],
		]],
	];
	$ch = curl_init($endpoint);
	curl_setopt_array($ch, [
		CURLOPT_POST => true,
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_HTTPHEADER => [
			'Content-Type: application/json',
			'Authorization: Bearer ' . $api_key,
		],
		CURLOPT_TIMEOUT => $timeout,
		CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES),
	]);
	$resp = curl_exec($ch);
	$err  = curl_error($ch);
	$http = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
	curl_close($ch);
	return [$resp, $err, $http];
}

list($resp, $curlErr, $http) = call_openai($OPENAI_MODEL_PRIMARY, $API_KEY, $imageSource, $prompt, 55);
if ($resp === false || !$resp || $http>=500){
	list($resp, $curlErr, $http) = call_openai($OPENAI_MODEL_FALLBACK, $API_KEY, $imageSource, $prompt, 55);
	if ($resp === false) fail('OPENAI_CURL_FAIL', ['curl_error'=>$curlErr, 'http'=>$http, 'diag'=>$srcDiag]);
}

$j = json_decode($resp, true);
if (!is_array($j)) fail('OPENAI_BAD_JSON', ['http'=>$http, 'raw'=>$resp]);
$text = $j['choices'][0]['message']['content'] ?? '';
if (!is_string($text) || $text === '') fail('MODEL_EMPTY', ['http'=>$http, 'raw'=>$j]);

/* ----- JSON 파싱 ----- */
$parsed = null;
if (preg_match('/\{.*\}/s', $text, $m)) { $parsed = json_decode($m[0], true); }
if (!$parsed) { $parsed = json_decode($text, true); }
if (!is_array($parsed)) fail('PARSE_FAIL', ['http'=>$http, 'raw_text'=>$text]);

/* ====== 종 강제 ====== */
$species = '강아지';

/* ----- 상위5 구성 + 표준화/정규화 ----- */
$top5 = build_top5($parsed, $DOG_BREEDS, $DOG_SYNONYM);

/* ----- 긴 설명 확보(없으면 내부 기본 제공) ----- */
$traits_text = trim((string)($parsed['traits_text'] ?? ''));
$temper_text = trim((string)($parsed['temperament_text'] ?? ''));

$topName = $top5['breed_top']['name'] ?? '푸들';
if ($traits_text===''){
	if (isset($FALLBACK_TEXT[$topName]['traits_text'])) $traits_text = $FALLBACK_TEXT[$topName]['traits_text'];
	else $traits_text = '해당 품종의 일반적 신체적 특성과 관리 포인트를 바탕으로 한 설명입니다. 정기적인 건강 관리와 적절한 운동, 브러싱/목욕 등 기본 관리를 권장합니다.';
}
if ($temper_text===''){
	if (isset($FALLBACK_TEXT[$topName]['temperament_text'])) $temper_text = $FALLBACK_TEXT[$topName]['temperament_text'];
	else $temper_text = '사람 친화적인 편이며 적절한 사회화와 일관된 훈련을 통해 안정적인 성격을 유지합니다. 환경 자극과 놀이를 제공하면 스트레스가 줄어듭니다.';
}

/* ----- 서버 HTML(참고 표시) ----- */
function esc($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function build_html_from_analysis(array $speciesNorm, string $traits_text, string $temper_text): string {
	$species = '강아지';
	$breed   = $speciesNorm['breed_top']['name'] ?? '';
	$conf    = $speciesNorm['breed_top']['confidence'] ?? null;
	$cands   = $speciesNorm['breed_candidates'] ?? [];

	$candList = '';
	if (!empty($cands)) {
		$candList .= '<ul style="padding-left:18px;margin:8px 0">';
		foreach ($cands as $c) {
			$bn = esc($c['name'] ?? 'unknown');
			$cf = isset($c['confidence']) ? (round(floatval($c['confidence'])*100).'%' ) : '—';
			$candList .= "<li>{$bn} <small style=\"opacity:.7\">{$cf}</small></li>";
		}
		$candList .= '</ul>';
	}
	$summary = "품종: {$breed}".($conf!==null ? " (".round(floatval($conf)*100)."%)" : "");
	$html = '
<div class="card" style="background:#fff;border:1px solid #e5e7eb;border-radius:16px;padding:16px;margin-bottom:14px">
  <h3 style="margin:0 0 8px">'.esc($species).' 분석 결과</h3>
  <div style="font-size:14px;line-height:1.6;color:#374151">'.esc($summary).'</div>
  <div style="margin-top:10px"><h4 style="margin:12px 0 6px">상위 후보(최대 4)</h4>'.$candList.'</div>
  <div style="margin-top:10px"><h4 style="margin:12px 0 6px">특징</h4><div style="color:#374151;line-height:1.7">'.esc($traits_text).'</div></div>
  <div style="margin-top:10px"><h4 style="margin:12px 0 6px">성격</h4><div style="color:#374151;line-height:1.7">'.esc($temper_text).'</div></div>
</div>';
	return $html;
}

$html = build_html_from_analysis($top5, $traits_text, $temper_text);

/* ----- 최종 응답 ----- */
respond([
	'ok'=>true,
	'mode'=>'OPENAI+CANON',
	'html'=>$html,
	'parsed'=>[
		'species_ko'=>$species,
		'breed_top'=>$top5['breed_top'],
		'breed_candidates'=>$top5['breed_candidates'],
		'traits_text'=>$traits_text,
		'temperament_text'=>$temper_text,
		'traits'=>is_array($parsed['traits'] ?? null)?array_values($parsed['traits']):[],
		'temperament'=>is_array($parsed['temperament'] ?? null)?array_values($parsed['temperament']):[],
		'tags'=>is_array($parsed['tags'] ?? null)?array_values($parsed['tags']):[],
	],
	'http'=>$http,
	'diag'=>$srcDiag
]);
