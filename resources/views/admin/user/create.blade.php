@extends('layouts.be')
@section('content')
    @include('admin.user.component.create')

    <div class="main-content">
        <div class="row">
            <div class="col-lg-12">
                <div class="card border-top-0">
                    <form action="{{ route('admin.users.store') }}" method="POST">
                        @csrf
                        <div class="card-body personal-info">
                            <div class="mb-4 d-flex align-items-center justify-content-between">
                                <h5 class="fw-bold mb-0 me-4">
                                    <span class="d-block mb-2">User Information:</span>
                                    <span class="fs-12 fw-normal text-muted text-truncate-1-line">
                                        Following information is publicly displayed, be careful!
                                    </span>
                                </h5>
                                <button type="submit" class="btn btn-sm btn-light-brand">Tambah Data</button>
                            </div>

                            <div class="row mb-4 align-items-center">
                                <div class="col-lg-4">
                                    <label for="nameInput" class="fw-semibold">Name:</label>
                                </div>
                                <div class="col-lg-8">
                                    <div class="input-group">
                                        <div class="input-group-text"><i class="feather-user"></i></div>
                                        <input type="text" 
                                               name="name" 
                                               id="nameInput" 
                                               class="form-control @error('name') is-invalid @enderror" 
                                               placeholder="Name" 
                                               value="{{ old('name') }}" 
                                               required>
                                    </div>
                                    @error('name')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-4 align-items-center">
                                <div class="col-lg-4">
                                    <label for="emailInput" class="fw-semibold">Email:</label>
                                </div>
                                <div class="col-lg-8">
                                    <div class="input-group">
                                        <div class="input-group-text"><i class="feather-mail"></i></div>
                                        <input type="email" 
                                               name="email" 
                                               id="emailInput" 
                                               class="form-control @error('email') is-invalid @enderror" 
                                               placeholder="Email" 
                                               value="{{ old('email') }}" 
                                               required>
                                    </div>
                                    @error('email')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-4 d-flex align-items-center justify-content-between">
                                <h5 class="fw-bold mb-0 me-4">
                                    <span class="d-block mb-2">Password Information:</span>
                                    <span class="fs-12 fw-normal text-muted text-truncate-1-line">
                                        You can only change your password twice within 24 hours!
                                    </span>
                                </h5>
                            </div>

                            <div class="row mb-4 align-items-center">
                                <div class="col-lg-4">
                                    <label for="passwordInput" class="fw-semibold">Password:</label>
                                </div>
                                <div class="col-lg-8">
                                    <div class="input-group">
                                        <div class="input-group-text"><i class="feather-key"></i></div>
                                        <input type="password" 
                                               name="password" 
                                               id="passwordInput" 
                                               class="form-control @error('password') is-invalid @enderror" 
                                               placeholder="Password" 
                                               required>
                                    </div>
                                    @error('password')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-4 align-items-center">
                                <div class="col-lg-4">
                                    <label for="passwordConfirmInput" class="fw-semibold">Password Confirm:</label>
                                </div>
                                <div class="col-lg-8">
                                    <div class="input-group">
                                        <div class="input-group-text"><i class="feather-key"></i></div>
                                        <input type="password" 
                                               name="password_confirmation" 
                                               id="passwordConfirmInput" 
                                               class="form-control" 
                                               placeholder="Confirm Password" 
                                               required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
