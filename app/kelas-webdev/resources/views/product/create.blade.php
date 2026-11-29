<h1>Tambah Produk</h1>

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method='POST' action='/products'>
    @csrf
    <input name='product_name' value="{{ old('product_name') }}" placeholder='Nama produk'>
    <textarea name='product_description' placeholder='Deskripsi'>{{ old('product_description') }}</textarea>
    <input name='price' value="{{ old('price') }}" placeholder='Harga'>
    <input name='quantity' value="{{ old('quantity') }}" placeholder='Jumlah'>
    <label>
        <input type='checkbox' name='is_active' value='1' @checked(old('is_active'))> Aktif
    </label>
    <button>Simpan</button>
</form>