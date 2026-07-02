<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-6 sm:p-8 rounded-2xl shadow-xl" style="background: rgba(45,27,105,0.45); backdrop-filter: blur(16px); border: 1px solid rgba(139,92,246,0.35);">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-6 sm:p-8 rounded-2xl shadow-xl" style="background: rgba(45,27,105,0.45); backdrop-filter: blur(16px); border: 1px solid rgba(139,92,246,0.35);">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-6 sm:p-8 rounded-2xl shadow-xl" style="background: rgba(120,20,20,0.3); backdrop-filter: blur(16px); border: 1px solid rgba(239,68,68,0.3);">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
