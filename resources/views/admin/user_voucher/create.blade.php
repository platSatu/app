@extends('layouts.be')
@section('content')

<div class="main-content">
  <div class="row">
    <div class="col-lg-12">
      @include('admin.user_voucher.component.notifikasi') {{-- optional flash alert --}}
      <div class="card border-top-0">
        <form action="{{ route('admin.user_voucher.store') }}" method="POST">
          @csrf
          <div class="card-body personal-info">
            <div class="mb-4 d-flex align-items-center justify-content-between">
              <h5 class="fw-bold mb-0 me-4">
                <span class="d-block mb-2">Buat User Voucher Baru:</span>
                <span class="fs-12 fw-normal text-muted text-truncate-1-line">
                  Pilih paket dan status untuk voucher.
                </span>
              </h5>
              <button type="submit" class="btn btn-sm btn-light-brand">Simpan</button>
            </div>

            {{-- Package --}}
            <div class="row mb-4 align-items-center">
              <div class="col-lg-4">
                <label for="packageSelect" class="fw-semibold">Pilih Paket:</label>
              </div>
              <div class="col-lg-8">
                <select name="package_id" id="packageSelect"
                        class="form-control @error('package_id') is-invalid @enderror"
                        required>
                  <option value="">-- Pilih Paket --</option>
                  @foreach($packages as $package)
                    <option value="{{ $package->id }}"
                      {{ old('package_id') == $package->id ? 'selected' : '' }}>
                      {{ $package->name }} — Rp{{ number_format($package->price, 0, ',', '.') }}
                    </option>
                  @endforeach
                </select>
                @error('package_id')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>
            </div>

            {{-- Status --}}
            <div class="row mb-4 align-items-center">
              <div class="col-lg-4">
                <label for="statusSelect" class="fw-semibold">Status:</label>
              </div>
              <div class="col-lg-8">
                <select name="status" id="statusSelect"
                        class="form-control @error('status') is-invalid @enderror"
                        required>
                  <option value="">-- Pilih Status --</option>
                  <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                  <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                @error('status')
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
