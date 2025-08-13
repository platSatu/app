@extends('layouts.be')
@section('content')

    <div class="main-content">
        <div class="row">
            <div class="col-lg-12">
                @include('admin.user.component.notifikasi')
                <div class="card border-top-0">
                    <form action="{{ route('admin.categorypackage.update', $categoryPackage->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="card-body personal-info">
                            <div class="mb-4 d-flex align-items-center justify-content-between">
                                <h5 class="fw-bold mb-0 me-4">
                                    <span class="d-block mb-2">Edit Category Package:</span>
                                    <span class="fs-12 fw-normal text-muted text-truncate-1-line">
                                        Perbarui informasi nama dan status kategori paket.
                                    </span>
                                </h5>
                                <button type="submit" class="btn btn-sm btn-light-brand">Update</button>
                            </div>

                            {{-- Name Field --}}
                            <div class="row mb-4 align-items-center">
                                <div class="col-lg-4">
                                    <label for="nameInput" class="fw-semibold">Name:</label>
                                </div>
                                <div class="col-lg-8">
                                    <div class="input-group">
                                        <div class="input-group-text"><i class="feather-folder"></i></div>
                                        <input type="text" 
                                               name="name" 
                                               id="nameInput" 
                                               class="form-control @error('name') is-invalid @enderror" 
                                               placeholder="Nama Kategori" 
                                               value="{{ old('name', $categoryPackage->name) }}" 
                                               required>
                                    </div>
                                    @error('name')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Status Field --}}
                            <div class="row mb-4 align-items-center">
                                <div class="col-lg-4">
                                    <label for="statusSelect" class="fw-semibold">Status:</label>
                                </div>
                                <div class="col-lg-8">
                                    <div class="input-group">
                                        <div class="input-group-text"><i class="feather-flag"></i></div>
                                        <select name="status" 
                                                id="statusSelect" 
                                                class="form-control @error('status') is-invalid @enderror" 
                                                required>
                                            <option value="">-- Pilih Status --</option>
                                            <option value="active" {{ old('status', $categoryPackage->status) == 'active' ? 'selected' : '' }}>Active</option>
                                            <option value="inactive" {{ old('status', $categoryPackage->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                            <option value="declined" {{ old('status', $categoryPackage->status) == 'declined' ? 'selected' : '' }}>Declined</option>
                                        </select>
                                    </div>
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
