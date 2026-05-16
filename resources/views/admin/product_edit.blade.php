<x-app-layout>

    <div class="container mt-5">

        <h1>Edit Product</h1>

        <form action="{{ route('admin.products.update', $product->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <input type="text"
                   name="kode_barang"
                   value="{{ $product->kode_barang }}"
                   class="form-control mb-3">

            <input type="text"
                   name="nama_barang"
                   value="{{ $product->nama_barang }}"
                   class="form-control mb-3">

            <input type="text"
                   name="satuan"
                   value="{{ $product->satuan }}"
                   class="form-control mb-3">

            <input type="number"
                   name="harga"
                   value="{{ $product->harga }}"
                   class="form-control mb-3">

            <button class="btn btn-primary">
                Update
            </button>

        </form>

    </div>

</x-app-layout>
