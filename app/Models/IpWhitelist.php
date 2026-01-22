<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IpWhitelist extends Model
{
    protected $fillable = [
        'ip_address',
        'keterangan'
    ];

    /**
     * Cek apakah IP address diizinkan
     */
    public static function isAllowed($ipAddress)
    {
        return self::where('ip_address', $ipAddress)->exists();
    }

    /**
     * Cek apakah IP dalam range yang diizinkan (untuk subnet)
     */
    public static function isInAllowedRange($ipAddress)
    {
        $allowedIps = self::pluck('ip_address')->toArray();
        
        foreach ($allowedIps as $allowedIp) {
            // Cek exact match
            if ($ipAddress === $allowedIp) {
                return true;
            }
            
            // Cek subnet (contoh: 192.168.1.0/24)
            if (strpos($allowedIp, '/') !== false) {
                list($subnet, $mask) = explode('/', $allowedIp);
                if (self::ipInSubnet($ipAddress, $subnet, $mask)) {
                    return true;
                }
            }
        }
        
        return false;
    }

    /**
     * Helper function untuk cek IP dalam subnet
     */
    private static function ipInSubnet($ip, $subnet, $mask)
    {
        $ipLong = ip2long($ip);
        $subnetLong = ip2long($subnet);
        $maskLong = -1 << (32 - $mask);
        
        return ($ipLong & $maskLong) === ($subnetLong & $maskLong);
    }
}