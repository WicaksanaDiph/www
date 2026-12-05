<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Hitung Tabung W2</title>
    </head>
    <body>
        <h1>Hitung Volume & Luas permukaan Tabung W2</h1>
        <form action="HasilTabung" method ="post">
            @csrf
            <input type="number" name="angka1" placeholder="Jari-jari"><br>
            <input type="number" name="angka2" placeholder="Tinggi"><br>
            <button>Hitung</button>
        </form>
    </body>
</html>
