@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto space-y-6">

        <!-- Update Profile Information -->
        <div class="p-6 sm:p-8 bg-pink-100/90 text-pink-900 backdrop-blur-md shadow-lg sm:rounded-2xl border border-pink-300">
            <h2 class="text-xl font-bold mb-4">Update Profile</h2>
            @include('profile.partials.update-profile-information-form')
        </div>

        <!-- Update Password -->
        <div class="p-6 sm:p-8 bg-pink-200/90 text-pink-900 backdrop-blur-md shadow-lg sm:rounded-2xl border border-pink-300">
            <h2 class="text-xl font-bold mb-4">Update Password</h2>
            @include('profile.partials.update-password-form')
        </div>

        <!-- Delete Account -->
        <div class="p-6 sm:p-8 bg-pink-500/80 text-white backdrop-blur-md shadow-lg sm:rounded-2xl border border-pink-600">
            <h2 class="text-xl font-bold mb-4">Delete Account</h2>
            @include('profile.partials.delete-user-form')
        </div>

    </div>
</div>
@endsection
