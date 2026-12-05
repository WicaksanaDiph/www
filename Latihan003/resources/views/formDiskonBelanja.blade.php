<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Kalkulator W2</title>
    </head>
    <body>
        <h1>DiskonBelanjaW2</h1>
        <form action="DiskonHasil" method ="post">
            @csrf
            <input type="number" name="angka1" placeholder="Total Belanja" id="totalBelanja">
            <input type="number" name="angka2" placeholder="Diskon Didapatkan" id="Diskon">%
            <button>Hitung</button>
        </form>
    </body>
</html>
