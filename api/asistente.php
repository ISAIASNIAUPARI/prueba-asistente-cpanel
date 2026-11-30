<?php
/**
 * Puente entre el chat del sitio y N8N, con respuesta en streaming.
 * La URL del webhook vive en /home/USUARIO/asistente-config.php (fuera de public_html).
 * Sin URL configurada responde en "modo demo", para probar el streaming del servidor.
 */
declare(strict_types=1);

$rutaConfig = dirname($_SERVER['DOCUMENT_ROOT']) . '/asistente-config.php';
$config = is_file($rutaConfig) ? require $rutaConfig : [];
$webhook = trim((string) ($config['webhook_url'] ?? ''));

function fallar(int $codigo, string $mensaje): void
{
    http_response_code($codigo);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['type' => 'error', 'content' => $mensaje], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    fallar(405, 'Método no permitido.');
}

$entrada = json_decode((string) file_get_contents('php://input', false, null, 0, 4096), true);
$mensaje = is_array($entrada) && is_string($entrada['message'] ?? null) ? trim($entrada['message']) : '';
$sesion  = is_array($entrada) && is_string($entrada['sessionId'] ?? null) ? $entrada['sessionId'] : '';

// 500 caracteres (se cuentan caracteres, no bytes, sin depender de mbstring).
if ($mensaje === '' || preg_match('/^.{1,500}$/su', $mensaje) !== 1) {
    fallar(400, 'El mensaje debe tener entre 1 y 500 caracteres.');
}
if (preg_match('/^[A-Za-z0-9_-]{1,80}$/', $sesion) !== 1) {
    fallar(400, 'Sesión no válida.');
}

// Apagar todo lo que pueda retener la respuesta.
@ini_set('zlib.output_compression', '0');
@ini_set('output_buffering', '0');
while (ob_get_level() > 0) {
    ob_end_flush();
}
ob_implicit_flush(true);
set_time_limit(90);

function cabecerasStreaming(string $modo): void
{
    header('Content-Type: application/x-ndjson; charset=utf-8');
    header('Cache-Control: no-cache, no-store, no-transform');
    header('X-Accel-Buffering: no');
    header('X-LiteSpeed-Cache-Control: no-cache');
    header('X-Asistente-Modo: ' . $modo);
}

function enviar(string $trozo): void
{
    echo $trozo;
    flush();
}

function linea(string $tipo, string $contenido = ''): string
{
    return json_encode(['type' => $tipo, 'content' => $contenido], JSON_UNESCAPED_UNICODE) . "\n";
}

// ---------- Modo demo: imita el formato de streaming de N8N ----------
if ($webhook === '') {
    cabecerasStreaming('demo');
    $texto = 'Hola, soy el asistente en modo de prueba. Para ver tus calificaciones entra al menú Notas. '
           . 'Tus materias y lecciones están en el menú Clases. Esta respuesta llega palabra por palabra '
           . 'para comprobar que el streaming funciona en este servidor.';
    enviar(linea('begin'));
    foreach (explode(' ', $texto) as $palabra) {
        if (connection_aborted()) {
            exit;
        }
        enviar(linea('item', $palabra . ' '));
        usleep(120000);
    }
    enviar(linea('end'));
    exit;
}

// ---------- Modo real: reenviar a N8N y retransmitir cada trozo ----------
if (!function_exists('curl_init')) {
    fallar(500, 'El servidor no tiene activada la extensión cURL de PHP.');
}

$cuerpo = json_encode([
    'assistant' => (string) ($config['assistant'] ?? 'aulas'),
    'message'   => $mensaje,
    'sessionId' => $sesion,
], JSON_UNESCAPED_UNICODE);

$enviado = false;
$curl = curl_init($webhook);
curl_setopt_array($curl, [
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => $cuerpo,
    CURLOPT_HTTPHEADER     => array_merge(['Content-Type: application/json'], (array) ($config['headers'] ?? [])),
    CURLOPT_CONNECTTIMEOUT => 10,
    CURLOPT_TIMEOUT        => (int) ($config['timeout'] ?? 60),
    CURLOPT_WRITEFUNCTION  => function ($curl, string $trozo) use (&$enviado): int {
        $estado = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
        if ($estado >= 200 && $estado < 300) {
            if (!$enviado) {
                cabecerasStreaming('n8n');
                $enviado = true;
            }
            enviar($trozo);
        }
        // Si el usuario cerró la página, devolver 0 corta la conexión con N8N.
        return connection_aborted() ? 0 : strlen($trozo);
    },
]);
curl_exec($curl);
$estado = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
$error  = curl_error($curl);

if ($error !== '' || $estado < 200 || $estado >= 300 || !$enviado) {
    // El detalle queda en el registro del servidor, nunca se envía al navegador.
    error_log("asistente.php: estado=$estado error=$error");
    if (!$enviado) {
        fallar(502, 'El asistente no está disponible en este momento.');
    }
    enviar("\n" . linea('error', 'La respuesta se interrumpió.'));
}
