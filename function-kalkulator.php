<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator Versi Function</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #4b0082, #6a1b9a);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .calc {
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            width: 320px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.3);
            color: #333;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #4b0082;
        }
        input, select, button {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            font-size: 1em;
            border-radius: 8px;
            border: 1px solid #ccc;
            outline: none;
            box-sizing: border-box;
        }
        input:focus, select:focus {
            border-color: #4b0082;
        }
        button {
            background: #4b0082;
            color: #fff;
            font-weight: bold;
            cursor: pointer;
            border: none;
            transition: background 0.3s;
        }
        button:hover {
            background: #6a1b9a;
        }
        .hasil {
            margin-top: 15px;
            padding: 12px;
            background: #e8f5e9;
            color: #2e7d32;
            font-size: 1.1em;
            text-align: center;
            border-radius: 8px;
            border: 1px solid #c8e6c9;
        }
        .error {
            margin-top: 15px;
            padding: 12px;
            background: #ffebee;
            color: #c62828;
            font-weight: bold;
            text-align: center;
            border-radius: 8px;
            border: 1px solid #ef9a9a;
        }
    </style>
</head>
<body>
    <div class="calc">
        <h2>Kalkulator (Function)</h2>
        <form method="post" action="">
            <input type="number" name="angka1" placeholder="Angka pertama" required>
            <select name="operator" required>
                <option value="+">+</option>
                <option value="-">−</option>
                <option value="*">×</option>
                <option value="/">÷</option>
            </select>
            <input type="number" name="angka2" placeholder="Angka kedua" required>
            <button type="submit" name="hitung">Hitung</button>
        </form>

        <?php
        // --- Fungsi operasi ---
        function tambah($a, $b) { return $a + $b; }
        function kurang($a, $b) { return $a - $b; }
        function kali($a, $b)   { return $a * $b; }
        function bagi($a, $b)   { return $b == 0 ? "Error" : $a / $b; }

        // --- Proses perhitungan ---
        if (isset($_POST['hitung'])) {
            $angka1   = $_POST['angka1'];
            $angka2   = $_POST['angka2'];
            $operator = $_POST['operator'];
            $hasil    = null;

            switch ($operator) {
                case '+':
                    $hasil = tambah($angka1, $angka2);
                    echo "<div class='hasil'>$angka1 + $angka2 = $hasil</div>";
                    break;
                case '-':
                    $hasil = kurang($angka1, $angka2);
                    echo "<div class='hasil'>$angka1 − $angka2 = $hasil</div>";
                    break;
                case '*':
                    $hasil = kali($angka1, $angka2);
                    echo "<div class='hasil'>$angka1 × $angka2 = $hasil</div>";
                    break;
                case '/':
                    $hasil = bagi($angka1, $angka2);
                    if ($hasil === "Error") {
                        echo "<div class='error'>Tidak bisa dibagi dengan 0!</div>";
                    } else {
                        echo "<div class='hasil'>$angka1 ÷ $angka2 = $hasil</div>";
                    }
                    break;
                default:
                    echo "<div class='error'>Operator tidak valid!</div>";
                    break;
            }
        }
        ?>
    </div>
</body>
</html>
