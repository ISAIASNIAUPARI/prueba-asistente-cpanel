<?php
// Chat desactivado a propósito en esta copia de prueba (seguridad).
header_remove('X-Powered-By');
http_response_code(410);
header('Content-Type: application/json; charset=utf-8');
echo json_encode(['type' => 'error', 'content' => 'El chat de esta copia de prueba está desactivado.'], JSON_UNESCAPED_UNICODE);
