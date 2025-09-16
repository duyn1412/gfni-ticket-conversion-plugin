<?php
/**
 * Performance Configuration for Large Ticket Processing
 */

class Gfni_Performance_Config 
{
    // Batch size for processing tickets
    const BATCH_SIZE = 100;
    
    // Cache settings
    const CACHE_GROUP = 'gfni_ticket_conversion';
    const CACHE_EXPIRATION = 3600; // 1 hour
    
    // Memory and time limits
    const MEMORY_LIMIT = '512M';
    const TIME_LIMIT = 300; // 5 minutes
    
    // Processing delays (microseconds)
    const BATCH_DELAY = 10000; // 10ms between batches
    const ITEM_DELAY = 1000;   // 1ms between items
    
    /**
     * Get optimal batch size based on server resources
     */
    public static function get_optimal_batch_size()
    {
        $memory_limit = ini_get('memory_limit');
        $memory_bytes = self::convert_to_bytes($memory_limit);
        
        // Adjust batch size based on available memory
        if ($memory_bytes >= 1073741824) { // 1GB+
            return 200;
        } elseif ($memory_bytes >= 536870912) { // 512MB+
            return 100;
        } else {
            return 50;
        }
    }
    
    /**
     * Convert memory limit string to bytes
     */
    private static function convert_to_bytes($memory_limit)
    {
        $memory_limit = trim($memory_limit);
        $last = strtolower($memory_limit[strlen($memory_limit)-1]);
        $memory_limit = (int) $memory_limit;
        
        switch($last) {
            case 'g':
                $memory_limit *= 1024;
            case 'm':
                $memory_limit *= 1024;
            case 'k':
                $memory_limit *= 1024;
        }
        
        return $memory_limit;
    }
    
    /**
     * Set optimal PHP settings for large processing
     */
    public static function set_optimal_settings()
    {
        ini_set('memory_limit', self::MEMORY_LIMIT);
        set_time_limit(self::TIME_LIMIT);
        ini_set('max_execution_time', self::TIME_LIMIT);
    }
    
    /**
     * Get processing statistics
     */
    public static function get_processing_stats()
    {
        return [
            'batch_size' => self::get_optimal_batch_size(),
            'memory_limit' => ini_get('memory_limit'),
            'time_limit' => ini_get('max_execution_time'),
            'memory_usage' => memory_get_usage(true),
            'peak_memory' => memory_get_peak_usage(true)
        ];
    }
}
