{{-- resources/views/admin/books/_form.blade.php --}}

<form 
    action="{{ isset($book) ? route('admin.books.update', $book->id) : route('admin.books.store') }}" 
    method="POST"
    class="space-y-6"
    enctype="multipart/form-data"
>
    @csrf
    @if(isset($book))
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        {{-- Judul --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Judul Buku</label>
            <input type="text" name="title" placeholder="Judul buku..."
                value="{{ old('title', $book->title ?? '') }}"
                class="w-full border border-gray-300 rounded-lg shadow-sm px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500"
                required>
            @error('title') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Penulis --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Penulis</label>
            <select name="author_id" class="w-full border border-gray-300 rounded-lg shadow-sm px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                <option value="">Pilih Penulis</option>
                @foreach ($authors as $author)
                    <option value="{{ $author->id }}" {{ (old('author_id', $book->author_id ?? '') == $author->id) ? 'selected' : '' }}>
                        {{ $author->name }}
                    </option>
                @endforeach
            </select>
            @error('author_id') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Genre --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Genre</label>
            <select name="genre_id" class="w-full border border-gray-300 rounded-lg shadow-sm px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                <option value="">Pilih Genre</option>
                @foreach ($genres as $genre)
                    <option value="{{ $genre->id }}" {{ (old('genre_id', $book->genre_id ?? '') == $genre->id) ? 'selected' : '' }}>
                        {{ $genre->name }}
                    </option>
                @endforeach
            </select>
            @error('genre_id') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Penerbit --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Penerbit</label>
            <input type="text" name="publisher" placeholder="Nama penerbit..."
                value="{{ old('publisher', $book->publisher ?? '') }}"
                class="w-full border border-gray-300 rounded-lg shadow-sm px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
            @error('publisher') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Tahun Terbit --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tahun Terbit</label>
            <input type="number" name="year" placeholder="Tahun terbit..."
                value="{{ old('year', $book->year ?? '') }}"
                class="w-full border border-gray-300 rounded-lg shadow-sm px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
            @error('year') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Harga --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Harga</label>
            <input type="number" name="price" placeholder="Harga buku..."
                value="{{ old('price', $book->price ?? '') }}"
                class="w-full border border-gray-300 rounded-lg shadow-sm px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500"
                required>
            @error('price') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Jenis Buku --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Buku</label>
            <select name="comic_type" class="w-full border border-gray-300 rounded-lg shadow-sm px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                <option value="bebas" {{ (old('comic_type', $book->comic_type ?? '') == 'bebas') ? 'selected' : '' }}>Bebas</option>
                <option value="selain_komik" {{ (old('comic_type', $book->comic_type ?? '') == 'selain_komik') ? 'selected' : '' }}>Selain Komik</option>
                <option value="komik" {{ (old('comic_type', $book->comic_type ?? '') == 'komik') ? 'selected' : '' }}>Komik</option>
            </select>
            @error('comic_type') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Cover Image --}}
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Cover Buku</label>
            <input type="file" name="cover_image"
                class="w-full border border-gray-300 rounded-lg shadow-sm px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
            @if(isset($book) && $book->cover_image)
                <img src="{{ $book->cover_image }}" alt="{{ $book->title }}" class="h-24 mt-2 rounded">
            @endif
            @error('cover_image') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Ringkasan --}}
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Ringkasan</label>
            <textarea name="summary" rows="3" placeholder="Tuliskan ringkasan buku..."
                class="w-full border border-gray-300 rounded-lg shadow-sm px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('summary', $book->summary ?? '') }}</textarea>
            @error('summary') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    {{-- Tombol Simpan --}}
    <div class="flex justify-end mt-6">
        <button type="submit"
            class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-2 rounded-lg shadow-md transition-all">
            💾 Simpan Buku
        </button>
    </div>
</form>
