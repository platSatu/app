@extends('layouts.be')
@section('content')
    <div class="main-content">
        <div class="row">
            <div class="col-lg-12">
                @include('admin.package.component.notifikasi') {{-- opsional --}}
                <div class="card border-top-0">
                    <form action="{{ route('admin.package.update', $package->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="card-body personal-info">
                            <div class="mb-4 d-flex align-items-center justify-content-between">
                                <h5 class="fw-bold mb-0 me-4">
                                    <span class="d-block mb-2">Edit Package:</span>
                                    <span class="fs-12 fw-normal text-muted text-truncate-1-line">
                                        Perbarui data paket sesuai kebutuhan.
                                    </span>
                                </h5>
                                <button type="submit" class="btn btn-sm btn-light-brand">Simpan Perubahan</button>
                            </div>

                            {{-- Name --}}
                            <div class="row mb-4 align-items-center">
                                <div class="col-lg-4">
                                    <label for="nameInput" class="fw-semibold">Name:</label>
                                </div>
                                <div class="col-lg-8">
                                    <div class="input-group">
                                        <div class="input-group-text"><i class="feather-folder"></i></div>
                                        <input type="text" name="name" id="nameInput"
                                            class="form-control @error('name') is-invalid @enderror"
                                            placeholder="Nama Paket" value="{{ old('name', $package->name) }}" required>
                                    </div>
                                    @error('name')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Category --}}
                            <div class="row mb-4 align-items-center">
                                <div class="col-lg-4">
                                    <label for="categorySelect" class="fw-semibold">Kategori:</label>
                                </div>
                                <div class="col-lg-8">
                                    <select name="category_packages_id" id="categorySelect"
                                        class="form-control @error('category_packages_id') is-invalid @enderror" required>
                                        <option value="">-- Pilih Kategori --</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}"
                                                {{ $category->id == $package->category_packages_id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category_packages_id')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Description --}}
                            <div class="row mb-4 align-items-center">
                                <div class="col-lg-4">
                                    <label for="description" class="fw-semibold">Deskripsi:</label>
                                </div>
                                <div class="col-lg-8">
                                    <textarea name="description" id="description" rows="3"
                                        class="form-control @error('description') is-invalid @enderror" placeholder="Deskripsi singkat...">{{ old('description', $package->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Price --}}
                            <div class="row mb-4 align-items-center">
                                <div class="col-lg-4">
                                    <label for="price" class="fw-semibold">Harga (Rp):</label>
                                </div>
                                <div class="col-lg-8">
                                    <input type="number" name="price" id="price"
                                        class="form-control @error('price') is-invalid @enderror" placeholder="0"
                                        value="{{ old('price', number_format($package->price, 0, ',', '.')) }}" required>
                                    @error('price')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Code Vouchers --}}


                            {{-- Status --}}
                            <div class="row mb-4 align-items-center">
                                <div class="col-lg-4">
                                    <label for="status" class="fw-semibold">Status:</label>
                                </div>
                                <div class="col-lg-8">
                                    <select name="status" id="status"
                                        class="form-control @error('status') is-invalid @enderror" required>
                                        <option value="">-- Pilih Status --</option>
                                        <option value="active" {{ $package->status == 'active' ? 'selected' : '' }}>Active
                                        </option>
                                        <option value="inactive" {{ $package->status == 'inactive' ? 'selected' : '' }}>
                                            Inactive</option>
                                        <option value="declined" {{ $package->status == 'declined' ? 'selected' : '' }}>
                                            Declined</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Duration Days --}}
                            <div class="row mb-4 align-items-center">
                                <div class="col-lg-4">
                                    <label for="duration_days" class="fw-semibold">Durasi (hari):</label>
                                </div>
                                <div class="col-lg-8">
                                    <input type="number" name="duration_days" id="duration_days"
                                        class="form-control @error('duration_days') is-invalid @enderror"
                                        placeholder="Masukkan durasi dalam hari"
                                        value="{{ old('duration_days', $package->duration_days ?? '') }}" min="1"
                                        required>
                                    @error('duration_days')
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
