@extends('layouts.be')
@section('content')

<div class="main-content">
    <div class="row">
        <div class="col-lg-12">

            <div id="alert-placeholder"></div>

            <div class="card border-top-0">
                <form id="depositForm" novalidate>
                    @csrf
                    <div class="card-body personal-info">
                        <div class="mb-4 d-flex align-items-center justify-content-between flex-wrap">
                            <h5 class="fw-bold mb-2 me-4 flex-grow-1">
                                <span class="d-block mb-2">Form Deposit Saldo</span>
                                <span class="fs-12 fw-normal text-muted">
                                    Masukkan jumlah deposit minimal Rp10.000 dan kelipatan 10.000.
                                </span>
                            </h5>
                            <button type="submit" class="btn btn-sm btn-light-brand mb-2">Kirim Deposit</button>
                        </div>

                        {{-- Tombol nominal cepat + tombol nominal lain --}}
                        <div class="mb-3 d-flex flex-wrap gap-2 align-items-center">
                            <label class="fw-semibold me-3 mb-0">Pilih Nominal Cepat:</label>

                            <button type="button" class="btn btn-outline-primary btn-sm quick-amount" data-amount="10000">Rp 10.000</button>
                            <button type="button" class="btn btn-outline-primary btn-sm quick-amount" data-amount="50000">Rp 50.000</button>
                            <button type="button" class="btn btn-outline-primary btn-sm quick-amount" data-amount="100000">Rp 100.000</button>
                            <button type="button" class="btn btn-outline-primary btn-sm quick-amount" data-amount="500000">Rp 500.000</button>
                            <button type="button" class="btn btn-outline-primary btn-sm quick-amount" data-amount="1000000">Rp 1.000.000</button>

                            {{-- Tombol Nominal Lain --}}
                            <button type="button" id="customAmountBtn" class="btn btn-outline-secondary btn-sm ms-3">Nominal Lain</button>
                        </div>

                        {{-- Input Amount --}}
                        <div class="row mb-4 align-items-center" id="customAmountWrapper" style="display:none;">
                            <div class="col-lg-4">
                                <label for="amount" class="fw-semibold mb-0">Jumlah Deposit:</label>
                            </div>
                            <div class="col-lg-8">
                                <input type="text" name="amount" id="amount"
                                    class="form-control"
                                    placeholder="Contoh: 10.000"
                                    autocomplete="off" required>
                                <div class="invalid-feedback d-block" id="amountError" style="display:none;"></div>
                            </div>
                        </div>

                        {{-- Tempat tampil link pembayaran --}}
                        <div id="paymentLink" style="display:none;" class="mb-3">
                            <strong>Invoice berhasil dibuat! Silakan lanjut ke pembayaran:</strong>
                            <br>
                            <a href="#" target="_blank" id="paymentUrlLink" class="btn btn-primary mt-2">Bayar Sekarang</a>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .quick-amount.active {
        background-color: #0d6efd !important;
        color: white !important;
        border-color: #0d6efd !important;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const depositForm = document.getElementById('depositForm');
    const amountInput = document.getElementById('amount');
    const amountError = document.getElementById('amountError');
    const paymentLink = document.getElementById('paymentLink');
    const paymentUrlLink = document.getElementById('paymentUrlLink');
    const alertPlaceholder = document.getElementById('alert-placeholder');
    const quickButtons = document.querySelectorAll('.quick-amount');
    const customAmountBtn = document.getElementById('customAmountBtn');
    const customAmountWrapper = document.getElementById('customAmountWrapper');
    const submitBtn = depositForm.querySelector('button[type="submit"]');

    // Format number ke IDR
    function formatToIDR(value) {
        let numberString = value.replace(/[^,\d]/g, '').toString();
        let split = numberString.split(',');
        let sisa = split[0].length % 3;
        let rupiah = split[0].substr(0, sisa);
        let ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        if (ribuan) {
            let separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }

        rupiah = split[1] !== undefined ? rupiah + ',' + split[1] : rupiah;
        return rupiah;
    }

    // Reset semua tombol quick amount
    function resetQuickButtons() {
        quickButtons.forEach(b => b.classList.remove('active'));
    }

    // Saat klik tombol nominal cepat
    quickButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            resetQuickButtons();
            this.classList.add('active');

            // Set input manual jadi disabled & clear error
            amountInput.value = formatToIDR(this.getAttribute('data-amount'));
            amountInput.disabled = true;
            amountError.style.display = 'none';
            paymentLink.style.display = 'none';
            alertPlaceholder.innerHTML = '';

            // Sembunyikan input manual kalau visible
            customAmountWrapper.style.display = 'none';
        });
    });

    // Klik tombol Nominal Lain
    customAmountBtn.addEventListener('click', function () {
        resetQuickButtons();

        // Tampilkan input manual dan aktifkan input
        customAmountWrapper.style.display = 'flex';
        amountInput.disabled = false;
        amountInput.value = '';
        amountInput.focus();

        amountError.style.display = 'none';
        paymentLink.style.display = 'none';
        alertPlaceholder.innerHTML = '';
    });

    // Format input manual setiap kali user mengetik
    amountInput.addEventListener('input', function () {
        if (!amountInput.disabled) {
            let cursorPos = this.selectionStart;
            let originalLength = this.value.length;

            this.value = formatToIDR(this.value);

            let newLength = this.value.length;
            cursorPos = cursorPos + (newLength - originalLength);
            this.setSelectionRange(cursorPos, cursorPos);
        }
    });

    // Fungsi tampilkan alert
    function showAlert(message, type = 'success') {
        alertPlaceholder.innerHTML = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `;
    }

    depositForm.addEventListener('submit', function (e) {
        e.preventDefault();
        amountError.style.display = 'none';
        paymentLink.style.display = 'none';
        alertPlaceholder.innerHTML = '';

        // Ambil nilai input, hilangkan titik & koma lalu jadi number
        const rawAmount = amountInput.value.replace(/\./g, '').replace(/,/g, '');
        const amount = parseInt(rawAmount, 10);

        if (!amount || isNaN(amount) || amount < 10000 || amount % 10000 !== 0) {
            amountError.textContent = 'Jumlah deposit harus minimal Rp10.000 dan kelipatan Rp10.000.';
            amountError.style.display = 'block';
            amountInput.focus();
            amountInput.scrollIntoView({behavior: 'smooth', block: 'center'});
            return;
        }

        submitBtn.disabled = true;

        fetch("{{ route('dashboard.deposit.store') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ amount: amount })
        })
        .then(async response => {
            const data = await response.json();
            if (!response.ok) {
                throw new Error(data.error || 'Gagal membuat invoice.');
            }
            return data;
        })
        .then(data => {
            paymentUrlLink.href = data.paymentUrl;
            paymentLink.style.display = 'block';
            showAlert('Invoice berhasil dibuat. Silakan lanjutkan pembayaran.', 'success');
        })
        .catch(err => {
            showAlert(err.message, 'danger');
            console.error('Error creating invoice:', err);
        })
        .finally(() => {
            submitBtn.disabled = false;
        });
    });

    // Inisialisasi awal: sembunyikan input manual & aktifkan tombol nominal cepat (jika ada value lama bisa dihandle di sini)
    customAmountWrapper.style.display = 'none';
    amountInput.disabled = true;
});
</script>

<script src="https://app-sandbox.duitku.com/lib/js/duitku.js"></script>

@endsection
