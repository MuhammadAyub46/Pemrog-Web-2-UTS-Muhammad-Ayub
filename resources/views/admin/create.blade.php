<x-app-layout>

    <div class="container mt-4">

        <h1>Tambah User</h1>

        <form action="/admin/users" method="POST">

            @csrf

            <div class="mb-3">
                <label>Nama</label>

                <input type="text"
                       name="name"
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>Email</label>

                <input type="email"
                       name="email"
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>Password</label>

                <input type="password"
                       name="password"
                       class="form-control">
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan
            </button>

        </form>

    </div>

</x-app-layout>
