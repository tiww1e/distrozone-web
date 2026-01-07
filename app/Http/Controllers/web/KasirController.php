<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class KasirController extends Controller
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
     * Show kasir dashboard (POS)
     */
    public function dashboard()
    {
        return view('kasir.dashboard');
    }

    /**
     * Process offline transaction
     */
    public function processTransaction(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.id_kaos' => 'required',
            'items.*.qty' => 'required|integer|min:1',
            'metode_bayar' => 'required|in:tunai,qris,transfer',
            'bayar' => 'required|numeric|min:0',
            'catatan' => 'nullable|string'
        ]);

        try {
            $response = Http::withToken($this->getToken())
                ->post($this->apiUrl . '/transaksi-offline', [
                    'items' => $request->items,
                    'metode_bayar' => $request->metode_bayar,
                    'bayar' => $request->bayar,
                    'catatan' => $request->catatan
                ]);

            $data = $response->json();

            if (!$response->successful() || !$data['success']) {
                return response()->json([
                    'success' => false,
                    'message' => $data['message'] ?? 'Transaction failed.'
                ], 400);
            }

            return response()->json([
                'success' => true,
                'message' => 'Transaction successful!',
                'data' => $data['data']
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Connection error.'
            ], 500);
        }
    }

    /**
     * Get transaction receipt
     */
    public function getReceipt($id)
    {
        try {
            $response = Http::withToken($this->getToken())
                ->get($this->apiUrl . '/transaksi-offline/' . $id . '/struk');

            if (!$response->successful()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to generate receipt.'
                ], 400);
            }

            return response()->json($response->json());

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get receipt.'
            ], 500);
        }
    }

    /**
     * Show payment verification page
     */
    public function verifikasi()
    {
        return view('kasir.verifikasi');
    }

    /**
     * Verify payment
     */
    public function verifyPayment(Request $request, $id)
    {
        try {
            $response = Http::withToken($this->getToken())
                ->post($this->apiUrl . '/verifikasi/' . $id . '/verify');

            $data = $response->json();

            if (!$response->successful() || !$data['success']) {
                return response()->json([
                    'success' => false,
                    'message' => $data['message'] ?? 'Verification failed.'
                ], 400);
            }

            return response()->json([
                'success' => true,
                'message' => 'Payment verified successfully!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to verify payment.'
            ], 500);
        }
    }

    /**
     * Reject payment
     */
    public function rejectPayment(Request $request, $id)
    {
        $request->validate([
            'alasan_reject' => 'required|string'
        ]);

        try {
            $response = Http::withToken($this->getToken())
                ->post($this->apiUrl . '/verifikasi/' . $id . '/reject', [
                    'alasan_reject' => $request->alasan_reject
                ]);

            $data = $response->json();

            if (!$response->successful() || !$data['success']) {
                return response()->json([
                    'success' => false,
                    'message' => $data['message'] ?? 'Rejection failed.'
                ], 400);
            }

            return response()->json([
                'success' => true,
                'message' => 'Payment rejected successfully!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to reject payment.'
            ], 500);
        }
    }

    /**
     * Show reports page
     */
    public function laporan()
    {
        return view('kasir.laporan');
    }

    /**
     * Get kasir personal report
     */
    public function getReport(Request $request)
    {
        try {
            $user = session('user');
            $kasirId = $user['id_karyawan'] ?? '';

            $response = Http::withToken($this->getToken())
                ->get($this->apiUrl . '/laporan/kasir/' . $kasirId, [
                    'start_date' => $request->start_date,
                    'end_date' => $request->end_date
                ]);

            if (!$response->successful()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to get report.'
                ], 400);
            }

            return response()->json($response->json());

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load report.'
            ], 500);
        }
    }

    /**
     * Show transaction history
     */
    public function history()
    {
        return view('kasir.history');
    }

    /**
     * Get transaction history
     */
    public function getHistory(Request $request)
    {
        try {
            $user = session('user');
            $kasirId = $user['id_karyawan'] ?? '';

            $response = Http::withToken($this->getToken())
                ->get($this->apiUrl . '/transaksi-offline/kasir/' . $kasirId, [
                    'date' => $request->date,
                    'limit' => $request->limit ?? 50
                ]);

            if (!$response->successful()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to get history.'
                ], 400);
            }

            return response()->json($response->json());

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load history.'
            ], 500);
        }
    }

    /**
     * Input shipping tracking number
     */
    public function inputResi(Request $request, $id_pesanan)
    {
        $request->validate([
            'ekspedisi' => 'required|string|max:50',
            'tgl_kirim' => 'required|date'
        ]);

        try {
            $response = Http::withToken($this->getToken())
                ->post($this->apiUrl . '/pengiriman/' . $id_pesanan . '/resi', [
                    'ekspedisi' => $request->ekspedisi,
                    'tgl_kirim' => $request->tgl_kirim
                ]);

            $data = $response->json();

            if (!$response->successful() || !$data['success']) {
                return response()->json([
                    'success' => false,
                    'message' => $data['message'] ?? 'Failed to input tracking number.'
                ], 400);
            }

            return response()->json([
                'success' => true,
                'message' => 'Tracking number created successfully!',
                'data' => $data['data']
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create tracking number.'
            ], 500);
        }
    }
}