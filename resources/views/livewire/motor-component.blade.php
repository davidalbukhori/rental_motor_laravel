<div>
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-xl-12">
                <div class="bg-light rounded p-4">
                    @if (session()->has('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif
                    <h6 class="mb-4">Data Motor</h6>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">No</th>
                                    <th scope="col">No Polisi</th>
                                    <th scope="col">Merk</th>
                                    <th scope="col">Jenis</th>
                                    <th>Harga</th>
                                    <th>foto</th>
                                    <th>
                                        Proses
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($motor as $data)
                                    <tr>
                                        <th scope="row">{{ $loop->iteration }}</th>
                                        <td>{{ $data->nopolisi }}</td>
                                        <td>{{ $data->merk }}</td>
                                        <td>{{ $data->jenis }}</td>
                                        <td>@rupiah($data->harga)</td>
                                        <td>
                                            <img src="{{ asset('storage/motor/' . $data->foto) }}"style="width: 150px;"
                                                alt="{{ $data->merk }}">
                                        </td>
                                        <td>
                                            <button class="btn btn-info"
                                                wire:click="edit({{ $data->id }})">Edit</button>
                                            <button
                                                class="btn btn-danger"wire:click="destroy({{ $data->id }})">Delete</button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6">Data Motor Belum Ada!</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        {{ $motor->links() }}
                        <button wire:click="create{{$data->motor_id}}" class="btn btn-primary mt-3">Tambah</button>

                    </div>
                </div>

                @if ($addPage)
                    @include('motor.create')
                @endif
            </div>
        </div>
        @if ($editPage)
            @include('motor.edit')
        @endif
    </div>
</div>
