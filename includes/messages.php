<?php
// Sistema de mensajes flash

/**
 * Establece un mensaje flash
 */
function setFlashMessage($type, $message) {
    $_SESSION['flash_message'] = [
        'type' => $type,
        'message' => $message
    ];
}

/**
 * Obtiene y elimina el mensaje flash
 */
function getFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $message;
    }
    return null;
}

/**
 * Muestra el mensaje flash si existe
 */
function displayFlashMessage() {
    $message = getFlashMessage();
    if ($message) {
        $type = $message['type'];
        $text = $message['message'];
        $class = '';
        
        switch ($type) {
            case MSG_SUCCESS:
                $class = 'alert-success';
                break;
            case MSG_ERROR:
                $class = 'alert-danger';
                break;
            case MSG_WARNING:
                $class = 'alert-warning';
                break;
            case MSG_INFO:
                $class = 'alert-info';
                break;
        }
        
        echo "<div class='alert {$class} alert-dismissible fade show' role='alert'>";
        echo htmlspecialchars($text);
        echo "<button type='button' class='btn-close' data-bs-dismiss='alert'></button>";
        echo "</div>";
    }
}
?>

