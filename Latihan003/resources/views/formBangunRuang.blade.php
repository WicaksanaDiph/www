<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>HitungBalok W2</title>
    </head>
    <body>
        <h1>Hitung Volume & Luas permukaan Balok W2</h1>
        <form action="HasilLuas" method ="post">
            @csrf
            <input type="number" name="angka1" placeholder="Panjang"><br>
            <input type="number" name="angka2" placeholder="Lebar"><br>
            <input type="number" name="angka3" placeholder="Tinggi"><br>
            <button>Hitung</button>
        </form>
    </body>
</html>
