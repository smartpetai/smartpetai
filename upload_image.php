<?php
// /ai/upload_image.php
// 업로드 폴더 준비 (웹 경로/퍼미션 환경에 맞게 수정)
$root = rtrim($_SERVER['DOCUMENT_ROOT'] ?? __DIR__, '/');
$dir  = $root . '/uploads';
if (!is_dir($dir)) { @mkdir($dir, 0775, true); }

header('Content-Type: application/json; charset=utf-8');

if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
  echo json_encode(['ok'=>false, 'error'=>'no_file']); exit;
}

$extMap = [
  'image/jpeg' => 'jpg',
  'image/png'  => 'png',
  'image/webp' => 'webp',
  'image/gif'  => 'gif',
];
$type = mime_content_type($_FILES['file']['tmp_name']);
$ext  = $extMap[$type] ?? 'jpg';

$basename = 'sp_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
$dest     = $dir . '/' . $basename;

if (!move_uploaded_file($_FILES['file']['tmp_name'], $dest)) {
  echo json_encode(['ok'=>false, 'error'=>'move_failed']); exit;
}

// 공개 URL (서버 설정에 맞게)
$url = '/uploads/' . $basename;
echo json_encode(['ok'=>true, 'url'=>$url]);
