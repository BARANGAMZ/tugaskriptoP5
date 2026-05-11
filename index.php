<?php

function vigenereCipher($pesan, $kunci, $aksi = 'enkripsi') {
    $kunci = strtoupper(preg_replace("/[^a-zA-Z]/", "", $kunci)); 
    $panjangKunci = strlen($kunci);
    
    if ($panjangKunci == 0) return $pesan; 

    $hasil = '';
    $indeksKunci = 0;

    for ($i = 0; $i < strlen($pesan); $i++) {
        $huruf = $pesan[$i];
        if (ctype_alpha($huruf)) {
            $isHurufKecil = ctype_lower($huruf);
            $offset = $isHurufKecil ? ord('a') : ord('A');
            $geser = ord($kunci[$indeksKunci % $panjangKunci]) - ord('A');

            if ($aksi == 'dekripsi') {
                $karakterBaru = chr((((ord($huruf) - $offset) - $geser + 26) % 26) + $offset);
            } else {
                $karakterBaru = chr((((ord($huruf) - $offset) + $geser) % 26) + $offset);
            }

            $hasil .= $karakterBaru;
            $indeksKunci++; 
        } else {
            $hasil .= $huruf;
        }
    }
    return $hasil;
}

function caesarCipher($pesan, $kunci, $aksi = 'enkripsi') {
    $shift = (int)$kunci % 26;
    if ($shift < 0) $shift += 26;

    if ($aksi == 'dekripsi') {
        $shift = 26 - $shift;
    }

    $hasil = '';
    for ($i = 0; $i < strlen($pesan); $i++) {
        $huruf = $pesan[$i];
        if (ctype_alpha($huruf)) {
            $isHurufKecil = ctype_lower($huruf);
            $offset = $isHurufKecil ? ord('a') : ord('A');
            
            $karakterBaru = chr((((ord($huruf) - $offset) + $shift) % 26) + $offset);
            $hasil .= $karakterBaru;
        } else {
            $hasil .= $huruf;
        }
    }
    return $hasil;
}
 
$pesanInput  = isset($_POST['pesan']) ? $_POST['pesan'] : '';
$kunciInput  = isset($_POST['kunci']) ? $_POST['kunci'] : '';
$aksiInput   = isset($_POST['aksi']) ? $_POST['aksi'] : 'enkripsi';
$metodeInput = isset($_POST['metode']) ? $_POST['metode'] : 'vigenere';
$hasilProses = '';

// Proses Kriptografi
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($metodeInput == 'vigenere') {
        $hasilProses = vigenereCipher($pesanInput, $kunciInput, $aksiInput);
    } else if ($metodeInput == 'caesar') {
        $hasilProses = caesarCipher($pesanInput, $kunciInput, $aksiInput);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aplikasi Kriptografi - Ryan Fajar Ramadhani</title>
    <style>
        body { 
            font-family: "Times New Roman", Times, serif; 
            margin: 40px; 
            background-color: #fafafa;
        }
        
        .rgb-text {
            background: linear-gradient(270deg, #ff0000, #ff7f00, #ffff00, #00ff00, #0000ff, #4b0082, #9400d3);
            background-size: 400% 400%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: rgbAnimation 5s ease infinite;
            margin-bottom: 20px;
            display: inline-block;
        }

        @keyframes rgbAnimation {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-size: 16px; font-weight: bold; color: #333;}
        .note { font-size: 12px; color: #666; margin-top: 4px; font-family: Arial, sans-serif;}
        input[type="text"] { 
            width: 400px; 
            padding: 5px 8px; 
            background-color: #fff; 
            border: 1px solid #888;
            border-radius: 4px;
            font-family: Arial, sans-serif;
            font-size: 14px;
        }
        select {
            padding: 5px;
            font-family: Arial, sans-serif;
            font-size: 14px;
            border-radius: 4px;
            border: 1px solid #888;
        }

        .rgb-button { 
            padding: 8px 16px; 
            cursor: pointer; 
            font-family: Arial, sans-serif;
            font-weight: bold;
            font-size: 14px;
            margin-top: 10px;
            color: #fff;
            background: linear-gradient(270deg, #ff0000, #ff7f00, #ffff00, #00ff00, #0000ff, #4b0082, #9400d3);
            background-size: 400% 400%;
            border: none;
            border-radius: 5px;
            animation: rgbAnimation 3s ease infinite;
            transition: transform 0.2s;
        }
        .rgb-button:hover {
            transform: scale(1.05);
        }

        hr { border: 0; border-top: 2px dashed #ccc; margin: 25px 0; width: 450px; float: left; clear: both;}
        .clear { clear: both; }
        
        .hasil-box {
            background: #fff;
            border-left: 5px solid #333;
            padding: 15px;
            width: 420px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .hasil-title { font-size: 18px; font-weight: bold; margin-bottom: 10px; color: #333;}
        .hasil-teks { font-size: 24px; color: #000; word-wrap: break-word;}
    </style>
</head>
<body>

    <h2 class="rgb-text">Aplikasi Enkripsi & Dekripsi Kriptografi</h2>

    <form method="POST" action="">
        <div class="form-group">
            <label>Pilih Metode:</label>
            <select name="metode">
                <option value="vigenere" <?php if($metodeInput == 'vigenere') echo 'selected'; ?>>Vigenère Cipher</option>
                <option value="caesar" <?php if($metodeInput == 'caesar') echo 'selected'; ?>>Caesar Cipher</option>
            </select>
        </div>

        <div class="form-group">
            <label>Masukkan Pesan (Teks Asli / Cipher):</label>
            <input type="text" name="pesan" value="<?php echo htmlspecialchars($pesanInput); ?>" placeholder="Masukkan pesan di sini..." required autocomplete="off">
        </div>

        <div class="form-group">
            <label>Kata Kunci (Key):</label>
            <input type="text" name="kunci" value="<?php echo htmlspecialchars($kunciInput); ?>" placeholder="Contoh: UMPONTIANAK atau angka 3" required autocomplete="off">
            <div class="note">* Vigenère gunakan huruf (misal: UMPONTIANAK). Caesar gunakan angka (misal: 3).</div>
        </div>

        <div class="form-group">
            <label>Pilih Aksi:</label>
            <select name="aksi">
                <option value="enkripsi" <?php if($aksiInput == 'enkripsi') echo 'selected'; ?>>Enkripsi (Plain -> Cipher)</option>
                <option value="dekripsi" <?php if($aksiInput == 'dekripsi') echo 'selected'; ?>>Dekripsi (Cipher -> Plain)</option>
            </select>
        </div>

        <button type="submit" class="rgb-button">Proses Kriptografi</button>
    </form>

    <div class="clear"></div>
    <hr>
    <div class="clear"></div>

    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <div class="hasil-box">
            <div class="hasil-title">Hasil Proses:</div>
            <div class="hasil-teks">
                <?php echo htmlspecialchars($hasilProses); ?>
            </div>
        </div>
    <?php endif; ?>

</body>
</html> 