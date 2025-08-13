@extends('layouts.be') {{-- asumsi layout FE beda --}}
@section('content')

    <div class="main-content">
        <div class="row">
            <div class="col-lg-12">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="card border-top-0">
                    <form action="{{ route('dashboard.validasi.voucher.submit') }}" method="POST">
                        @csrf
                        <div class="card-body personal-info">
                            <div class="mb-4 d-flex align-items-center justify-content-between">
                                <h5 class="fw-bold mb-0 me-4">
                                    <span class="d-block mb-2">Validasi Voucher:</span>
                                    <span class="fs-12 fw-normal text-muted">
                                        Masukkan kode voucher yang kamu miliki.
                                    </span>
                                </h5>
                                <button type="submit" class="btn btn-sm btn-light-brand">Gunakan Voucher</button>
                            </div>

                            {{-- Input Voucher --}}
                            <div class="row mb-4 align-items-center">
                                <div class="col-lg-4">
                                    <label for="voucher_code" class="fw-semibold">Kode Voucher:</label>
                                </div>
                                <div class="col-lg-8">
                                    <input type="text" name="voucher_code" id="voucher_code"
                                        class="form-control @error('voucher_code') is-invalid @enderror"
                                        placeholder="Masukkan kode voucher kamu" value="{{ old('voucher_code') }}" required>
                                    @error('voucher_code')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
