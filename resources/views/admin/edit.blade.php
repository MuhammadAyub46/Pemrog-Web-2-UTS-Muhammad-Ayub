<x-app-layout>

    <x-navadmin />

    <div class="container mt-5">

        <h1>Edit User</h1>

        <form action="{{ route('admin.users.update', $user->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">

                <label>Nama</label>

                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ $user->name }}">

            </div>

            <div class="mb-3">

                <label>Email</label>

                <input type="email"
                       name="email"
                       class="form-control"
                       value="{{ $user->email }}">

            </div>

            <button type="submit"
                    class="btn btn-primary">

                Update

            </button>

        </form>

    </div>

</x-app-layout>
