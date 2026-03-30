<?php

namespace PUI\Utils;

class Validator
{
    /**
     * Valida credenciales de login según especificación
     */
    public static function validarCredencialesLogin(array $datos): array
    {
        $errores = [];
        
        // Validar usuario (debe ser exactamente "PUI")
        if (!isset($datos['usuario']) || $datos['usuario'] !== 'PUI') {
            $errores['usuario'] = 'El usuario debe ser exactamente "PUI"';
        }
        
        // Validar clave (16-20 caracteres, mayúscula, número, carácter especial)
        if (!isset($datos['clave'])) {
            $errores['clave'] = 'La clave es obligatoria';
        } else {
            $clave = $datos['clave'];
            $longitud = strlen($clave);
            
            if ($longitud < 16 || $longitud > 20) {
                $errores['clave'] = 'La clave debe tener entre 16 y 20 caracteres';
            } else {
                if (!preg_match('/[A-Z]/', $clave)) {
                    $errores['clave'] = 'La clave debe contener al menos una mayúscula';
                }
                if (!preg_match('/[0-9]/', $clave)) {
                    $errores['clave'] = 'La clave debe contener al menos un número';
                }
                if (!preg_match('/[!@#$%^&*()\-_.+]/', $clave)) {
                    $errores['clave'] = 'La clave debe contener al menos un carácter especial: ! @ # $ % ^ & * ( ) - _ . +';
                }
            }
        }
        
        return $errores;
    }
    
    /**
     * Valida formato de ID (FUB-UUIDv4)
     */
    public static function validarFormatoId(string $id): bool
    {
        // Patrón: <FUB>-<UUIDv4>
        // FUB puede ser alfanumérico, UUIDv4 con formato estándar
        $patron = '/^[A-Za-z0-9]+-[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i';
        return preg_match($patron, $id) === 1;
    }
    
    /**
     * Valida CURP (18 caracteres alfanuméricos)
     */
    public static function validarCURP(string $curp): bool
    {
        return strlen($curp) === 18 && preg_match('/^[A-Z0-9]+$/', $curp);
    }
    
    /**
     * Valida fecha ISO 8601 (YYYY-MM-DD)
     */
    public static function validarFechaISO(string $fecha): bool
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) {
            return false;
        }
        
        $partes = explode('-', $fecha);
        return checkdate((int)$partes[1], (int)$partes[2], (int)$partes[0]);
    }
    
    /**
     * Valida lugar_nacimiento según tabla de estados (simplificada)
     */
    public static function validarLugarNacimiento(string $lugar): bool
    {
        $estadosValidos = [
            'AGUASCALIENTES', 'BAJA CALIFORNIA', 'BAJA CALIFORNIA SUR', 'CAMPECHE',
            'CHIAPAS', 'CHIHUAHUA', 'CDMX', 'COAHUILA', 'COLIMA', 'DURANGO',
            'ESTADO DE MEXICO', 'GUANAJUATO', 'GUERRERO', 'HIDALGO', 'JALISCO',
            'MICHOACAN', 'MORELOS', 'NAYARIT', 'NUEVO LEON', 'OAXACA', 'PUEBLA',
            'QUERETARO', 'QUINTANA ROO', 'SAN LUIS POTOSI', 'SINALOA', 'SONORA',
            'TABASCO', 'TAMAULIPAS', 'TLAXCALA', 'VERACRUZ', 'YUCATAN', 'ZACATECAS',
            'DESCONOCIDO', 'FORANEO'
        ];
        
        return in_array(strtoupper($lugar), $estadosValidos);
    }
    
    /**
     * Valida reporte completo según especificación
     */
    public static function validarReporte(array $datos, bool $esPrueba = false): array
    {
        $errores = [];
        
        // Campos obligatorios para todos los reportes
        if (!isset($datos['id']) || empty($datos['id'])) {
            $errores['id'] = 'El campo id es obligatorio';
        } elseif (!self::validarFormatoId($datos['id'])) {
            $errores['id'] = 'El id debe tener formato: <FUB>-<UUIDv4>';
        }
        
        if (!isset($datos['curp']) || empty($datos['curp'])) {
            $errores['curp'] = 'El campo curp es obligatorio';
        } elseif (!self::validarCURP($datos['curp'])) {
            $errores['curp'] = 'CURP debe tener 18 caracteres alfanuméricos';
        }
        
        if (!isset($datos['lugar_nacimiento']) || empty($datos['lugar_nacimiento'])) {
            $errores['lugar_nacimiento'] = 'El campo lugar_nacimiento es obligatorio';
        } elseif (!self::validarLugarNacimiento($datos['lugar_nacimiento'])) {
            $errores['lugar_nacimiento'] = 'lugar_nacimiento no es válido';
        }
        
        // Validaciones de longitud de campos
        $maxLongitudes = [
            'nombre' => 50,
            'primer_apellido' => 50,
            'segundo_apellido' => 50,
            'telefono' => 15,
            'correo' => 50,
            'direccion' => 500,
            'calle' => 50,
            'numero' => 20,
            'colonia' => 50,
            'codigo_postal' => 5,
            'municipio_o_alcaldia' => 100,
            'entidad_federativa' => 40
        ];
        
        foreach ($maxLongitudes as $campo => $max) {
            if (isset($datos[$campo]) && strlen($datos[$campo]) > $max) {
                $errores[$campo] = "$campo excede la longitud máxima de $max caracteres";
            }
        }
        
        // Validaciones de fecha
        if (isset($datos['fecha_nacimiento']) && !empty($datos['fecha_nacimiento'])) {
            if (!self::validarFechaISO($datos['fecha_nacimiento'])) {
                $errores['fecha_nacimiento'] = 'Formato inválido. Use YYYY-MM-DD';
            }
        }
        
        if (isset($datos['fecha_desaparicion']) && !empty($datos['fecha_desaparicion'])) {
            if (!self::validarFechaISO($datos['fecha_desaparicion'])) {
                $errores['fecha_desaparicion'] = 'Formato inválido. Use YYYY-MM-DD';
            }
        }
        
        // Validar sexo_asignado
        if (isset($datos['sexo_asignado']) && !empty($datos['sexo_asignado'])) {
            if (!in_array($datos['sexo_asignado'], ['H', 'M', 'X'])) {
                $errores['sexo_asignado'] = 'Debe ser H, M o X';
            }
        }
        
        return $errores;
    }
}