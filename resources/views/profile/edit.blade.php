    <x-app-layout>
    <x-slot name="header"><h1 class="text-xl font-bold">Akun Admin</h1></x-slot>

    <div class="max-w-2xl space-y-6">
        <div class="rounded-2xl bg-white p-6 shadow-sm sm:p-8">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="rounded-2xl bg-white p-6 shadow-sm sm:p-8">
            @include('profile.partials.update-password-form')
        </div>
    </div>
</x-app-layout>