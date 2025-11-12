<?php
declare(strict_types=1);
/**
 * analyze_text.php
 * - 입력: POST query(사용자 문장), prompt(선택)
 * - 출력: JSON (스키마는 클라이언트에서 기대하는 형태)
 *
 * 보안: OPENAI_API_KEY는 환경변수로 주입
 */

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

mb_internal_encoding('UTF-8');

function jerr(int $code, string $msg, array $extra = []) : void {
	http_response_code($code);
	echo json_encode(['error'=>['code'=>$code,'message'=>$msg]] + $extra, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
	exit;
}

$apiKey = getenv('OPENAI_API_KEY') ?: '';
if (!$apiKey) {
	jerr(500, 'Server misconfigured: OPENAI_API_KEY not set');
}

$query  = isset($_POST['query'])  ? trim((string)$_POST['query'])  : '';
$prompt = isset($_POST['prompt']) ? trim((string)$_POST['prompt']) : '';

if ($query === '') {
	jerr(400, 'query required');
}

$sys = <<<SYS
You are a Korean assistant that extracts adoption-search intent from a short user utterance.
Return ONLY JSON with the schema below. No explanations, no markdown.

Schema:
{
  "species_ko": "강아지|고양이|앵무새|물고기|파충류|기타",
  "breed_top": {"name":"<표준 품종명 또는 '전체'>","confidence":0.0},
  "breed_candidates": [{"name":"<표준 품종명>","confidence":0.0}],
  "traits_text": "문단형 한국어 설명(3~6문장)",
  "temperament_text": "문단형 한국어 설명(3~6문장)",
  "traits": ["특징1","특징2"],
  "temperament": ["성격1","성격2"]
}

규칙:
1) 사용자가 특정 품종을 언급하면 그 품종을 우선 추천.
2) 품종이 없으면 문맥 키워드(활발/조용/털빠짐/크기/아이/원룸 등)로 가장 적합한 1종을 추천.
3) 강아지 표준 목록(골든리트리버, 닥스훈트, 라보라도 리트리버, 말티즈, 말티푸, 미니핀, 보더콜리, 보스톤테리어, 비글, 비숑프라제, 시바견, 시베리안 허스키, 시츄, 아메리카 코카스파니엘, 요크셔테리어, 웰쉬코기 카디건, 잉글리쉬 코카스파니엘, 스피츠, 진돗개, 치와와, 토이푸들, 퍼그, 포메라니안, 푸들, 프랜치불독)에서 명칭 표준화.
4) 확률 값은 0~1 사이, 상위 후보 합이 1.0 근처가 되도록 배분.
5) 반드시 JSON 하나만 출력.
SYS;

$user = $query . "\n\n" . ($prompt ?: '');

$payload = [
	'model' => 'gpt-4o-mini',
	'temperature' => 0.2,
	'messages' => [
		['role'=>'system', 'content'=>$sys],
		['role'=>'user',   'content'=>$user],
	],
	'max_tokens' => 600,
];

$ch = curl_init('https://api.openai.com/v1/chat/completions');
curl_setopt_array($ch, [
	CURLOPT_POST => true,
	CURLOPT_HTTPHEADER => [
		'Content-Type: application/json',
		'Authorization: Bearer ' . $apiKey,
	],
	CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE),
	CURLOPT_RETURNTRANSFER => true,
	CURLOPT_TIMEOUT => 20,
]);

$resp = curl_exec($ch);
$errno = curl_errno($ch);
$http  = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($errno) {
	echo json_encode(fallback_infer($query, '(curl errno '.$errno.')'), JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
	exit;
}
if ($http < 200 || $http >= 300 || !$resp) {
	echo json_encode(fallback_infer($query, '(http '.$http.')'), JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
	exit;
}

$raw = json_decode($resp, true);
$text = $raw['choices'][0]['message']['content'] ?? '';
if (!$text) {
	echo json_encode(fallback_infer($query, '(empty content)'), JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
	exit;
}

$matched = [];
if (preg_match('/\{(?:[^{}]|(?R))*\}/u', $text, $matched)) {
	$json = $matched[0];
	$parsed = json_decode($json, true);
	if (is_array($parsed)) {
		echo json_encode($parsed, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
		exit;
	}
}

echo json_encode(fallback_infer($query, '(parse fail)'), JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
exit;

/* ---------- 폴백 ---------- */
function fallback_infer(string $text, string $why='') : array {
	$species = normalize_species($text);
	$breed   = find_breed($species, $text);
	if ($breed === '전체') {
		$t = mb_strtolower($text);
		if ($species === '강아지') {
			if (preg_match('/조용|차분|초보|원룸|아파트/u',$t)) $breed='시츄';
			else if (preg_match('/아이|가족|활발|운동|똑똑/u',$t)) $breed='보더콜리';
			else if (preg_match('/털.*적|알레르기|미용/u',$t)) $breed='푸들';
			else if (preg_match('/작|소형|무릎|부담/u',$t)) $breed='치와와';
			else $breed='포메라니안';
		} else if ($species === '고양이') {
			if (preg_match('/온순|조용|처음/u',$t)) $breed='러시안 블루';
			else if (preg_match('/사람|애교/u',$t)) $breed='렉돌';
			else $breed='아메리칸 숏헤어';
		} else if ($species === '앵무새') $breed='왕관앵무';
		else if ($species === '물고기') $breed='엔젤피쉬';
		else if ($species === '파충류') $breed='육지거북';
	}
	return [
		'species_ko' => $species,
		'breed_top' => ['name'=>$breed, 'confidence'=>0.9],
		'breed_candidates' => [['name'=>$breed, 'confidence'=>0.9]],
		'traits_text' => '요구 활동량/관리 난이도/소음 허용도를 고려한 기본 추천입니다. (fallback '.$why.')',
		'temperament_text' => '성격은 개인차가 크며 사회화/환경에 따라 달라질 수 있습니다.',
		'traits' => ['추천 기반','초보 친화'],
		'temperament' => ['온순','적응력'],
	];
}
function normalize_species(string $raw) : string {
	$s = mb_strtolower($raw);
	if (preg_match('/고양|cat|kitten/u',$s)) return '고양이';
	if (preg_match('/앵무|조류|parrot|bird/u',$s)) return '앵무새';
	if (preg_match('/물고기|열대어|fish|aqua/u',$s)) return '물고기';
	if (preg_match('/파충|reptile|gecko|snake|도마뱀|거북/u',$s)) return '파충류';
	if (preg_match('/개|강아지|dog|puppy/u',$s)) return '강아지';
	return '기타';
}
function find_breed(string $species, string $txt) : string {
	$MAP=[
		'강아지'=>['골든리트리버','닥스훈트','라보라도 리트리버','말티즈','말티푸','미니핀','보더콜리','보스톤테리어','비글','비숑프라제','시바견','시베리안 허스키','시츄','아메리카 코카스파니엘','요크셔테리어','웰쉬코기 카디건','잉글리쉬 코카스파니엘','스피츠','진돗개','치와와','토이푸들','퍼그','포메라니안','푸들','프랜치불독'],
		'고양이'=>['노르웨이 숲','러시안 블루','렉돌','먼치킨','뱅갈','브리티쉬 숏헤어','샴','스코티쉬 폴드','아메리칸 숏헤어','아비시니안','페르시안'],
		'앵무새'=>['사랑앵무','왕관앵무','모란앵무','목도리앵무','미성앵무','카이큐','코뉴어','퀘이커','아프리카 회색앵무'],
		'물고기'=>['엔젤피쉬','디스커스','구피','라미네지'],
		'파충류'=>['육지거북','게코 도마뱀','스네이크','팩맨'],
		'기타'=>['햄스터','토끼','고슴도치']
	];
	foreach(($MAP[$species]??[]) as $b){
		if (mb_strpos($txt, $b) !== false) return $b;
	}
	return '전체';
}
