@extends('layouts.app')

@section('title', 'Upload Payment - DistroZone')

@section('styles')
<style>
    body { background: #F8F9FA; }

    .container {
        max-width: 800px;
        margin: 3rem auto;
        padding: 0 2rem;
    }

    .payment-card {
        background: white;
        padding: 3rem;
        border-radius: 20px;
        box-shadow: 0 4px 30px rgba(0,0,0,0.08);
    }

    .success-icon {
        text-align: center;
        font-size: 5rem;
        margin-bottom: 1rem;
        animation: bounce 1s;
    }

    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-20px); }
    }

    .page-title {
        text-align: center;
        font-size: 2rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
    }

    .page-subtitle {
        text-align: center;
        color: #666;
        margin-bottom: 2rem;
    }

    .order-info {
        background: #F8F9FA;
        padding: 1.5rem;
        border-radius: 15px;
        margin-bottom: 2rem;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        padding: 0.75rem 0;
        border-bottom: 1px solid #e0e0e0;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-row.total {
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--secondary);
        padding-top: 1rem;
        border-top: 2px solid #e0e0e0;
    }

    .bank-info {
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        color: white;
        padding: 1.5rem;
        border-radius: 15px;
        margin-bottom: 2rem;
    }

    .bank-title {
        font-weight: 700;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .account-number {
        font-size: 1.5rem;
        font-weight: 700;
        letter-spacing: 2px;
        margin: 1rem 0;
        padding: 1rem;
        background: rgba(255,255,255,0.2);
        border-radius: 10px;
        text-align: center;
    }

    .copy-btn {
        background: white;
        color: var(--secondary);
        border: none;
        padding: 0.5rem 1.5rem;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s;
    }

    .copy-btn:hover {
        transform: scale(1.05);
    }

    .upload-section {
        margin-bottom: 2rem;
    }

    .upload-box {
        border: 3px dashed #e0e0e0;
        border-radius: 15px;
        padding: 3rem 2rem;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
    }

    .upload-box:hover {
        border-color: var(--primary);
        background: #F8F9FA;
    }

    .upload-box.active {
        border-color: var(--success);
        background: #D1FAE5;
    }

    .preview-image {
        max-width: 100%;
        max-height: 400px;
        border-radius: 15px;
        margin-top: 1rem;
    }

    .submit-btn {
        width: 100%;
        padding: 1.2rem;
        background: linear-gradient(135deg, var(--success), #059669);
        color: white;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        font-size: 1.1rem;
        cursor: pointer;
        transition: all 0.3s;
    }

    .submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
    }

    .submit-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .note-box {
        background: #FEF3C7;
        padding: 1rem;
        border-radius: 10px;
        margin-top: 1rem;
    }
</style>
@endsection

@section('content')
<div class="container">
    <div class="payment-card">
        <div class="success-icon">✅</div>
        <h1 class="page-title">Order Berhasil Dibuat!</h1>
        <p class="page-subtitle">Order ID: <strong>{{ $order['id_pesanan'] }}</strong></p>

        <!-- Order Info -->
        <div class="order-info">
            <div class="info-row">
                <span>Subtotal Produk</span>
                <strong>Rp {{ number_format($order['subtotal_produk']) }}</strong>
            </div>
            <div class="info-row">
                <span>Ongkos Kirim ({{ $order['wilayah_pengiriman'] }})</span>
                <strong>Rp {{ number_format($order['ongkir']) }}</strong>
            </div>
            <div class="info-row total">
                <span>Total Pembayaran</span>
                <strong>Rp {{ number_format($order['total_bayar']) }}</strong>
            </div>
        </div>

        <!-- Bank Info -->
        <div class="bank-info">
            <div class="bank-title">
                <span>🏦</span>
                <span>Transfer ke Rekening:</span>
            </div>
            <div>Bank: <strong>BCA</strong></div>
            <div>Atas Nama: <strong>DistroZone Official</strong></div>
            <div class="account-number" id="accountNumber">1234567890</div>
            <div style="text-align: center;">
                <button class="copy-btn" onclick="copyAccount()">📋 Copy Nomor Rekening</button>
            </div>
        </div>

        <!-- Upload Section -->
        <div class="upload-section">
            <h3 style="margin-bottom: 1rem;">📸 Upload Bukti Transfer</h3>
            
            <form id="paymentForm" enctype="multipart/form-data">
                @csrf
                <div class="upload-box" id="uploadBox" onclick="document.getElementById('fileInput').click()">
                    <div id="uploadContent">
                        <div style="font-size: 3rem; margin-bottom: 1rem;">📁</div>
                        <p style="font-weight: 600; margin-bottom: 0.5rem;">Click to upload payment proof</p>
                        <p style="color: #666; font-size: 0.9rem;">JPG, PNG (Max 5MB)</p>
                    </div>
                    <img id="previewImage" class="preview-image" style="display: none;">
                </div>
                <input type="file" id="fileInput" name="bukti_transfer" accept="image/*" style="display: none;" onchange="previewFile()" required>

                <div class="note-box">
                    <strong>⚠️ Penting:</strong>
                    <ul style="margin: 0.5rem 0 0 1.5rem; color: #666;">
                        <li>Upload bukti transfer dalam 24 jam</li>
                        <li>Pastikan nominal transfer sesuai</li>
                        <li>Foto harus jelas dan terbaca</li>
                    </ul>
                </div>

                <button type="submit" class="submit-btn" id="submitBtn" disabled>
                    Upload & Submit
                </button>
            </form>
        </div>

        <div style="text-align: center; margin-top: 2rem;">
            <a href="{{ route('customer.orders') }}" style="color: var(--secondary); text-decoration: none; font-weight: 600;">
                Lihat Pesanan Saya →
            </a>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let selectedFile = null;

    function copyAccount() {
        const accountNumber = document.getElementById('accountNumber').textContent;
        navigator.clipboard.writeText(accountNumber);
        
        const btn = event.target;
        const originalText = btn.textContent;
        btn.textContent = '✅ Copied!';
        setTimeout(() => {
            btn.textContent = originalText;
        }, 2000);
    }

    function previewFile() {
        const file = document.getElementById('fileInput').files[0];
        
        if (!file) return;

        // Validate file size
        if (file.size > 5 * 1024 * 1024) {
            alert('File terlalu besar! Maksimal 5MB');
            document.getElementById('fileInput').value = '';
            return;
        }

        // Validate file type
        if (!file.type.startsWith('image/')) {
            alert('File harus berupa gambar!');
            document.getElementById('fileInput').value = '';
            return;
        }

        selectedFile = file;

        // Preview image
        const reader = new FileReader();
        reader.onload = function(e) {
            const uploadBox = document.getElementById('uploadBox');
            const uploadContent = document.getElementById('uploadContent');
            const previewImage = document.getElementById('previewImage');
            
            uploadContent.style.display = 'none';
            previewImage.src = e.target.result;
            previewImage.style.display = 'block';
            uploadBox.classList.add('active');
            
            // Enable submit button
            document.getElementById('submitBtn').disabled = false;
        };
        reader.readAsDataURL(file);
    }

    document.getElementById('paymentForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        if (!selectedFile) {
            alert('Pilih file bukti transfer!');
            return;
        }

        const btn = document.getElementById('submitBtn');
        btn.disabled = true;
        btn.textContent = 'Uploading...';

        const formData = new FormData();
        formData.append('bukti_transfer', selectedFile);
        formData.append('_token', '{{ csrf_token() }}');

        try {
            const response = await fetch('{{ route("customer.payment.upload.post", $order["id_pesanan"]) }}', {
                method: 'POST',
                body: formData
            });

            if (response.redirected) {
                window.location.href = response.url;
                return;
            }

            const data = await response.json();

            if (data.success) {
                alert('Bukti transfer berhasil diupload! Menunggu verifikasi kasir.');
                window.location.href = '{{ route("customer.orders") }}';
            } else {
                alert('Upload gagal: ' + (data.message || 'Unknown error'));
                btn.disabled = false;
                btn.textContent = 'Upload & Submit';
            }

        } catch (error) {
            console.error('Error:', error);
            alert('Gagal upload. Coba lagi.');
            btn.disabled = false;
            btn.textContent = 'Upload & Submit';
        }
    });
</script>
@endsection