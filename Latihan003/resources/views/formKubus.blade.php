<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>HitungKubus W2</title>
    </head>
    <body>
        <h1>Hitung Volume & Luas permukaan Kubus W2</h1>
        <form action="HasilKubus" method ="post">
            @csrf
            <input type="number" name="angka1" placeholder="Sisi"><br>
            <button>Hitung</button>
        </form>
    </body>
</html>
