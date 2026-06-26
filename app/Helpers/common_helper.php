<?php

if (! function_exists('format_date')) {
    /**
     * Format date to a clean, human-readable format.
     * 
     * @param string|int|null $date
     * @param string $format
     * @return string
     */
    function format_date($date, string $format = 'd M Y'): string
    {
        if (empty($date)) {
            return '';
        }
        
        $timestamp = is_numeric($date) ? $date : strtotime($date);
        return $timestamp ? date($format, $timestamp) : '';
    }
}

if (! function_exists('format_currency')) {
    /**
     * Format a number into currency format.
     * 
     * @param float|int $amount
     * @param string $symbol
     * @return string
     */
    function format_currency($amount, string $symbol = '₹'): string
    {
        return $symbol . ' ' . number_format((float)$amount, 2);
    }
}

if (! function_exists('active_sidebar_class')) {
    /**
     * Check if current URI matches the given path and return CSS class name.
     * 
     * @param string $path Route path to check (e.g. 'employees' or 'users')
     * @param string $class Active class name to return
     * @return string
     */
    function active_sidebar_class(string $path, string $class = 'active'): string
    {
        $uri = service('uri');
        // Get the current path relative to baseURL
        $currentPath = $uri->getPath();
        
        // Trim leading and trailing slashes
        $currentPath = trim($currentPath, '/');
        $path = trim($path, '/');
        
        // Exact match or matches start of segment (e.g. 'employees/create' matches 'employees')
        if ($currentPath === $path || str_starts_with($currentPath, $path . '/')) {
            return $class;
        }
        
        return '';
    }
}
