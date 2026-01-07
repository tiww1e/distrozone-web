<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CustomerController extends Controller
{
    private $apiUrl;

    public function __construct()
    {
        $this->apiUrl = rtrim(env('API_BASE_URL'), '/');
    }

    /**
     * Get token from session
     */
    private function getToken()
    {
        return session('token');
    }

    /**
     * Make API request with error handling
     */
    private function apiRequest($method, $endpoint, $data = [])
    {
        try {
            $request = Http::timeout(10)->withToken($this->getToken());
            
            $response = match(strtoupper($method)) {
                'GET' => $request->get($this->apiUrl . $endpoint),
                'POST' => $request->post($this->apiUrl . $endpoint, $data),
                'PUT' => $request->put($this->apiUrl . $endpoint, $data),
                'DELETE' => $request->delete($this->apiUrl . $endpoint),
                default => throw new \Exception('Invalid HTTP method')
            };

            return [
                'success' => $response->successful(),
                'data' => $response->json(),
                'status' => $response->status()
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'data' => ['message' => 'Connection error: ' . $e->getMessage()],
                'status' => 500
            ];
        }
    }

    /**
     * Show customer dashboard / homepage
     */
    public function index()
    {
        return view('customer.index');
    }

    /**
     * Show products catalog with filters
     */
    public function products(Request $request)
    {
        $query = $request->query();
        
        // Build query string
        $queryString = http_build_query([
            'search' => $query['search'] ?? '',
            'merek' => $query['merek'] ?? '',
            'size' => $query['size'] ?? '',
            'type' => $query['type'] ?? '',
            'sort' => $query['sort'] ?? 'newest',
            'page' => $query['page'] ?? 1
        ]);

        return view('customer.products', compact('queryString'));
    }

    /**
     * API: Get products (AJAX)
     */
    public function getProducts(Request $request)
    {
        $result = $this->apiRequest('GET', '/customer/produk?' . http_build_query($request->all()));
        return response()->json($result['data']);
    }

    /**
     * API: Get product detail (AJAX)
     */
    public function getProductDetail($id)
    {
        $result = $this->apiRequest('GET', '/customer/produk/' . $id);
        return response()->json($result['data']);
    }

    /**
     * API: Search products (AJAX)
     */
    public function searchProducts(Request $request)
    {
        $search = $request->input('q', '');
        $result = $this->apiRequest('GET', '/customer/produk?search=' . urlencode($search));
        return response()->json($result['data']);
    }

    /**
     * Add to cart (Session-based)
     */
    public function addToCart(Request $request)
    {
        $request->validate([
            'id_kaos' => 'required|string',
            'merek_kaos' => 'required|string',
            'warna_kaos' => 'required|string',
            'size' => 'required|string',
            'harga_jual' => 'required|numeric',
            'qty' => 'required|integer|min:1',
            'foto_kaos' => 'nullable|string'
        ]);

        $cart = session()->get('cart', []);
        $itemKey = $request->id_kaos;

        if (isset($cart[$itemKey])) {
            // Update quantity
            $cart[$itemKey]['qty'] += $request->qty;
        } else {
            // Add new item
            $cart[$itemKey] = [
                'id_kaos' => $request->id_kaos,
                'merek_kaos' => $request->merek_kaos,
                'warna_kaos' => $request->warna_kaos,
                'size' => $request->size,
                'harga_jual' => $request->harga_jual,
                'qty' => $request->qty,
                'foto_kaos' => $request->foto_kaos
            ];
        }

        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'message' => 'Product added to cart! 🎉',
            'cart_count' => count($cart),
            'cart' => $cart
        ]);
    }

    /**
     * Update cart item quantity
     */
    public function updateCart(Request $request)
    {
        $request->validate([
            'id_kaos' => 'required|string',
            'qty' => 'required|integer|min:0'
        ]);

        $cart = session()->get('cart', []);
        $itemKey = $request->id_kaos;

        if ($request->qty == 0) {
            // Remove item
            unset($cart[$itemKey]);
        } else if (isset($cart[$itemKey])) {
            // Update quantity
            $cart[$itemKey]['qty'] = $request->qty;
        }

        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'cart_count' => count($cart),
            'cart' => $cart
        ]);
    }

    /**
     * Remove from cart
     */
    public function removeFromCart($id_kaos)
    {
        $cart = session()->get('cart', []);
        unset($cart[$id_kaos]);
        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'message' => 'Item removed from cart',
            'cart_count' => count($cart)
        ]);
    }

    /**
     * Get cart data (AJAX)
     */
    public function getCart()
    {
        $cart = session()->get('cart', []);
        $subtotal = array_reduce($cart, function($carry, $item) {
            return $carry + ($item['harga_jual'] * $item['qty']);
        }, 0);

        return response()->json([
            'success' => true,
            'cart' => array_values($cart),
            'cart_count' => count($cart),
            'subtotal' => $subtotal
        ]);
    }

    /**
     * Clear cart
     */
    public function clearCart()
    {
        session()->forget('cart');
        return response()->json([
            'success' => true,
            'message' => 'Cart cleared'
        ]);
    }

    /**
     * Show cart page
     */
    public function cart()
    {
        $cart = session()->get('cart', []);
        return view('customer.cart', compact('cart'));
    }

    /**
     * Show checkout page
     */
    public function checkout()
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('customer.products')
                ->with('error', 'Your cart is empty!');
        }

        // Get shipping rates
        try {
            $response = Http::get($this->apiUrl . '/ongkir/public');
            $ongkir = $response->successful() ? $response->json()['data'] : [];
        } catch (\Exception $e) {
            $ongkir = [];
        }

        return view('customer.checkout', compact('cart', 'ongkir'));
    }

    /**
     * Process checkout and create order
     */
    public function processCheckout(Request $request)
    {
        $request->validate([
            'nama_penerima' => 'required|string|max:100',
            'no_telepon_penerima' => 'required|string|max:20',
            'alamat_pengiriman' => 'required|string',
            'wilayah_pengiriman' => 'required|string',
            'catatan_customer' => 'nullable|string'
        ]);

        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return back()->withErrors(['error' => 'Cart is empty']);
        }

        // Prepare items for API
        $items = array_map(function($item) {
            return [
                'id_kaos' => $item['id_kaos'],
                'qty' => $item['qty'],
                'harga_satuan' => $item['harga_jual']
            ];
        }, array_values($cart));

        try {
            $response = Http::withToken($this->getToken())
                ->post($this->apiUrl . '/customer/pesanan', [
                    'items' => $items,
                    'nama_penerima' => $request->nama_penerima,
                    'no_telepon_penerima' => $request->no_telepon_penerima,
                    'alamat_pengiriman' => $request->alamat_pengiriman,
                    'wilayah_pengiriman' => $request->wilayah_pengiriman,
                    'catatan_customer' => $request->catatan_customer
                ]);

            $data = $response->json();

            if (!$response->successful() || !$data['success']) {
                return back()->withErrors([
                    'error' => $data['message'] ?? 'Failed to create order.'
                ])->withInput();
            }

            // Clear cart after successful checkout
            session()->forget('cart');

            return redirect()
                ->route('customer.payment.upload', ['id' => $data['data']['id_pesanan']])
                ->with('success', 'Order created successfully! 🎉');

        } catch (\Exception $e) {
            return back()->withErrors([
                'error' => 'Connection error. Please try again.'
            ])->withInput();
        }
    }

    /**
     * Show payment upload page
     */
    public function showPaymentUpload($id)
    {
        $result = $this->apiRequest('GET', '/customer/pesanan/' . $id);

        if (!$result['success'] || !$result['data']['success']) {
            return redirect()->route('customer.orders')
                ->withErrors(['error' => 'Order not found.']);
        }

        $order = $result['data']['data'];
        return view('customer.payment-upload', compact('order'));
    }

    /**
     * Handle payment proof upload
     */
    public function uploadPayment(Request $request, $id)
    {
        $request->validate([
            'bukti_transfer' => 'required|image|mimes:jpeg,png,jpg|max:5120'
        ]);

        try {
            $response = Http::withToken($this->getToken())
                ->attach('bukti_transfer', 
                    file_get_contents($request->file('bukti_transfer')), 
                    $request->file('bukti_transfer')->getClientOriginalName()
                )
                ->post($this->apiUrl . '/customer/pesanan/' . $id . '/upload-bukti');

            $data = $response->json();

            if (!$response->successful() || !$data['success']) {
                return back()->withErrors([
                    'error' => $data['message'] ?? 'Failed to upload payment proof.'
                ]);
            }

            return redirect()->route('customer.orders')
                ->with('success', 'Payment proof uploaded! Waiting for verification. ⏳');

        } catch (\Exception $e) {
            return back()->withErrors([
                'error' => 'Failed to upload. Please try again.'
            ]);
        }
    }

    /**
     * Show orders history
     */
    public function orders()
    {
        $result = $this->apiRequest('GET', '/customer/pesanan');
        $orders = $result['success'] ? $result['data']['data'] ?? [] : [];
        return view('customer.orders', compact('orders'));
    }

    /**
     * Show order detail
     */
    public function orderDetail($id)
    {
        $result = $this->apiRequest('GET', '/customer/pesanan/' . $id);

        if (!$result['success'] || !$result['data']['success']) {
            return redirect()->route('customer.orders')
                ->withErrors(['error' => 'Order not found.']);
        }

        $order = $result['data']['data'];
        return view('customer.order-detail', compact('order'));
    }

    /**
     * Cancel order
     */
    public function cancelOrder(Request $request, $id)
    {
        $result = $this->apiRequest('POST', '/customer/pesanan/' . $id . '/cancel');

        if (!$result['success'] || !$result['data']['success']) {
            return back()->withErrors([
                'error' => $result['data']['message'] ?? 'Failed to cancel order.'
            ]);
        }

        return back()->with('success', 'Order cancelled successfully. ✅');
    }

    /**
     * Show profile page
     */
    public function profile()
    {
        $result = $this->apiRequest('GET', '/customer/profile');
        $user = $result['success'] ? $result['data']['data'] ?? session('user') : session('user');
        return view('customer.profile', compact('user'));
    }

    /**
     * Update profile
     */
    public function updateProfile(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'no_telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string'
        ]);

        $result = $this->apiRequest('PUT', '/customer/profile', $request->only([
            'nama', 'email', 'no_telepon', 'alamat'
        ]));

        if (!$result['success'] || !$result['data']['success']) {
            return back()->withErrors([
                'error' => $result['data']['message'] ?? 'Failed to update profile.'
            ])->withInput();
        }

        // Update session
        session(['user' => $result['data']['data']]);

        return back()->with('success', 'Profile updated successfully! ✨');
    }

    /**
     * Change password
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed'
        ]);

        $result = $this->apiRequest('PUT', '/customer/change-password', [
            'current_password' => $request->current_password,
            'new_password' => $request->new_password
        ]);

        if (!$result['success'] || !$result['data']['success']) {
            return back()->withErrors([
                'error' => $result['data']['message'] ?? 'Failed to change password.'
            ]);
        }

        return back()->with('success', 'Password changed successfully! 🔒');
    }
}