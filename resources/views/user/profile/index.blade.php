@extends('layouts.be')
@section('content')

<div class="main-content">
    <div class="row">
        <div class="col-lg-12">
           

            <div class="card border-top-0">
                <div class="card-body personal-info">
                    <div class="mb-4 d-flex align-items-center justify-content-between">
                        <h5 class="fw-bold mb-0 me-4">
                            <span class="d-block mb-2">Profil Saya</span>
                            <span class="fs-12 fw-normal text-muted text-truncate-1-line">
                                Informasi lengkap profil Anda.
                            </span>
                        </h5>
                        @if ($profile)
                            <a href="{{ route('dashboard.user_profiles.edit') }}" class="btn btn-sm btn-light-brand">Edit Profile</a>
                        @else
                            <a href="{{ route('dashboard.user_profiles.create') }}" class="btn btn-sm btn-light-brand">Buat Profile</a>
                        @endif
                    </div>

                    @if ($profile)
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <th>Address</th>
                                <td>{{ $profile->address ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Handphone</th>
                                <td>{{ $profile->handphone ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Gender</th>
                                <td>{{ ucfirst($profile->gender) ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>{{ ucfirst($profile->status) ?? '-' }}</td>
                            </tr>
                        </tbody>
                    </table>
                    @else
                        <div class="alert alert-info">
                            Anda belum memiliki profil. Silakan buat profil Anda.
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>

@endsection
