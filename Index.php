<?php
class Mahasiswa {

    public $nama;
    public $nim;
    public $jurusan;

    public function tampilData() {
        return "
            <p><strong>Nama :</strong> {$this->nama}</p>
            <p><strong>NIM :</strong> {$this->nim}</p>
            <p><strong>Jurusan :</strong> {$this->jurusan}</p>
        ";
    }
}

if (isset($_POST['submit'])) {

    // POINT 3 → Membuat 1 object
    $mahasiswa1 = new Mahasiswa();

    // Mengisi property dari form
    $mahasiswa1->nama = $_POST['nama'];
    $mahasiswa1->nim = $_POST['nim'];
    $mahasiswa1->jurusan = $_POST['jurusan'];

}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tugas 1 - Input Mahasiswa</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .card {
            background: white;
            padding: 30px;
            width: 400px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            animation: fade 0.7s ease-in-out;
        }

        @keyframes fade {
            from {opacity:0; transform: translateY(20px);}
            to {opacity:1; transform: translateY(0);}
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-bottom: 12px;
            border-radius: 10px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: none;
            background: #667eea;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #5a67d8;
        }

        .hasil {
            margin-top: 20px;
            padding: 15px;
            background: #f4f6ff;
            border-radius: 12px;
        }
    </style>
</head>
<body>

<div class="card">
    <h2> Input Data Mahasiswa</h2>

    <form method="POST">
        <input type="text" name="nama" placeholder="Nama" required>
        <input type="text" name="nim" placeholder="NIM" required>
        <input type="text" name="jurusan" placeholder="Jurusan" required>

        <button type="submit" name="submit">Tampilkan Data</button>
    </form>

    <?php if (isset($_POST['submit'])): ?>
        <div class="hasil">
            <h3>Data Mahasiswa:</h3>
            <?php echo $mahasiswa1->tampilData(); ?>
        </div>
    <?php endif; ?>

</div>

</body>
</html>