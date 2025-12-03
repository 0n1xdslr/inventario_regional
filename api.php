<?php
// api.php - VERSIÓN CORREGIDA PARA DEBUG
require_once 'config.php';

function llamarAPI($metodo, $endpoint, $datos = null) {
    $url = API_URL . $endpoint;
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $metodo);
    
    // Ignorar SSL
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
    
    // --- GESTIÓN DE CABECERAS ---
    $headers = [
        'Accept: application/json'
    ];

    // 1. AGREGAR TOKEN SI EXISTE
    if (defined('API_TOKEN')) {
        $headers[] = 'Authorization: Bearer ' . API_TOKEN;
    }

    // 2. AGREGAR CONTENT-TYPE SOLO SI HAY DATOS (POST/PUT)
    if ($datos !== null) {
        $headers[] = 'Content-Type: application/json';
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($datos));
    }
    
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    
    $respuesta = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error_curl = curl_error($ch);
    
    curl_close($ch);
    
    // Decodificar JSON
    $datos_json = json_decode($respuesta, true);

    // --- CAPTURA DE ERROR ---
    // Si la respuesta no es JSON (es HTML de error), guardamos el texto para leerlo
    if ($datos_json === null) {
        $datos_json = ['error_raw' => $respuesta]; 
    }
    
    return [
        'codigo' => $http_code,
        'datos' => $datos_json,
        'error_curl' => $error_curl
    ];
}
?>