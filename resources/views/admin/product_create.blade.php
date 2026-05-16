<x-app-layout>

    <div class="container mt-5">

        <h1>Add Product</h1>

        <form action="{{ route('admin.products.store') }}"
              method="POST">

            @csrf

            <input type="text"
                   name="kode_barang"
                   placeholder="Kode Barang"
                   class="form-control mb-3">

            <input type="text"
                   name="nama_barang"
                   placeholder="Nama Barang"
                   class="form-control mb-3">

            <input type="text"
                   name="satuan"
                   placeholder="Satuan"
                   class="form-control mb-3">

            <input type="number"
                   name="harga"
                   placeholder="Harga"
                   class="form-control mb-3">

            <button class="btn btn-primary">
                Simpan
            </button>

        </form>

    </div>

</x-app-layout>
