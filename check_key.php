<?php
// /mobile/smartpetai/ai_test/check_key.php
// 절대 아무 것도 출력하지 말 것(헤더/echo 금지). $API_KEY만 정의.

$API_KEY = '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';

// 혹시 모를 숨은 문자 제거(선택)
$API_KEY = preg_replace(
    '/(?:\xEF\xBB\xBF)|[\x{200B}\x{200C}\x{200D}\x{2060}\x{FEFF}\s]+/u',
    '',
    $API_KEY
);
