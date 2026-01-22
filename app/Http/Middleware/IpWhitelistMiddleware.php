<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\IpWhitelist;
use Symfony\Component\HttpFoundation\Response;

class IpWhitelistMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $clientIp = $this->getClientIp($request);
        
        // Cek apakah IP diizinkan
        if (!IpWhitelist::isInAllowedRange($clientIp)) {
            // Jika request AJAX, return JSON response
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akses ditolak. IP Address Anda (' . $clientIp . ') tidak terdaftar dalam whitelist sekolah.',
                    'error_code' => 'IP_NOT_ALLOWED'
                ], 403);
            }
            
            // Jika request biasa, redirect dengan pesan error
            return redirect()->back()->with('error', 'Akses ditolak. IP Address Anda (' . $clientIp . ') tidak terdaftar dalam whitelist sekolah. Pastikan Anda terhubung ke jaringan sekolah.');
        }
        
        return $next($request);
    }
    
    /**
     * Mendapatkan IP address client lokal (prioritas IP private/lokal)
     */
    private function getClientIp(Request $request)
    {
        // Prioritaskan REMOTE_ADDR untuk mendapatkan IP lokal langsung
        $ip = $_SERVER['REMOTE_ADDR'] ?? $request->ip();
        
        // Jika IP adalah loopback (127.0.0.1), coba cari IP lokal yang sebenarnya
        if ($ip === '127.0.0.1' || $ip === '::1') {
            // Coba dapatkan IP lokal dari network interface
            $localIp = $this->getLocalNetworkIp();
            if ($localIp) {
                return $localIp;
            }
        }
        
        // Validasi IP dan pastikan bisa menerima IP private range
        if (filter_var($ip, FILTER_VALIDATE_IP)) {
            return $ip;
        }
        
        // Fallback ke Laravel's request IP
        return $request->ip();
    }

    /**
     * Mendapatkan IP lokal dari network interface
     */
    private function getLocalNetworkIp()
    {
        // Untuk Windows, gunakan ipconfig
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            $output = shell_exec('ipconfig | findstr /i "IPv4"');
            if ($output) {
                preg_match('/(\d+\.\d+\.\d+\.\d+)/', $output, $matches);
                if (isset($matches[1]) && $matches[1] !== '127.0.0.1') {
                    return $matches[1];
                }
            }
        } else {
            // Untuk Linux/Unix
            $output = shell_exec("hostname -I | awk '{print $1}'");
            if ($output) {
                $ip = trim($output);
                if (filter_var($ip, FILTER_VALIDATE_IP) && $ip !== '127.0.0.1') {
                    return $ip;
                }
            }
        }
        
        return null;
    }
}