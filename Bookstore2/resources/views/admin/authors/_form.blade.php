{{-- resources/views/admin/authors/_form.blade.php --}}

{{-- Jika $author ada, berarti form untuk update, else create --}}
<form 
    action="{{ isset($author) ? route('admin.authors.update', $author->id) : route('admin.authors.store') }}" 
    method="POST"
    class="space-y-6"
>
    @csrf
    @if(isset($author))
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        {{-- Nama --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
            <input 
                type="text" 
                name="name" 
                placeholder="Nama penulis..."
                value="{{ old('name', $author->name ?? '') }}"
                class="w-full border border-gray-300 rounded-lg shadow-sm px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500"
                required>
            @error('name')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Email --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input 
                type="email" 
                name="email" 
                placeholder="Email penulis..."
                value="{{ old('email', $author->email ?? '') }}"
                class="w-full border border-gray-300 rounded-lg shadow-sm px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500"
                required>
            @error('email')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Tanggal Lahir --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir</label>
            <input 
                type="date" 
                name="birthdate"
                value="{{ old('birthdate', $author->birthdate ?? '') }}"
                class="w-full border border-gray-300 rounded-lg shadow-sm px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
            @error('birthdate')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Kebangsaan --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Kebangsaan</label>
            <input 
                type="text" 
                name="nationality" 
                placeholder="Contoh: Indonesia"
                value="{{ old('nationality', $author->nationality ?? '') }}"
                class="w-full border border-gray-300 rounded-lg shadow-sm px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
            @error('nationality')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Website --}}
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Website (Opsional)</label>
            <input 
                type="url" 
                name="website" 
                placeholder="https://contoh.com"
                value="{{ old('website', $author->website ?? '') }}"
                class="w-full border border-gray-300 rounded-lg shadow-sm px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
            @error('website')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Biografi --}}
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Biografi Singkat</label>
            <textarea 
                name="bio" 
                rows="3" 
                placeholder="Tuliskan sedikit tentang penulis..."
                class="w-full border border-gray-300 rounded-lg shadow-sm px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('bio', $author->bio ?? '') }}</textarea>
            @error('bio')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- Tombol Simpan --}}
    <div class="flex justify-end mt-6">
        <button 
            type="submit"
            class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-2 rounded-lg shadow-md transition-all">
            💾 Simpan Penulis
        </button>
    </div>
</form>
