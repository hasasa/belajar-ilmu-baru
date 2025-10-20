<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator Sederhana</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 500px;
            margin: 50px auto;
            padding: 20px;
            background: #f0f0f0;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            box-sizing: border-box;
        }
        button {
            width: 48%;
            padding: 12px;
            margin: 5px 1%;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background: #45a049;
        }
        .result {
            margin-top: 20px;
            padding: 15px;
            background: #e8f5e9;
            border-radius: 5px;
            font-size: 20px;
            font-weight: bold;
            text-align: center;
        }
        .error {
            background: #ffebee;
            color: #c62828;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧮 Kalkulator Sederhana</h1>
        
        <form method="POST">
            <label>Angka Pertama:</label>
            <input type="number" name="angka1" step="any" required 
                   value="<?php echo isset($_POST['angka1']) ? $_POST['angka1'] : ''; ?>">
            
            <label>Angka Kedua:</label>
            <input type="number" name="angka2" step="any" required
                   value="<?php echo isset($_POST['angka2']) ? $_POST['angka2'] : ''; ?>">
            
            <div>
                <button type="submit" name="operasi" value="tambah">➕ Tambah</button>
                <button type="submit" name="operasi" value="kurang">➖ Kurang</button>
            </div>
            <div>
                <button type="submit" name="operasi" value="kali">✖️ Kali</button>
                <button type="submit" name="operasi" value="bagi">➗ Bagi</button>
            </div>
        </form>

        <?php
        // Cek apakah form sudah di-submit
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Ambil data dari form
            $angka1 = $_POST['angka1'];
            $angka2 = $_POST['angka2'];
            $operasi = $_POST['operasi'];
            
            // Variable untuk menyimpan hasil
            $hasil = 0;
            $error = false;
            
            // Proses perhitungan berdasarkan operasi
            switch($operasi) {
                case 'tambah':
                    $hasil = $angka1 + $angka2;
                    $simbol = '+';
                    break;
                    
                case 'kurang':
                    $hasil = $angka1 - $angka2;
                    $simbol = '-';
                    break;
                    
                case 'kali':
                    $hasil = $angka1 * $angka2;
                    $simbol = '×';
                    break;
                    
                case 'bagi':
                    // Cek pembagian dengan nol
                    if ($angka2 == 0) {
                        $error = true;
                        $pesan_error = "Error: Tidak bisa membagi dengan nol!";
                    } else {
                        $hasil = $angka1 / $angka2;
                        $simbol = '÷';
                    }
                    break;
                    
                default:
                    $error = true;
                    $pesan_error = "Operasi tidak valid!";
            }
            
            // Tampilkan hasil
            if ($error) {
                echo "<div class='result error'>$pesan_error</div>";
            } else {
                echo "<div class='result'>";
                echo "$angka1 $simbol $angka2 = <span style='color: #2e7d32;'>$hasil</span>";
                echo "</div>";
            }
        }
        ?>
        
        <div style="margin-top: 20px; padding: 15px; background: #fff3e0; border-radius: 5px;">
            <strong>💡 Tips:</strong>
            <ul style="margin: 10px 0;">
                <li>Angka desimal pakai titik (.) bukan koma (,)</li>
                <li>Contoh: 10.5 bukan 10,5</li>
                <li>Bisa pakai angka negatif</li>
            </ul>
        </div>
    </div>
</body>
</html>