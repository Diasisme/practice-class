<h1>Daftar Produk</h1>

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<nav>
    @auth
        <span>Halo, {{ auth()->user()->name }}</span>

        <form method="POST" action="/logout" style="display: inline">
            @csrf
            <button type="submit">Logout</button>
        </form>
    @endauth

    @guest
        <a href="/login">Login</a>
        <a href="/register">Daftar</a>
    @endguest
</nav>

<a href="{{ route('products.create') }}">Tambah Produk</a>

<table border="1">
    <thead>
        <tr>
            <th>Nama Produk</th>
            <th>Deskripsi</th>
            <th>Harga</th>
            <th>Jumlah</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($products as $product)
            <tr>
                <td>{{ $product->product_name }}</td>
                <td>{{ $product->product_description }}</td>
                <td>{{ $product->price }}</td>
                <td>{{ $product->quantity }}</td>
                <td>
                    <a href="{{ route('products.edit', $product->id) }}">Edit</a>
                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>