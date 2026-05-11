<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Pendidikan</title>
</head>
<body>

<h1>Riwayat Pendidikan</h1>

<table border="1" cellpadding="10">
    <tr>
        <th>Nama Sekolah</th>
        <th>Jenjang</th>
        <th>Tahun Mulai</th>
        <th>Tahun Selesai</th>
    </tr>

    @foreach ($educations as $edu)
    <tr>
        <td>{{ $edu->school_name }}</td>
        <td>{{ $edu->degree }}</td>
        <td>{{ $edu->start_year }}</td>
        <td>{{ $edu->end_year ?? '-' }}</td>
    </tr>
    @endforeach

</table>

</body>
</html>