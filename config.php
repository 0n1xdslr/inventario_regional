<?php
// config.php - VERSIÓN FINAL CON HTTPS

// 1. URL de la API (Volvemos a HTTPS porque tu servidor lo EXIGE)
// Usamos 127.0.0.1 para evitar problemas de resolución de XAMPP
define('API_URL', 'https://127.0.0.1:8080/regional');

// 2. TU TOKEN (No cambies nada aquí)
define('API_TOKEN', 'eyJhbGciOiJIUzI1NiJ9.eyJzdWIiOiIzMzVmMGVlYTA1NWE5ZjlhZTA4ZWVmNjYzNTY3ODBkZWU0MjVmMGI3OTgwZTJhMzU1OGQxMTI3NTZkMjYyZjExIiwiaWF0IjoxNzY0NTk4Njg2LCJleHAiOjQ4NDA0Mzg2ODZ9.bJnxfAvhd65_XlSrphsZ0V-cm_3dyEj1zICq2K0lyoA');

date_default_timezone_set('America/Lima');
?>