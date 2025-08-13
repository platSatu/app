@extends('layouts.be')
@section('content')
    <div class="main-content">
        <div class="row">
            <div class="col-lg-12">
                <div class="card border-top-0">
                    <form action="{{ route('admin.roles.update', $role->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="card-body personal-info">
                            <div class="mb-4 d-flex align-items-center justify-content-between">
                                <h5 class="fw-bold mb-0 me-4">
                                    <span class="d-block mb-2">Edit Role</span>
                                    <span class="fs-12 fw-normal text-muted text-truncate-1-line">
                                        Update role information and status
                                    </span>
                                </h5>
                                <button type="submit" class="btn btn-sm btn-light-brand">Update Role</button>
                            </div>

                            <div class="row mb-4 align-items-center">
                                <div class="col-lg-4">
                                    <label for="roleNameInput" class="fw-semibold">Role Name:</label>
                                </div>
                                <div class="col-lg-8">
                                    <div class="input-group">
                                        <div class="input-group-text"><i class="feather-user-check"></i></div>
                                        <input type="text" name="name" id="roleNameInput"
                                            class="form-control @error('name') is-invalid @enderror" placeholder="Role name"
                                            value="{{ old('name', $role->name) }}" required>
                                    </div>
                                    @error('name')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-4 align-items-center">
                                <div class="col-lg-4">
                                    <label for="statusActive" class="fw-semibold">Status:</label>
                                </div>
                                <div class="col-lg-8">
                                    <div class="form-check form-switch">
                                        <input type="checkbox" class="form-check-input" id="statusActive" name="status"
                                            value="1"
                                            {{ old('status', $role->status) == 1 ? 'checked' : '' }}>
                                        <label class="form-check-label" for="statusActive">Active</label>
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
