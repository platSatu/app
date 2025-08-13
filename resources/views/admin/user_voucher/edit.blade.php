@extends('layouts.be')
@section('content')
    <div class="main-content">
        <div class="row">
            <div class="col-lg-12">
                @include('admin.user_voucher.component.notifikasi') {{-- kalau ada flash message --}}
                <div class="card border-top-0">
                    <form action="{{ route('admin.user_voucher.update', $userVoucher->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="card-body personal-info">
                            <div class="mb-4 d-flex align-items-center justify-content-between">
                                <h5 class="fw-bold mb-0 me-4">
                                    <span class="d-block mb-2">Edit Voucher:</span>
                                    <span class="fs-12 fw-normal text-muted text-truncate-1-line">
                                        Perbarui data voucher.
                                    </span>
                                </h5>
                                <button type="submit" class="btn btn-sm btn-light-brand">Update</button>
                            </div>

                            {{-- User --}}
                            <div class="row mb-4 align-items-center">
                                <div class="col-lg-4">
                                    <label for="user_id" class="fw-semibold">User:</label>
                                </div>
                                <div class="col-lg-8">
                                    <select name="user_id" id="user_id"
                                        class="form-control @error('user_id') is-invalid @enderror" required disabled>
                                        <option value="">-- Pilih User --</option>
                                        @foreach ($users as $user)
                                            <option value="{{ $user->id }}"
                                                {{ old('user_id', $userVoucher->user_id) == $user->id ? 'selected' : '' }}>
                                                {{ $user->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <input type="hidden" name="user_id" value="{{ old('user_id', $userVoucher->user_id) }}">
                                    @error('user_id')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Package --}}
                            <div class="row mb-4 align-items-center">
                                <div class="col-lg-4">
                                    <label for="package_id" class="fw-semibold">Package:</label>
                                </div>
                                <div class="col-lg-8">
                                    <select name="package_id" id="package_id"
                                        class="form-control @error('package_id') is-invalid @enderror" required>
                                        <option value="">-- Pilih Paket --</option>
                                        @foreach ($packages as $package)
                                            <option value="{{ $package->id }}"
                                                {{ old('package_id', $userVoucher->package_id) == $package->id ? 'selected' : '' }}>
                                                {{ $package->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('package_id')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Voucher Code (readonly) --}}
                            <div class="row mb-4 align-items-center">
                                <div class="col-lg-4">
                                    <label for="voucher_code" class="fw-semibold">Kode Voucher:</label>
                                </div>
                                <div class="col-lg-8">
                                    <input type="text" name="voucher_code" id="voucher_code" class="form-control"
                                        value="{{ $userVoucher->voucher_code }}" readonly>
                                </div>
                            </div>

                            {{-- Status --}}
                            <div class="row mb-4 align-items-center">
                                <div class="col-lg-4">
                                    <label for="status" class="fw-semibold">Status:</label>
                                </div>
                                <div class="col-lg-8">
                                    <select name="status" id="status"
                                        class="form-control @error('status') is-invalid @enderror" required>
                                        <option value="">-- Pilih Status --</option>
                                        <option value="active"
                                            {{ old('status', $userVoucher->status) == 'active' ? 'selected' : '' }}>Active
                                        </option>
                                        <option value="inactive"
                                            {{ old('status', $userVoucher->status) == 'inactive' ? 'selected' : '' }}>
                                            Inactive</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Valid From --}}
                            <div class="row mb-4 align-items-center">
                                <div class="col-lg-4">
                                    <label for="valid_from" class="fw-semibold">Valid From:</label>
                                </div>
                                <div class="col-lg-8">
                                    <input type="date" name="valid_from" id="valid_from" class="form-control"
                                        value="{{ old('valid_from', $userVoucher->valid_from?->format('Y-m-d')) }}"
                                        disabled>
                                </div>
                            </div>

                            {{-- Valid Until --}}
                            <div class="row mb-4 align-items-center">
                                <div class="col-lg-4">
                                    <label for="valid_until" class="fw-semibold">Valid Until:</label>
                                </div>
                                <div class="col-lg-8">
                                    <input type="date" name="valid_until" id="valid_until" class="form-control"
                                        value="{{ old('valid_until', $userVoucher->valid_until?->format('Y-m-d')) }}"
                                        disabled>
                                </div>
                            </div>

                            {{-- Used At --}}
                            <div class="row mb-4 align-items-center">
                                <div class="col-lg-4">
                                    <label for="used_at" class="fw-semibold">Used At:</label>
                                </div>
                                <div class="col-lg-8">
                                    <input type="datetime-local" name="used_at" id="used_at" class="form-control"
                                        value="{{ old('used_at', $userVoucher->used_at?->format('Y-m-d\TH:i')) }}"
                                        disabled>
                                </div>
                            </div>


                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
