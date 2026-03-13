<h2>Foto Produk</h2>

<a href="/logout">Logout</a>

@if(session('role')=='admin')
<a href="/foto/create">Tambah Foto</a>
@endif

<hr>

@foreach($foto as $f)

<h3>{{$f->judul}}</h3>

<img src="/foto/{{$f->file}}" width="200">

<p>{{$f->deskripsi}}</p>

@if(session('role')=='admin')

<a href="/foto/edit/{{$f->id}}">Edit</a>
<a href="/foto/delete/{{$f->id}}">Hapus</a>

@endif

<hr>

<form method="POST" action="/komentar">
@csrf

<input type="hidden" name="foto_id" value="{{$f->id}}">

<input type="text" name="isi" placeholder="Komentar">

<button>Kirim</button>

</form>

<hr>

@endforeach