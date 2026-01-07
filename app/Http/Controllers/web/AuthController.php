<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AuthController extends Controller
{
    /**
     * Show login form
     */
    public function showLoginForm()
    {
        // If already logged in, redirect to appropriate dashboard
        if (session('token')) {
            return $this->redirectToDashboard();
        }
        
        return view('auth.login');
    }

    /**
     * Handle login request
     */
public function login(Request $request)
{
    $request->validate([
        'username' => 'required',
        'password' => 'required',
        'role' => 'required|in:admin,karyawan,customer'
    ]);

    try {
        $endpoint = match ($request->role) {
            'customer' => '/api/auth/customer/login',
            'karyawan', 'admin' => '/api/auth/login',
        };

        $response = Http::timeout(5)->post(
            rtrim(env('API_BASE_URL'), '/') . $endpoint,
            [
                'username' => $request->username,
                'password' => $request->password,
            ]
        );

        if (!$response->successful()) {
            return back()->withErrors([
                'error' => 'Login gagal. Username atau password salah.'
            ])->withInput();
        }

        $data = $response->json();

        // ✅ SESUAI RESPONSE API KAMU
        if (!isset($data['token']) || !isset($data['user'])) {
            return back()->withErrors([
                'error' => 'Login gagal. Response API tidak valid.'
            ])->withInput();
        }

        session([
            'token' => $data['token'],
            'user'  => $data['user'], // 🔥 FIX DI SINI
            'role'  => $request->role
        ]);

        return $this->redirectToDashboard();

    } catch (\Exception $e) {
        return back()->withErrors([
            'error' => 'Connection error. API tidak dapat dihubungi.'
        ])->withInput();
    }
}




    /**
     * Handle logout request
     */
    public function logout(Request $request)
{
    $token = session('token');
    $role = session('role');

    try {
        $endpoint = $role === 'customer'
            ? '/api/customer/logout'
            : '/api/logout';

        Http::withToken($token)->post(
            rtrim(env('API_BASE_URL'), '/') . $endpoint
        );
    } catch (\Exception $e) {
        // tetap lanjut logout
    }

    $request->session()->flush();

    return redirect()->route('login')
        ->with('success', 'You have been logged out successfully.');
}


    /**
     * Redirect to appropriate dashboard based on role
     */
    private function redirectToDashboard()
    {
        $role = session('role');
        $user = session('user');

        switch ($role) {
            case 'customer':
                return redirect()->route('customer.products');
                
            case 'karyawan':
                // Check karyawan role (kasir or cs)
                $karyawanRole = $user['role'] ?? 'kasir';
                
                if ($karyawanRole === 'cs') {
                    return redirect()->route('cs.dashboard');
                }
                
                return redirect()->route('kasir.dashboard');
                
            case 'admin':
            default:
                return redirect()->route('admin.dashboard');
        }
    }

    /**
     * Show registration form (for customer only)
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Handle customer registration
     */
    public function register(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'username' => 'required|string|max:50',
            'password' => 'required|min:6|confirmed',
            'no_telepon' => 'nullable|string|max:20'
        ]);

        try {
            $response = Http::post(env('API_BASE_URL') . '/auth/customer/register', [
                'nama' => $request->nama,
                'email' => $request->email,
                'username' => $request->username,
                'password' => $request->password,
                'no_telepon' => $request->no_telepon
            ]);

            $data = $response->json();

            if (!$response->successful() || !$data['success']) {
                return back()->withErrors([
                    'error' => $data['message'] ?? 'Registration failed. Please try again.'
                ])->withInput();
            }

            // Auto login after registration
            session([
                'token' => $data['data']['token'],
                'user' => $data['data']['user'],
                'role' => 'customer'
            ]);

            return redirect()->route('customer.products')
                ->with('success', 'Registration successful! Welcome to DistroZone.');

        } catch (\Exception $e) {
            return back()->withErrors([
                'error' => 'Connection error. Please try again later.'
            ])->withInput();
        }
    }
}