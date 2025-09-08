<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator Switch PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f1f1;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            background: #222;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0,0,0,0.3);
            width: 300px;
        }
        h2 {
            text-align: center;
            color: #fff;
            margin-bottom: 20px;
        }
        input, select, button {
            width: 100%;
            padding: 10px;
            margin: 5px 0;
            font-size: 1.1em;
            border-radius: 8px;
            border: none;
        }
        input, select {
            background: #333;
            color: #fff;
        }
        button {
            background: #ff9500;
            color: #fff;
            cursor: pointer;
            font-weight: bold;
        }
        button:hover {
            background: #ffa733;
        }
        .hasil {
            margin-top: 15px;
            padding: 10px;
            background: #000;
            color: #0f0;
            font-size: 1.2em;
            text-align: center;
            border-radius: 8px;
        }
        .error {
            color: red;
            text-align: center;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Kalkulator</h2>
        <form method="post" action="">
            <input type="number" name="angka1" placeholder="Masukkan angka pertama" required>
            <select name="operator">
                <option value="+">+</option>
                <option value="-">−</option>
                <option value="*">×</option>
                <option value="/">÷</option>
            </select>
            <input type="number" name="angka2" placeholder="Masukkan angka kedua" required>
            <button type="submit" name="hitung">Hitung</button>
        </form>

        <?php
        if (isset($_POST['hitung'])) {
            $angka1 = $_POST['angka1'];
            $angka2 = $_POST['angka2'];
            $operator = $_POST['operator'];
            $hasil = 0;

            // Kalkulator dengan switch
            switch ($operator) {
                case "+":
                    $hasil = $angka1 + $angka2;
                    echo "<div class='hasil'>$angka1 + $angka2 = $hasil</div>";
                    break;
                case "-":
                    $hasil = $angka1 - $angka2;
                    echo "<div class='hasil'>$angka1 − $angka2 = $hasil</div>";
                    break;
                case "*":
                    $hasil = $angka1 * $angka2;
                    echo "<div class='hasil'>$angka1 × $angka2 = $hasil</div>";
                    break;
                case "/":
                    if ($angka2 != 0) {
                        $hasil = $angka1 / $angka2;
                        echo "<div class='hasil'>$angka1 ÷ $angka2 = $hasil</div>";
                    } else {
                        echo "<div class='error'>Error: Tidak bisa dibagi dengan 0!</div>";
                    }
                    break;
                default:
                    echo "<div class='error'>Operator tidak dikenali</div>";
                    break;
            }
        }
        ?>
    </div>
</body>
</html>
