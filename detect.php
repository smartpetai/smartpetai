<?php
// detect.php — OpenAI Vision 호출 + 자동 종류(kind_auto) 판별 + 추천 결합
header('Content-Type: application/json; charset=utf-8');

/* 0) 설정 */
$API_KEY = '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';   // ← 실제 프로젝트 키로 교체
$MODEL   = 'gpt-4o-mini';
$AR_URL  = 'http://'.$_SERVER['HTTP_HOST'].'/mobile/smartpetai/ai_test/ar.php';

/* 1) 입력 정규화 */
function pick_file_any() {
  $keys = ['file','image','photo','upload'];
  foreach ($keys as $k) {
    if (isset($_FILES[$k]) && $_FILES[$k]['error'] === UPLOAD_ERR_OK) return $_FILES[$k];
  }
  foreach ($_FILES as $k => $f) {
    if (is_array($f['error'])) {
      for ($i=0;$i<count($f['error']);$i++){
        if ($f['error'][$i]===UPLOAD_ERR_OK) return ['tmp_name'=>$f['tmp_name'][$i],'type'=>$f['type'][$i]??'image/jpeg'];
      }
    } else if (($f['error']??UPLOAD_ERR_NO_FILE)===UPLOAD_ERR_OK) return $f;
  }
  return null;
}
$file      = pick_file_any();
$imageUrl  = $_POST['image_url'] ?? null;
if (!$file && !$imageUrl) {
  http_response_code(400);
  echo json_encode(['ok'=>false,'error'=>'NO_INPUT','message'=>'image_url 또는 파일 필요'], JSON_UNESCAPED_UNICODE);
  exit;
}

/* 2) image_url 문자열 생성 */
if ($file) {
  $tmp  = $file['tmp_name'];
  $mime = mime_content_type($tmp) ?: 'image/jpeg';
  $b64  = base64_encode(@file_get_contents($tmp));
  if (!$b64) { echo json_encode(['ok'=>false,'error'=>'READ_FAIL','message'=>'업로드 파일 읽기 실패']); exit; }
  $imgSrc = "data:$mime;base64,$b64";
} else {
  $imgSrc = trim($imageUrl);
}

/* 3) 프롬프트 — 신뢰 높은 필드만(나이/성별 제거) */
$prompt = <<<EOT
You are an information extractor. Output ONLY one JSON object—no extra text.

Required fields (reliable attributes only):
{
  "species": "dog|cat|bird|fish|reptile|other",
  "breed_candidates": [{"name":"string","confidence":0..1}],   // top 3 at most
  "attributes": {
    "coat_color": "simple color or 'unknown'",
    "size_class": "toy|small|medium|large|giant|unknown"
  },
  "face_shape": "round|oval|long|square|unknown",
  "issues": ["lighting","angle","occlusion", ...],
  "style_tips": ["short grooming/accessory suggestions"]
}

Rules:
- Confidence numbers are 0..1 (not percentages).
- Always include ALL fields above; if uncertain, use "unknown".
- Keep outputs compact.
EOT;

/* 4) OpenAI Responses 호출 */
$payload = [
  'model' => $MODEL,
  'input' => [[
    'role' => 'user',
    'content' => [
      [ 'type' => 'input_text',  'text' => $prompt ],
      [ 'type' => 'input_image', 'image_url' => $imgSrc ]
    ]
  ]],
  'temperature' => 0.2
];

$ch = curl_init('https://api.openai.com/v1/responses');
curl_setopt_array($ch, [
  CURLOPT_POST => true,
  CURLOPT_HTTPHEADER => [
    'Authorization: Bearer '.$API_KEY,
    'Content-Type: application/json'
  ],
  CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE),
  CURLOPT_RETURNTRANSFER => true,
]);
$raw  = curl_exec($ch);
$http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

/* 5) 에러 표시 */
if ($http >= 400 || $raw === false) {
  $msg='HTTP error from OpenAI'; $detail=null;
  if (is_string($raw)) { $tmp=json_decode($raw,true); if(isset($tmp['error'])){ $detail=$tmp['error']; if(!empty($detail['message'])) $msg=$detail['message']; } }
  echo json_encode(['ok'=>false,'error'=>'OPENAI_HTTP','http'=>$http,'message'=>$msg,'detail'=>$detail,'raw'=>$raw], JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT);
  exit;
}

/* 6) JSON만 추출(방탄 파서) */
$resp = json_decode($raw, true);
$visionText = $resp['output_text'] ?? ($resp['output'][0]['content'][0]['text'] ?? ($resp['choices'][0]['message']['content'] ?? ''));
if (!is_string($visionText)) $visionText = '';
$clean = trim($visionText);
if (preg_match('/```json\s*(.*?)\s*```/is', $clean, $m)) $clean = $m[1];
if ($clean && $clean[0] !== '{') { if (preg_match('/\{(?:[^{}]|(?R))*\}/s', $clean, $m2)) $clean = $m2[0]; }
$vision = json_decode($clean, true);
if (!$vision) { if (preg_match('/\{(?:[^{}]|(?R))*\}/s', $visionText, $mm)) $vision = json_decode($mm[0], true); }

if (!$vision || !is_array($vision)) {
  echo json_encode(['ok'=>false,'error'=>'PARSE_FAIL','message'=>'Vision JSON 파싱 실패','_peek'=>mb_substr($visionText,0,300,'UTF-8'),'_raw'=>$resp], JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT);
  exit;
}

/* 7) 기본값 채우기 */
$vision += [
  'species' => $vision['species'] ?? 'other',
  'breed_candidates' => array_slice($vision['breed_candidates'] ?? [], 0, 3),
  'face_shape' => $vision['face_shape'] ?? 'unknown',
  'issues' => $vision['issues'] ?? [],
  'style_tips' => $vision['style_tips'] ?? []
];
$vision['attributes'] = array_merge(
  ['coat_color'=>'unknown','size_class'=>'unknown'],
  isset($vision['attributes']) && is_array($vision['attributes']) ? $vision['attributes'] : []
);

/* 8) 품종/종 기반 종류 자동 판별(kind_auto) */
$speciesEn = strtolower($vision['species']);
$breed = $vision['breed_candidates'][0]['name'] ?? '';
$breedLc = mb_strtolower($breed, 'UTF-8');

$kind_auto = '기타';
if     ($speciesEn === 'dog')     $kind_auto = '강아지';
elseif ($speciesEn === 'cat')     $kind_auto = '고양이';
elseif ($speciesEn === 'bird')    $kind_auto = '앵무새';
elseif ($speciesEn === 'fish')    $kind_auto = '물고기';
elseif ($speciesEn === 'reptile') $kind_auto = '파충류';
else {
  if (preg_match('/poodle|retriever|shihtzu|말티즈|진돗|스피츠|불독|요크셔|치와와|푸들|리트리버|비숑|시바|허스키|코기|퍼그|포메|pomeranian/i', $breedLc)) {
    $kind_auto = '강아지';
  } elseif (preg_match('/cat|샴|페르시안|러시안|렉돌|먼치킨|폴드|브리티시|브리티쉬|아메리칸 숏헤어|노르웨이|뱅갈|스코티쉬/i', $breedLc)) {
    $kind_auto = '고양이';
  } elseif (preg_match('/parrot|앵무|카나리아|코뉴어|퀘이커|카이큐|왕관앵무|사랑앵무|모란앵무/i', $breedLc)) {
    $kind_auto = '앵무새';
  } elseif (preg_match('/fish|구피|엔젤피쉬|디스커스|니그로|라미네지|가재|관상새우/i', $breedLc)) {
    $kind_auto = '물고기';
  } elseif (preg_match('/reptile|거북|도마뱀|게코|스네이크|전갈|팩맨/i', $breedLc)) {
    $kind_auto = '파충류';
  }
}

/* 9) ar.php 추천 호출 */
$query = http_build_query([
  'data' => json_encode($vision, JSON_UNESCAPED_UNICODE),
  'kind_auto' => $kind_auto
]);
$ar = @file_get_contents($AR_URL.'?'.$query);
$recommend = $ar ? json_decode($ar, true) : null;

/* 10) 최종 반환 */
echo json_encode([
  'ok'=>true,
  'vision'=>$vision,
  'recommend'=>$recommend,
  'kind_auto'=>$kind_auto
], JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT);
