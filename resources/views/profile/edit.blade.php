@extends('layouts.app')

@section('title', 'Profile')

@section('content')
<div class="mb-4">
    <h5 class="fw-bold text-dark mb-0">Profile Settings ⚙️</h5>
    <p class="text-muted mb-0">Update your account's profile information and email address.</p>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card-custom h-100">
            <div class="card-header">
                <i class="bi bi-person me-2"></i> Profile Information
            </div>
            <div class="card-body p-4">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card-custom h-100">
            <div class="card-header">
                <i class="bi bi-shield-lock me-2"></i> Update Password
            </div>
            <div class="card-body p-4">
                @include('profile.partials.update-password-form')
            </div>
        </div>
    </div>

    <div class="col-lg-12">
        <div class="card-custom border-danger">
            <div class="card-header bg-danger text-white">
                <i class="bi bi-exclamation-triangle me-2"></i> Delete Account
            </div>
            <div class="card-body p-4">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</div>
@endsection
