<?php

namespace PUI\Middleware;

use PUI\Auth\JWTManager;

class AuthMiddleware
{
    private JWTManager $jwtManager;
    private bool $debug;
    
    public function __construct(JWTManager $jwtManager, bool $debug = false)
    {
        $this->jwtManager = $jwtManager;
        $this->debug = $debug;
    }
    
    /**
     * Procesa la autenticación
     * @return array|null Datos del token si es válido, null si no
     */
    public function procesar(): ?array
    {
        $token = $this->jwtManager->extraerTokenDeHeader();
        
        if (!$token) {
            $this->enviarError(401, 'Token no proporcionado');
            return null;
        }
        
        $payload = $this->jwtManager->validarToken($token);
        
        if (!$payload) {
            $this->enviarError(401, 'Token inválido o expirado');
            return null;
        }
        
        return $payload;
    }
    
    /**
     * Envía respuesta de error y termina la ejecución
     */
    private function enviarError(int $codigo, string $mensaje): void
    {
        http_response_code($codigo);
        header('Content-Type: application/json');
        echo json_encode([
            'error' => true,
            'codigo' => $codigo,
            'mensaje' => $mensaje
        ]);
        exit;
    }
}