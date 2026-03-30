<?php
error_reporting(E_ALL & ~E_DEPRECATED);
require_once("vendor/autoload.php");

$wsdl = "https://www.asecam.com.mx/ws/ws_alfredo/servidor.php?wsdl";

// Crear cliente - NuSOAP-Fixed ya carga el WSDL automáticamente
$client = new nusoap_client($wsdl, 'wsdl');

// Configuración básica
$client->use_curl = true;
$client->timeout = 30;
$client->response_timeout = 30;
$client->soap_defencoding = 'UTF-8';
$client->decode_utf8 = false;

// Configurar cURL (importante para seguir redirecciones y SSL)
$client->curl_options = [
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_SSL_VERIFYHOST => false,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_USERAGENT => 'NuSOAP-Fixed/1.0'
];

// Verificar si hubo error al cargar el WSDL
if ($client->getError()) {
    die("❌ Error cargando WSDL: " . $client->getError());
}

echo "✅ WSDL cargado correctamente\n";

// Realizar la llamada
$param = array('tipo' => 'b');
$necesidades = $client->call('ListarNecesidades', $param);

// Verificar errores después de la llamada
if ($client->fault) {
    echo "❌ Fault SOAP:\n";
    echo "Request:\n" . htmlspecialchars($client->request) . "\n";
    echo "Response:\n" . htmlspecialchars($client->response) . "\n";
} elseif ($error = $client->getError()) {
    echo "❌ Error: " . $error . "\n";
    // Mostrar request/response para depuración
    if ($client->request) {
        echo "\n--- Request ---\n";
        echo htmlspecialchars($client->request) . "\n";
    }
    if ($client->response) {
        echo "\n--- Response ---\n";
        echo htmlspecialchars($client->response) . "\n";
    }
} else {
    echo "✅ Llamada exitosa!\n";
    echo "<pre>";
    print_r($necesidades);
    echo "</pre>";
}
?>