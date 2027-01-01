<div>
    @if ($profile?->avatar)
        <img src="{{ asset('storage/'.$profile->avatar) }}" alt="Foto profil" class="mb-3 h-20 w-20 rounded-full object-cover">
    @endif
    <x-input-label for="avatar" value="Foto profil (JPG, PNG, atau WebP, maks. 2 MB)" />
    <input id="avatar" name="avatar" type="file" accept="image/jpeg,image/png,image/webp" class="mt-1 w-full">
    <x-input-error :messages="$errors->get('avatar')" class="mt-2" />
</div>