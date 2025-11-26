<?php
// Funciones auxiliares del sistema

/**
 * Sanitiza una cadena de texto
 */
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

/**
 * Formatea una fecha para mostrar
 */
function formatDate($date, $format = 'd/m/Y') {
    if (empty($date) || $date == '0000-00-00') {
        return '';
    }
    return date($format, strtotime($date));
}

/**
 * Formatea una fecha y hora para mostrar
 */
function formatDateTime($datetime, $format = 'd/m/Y H:i') {
    if (empty($datetime)) {
        return '';
    }
    return date($format, strtotime($datetime));
}

/**
 * Valida un email
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Valida un DNI (formato básico)
 */
function validateDNI($dni) {
    return preg_match('/^[0-9]{8,12}$/', $dni);
}

/**
 * Calcula la edad a partir de una fecha de nacimiento
 */
function calculateAge($birthDate) {
    if (empty($birthDate) || $birthDate == '0000-00-00') {
        return null;
    }
    $birth = new DateTime($birthDate);
    $today = new DateTime();
    return $today->diff($birth)->y;
}

/**
 * Genera un código único
 */
function generateCode($prefix = '', $length = 8) {
    return $prefix . strtoupper(substr(md5(uniqid(rand(), true)), 0, $length));
}

/**
 * Redirige a una URL
 */
function redirect($url) {
    header("Location: " . $url);
    exit();
}

/**
 * Obtiene el valor de un parámetro POST o GET
 */
function getParam($key, $default = '') {
    if (isset($_POST[$key])) {
        return $_POST[$key];
    }
    if (isset($_GET[$key])) {
        return $_GET[$key];
    }
    return $default;
}

/**
 * Verifica si una petición es POST
 */
function isPost() {
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

/**
 * Formatea un número decimal para mostrar
 */
function formatMoney($amount) {
    return number_format($amount, 2, '.', ',');
}

/**
 * Obtiene el nombre del mes en español
 */
function getMonthName($month) {
    $months = [
        1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
        5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
        9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
    ];
    return $months[(int)$month] ?? '';
}
?>

