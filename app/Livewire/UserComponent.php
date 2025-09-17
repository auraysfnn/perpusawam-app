<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Hash;

class UserComponent extends Component
{
    use WithPagination, WithoutUrlPagination;
    protected $paginationTheme = 'bootstrap';
    public $nama, $email, $password, $id, $cari = '';

    public function render()
    {
        $layout['title'] = "Kelola User";
        if ($this->cari != "") {
            $data['user'] = User::where('nama', 'like', '%' . $this->cari . '%')
                ->orWhere('email', 'like', '%' . $this->cari . '%')
                ->paginate(10);
        } else {
            $data['user'] = User::paginate(10);
        }

        return view('livewire.user-component', $data)->layoutData($layout);
    }

    public function store()
    {
        $this->validate([
            'nama' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required'
        ], [
            'nama.required' => 'Nama Tidak Boleh Kosong!',
            'email.required' => 'Email Tidak Boleh Kosong!',
            'email.email' => 'Format Email Salah!',
            'email.unique' => 'Email sudah digunakan!',
            'password.required' => 'Password Tidak Boleh Kosong!'
        ]);
        User::create([
            'nama' => $this->nama,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'jenis' => 'member'
        ]);
        session()->flash('success', 'User berhasil dibuat sebagai member!');
        $this->reset();
    }

    public function edit($id)
    {
        $user = User::find($id);
        if ($user) {
            $this->id = $user->id;
            $this->nama = $user->nama;
            $this->email = $user->email;
        }
    }

    public function update()
    {
        $user = User::find($this->id);
        if ($user && $user->jenis === 'admin') {
            session()->flash('error', 'Data Admin tidak dapat diubah!');
            $this->reset();
            return;
        }

        if ($user) {
            $updateData = [
                'nama' => $this->nama,
                'email' => $this->email,
            ];
            if ($this->password) {
                $updateData['password'] = Hash::make($this->password);
            }
            $user->update($updateData);
            session()->flash('success', 'Berhasil Ubah!');
            $this->reset();
        }
    }

    public function confirm($id)
    {
        $this->id = $id;
    }

    public function destroy()
    {
        $user = User::find($this->id);
        if ($user && $user->jenis === 'admin') {
            session()->flash('error', 'Admin tidak dapat dihapus!');
            $this->reset();
            return;
        }

        if ($user) {
            $user->delete();
            session()->flash('success', 'Berhasil Hapus!');
            $this->reset();
        }
    }
}