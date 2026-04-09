<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index() {
        $blogs = DB::table('blogs')->orderBy('title')->cursorPaginate(5);
        return view('blog', ['blogs' => $blogs]);
    }

    //show blog from db to Ui by id
    public function show($id) {
        $data = Blog::findOrFail($id);
        return view('blog.detail',[
            'blog'=>$data
       ]);
    }

    //show form add blog
    public function create() {
        return view('blog.add');
    }

    //Validasi data sebelum proses insert data ke db 
    public function store(Request $request){
    
    $request->validate([
        'title'        => 'required|unique:blogs,title',
        'category'     => 'required',
        'description'  => 'required',
        'author'       => 'required',
        ],[
            'title.unique'          =>'Judul artikel ini sudah ada, gunakan judul lain!',
            'category.required'     =>'kategory harus sesuai konten',
            'description.required'  =>'Konten tidak boleh kosong',
            'author.required'       =>'Penulis wajib di isi',
        ]);

        Blog::create([
            'title'         => $request->title,
            'category'      => $request->category,
            'description'   => $request->description,
            'author'        => $request->author,

        ]);
    return redirect('/blog')->with('succes', 'Artikel berhasil di terbitkan!');
        }
    
    public function edit($id){
        $data = Blog::findOrFail($id);

        return view('blog.edit',[
            'data'=>$data,
        ]);
    }

    //Update data
    public function update(Request $request, $id){
        $request->validate([
            'title'        => 'required|unique:blogs,title',
            'category'     => 'required',
            'description'  => 'required',
            'author'       => 'required',
        ],[
            'title.unique'          =>'Judul artikel ini sudah ada, gunakan judul lain!',
            'category.required'     =>'kategory harus sesuai konten',
            'description.required'  =>'Konten tidak boleh kosong',
            'author'                =>'Penulis tidak boleh kosong',
        ]);
        //Query untuk simpan data yang di upate
        Blog::where('id', $id)->update([
            'title'         => $request->title,
            'category'      => $request->category,
            'description'   => $request->description,
            'author'        => $request->author,
        ]);
        return redirect('/blog')->with('succes', 'Artikel berhasil di Update');
    }

    public function destroy($id){
        Blog::findOrfail($id)->delete();
        return redirect('/blog')->with('success', 'Data berhasil dihapus');
    }
}
