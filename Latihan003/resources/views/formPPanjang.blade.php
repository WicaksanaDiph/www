<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>HitungPPanjang W2</title>
    </head>
    <body>
        <h1>Hitung Luas & Keliling Persegi Panjang W2</h1>
        <form action="HasilPPanjang" method ="post">
            @csrf
            <input type="number" name="angka1" placeholder="Panjang"><br>
            <input type="number" name="angka2" placeholder="Lebar"><br>
            <button>Hitung</button>
        </form>
    </body>
</html>
