<tr class="hover:bg-sky-50/50">
    <td class="px-5 py-4 font-medium text-gray-900">
        @if($isSubcategory)
            <span class="mr-2 text-sky-500">↳</span>{{ $category->nama }}
        @else
            {{ $category->nama }}
        @endif
    </td>
    <td class="px-5 py-4 text-gray-600">
        {{ $isSubcategory ? 'Subkategori dari ' . $category->parent->nama : 'Kategori utama' }}
    </td>
    <td class="px-5 py-4 text-gray-600">{{ $category->products_count }}</td>
    <td class="px-5 py-4 text-right">
        <div class="inline-flex items-center gap-2">
            <a href="{{ route('admin.categories.edit', $category) }}" class="rounded-lg border border-sky-200 px-3 py-1.5 text-xs font-semibold text-sky-700 hover:bg-sky-50">
                Ubah
            </a>
            @if($category->products_count > 0 || $category->children_count > 0)
                <button type="button" disabled title="Kategori masih memiliki produk atau subkategori" class="cursor-not-allowed rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-400">
                    Hapus
                </button>
            @else
                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50">
                        Hapus
                    </button>
                </form>
            @endif
        </div>
    </td>
</tr>
