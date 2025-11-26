<?php
// Funciones de validación

/**
 * Valida los datos de una sede
 */
function validateSede($data) {
    $errors = [];
    
    if (empty($data['nom_sed'])) {
        $errors[] = 'El nombre de la sede es requerido';
    }
    
    if (empty($data['jef_sed'])) {
        $errors[] = 'El jefe de sede es requerido';
    }
    
    if (empty($data['email_sed']) || !validateEmail($data['email_sed'])) {
        $errors[] = 'El email de la sede es inválido';
    }
    
    if (empty($data['telf_sed'])) {
        $errors[] = 'El teléfono de la sede es requerido';
    }
    
    return $errors;
}

/**
 * Valida los datos de un estudiante
 */
function validateEstudiante($data) {
    $errors = [];
    
    if (empty($data['dni_est']) || !validateDNI($data['dni_est'])) {
        $errors[] = 'El DNI del estudiante es inválido';
    }
    
    if (empty($data['nom_est'])) {
        $errors[] = 'El nombre del estudiante es requerido';
    }
    
    if (empty($data['ape_est'])) {
        $errors[] = 'El apellido del estudiante es requerido';
    }
    
    if (empty($data['email_est']) || !validateEmail($data['email_est'])) {
        $errors[] = 'El email del estudiante es inválido';
    }
    
    if (empty($data['telf_est'])) {
        $errors[] = 'El teléfono del estudiante es requerido';
    }
    
    if (empty($data['fech_ingr_est'])) {
        $errors[] = 'La fecha de ingreso es requerida';
    }
    
    if (empty($data['id_prog'])) {
        $errors[] = 'El programa es requerido';
    }
    
    return $errors;
}

/**
 * Valida los datos de un profesor
 */
function validateProfesor($data) {
    $errors = [];
    
    if (empty($data['dni_prof']) || !validateDNI($data['dni_prof'])) {
        $errors[] = 'El DNI del profesor es inválido';
    }
    
    if (empty($data['nom_prof'])) {
        $errors[] = 'El nombre del profesor es requerido';
    }
    
    if (empty($data['apel_prof'])) {
        $errors[] = 'El apellido del profesor es requerido';
    }
    
    if (empty($data['email_prof']) || !validateEmail($data['email_prof'])) {
        $errors[] = 'El email del profesor es inválido';
    }
    
    if (empty($data['telef_prof'])) {
        $errors[] = 'El teléfono del profesor es requerido';
    }
    
    return $errors;
}

/**
 * Valida los datos de un curso
 */
function validateCurso($data) {
    $errors = [];
    
    if (empty($data['cod_curs'])) {
        $errors[] = 'El código del curso es requerido';
    }
    
    if (empty($data['nom_curs'])) {
        $errors[] = 'El nombre del curso es requerido';
    }
    
    if (empty($data['credi_curs']) || $data['credi_curs'] < 1) {
        $errors[] = 'Los créditos del curso deben ser mayor a 0';
    }
    
    return $errors;
}

/**
 * Valida los datos de una factura
 */
function validateFactura($data) {
    $errors = [];
    
    if (empty($data['id_matricula'])) {
        $errors[] = 'La matrícula es requerida';
    }
    
    if (empty($data['mont_fact']) || $data['mont_fact'] <= 0) {
        $errors[] = 'El monto de la factura debe ser mayor a 0';
    }
    
    if (empty($data['val_fact']) || $data['val_fact'] <= 0) {
        $errors[] = 'El valor de la factura debe ser mayor a 0';
    }
    
    return $errors;
}
?>

