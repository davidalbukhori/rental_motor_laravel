<?php

namespace App\Livewire;

use App\Models\Motor;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class MotorComponent extends Component
{
    use WithPagination, WithoutUrlPagination, WithFileUploads;

    protected $paginationTheme = 'bootstrap';

    public $addPage = false;
    public $editPage = false;

    public $nopolisi, $merk, $jenis, $kapasitas, $harga, $foto, $id, $foto_lama;

    public function render()
    {
        $data['motor'] = Motor::paginate(10);
        return view('livewire.motor-component', $data);
    }

    public function create()
    {
        $this->addPage = true;
    }

    public function store()
    {
        $this->validate([
            'nopolisi' => 'required',
            'merk' => 'required',
            'jenis' => 'required',
            'harga' => 'required',
            'foto' => 'required|image'
        ], [
            'nopolisi.required' => 'Nomor Polisi tidak boleh kosong!',
            'merk.required' => 'Merk tidak boleh kosong!',
            'jenis.required' => 'Jenis Motor tidak boleh kosong!',
            'harga.required' => 'Harga tidak boleh kosong!',
            'foto.required' => 'Foto tidak boleh kosong!',
            'foto.image' => "Foto dalam format image!"
        ]);


        $namaFoto = $this->foto->hashName();
        $this->foto->storeAs('motor', $namaFoto, 'public');

        Motor::create([
            'user_id' => auth()->user()->id,
            'nopolisi' => $this->nopolisi,
            'merk' => $this->merk,
            'jenis' => $this->jenis,
            'harga' => $this->harga,
            'foto' => $namaFoto
        ]);

        session()->flash('success', 'Berhasil Simpan Data!');
        $this->reset();
    }

    public function edit($id)
    {
        $this->editPage = true;
        $this->id = $id;
        $motor = Motor::find($id);

        if ($motor) {
            $this->nopolisi = $motor->nopolisi;
            $this->merk = $motor->merk;
            $this->jenis = $motor->jenis;
            $this->harga = $motor->harga;
            $this->foto_lama = $motor->foto;
        }
    }


    public function update()
    {
        $motor = Motor::find($this->id);

        if ($this->foto) {

            $oldPath = public_path('storage/motor/' . $motor->foto);
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
            $namaFoto = $this->foto->hashName();
            $this->foto->storeAs('motor', $namaFoto, 'public');
        } else {

            $namaFoto = $motor->foto;
        }

        $motor->update([
            'nopolisi' => $this->nopolisi,
            'merk' => $this->merk,
            'jenis' => $this->jenis,
            'harga' => $this->harga,
            'foto' => $namaFoto
        ]);

        session()->flash('success', 'Berhasil Update Data!');
        $this->reset();
    }

    public function destroy($id)
    {
        $motor = Motor::find($id);

        if ($motor) {
            $path = public_path('storage/motor/' . $motor->foto);

            if ($motor->foto && file_exists($path)) {
                unlink($path);
            }

            $motor->delete();
            session()->flash('success', 'Berhasil Hapus!');
        }

        $this->reset();
    }
}
