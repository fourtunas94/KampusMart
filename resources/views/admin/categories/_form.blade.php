@if($errors->any())
    <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
        <ul class="list-disc space-y-1 pl-5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ isset($category) ? route('admin.categories.update', $category) : route('admin.categories.store') }}" class="space-y-5">
    @csrf
    @isset($category)
        @method('PUT')
    @endisset

    <div>
        <label for="nama" class="mb-1.5 block text-sm font-semibold text-gray-700">Nama kategori</label>
        <input id="nama" name="nama" type="text" maxlength="100" required value="{{ old('nama', $category->nama ?? '') }}" class="w-full rounded-xl border border-gray-300 px-4 py-2.5 focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
        @error('nama')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="parent_id" class="mb-1.5 block text-sm font-semibold text-gray-700">Induk kategori</label>
        @if(isset($category) && $category->children_count > 0)
            <input type="hidden" name="parent_id" value="">
            <input type="text" value="Kategori utama (memiliki subkategori)" disabled class="w-full rounded-xl border border-gray-200 bg-gray-100 px-4 py-2.5 text-gray-500">
        @else
            <select id="parent_id" name="parent_id" class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2.5 focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                <option value="">Kategori utama</option>
                @foreach($parents as $parent)
                    <option value="{{ $parent->id }}" @selected((string) old('parent_id', $category->parent_id ?? '') === (string) $parent->id)>
                        {{ $parent->nama }}
                    </option>
                @endforeach
            </select>
        @endif
        <p class="mt-1.5 text-xs text-gray-500">Pilih kategori utama untuk membuat subkategori, atau biarkan kosong untuk kategori utama.</p>
        @error('parent_id')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-wrap gap-3 pt-2">
        <button type="submit" class="rounded-lg bg-sky-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-sky-700">
            {{ isset($category) ? 'Simpan Perubahan' : 'Simpan Kategori' }}
        </button>
        <a href="{{ route('admin.categories.index') }}" class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">
            Batal
        </a>
    </div>
</form>
