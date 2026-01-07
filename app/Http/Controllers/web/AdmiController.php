<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AdminController extends Controller
{
    private $apiUrl;

    public function __construct()
    {
        $this->apiUrl = env('API_BASE_URL');
    }

    private function getToken()
    {
        return session('token');
    }

    /**
     * Show admin dashboard
     */
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    /**
     * Show products management page
     */
    public function products()
    {
        return view('admin.products');
    }

    /**
     * Show employees management page
     */
    public function karyawan()
    {
        return view('admin.karyawan');
    }

    /**
     * Store new employee
     */
    public function storeKaryawan(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'alamat' => 'nullable|string',
            'no_telepon' => 'nullable|string|max:20',
            'nik' => 'required|string|max:20|unique:karyawan',
            'username' => 'required|string|max:50|unique:karyawan',
            'password' => 'required|string|min:6',
            'role' => 'required|in:kasir,cs',
            'foto_karyawan' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        try {
            $requestData = [
                'nama' => $request->nama,
                'alamat' => $request->alamat,
                'no_telepon' => $request->no_telepon,
                'nik' => $request->nik,
                'username' => $request->username,
                'password' => $request->password,
                'role' => $request->role
            ];

            // Handle file upload if exists
            if ($request->hasFile('foto_karyawan')) {
                $response = Http::withToken($this->getToken())
                    ->attach('foto_karyawan', 
                        file_get_contents($request->file('foto_karyawan')), 
                        $request->file('foto_karyawan')->getClientOriginalName()
                    )
                    ->post($this->apiUrl . '/karyawan', $requestData);
            } else {
                $response = Http::withToken($this->getToken())
                    ->post($this->apiUrl . '/karyawan', $requestData);
            }

            $data = $response->json();

            if (!$response->successful() || !$data['success']) {
                return back()->withErrors([
                    'error' => $data['message'] ?? 'Failed to create employee.'
                ])->withInput();
            }

            return back()->with('success', 'Employee created successfully!');

        } catch (\Exception $e) {
            return back()->withErrors([
                'error' => 'Failed to create employee: ' . $e->getMessage()
            ])->withInput();
        }
    }

    /**
     * Update employee
     */
    public function updateKaryawan(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'alamat' => 'nullable|string',
            'no_telepon' => 'nullable|string|max:20',
            'role' => 'required|in:kasir,cs',
            'foto_karyawan' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        try {
            $requestData = [
                'nama' => $request->nama,
                'alamat' => $request->alamat,
                'no_telepon' => $request->no_telepon,
                'role' => $request->role
            ];

            if ($request->hasFile('foto_karyawan')) {
                $response = Http::withToken($this->getToken())
                    ->attach('foto_karyawan', 
                        file_get_contents($request->file('foto_karyawan')), 
                        $request->file('foto_karyawan')->getClientOriginalName()
                    )
                    ->put($this->apiUrl . '/karyawan/' . $id, $requestData);
            } else {
                $response = Http::withToken($this->getToken())
                    ->put($this->apiUrl . '/karyawan/' . $id, $requestData);
            }

            $data = $response->json();

            if (!$response->successful() || !$data['success']) {
                return back()->withErrors([
                    'error' => $data['message'] ?? 'Failed to update employee.'
                ]);
            }

            return back()->with('success', 'Employee updated successfully!');

        } catch (\Exception $e) {
            return back()->withErrors([
                'error' => 'Failed to update employee.'
            ]);
        }
    }

    /**
     * Delete employee
     */
    public function deleteKaryawan($id)
    {
        try {
            $response = Http::withToken($this->getToken())
                ->delete($this->apiUrl . '/karyawan/' . $id);

            $data = $response->json();

            if (!$response->successful() || !$data['success']) {
                return back()->withErrors([
                    'error' => $data['message'] ?? 'Failed to delete employee.'
                ]);
            }

            return back()->with('success', 'Employee deleted successfully!');

        } catch (\Exception $e) {
            return back()->withErrors([
                'error' => 'Failed to delete employee.'
            ]);
        }
    }

    /**
     * Show reports page
     */
    public function laporan()
    {
        return view('admin.laporan');
    }

    /**
     * Export report
     */
    public function exportReport(Request $request)
    {
        $request->validate([
            'type' => 'required|in:pdf,excel',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date'
        ]);

        try {
            $endpoint = $request->type === 'pdf' 
                ? '/laporan/export/pdf' 
                : '/laporan/export/excel';

            $response = Http::withToken($this->getToken())
                ->get($this->apiUrl . $endpoint, [
                    'start_date' => $request->start_date,
                    'end_date' => $request->end_date
                ]);

            if (!$response->successful()) {
                return back()->withErrors([
                    'error' => 'Failed to generate report.'
                ]);
            }

            $filename = 'laporan_' . date('Ymd') . '.' . $request->type;

            return response($response->body())
                ->header('Content-Type', $response->header('Content-Type'))
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');

        } catch (\Exception $e) {
            return back()->withErrors([
                'error' => 'Failed to export report.'
            ]);
        }
    }

    /**
     * Show settings page
     */
    public function settings()
    {
        try {
            // Get current settings
            $operasional = Http::withToken($this->getToken())
                ->get($this->apiUrl . '/operasional');
            
            $ongkir = Http::get($this->apiUrl . '/ongkir/public');

            $settings = [
                'operasional' => $operasional->successful() ? $operasional->json()['data'] : [],
                'ongkir' => $ongkir->successful() ? $ongkir->json()['data'] : []
            ];

        } catch (\Exception $e) {
            $settings = [
                'operasional' => [],
                'ongkir' => []
            ];
        }

        return view('admin.settings', compact('settings'));
    }

    /**
     * Update operating hours
     */
    public function updateOperasional(Request $request, $tipe)
    {
        $request->validate([
            'jam_buka' => 'required',
            'jam_tutup' => 'required',
            'hari_libur' => 'nullable|string'
        ]);

        try {
            $response = Http::withToken($this->getToken())
                ->put($this->apiUrl . '/operasional/' . $tipe, [
                    'jam_buka' => $request->jam_buka,
                    'jam_tutup' => $request->jam_tutup,
                    'hari_libur' => $request->hari_libur
                ]);

            $data = $response->json();

            if (!$response->successful() || !$data['success']) {
                return back()->withErrors([
                    'error' => $data['message'] ?? 'Failed to update operating hours.'
                ]);
            }

            return back()->with('success', 'Operating hours updated successfully!');

        } catch (\Exception $e) {
            return back()->withErrors([
                'error' => 'Failed to update operating hours.'
            ]);
        }
    }

    /**
     * Update shipping rate
     */
    public function updateOngkir(Request $request, $id)
    {
        $request->validate([
            'nama_wilayah' => 'required|string|max:50',
            'tarif_per_kg' => 'required|numeric|min:0'
        ]);

        try {
            $response = Http::withToken($this->getToken())
                ->put($this->apiUrl . '/ongkir/' . $id, [
                    'nama_wilayah' => $request->nama_wilayah,
                    'tarif_per_kg' => $request->tarif_per_kg
                ]);

            $data = $response->json();

            if (!$response->successful() || !$data['success']) {
                return back()->withErrors([
                    'error' => $data['message'] ?? 'Failed to update shipping rate.'
                ]);
            }

            return back()->with('success', 'Shipping rate updated successfully!');

        } catch (\Exception $e) {
            return back()->withErrors([
                'error' => 'Failed to update shipping rate.'
            ]);
        }
    }

    /**
     * Backup database
     */
    public function backupDatabase()
    {
        try {
            $response = Http::withToken($this->getToken())
                ->post($this->apiUrl . '/backup/create');

            $data = $response->json();

            if (!$response->successful() || !$data['success']) {
                return back()->withErrors([
                    'error' => $data['message'] ?? 'Failed to create backup.'
                ]);
            }

            return back()->with('success', 'Database backup created successfully!');

        } catch (\Exception $e) {
            return back()->withErrors([
                'error' => 'Failed to create backup.'
            ]);
        }
    }
}