<x-app-layout>
    <h1 class="text-2xl font-extrabold">Pengaturan akun</h1>

    <div class="mt-6 max-w-xl space-y-4">
        @foreach (['update-profile-information-form', 'update-password-form', 'delete-user-form'] as $bagian)
            <div class="rounded-xl border border-garis bg-white p-5">
                @include('profile.partials.'.$bagian)
            </div>
        @endforeach
    </div>
</x-app-layout>