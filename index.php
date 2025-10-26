<?php
// Inisialisasi variabel
$num1 = '';
$num2 = '';
$operator = 'add';
$result = '';
$error = '';

// Proses form jika ada request POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil nilai dari form
    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];
    $operator = $_POST['operator'];
    
    // Validasi input
    if ($num1 === '' || $num2 === '') {
        $error = "Mohon masukkan kedua angka";
    } elseif (!is_numeric($num1) || !is_numeric($num2)) {
        $error = "Input harus berupa angka";
    } else {
        // Konversi ke tipe numerik
        $num1 = floatval($num1);
        $num2 = floatval($num2);
        
        // Lakukan operasi matematika sesuai operator yang dipilih
        switch ($operator) {
            case 'add':
                $result = $num1 + $num2;
                break;
            case 'subtract':
                $result = $num1 - $num2;
                break;
            case 'multiply':
                $result = $num1 * $num2;
                break;
            case 'divide':
                // Validasi pembagian dengan nol
                if ($num2 == 0) {
                    $error = "Error: Tidak dapat melakukan pembagian dengan nol";
                } else {
                    $result = $num1 / $num2;
                }
                break;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator Sederhana - PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .calculator-container {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 30px;
            width: 100%;
            max-width: 700px;
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
            font-size: 32px;
        }

        .calculator {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .input-area {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        input[type="text"] {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            flex: 1;
            font-size: 16px;
        }

        select {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            background-color: white;
        }

        button {
            padding: 12px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #45a049;
        }

        .result-area {
            background-color: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
            text-align: center;
        }

        .result {
            font-weight: bold;
            font-size: 18px;
        }

        .error {
            color: #ff0000;
            font-size: 14px;
            margin-top: 5px;
        }

        /* Responsif untuk layar kecil */
        @media (max-width: 600px) {
            .calculator-container {
                width: 90%;
                padding: 15px;
            }
            
            .input-area {
                flex-direction: column;
            }
            
            input[type="text"], select {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="calculator-container">
        <h1>Kalkulator Sederhana</h1>
        <div class="calculator">
            <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                <div class="input-area">
                    <input type="text" name="num1" placeholder="Masukkan angka pertama" value="<?php echo htmlspecialchars($num1); ?>">
                    <select name="operator">
                        <option value="add" <?php if($operator == 'add') echo 'selected'; ?>>+</option>
                        <option value="subtract" <?php if($operator == 'subtract') echo 'selected'; ?>>-</option>
                        <option value="multiply" <?php if($operator == 'multiply') echo 'selected'; ?>>×</option>
                        <option value="divide" <?php if($operator == 'divide') echo 'selected'; ?>>÷</option>
                    </select>
                    <input type="text" name="num2" placeholder="Masukkan angka kedua" value="<?php echo htmlspecialchars($num2); ?>">
                </div>
                <button type="submit">Hitung</button>
            </form>
            <div class="result-area">
                <?php if (!empty($error)): ?>
                    <p class="error"><?php echo $error; ?></p>
                <?php elseif ($result !== ''): ?>
                    <p>Hasil: <span class="result"><?php echo $result; ?></span></p>
                <?php else: ?>
                    <p>Hasil: <span class="result">0</span></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>