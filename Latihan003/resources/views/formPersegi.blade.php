<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>HitungPersegi W2</title>
    </head>
    <body>
        <h1>Hitung Luas & Keliling Persegi W2</h1>
        <form action="HasilPersegi" method ="post">
            @csrf
            <input type="number" name="angka1" placeholder="Sisi"><br>
            <button>Hitung</button>
        </form>
    </body>
</html>
