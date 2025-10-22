<!DOCTYPE html>
<html>
<head>
    <title>Tujuan sistem</title>
</head>
<body>
    <h2>lokasi sensor</h2>

    <form action="{{ route('tentang') }}" method="POST">
        @csrf
        <label>Lokasi sensor:</label>
        <select name="Kecamatan" required>
            <option value="">-- Pilih --</option>
            <option value="Dayeuh kolot">Dayeuh kolot</option>
            <option value="Baleendah,">Baleendah,</option>
            <option value="Majalaya">Majalaya</option>
        
        </select>
        <br><br>

        <div>
            <label>Teknologi IoT yang digunakan:</label>
            <select name="Sensor KeAnggian Air" required>
            <option value="">-- Pilih --</option>
            <option value="Curah Hujan">Curah Hujan</option>
            <option value="Kelembapan Tanah,">Kelembapan Tanah,</option>
            

        <div>
           
