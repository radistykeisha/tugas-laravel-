<h2>Data Mahasiswa</h2>

<form action="/tambah" method="POST">
    @csrf
    <input type="text" name="nama" placeholder="Nama">
    <input type="text" name="jurusan" placeholder="Jurusan">
    <button type="submit">Tambah</button>
</form>

<hr>

<table border="1">
<tr>
    <th>Nama</th>
    <th>Jurusan</th>
</tr>

@foreach($data as $m)
<tr>
    <td>{{ $m->nama }}</td>
    <td>{{ $m->jurusan }}</td>
</tr>
@endforeach

</table>