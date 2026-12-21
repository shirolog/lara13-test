@extends('layouts.sns')

@section('title', 'プロフィール')

@section('content')
    <h2 class="mb-4">プロフィール</h2>

    <div class="card mb-4">
        <div class="card-body">
            @include('profile.partials.update-profile-information-form')
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            @include('profile.partials.update-password-form')
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
@endsection
