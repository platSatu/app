@extends('layouts.be')
@section('content')

<div class="main-content">
    <div class="row">
        <div class="col-lg-12">
            {{-- Notifikasi sukses dan error --}}
            

            <div class="card border-top-0">
                {{-- Form create/update profile --}}
                <form action="{{ isset($profile) ? route('dashboard.user_profiles.update') : route('dashboard.user_profiles.store') }}" method="POST">
                    @csrf
                    @if(isset($profile))
                        @method('PUT')
                    @endif
                    <div class="card-body personal-info">
                        <div class="mb-4 d-flex align-items-center justify-content-between">
                            <h5 class="fw-bold mb-0 me-4">
                                <span class="d-block mb-2">{{ isset($profile) ? 'Edit Profile' : 'Create Profile' }}</span>
                                <span class="fs-12 fw-normal text-muted text-truncate-1-line">
                                    Masukkan informasi profil lengkap Anda.
                                </span>
                            </h5>
                            <button type="submit" class="btn btn-sm btn-light-brand">
                                {{ isset($profile) ? 'Update Profile' : 'Save Profile' }}
                            </button>
                        </div>

                        {{-- Address --}}
                        <div class="row mb-4 align-items-center">
                            <div class="col-lg-4">
                                <label for="addressInput" class="fw-semibold">Address:</label>
                            </div>
                            <div class="col-lg-8">
                                <input type="text"
                                       name="address"
                                       id="addressInput"
                                       class="form-control @error('address') is-invalid @enderror"
                                       placeholder="Alamat lengkap"
                                       value="{{ old('address', $profile->address ?? '') }}">
                                @error('address')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Handphone --}}
                        <div class="row mb-4 align-items-center">
                            <div class="col-lg-4">
                                <label for="handphoneInput" class="fw-semibold">Handphone:</label>
                            </div>
                            <div class="col-lg-8">
                                <input type="text"
                                       name="handphone"
                                       id="handphoneInput"
                                       class="form-control @error('handphone') is-invalid @enderror"
                                       placeholder="Nomor handphone"
                                       value="{{ old('handphone', $profile->handphone ?? '') }}">
                                @error('handphone')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Gender --}}
                        <div class="row mb-4 align-items-center">
                            <div class="col-lg-4">
                                <label for="genderSelect" class="fw-semibold">Gender:</label>
                            </div>
                            <div class="col-lg-8">
                                <select name="gender"
                                        id="genderSelect"
                                        class="form-control @error('gender') is-invalid @enderror">
                                    <option value="">-- Pilih Gender --</option>
                                    <option value="male" {{ old('gender', $profile->gender ?? '') == 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ old('gender', $profile->gender ?? '') == 'female' ? 'selected' : '' }}>Female</option>
                                    <option value="other" {{ old('gender', $profile->gender ?? '') == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('gender')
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
                                <select name="status"
                                        id="statusSelect"
                                        class="form-control @error('status') is-invalid @enderror">
                                    <option value="">-- Pilih Status --</option>
                                    <option value="active" {{ old('status', $profile->status ?? '') == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status', $profile->status ?? '') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    <option value="pending" {{ old('status', $profile->status ?? '') == 'pending' ? 'selected' : '' }}>Pending</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Profile ID (hidden or readonly if needed) --}}
                        <input type="hidden" name="profile_id" value="{{ old('profile_id', $profile->profile_id ?? '') }}">

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
