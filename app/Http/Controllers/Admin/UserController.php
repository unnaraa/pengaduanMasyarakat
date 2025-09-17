<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function dataUser(){
    $user = User::all(); //compact berfungsi untuk menggotong variabel ke dalam index atau view nya. Buat nambahin data dari dt base
    return view('Admin.dataUser.index',compact('user'));//user yang di dalam compact itu naman dari variabel
    }
    public function dashboard(){
    return view('template.base');
    }
    public function createUser(){
    return view('Admin.dataUser.create');
    }

    public function tambahUser(Request $request){
    // dd($request->all());  
    // dd request itu buat ngecek unput data nya bener semua apa kagak  
    $request->validate(
        [
            'name'=>'required',
            'email'=>'required',
            'phone'=>['required','unique:users'],
            // kalau mau ditambahin lagi sesuatu setelah required dikasi 
            'password'=>'required',
            'nik'=>'required',
            'jenis_kelamin'=>'required',
            'alamat'=>'required',
            'image'=>'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);

            $filename = time() . '.' . $request->image->extension();
            $request->image->storeAs('public/users', $filename);
            $data = $request->all();
            // yang diatas itu ada kalau kita mau nambahin data
            User::create([
                // tambahin dulu model user karena kita mau nambahin data user, kenapa model user?karena model nyambungi laravel sama data
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' =>  bcrypt($request->password),
            'nik' => $request->nik,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
            'image' => $filename,
            // kenapa di dalamnya pake file name karena di atas udah dikasi request
            ]);
            return redirect()->route('index.user')->with('Sukses', 'Data User berhasil ditambahkan');
            // redirect kita itu buat balikin ke halaman index.user yang buat tabel withnya itu untuk nambahin alert disitu
    }

    public function editUser($id){

        $user = User::findOrFail($id);
        return view('Admin.dataUser.edit', compact('user'));
    }

    public function updateUser(Request $request, $id){
        $request->validate(
            [
                'name'=>'required',
                'email'=>'required',
                'phone'=>'required',
                // kalau mau ditambahin lagi sesuatu setelah required dikasi 
                'password'=>'required',
                'nik'=>'required',
                'jenis_kelamin'=>'required',
                'alamat'=>'required',
                'image'=>'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                ]);
                
                $user = User::findOrFail($id);

                if($request->file('image') == ""){
                    $user->update([
                        'name' => $request->name,
                        'email' => $request->email,
                        'phone' => $request->phone,
                        'password' =>  bcrypt($request->password),
                        'nik' => $request->nik,
                        'jenis_kelamin' => $request->jenis_kelamin,
                        'alamat' => $request->alamat,
                    ]);
                }else{
                    $image = $request->file('image');
                    $namaFile = time() . '.' . $image->getClientOriginalExtension();
                    $image->move('storage/users/', $namaFile);

                    $user->update([
                        'name' => $request->name,
                        'email' => $request->email,
                        'phone' => $request->phone,
                        'password' =>  bcrypt($request->password),
                        'nik' => $request->nik,
                        'jenis_kelamin' => $request->jenis_kelamin,
                        'alamat' => $request->alamat,
                        'image' => $namaFile
                    ]);
                }
                return redirect()->route('index.user')->with('Sukses', 'Data User berhasil diupdate');
            }

            public function deleteUser(Request $request){
                $user = User::findOrFail($request->id);
                $user->delete();
            
                return redirect()->route('index.user')->with('Delete', 'Data User berhasil dihapus');
            }

            public function showUser($id){
                $user = User::findOrFail($id);
                return view('Admin.dataUser.index', compact('user'));
            }
}
    
// kalau ada Request $request di dalam parameter artinya dia itu proses manipulasi data dan kalau misalnya kosong cuma buat pindah halaman
// biar form nya wajib di isi nah pakenya validate dan diisinya sama field yang ga boleh kosong