<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\IpWhitelist;
use Illuminate\Support\Facades\Validator;

class IpWhitelistController extends Controller
{
    /**
     * Menampilkan daftar IP whitelist
     */
    public function index()
    {
        $ipWhitelists = IpWhitelist::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.ip-whitelist.index', compact('ipWhitelists'));
    }

    /**
     * Menampilkan form tambah IP
     */
    public function create()
    {
        return view('admin.ip-whitelist.create');
    }

    /**
     * Menyimpan IP baru
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ip_address' => 'required|string|max:45|unique:ip_whitelists,ip_address',
            'keterangan' => 'nullable|string|max:255'
        ], [
            'ip_address.required' => 'IP Address wajib diisi',
            'ip_address.unique' => 'IP Address sudah terdaftar',
            'ip_address.max' => 'IP Address maksimal 45 karakter'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Validasi format IP
        $ipAddress = $request->ip_address;
        if (!$this->isValidIpFormat($ipAddress)) {
            return back()->with('error', 'Format IP Address tidak valid. Gunakan format seperti: 192.168.1.1 atau 192.168.1.0/24')->withInput();
        }

        IpWhitelist::create([
            'ip_address' => $ipAddress,
            'keterangan' => $request->keterangan
        ]);

        return redirect()->route('admin.ip-whitelist.index')
                        ->with('success', 'IP Address berhasil ditambahkan ke whitelist');
    }

    /**
     * Menampilkan form edit IP
     */
    public function edit($id)
    {
        $ipWhitelist = IpWhitelist::findOrFail($id);
        return view('admin.ip-whitelist.edit', compact('ipWhitelist'));
    }

    /**
     * Update IP whitelist
     */
    public function update(Request $request, $id)
    {
        $ipWhitelist = IpWhitelist::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'ip_address' => 'required|string|max:45|unique:ip_whitelists,ip_address,' . $id,
            'keterangan' => 'nullable|string|max:255'
        ], [
            'ip_address.required' => 'IP Address wajib diisi',
            'ip_address.unique' => 'IP Address sudah terdaftar',
            'ip_address.max' => 'IP Address maksimal 45 karakter'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Validasi format IP
        $ipAddress = $request->ip_address;
        if (!$this->isValidIpFormat($ipAddress)) {
            return back()->with('error', 'Format IP Address tidak valid. Gunakan format seperti: 192.168.1.1 atau 192.168.1.0/24')->withInput();
        }

        $ipWhitelist->update([
            'ip_address' => $ipAddress,
            'keterangan' => $request->keterangan
        ]);

        return redirect()->route('admin.ip-whitelist.index')
                        ->with('success', 'IP Address berhasil diperbarui');
    }

    /**
     * Hapus IP dari whitelist
     */
    public function destroy($id)
    {
        $ipWhitelist = IpWhitelist::findOrFail($id);
        $ipWhitelist->delete();

        return back()->with('success', 'IP Address berhasil dihapus dari whitelist');
    }

    /**
     * Validasi format IP address
     */
    private function isValidIpFormat($ip)
    {
        // Cek jika ada subnet notation (CIDR)
        if (strpos($ip, '/') !== false) {
            list($ipPart, $mask) = explode('/', $ip);
            
            // Validasi IP part
            if (!filter_var($ipPart, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
                return false;
            }
            
            // Validasi mask (0-32)
            if (!is_numeric($mask) || $mask < 0 || $mask > 32) {
                return false;
            }
            
            return true;
        }
        
        // Validasi IP biasa
        return filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) !== false;
    }

    /**
     * Cek IP address saat ini
     */
    public function checkCurrentIp(Request $request)
    {
        $currentIp = $request->ip();
        $isAllowed = IpWhitelist::isInAllowedRange($currentIp);
        
        return response()->json([
            'current_ip' => $currentIp,
            'is_allowed' => $isAllowed,
            'message' => $isAllowed ? 'IP Anda diizinkan' : 'IP Anda tidak terdaftar dalam whitelist'
        ]);
    }
}