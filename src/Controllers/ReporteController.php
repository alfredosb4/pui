<?php

namespace PUI\Controllers;

use PUI\Utils\Validator;

class ReporteController
{
    private array $config;
    private string $storagePath;
    
    public function __construct(array $config)
    {
        $this->config = $config;
        $this->storagePath = $config['almacenamiento']['ruta'];
        
        // Crear directorio de almacenamiento si no existe
        if (!is_dir($this->storagePath)) {
            mkdir($this->storagePath, 0755, true);
        }
    }
    
    /**
     * POST /activar-reporte-prueba
     */
    public function activarReportePrueba(): void
    {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input) {
                $this->responderError(400, 'Solicitud inválida. Se esperaba JSON');
                return;
            }
            
            // Validar reporte de prueba
            $errores = Validator::validarReporte($input, true);
            
            if (!empty($errores)) {
                $this->responderError(400, 'Datos inválidos', $errores);
                return;
            }
            
            // Guardar reporte de prueba
            $this->guardarReporte($input, 'prueba');
            
            // Respuesta exitosa según especificación
            $this->responderExito([
                'message' => 'La solicitud de activación del reporte de búsqueda se recibió correctamente.'
            ]);
            
        } catch (\Exception $e) {
            $this->responderError(500, 'Error interno del servidor al procesar la prueba');
        }
    }
    
    /**
     * POST /activar-reporte
     */
    public function activarReporte(): void
    {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input) {
                $this->responderError(400, 'Solicitud inválida. Se esperaba JSON');
                return;
            }
            
            // Validar reporte real (validación más estricta)
            $errores = Validator::validarReporte($input, false);
            
            if (!empty($errores)) {
                $this->responderError(400, 'Datos inválidos', $errores);
                return;
            }
            
            // Guardar reporte real
            $this->guardarReporte($input, 'real');
            
            // Aquí iría la lógica de negocio real:
            // - Guardar en base de datos
            // - Iniciar procesos de búsqueda
            // - Enviar notificaciones
            // - etc.
            
            $this->responderExito([
                'message' => 'La solicitud de activación del reporte de búsqueda se recibió correctamente.'
            ]);
            
        } catch (\Exception $e) {
            $this->responderError(500, 'Error interno del servidor');
        }
    }
    
    /**
     * POST /desactivar-reporte
     */
    public function desactivarReporte(): void
    {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input || !isset($input['id'])) {
                $this->responderError(400, 'Se requiere el campo id');
                return;
            }
            
            $id = $input['id'];
            
            // Validar formato de ID
            if (!Validator::validarFormatoId($id)) {
                $this->responderError(400, 'Formato de ID inválido');
                return;
            }
            
            // Guardar registro de desactivación
            $this->guardarDesactivacion($id);
            
            // Aquí iría la lógica para desactivar el reporte
            // - Actualizar estado en base de datos
            // - Detener procesos de búsqueda
            // - etc.
            
            $this->responderExito([
                'message' => 'Registro de finalización de búsqueda histórica guardado correctamente'
            ]);
            
        } catch (\Exception $e) {
            $this->responderError(500, 'Error interno del servidor');
        }
    }
    
    /**
     * Guarda el reporte en archivo (para depuración/registro)
     */
    private function guardarReporte(array $datos, string $tipo): void
    {
        $archivo = $this->storagePath . date('Y-m-d') . "_$tipo.json";
        $contenido = json_encode([
            'timestamp' => date('Y-m-d H:i:s'),
            'id' => $datos['id'] ?? 'N/A',
            'datos' => $datos
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        
        file_put_contents($archivo, $contenido . PHP_EOL, FILE_APPEND);
    }
    
    /**
     * Guarda registro de desactivación
     */
    private function guardarDesactivacion(string $id): void
    {
        $archivo = $this->storagePath . date('Y-m-d') . "_desactivaciones.json";
        $contenido = json_encode([
            'timestamp' => date('Y-m-d H:i:s'),
            'id' => $id,
            'accion' => 'DESACTIVACION'
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        
        file_put_contents($archivo, $contenido . PHP_EOL, FILE_APPEND);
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