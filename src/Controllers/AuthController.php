<?php

namespace PUI\Controllers;

use PUI\Auth\JWTManager;
use PUI\Utils\Validator;

class AuthController
{
    private JWTManager $jwtManager;
    private array $config;
    
    public function __construct(JWTManager $jwtManager, array $config)
    {
        $this->jwtManager = $jwtManager;
        $this->config = $config;
    }
    
    /**
     * POST /login
     */
    public function login(): void
    {
        try {
            // Leer cuerpo de la petición
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input) {
                $this->responderError(400, 'Solicitud inválida. Se esperaba JSON');
                return;
            }
            
            // Validar credenciales
            $errores = Validator::validarCredencialesLogin($input);
            
            if (!empty($errores)) {
                $this->responderError(400, 'Datos inválidos', $errores);
                return;
            }
            
            // Verificar usuario fijo PUI
            if ($input['usuario'] !== $this->config['credenciales']['usuario_fijo']) {
                $this->responderError(401, 'Credenciales inválidas');
                return;
            }
            
            // Verificar contraseña
            if ($input['clave'] !== $this->config['credenciales']['clave_valida']) {
                $this->responderError(401, 'Credenciales inválidas');
                return;
            }
            
            // Generar token JWT
            $payload = [
                'usuario' => $input['usuario'],
                'tipo' => 'PUI',
                'iat' => time()
            ];
            
            $token = $this->jwtManager->generarToken($payload);
            
            // Responder con token
            $this->responderExito([
                'token' => $token,
                'tipo' => 'Bearer',
                'expira_en' => $this->config['jwt']['expiration']
            ]);
            
        } catch (\Exception $e) {
            $this->responderError(500, 'Error interno del servidor');
        }
    }
    
    private function responderExito(array $datos): void
    {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    }
    
    private function responderError(int $codigo, string $mensaje, array $detalles = []): void
    {
        http_response_code($codigo);
        header('Content-Type: application/json');
        $respuesta = [
            'error' => true,
            'codigo' => $codigo,
            'mensaje' => $mensaje
        ];
        
        if (!empty($detalles)) {
            $respuesta['detalles'] = $detalles;
        }
        
        echo json_encode($respuesta, JSON_UNESCAPED_UNICODE);
    }
}