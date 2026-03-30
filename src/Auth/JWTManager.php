<?php

namespace PUI\Auth;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JWTManager
{
    private string $secretKey;
    private string $algorithm;
    private int $expiration;
    
    public function __construct(array $config)
    {
        $this->secretKey = $config['secret_key'];
        $this->algorithm = $config['algorithm'];
        $this->expiration = $config['expiration'];
    }
    
    /**
     * Genera un token JWT
     */
    public function generarToken(array $payload): string
    {
        $issuedAt = time();
        $payload = array_merge([
            'iat' => $issuedAt,
            'exp' => $issuedAt + $this->expiration,
            'iss' => $_SERVER['HTTP_HOST'] ?? 'api.pui.local'
        ], $payload);
        
        return JWT::encode($payload, $this->secretKey, $this->algorithm);
    }
    
    /**
     * Valida y decodifica un token JWT
     */
    public function validarToken(string $token): ?array
    {
        try {
            $decoded = JWT::decode($token, new Key($this->secretKey, $this->algorithm));
            return (array) $decoded;
        } catch (\Exception $e) {
            return null;
        }
    }
    
    /**
     * Extrae el token del header Authorization
     */
    public function extraerTokenDeHeader(): ?string
    {
        $headers = getallheaders();
        $authHeader = $headers['Authorization'] ?? $headers['authorization'] ?? '';
        
        if (preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
            return $matches[1];
        }
        
        return null;
    }
}