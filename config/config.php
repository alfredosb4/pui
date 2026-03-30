<?php

return [
    'jwt' => [
        'secret_key' => $_ENV['JWT_SECRET_KEY'] ?? 'default_secret_key_change_me',
        'algorithm' => 'HS256',
        'expiration' => (int)($_ENV['JWT_EXPIRATION'] ?? 3600)
    ],
    'credenciales' => [
        'usuario_fijo' => 'PUI',
        'clave_valida' => $_ENV['PUI_PASSWORD'] ?? 'PUI2024#Segura!Demo'
    ],
    'almacenamiento' => [
        'ruta' => __DIR__ . '/../' . ($_ENV['STORAGE_PATH'] ?? 'storage/reportes/')
    ],
    'debug' => ($_ENV['APP_DEBUG'] ?? 'true') === 'true'
];