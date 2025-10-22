<!DOCTYPE html>
<html>
<head>
    <title>Lokasi Sensor</title>
</head>
<body>
    <h2>lokasi sensor</h2>
    <form action="/proses" method="post">
        @csrf
        <label>dayeuh kolot,balendah,majalaya:</label>
        <input type="lokasi sensor" name="lokasi sensor"><br><br>

        <label>ketinggian air:</label>
        <textarea name="ketinggian air"></textarea><br><br>


        <label>curah hujan:</label>
        <textarea name="curah hujan"></textarea><br><br>

        <label>kelembapan tanah:</label>
        <textarea name="kelembapan tanah"></textarea><br><br>


        <button type="submit">Kirim</button>
    </form>
</body>
</html>