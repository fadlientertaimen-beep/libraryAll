<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\Video;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    public function login(){
        return view('login');
    }
    public function register(){
        return view('register');
    }
    public function index(){
        $data = Buku::all();
        return view('index', compact('data'));
    }

    public function tabel(){
        $data = Buku::all();
        return view('tabel', compact('data'));
    }

    public function simpanBuku(Request $request){

        $buku = $request->validate([
            'idBuku' => 'required|unique:buku,idBuku',
            'NamaBuku' => 'required',
            'NamaPengarang' => 'required',
            'qty' => 'required|integer',
            'Kategori' => 'required',
            'Cover' => 'image|mimes:jpeg,png,jpg,gif,svg'
            ]);

        $path = $request->file('Cover')->store('covers', 'public');

        $buku['Cover'] = $path;
        // dd($buku);
        Buku::create($buku);
        return redirect('/');
    }

    public function edit($id){
        $buku = Buku::find($id);
        return view('edit', compact('buku'));
    }

    public function updateBuku(Request $request, $id){
        $buku = $request->validate([
            'NamaBuku' => 'required',
            'NamaPengarang' => 'required',
            'qty' => 'required|integer',
            'Kategori' => 'required'
        ]);
        Buku::where('idBuku', $id)->update($buku);
        return redirect('/');
    }

    public function deleteBuku($id){
        Buku::destroy($id);
        return redirect('/');
    }

    public function searchBuku(Request $request){
        $search = $request->input('search');
        $data = Buku::where('idBuku', 'like', '%' . $search . '%')
                    ->orWhere('NamaBuku', 'like', '%' . $search . '%')
                    ->get();

        return view('tabel', compact('data'));
    }

    public function tabelVideo(){
        $data = Video::all();
        return view('tabelVideo', compact('data'));
    }

    public function simpanVideo(Request $request){
        // dd($request->all());
        $videoData = $request->validate([
            'idVideo' => 'required|unique:videos,idVideo',
            'namaVideo' => 'required',
            'namaKreator' => 'required',
            'deskripsi' => 'nullable',
            'fileVideo' => 'required|file|mimes:mp4,mkv,avi,webm'
        ]);

        $videoData['rating'] = '0';
        $videoData['jumlahViewer'] = '0';

        $path = $request->file('fileVideo')->store('videos', 'public');
        $videoData['fileVideo'] = $path;

        Video::create($videoData);
        return redirect('/');
    }

    public function editVideo($id){
        $video = Video::where('idVideo', $id)->firstOrFail();
        return view('editVideo', compact('video'));
    }

    public function updateVideo(Request $request, $id){
        $request->validate([
            'idvideo' => 'required',
            'namaVideo' => 'required',
            'namaKreator' => 'required',
            'fileVideo' => 'nullable|file|mimes:mp4,mkv,avi,webm'
        ]);

        $currentVideo = Video::where('idVideo', $id)->firstOrFail();
        $updateData = [
            'idVideo'     => $request->idvideo,
            'namaVideo'   => $request->namaVideo,
            'namaKreator' => $request->namaKreator,
            'deskripsi'   => $request->deskripsi,
        ];

        if ($request->hasFile('fileVideo')) {
            // Hapus berkas video lama
            if ($currentVideo->fileVideo) {
                Storage::disk('public')->delete($currentVideo->fileVideo);
            }
            // Unggah berkas video baru
            $path = $request->file('fileVideo')->store('videos', 'public');
            $updateData['fileVideo'] = $path;
        }

        // dd($updateData);

        Video::where('idVideo', $id)->update($updateData);
        return redirect('/');
    }

    public function deleteVideo($id){
        $video = Video::where('idVideo', $id)->first();

        if ($video) {
            // Hapus file video secara fisik dari folder storage sebelum baris data di DB dihapus
            if ($video->fileVideo) {
                Storage::disk('public')->delete($video->fileVideo);
            }
            $video->delete();
        }

        return redirect('/');
    }

    public function searchVideo(Request $request){
        $search = $request->input('search');

        $data = Video::where('namaVideo', 'like', '%' . $search . '%')
                    ->orWhere('namaKreator', 'like', '%' . $search . '%')
                    ->get();

        return view('tabelVideo', compact('data'));
    }

    public function kirimVideo(Request $request, $id){
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
        ]);

        $video = Video::where('idVideo', $id)->firstOrFail();
        $video->jumlahViewer = $video->jumlahViewer + 1;
        $video->rating = $video->rating + $request->rating;
        $video->save();

        return redirect()->back();
    }

    public function simpanDaftar(Request $request)
    {
        $validatedData = $request->validate([
            'username' => 'required|unique:users,username|min:4',
            'password' => 'required|min:8',
            'email' => 'required|email|unique:users,email',
        ]);

        $validatedData['password'] = Hash::make($validatedData['password']);

        User::create($validatedData);
        return redirect('/login')->with('success', 'Registrasi Berhasil! Silakan login.');
    }

    public function simpanLogin(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/')->with('success', 'Login Berhasil!');
        }

    return back()->with('error', 'Username atau password salah!')->withInput();

    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login')->with('success', 'Anda telah berhasil logout.');
    }
}
