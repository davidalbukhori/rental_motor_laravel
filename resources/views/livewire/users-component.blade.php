<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-sm-12 @if ($addPage) col-xl-8 @else col-xl-12 @endif">
            <div class="bg-light rounded h-100 p-4 shadow-sm">
                @if (session()->has('success'))
                    <div class="alert alert-success" role="alert">
                        {{ session('success') }}
                    </div>
                @endif
                <h6 class="mb-4">Data Users</h6>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">No</th>
                                <th scope="col">Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Role</th>
                                <th>
                                    Proses
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($user as $data)
                                <tr>
                                    <th scope="row">{{ $loop->iteration }}</th>
                                    <td>{{ $data->name }}</td>
                                    <td>{{ $data->email }}</td>
                                    <td>{{ $data->role }}</td>
                                    <td>
                                        <button class="btn btn-info"
                                            wire:click="edit({{ $data->id }})">Edit</button>
                                        <button
                                            class="btn btn-danger"wire:click="destroy({{ $data->id }})">Delete</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if (!$addPage)
                    {{ $user->links() }}
                    <button wire:click="create" class="btn btn-primary mt-3">Tambah</button>
                @endif
            </div>
        </div>

        @if ($addPage)
            <div class="col-sm-12 col-xl-4">
                <div class="bg-light rounded h-100 p-4 shadow-sm border-start border-primary border-4">
                    @include('users.create')
                </div>
            </div>
        @endif
        @if ($editPage)
            @include('users.edit')
        @endif
    </div>
</div>
