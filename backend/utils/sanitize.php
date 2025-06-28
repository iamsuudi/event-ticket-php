<?php
/**
 * Input Sanitization Utilities
 * 
 * Provides functions for sanitizing and validating user input
 * to prevent XSS and other injection attacks.
 */

/**
 * Sanitize string output for HTML display
 * @param string $value The value to sanitize
 * @return string Sanitized string
 */
function sanitizeOutput($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/**
 * Sanitize string input (remove harmful characters)
 * @param string $value The value to sanitize
 * @return string Sanitized string
 */
function sanitizeInput($value) {
    if (!is_string($value)) {
        return '';
    }
    
    // Remove null bytes and trim whitespace
    $value = str_replace(chr(0), '', $value);
    $value = trim($value);
    
    // Strip tags for plain text input
    $value = strip_tags($value);
    
    return $value;
}

/**
 * Sanitize email address
 * @param string $email The email to sanitize
 * @return string|false Sanitized email or false if invalid
 */
function sanitizeEmail($email) {
    $email = sanitizeInput($email);
    return filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : false;
}

/**
 * Sanitize integer value
 * @param mixed $value The value to sanitize
 * @param int $min Optional minimum value
 * @param int $max Optional maximum value
 * @return int Sanitized integer
 */
function sanitizeInt($value, $min = null, $max = null) {
    $int = (int)$value;
    
    if ($min !== null && $int < $min) {
        $int = $min;
    }
    if ($max !== null && $int > $max) {
        $int = $max;
    }
    
    return $int;
}

/**
 * Sanitize float/decimal value
 * @param mixed $value The value to sanitize
 * @return float Sanitized float
 */
function sanitizeFloat($value) {
    return (float)$value;
}

/**
 * Validate and sanitize URL
 * @param string $url The URL to sanitize
 * @return string|false Sanitized URL or false if invalid
 */
function sanitizeUrl($url) {
    $url = sanitizeInput($url);
    return filter_var($url, FILTER_VALIDATE_URL) ? $url : false;
}

/**
 * Sanitize filename (prevent directory traversal)
 * @param string $filename The filename to sanitize
 * @return string Sanitized filename
 */
function sanitizeFilename($filename) {
    // Remove directory traversal attempts
    $filename = basename($filename);
    
    // Remove any null bytes
    $filename = str_replace(chr(0), '', $filename);
    
    // Allow only alphanumeric, dash, underscore, and dot
    $filename = preg_replace('/[^a-zA-Z0-9._-]/', '', $filename);
    
    return $filename;
}

/**
 * Escape string for use in SQL LIKE clause
 * @param string $value The value to escape
 * @return string Escaped string
 */
function escapeLike($value) {
    return str_replace(['%', '_', '\\'], ['\\%', '\\_', '\\\\'], $value);
}
?>
