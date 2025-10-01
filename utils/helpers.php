<?php

function getSortUrl($field, $currentSortBy, $currentSortOrder) {
    $newSortOrder = ($currentSortBy === $field && $currentSortOrder === 'ASC') ? 'DESC' : 'ASC';
    return "?sort_by={$field}&sort_order={$newSortOrder}";
}

function getSortIcon($field, $currentSortBy, $currentSortOrder) {
    if ($currentSortBy !== $field) {
        return '↕️';
    }
    return $currentSortOrder === 'ASC' ? '↑' : '↓';
}

function formatDate($dateString) {
    if (!$dateString) return '-';
    
    $timestamp = strtotime($dateString);
    if ($timestamp === false) return '-';
    
    return date('d.m.Y H:i', $timestamp);
}

function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}
?>