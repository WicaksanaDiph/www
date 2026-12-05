<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator W2</title>
</head>
<body>
    <h1>KalkulatorW2</h1>
    <form action="kalkulatorhasil" method ="post">
        @csrf
        <input type="number" name="angka1" placeholder="Angka1" id="nomor1">
        <select name ="operator" id="op">
            <option value="+">+</option>
            <option value="-">-</option>
            <option value="x">x</option>
            <option value=":">:</option>
        </select>
        <input type="number" name="angka2" placeholder="Angka2" id="nomor2"><br>
        <button>Hasil</button>
    </form> 
</body>
</html>