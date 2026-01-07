<?php

namespace App\Livewire;

use App\Models\Motor;
use App\Models\Transaksi;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class TransaksiComponent extends Component
{
    use WithPagination, WithoutUrlPagination;
    public $addPage,
        $lihatPage = false;
    public $nama, $ponsel, $alamat, $lama, $tanggal, $motor_id, $harga, $total;
    public function render()
    {
        $data['motor'] = Motor::paginate(5);
        return view('livewire.transaksi-component', $data);
    }
    public function create($id, $harga)
    {
        $this->motor_id = $id;
        $this->harga = $harga;
        $this->addPage = true;
    }
    public function hitung()
    {
        if ($this->lama && $this->harga) {
            $this->total = (int) $this->lama * (int) $this->harga;
        } else {
            $this->total = 0;
        }
    }
    public function store()
    {
        $this->validate(
            [
                'nama' => 'required',
                'ponsel' => 'required',
                'alamat' => 'required',
                'lama' => 'required',
                'tanggal' => 'required',
            ],
            [
                'nama.required' => 'Nama tidak boleh kosong!',
                'ponsel.required' => 'Nomor ponsel tidak boleh kosong!',
                'alamat.required' => 'Alamat tidak boleh kosong!',
                'lama.required' => 'Lama pesan tidak boleh kosong!',
                'tanggal.required' => 'Tanggal pesan tidak boleh kosong!',
            ],
        );
        $cari = Transaksi::where('motor_id', $this->motor_id)
            ->where('tgl_pesan', $this->tanggal)
            ->where('status', '!=', 'SELESAI')->count(); 

        if ($cari ==1) {
            session()->flash('error', 'Motor Sudah ada yang memesan !');
        } else {
            Transaksi::create([
                'user_id' => auth()->user()->id, 
                'motor_id' => $this->motor_id,
                'nama' => $this->nama,
                'ponsel' => $this->ponsel,
                'alamat' => $this->alamat,
                'tgl_pesan' => $this->tanggal,
                'total' => $this->total,
                'lama' => (string)$this->lama,
                'status' => 'WAIT',
            ]);
            session()->flash('success', 'Transaksi Berhasil di Simpan!');
        }
        $this->dispatch('lihat-transaksi');
        $this->reset();
    }
    public function lihat()
    {
        $this->dataTransaksi['transaksi'] = Transaksi::paginate(10);
        $this->lihatPage = true;
    }
}
