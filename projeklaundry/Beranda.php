<?php
include 'layout/header.php';
?>

<!DOCTYPE html>
<html lang="id">

<body>    

<div class="service-section">
    <div class="header">
        <h2>OUR SERVICES</h2>
        <a href="#">View More Services</a>
    </div>

    <div class="service-container">
        <?php foreach ($services as $service): ?>
            <div class="service-item <?php echo $service['class']; ?>">
                <img src="<?php echo $service['img']; ?>" alt="<?php echo $service['title']; ?>">
                <div class="service-title"><?php echo $service['title']; ?></div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<br>
</body>

<bodyy>
<div class=".jojo">
    <h2>Reservasi Laundry</h2>
    
    <form action="" method="POST">
        <div class="form-grid">
            <input type="text" name="nama" placeholder="Nama" required>
            <input type="text" name="alamat" placeholder="Alamat" required>
            <input type="text" name="whatsapp" placeholder="Whatsapp" required>
            
            <select name="layanan">
                <option value="Daily Kiloan">Daily Kiloan</option>
                <option value="Express">Express</option>
                <option value="Satuan">Satuan</option>
            </select>
            
            <input type="text" name="tgl_jemput" placeholder="Tanggal Penjemputan" onfocus="(this.type='date')">
            <input type="text" name="jam_jemput" placeholder="Jam Penjemputan" onfocus="(this.type='time')">
        </div>

        <button type="submit" name="submit" class="btn-pickup">
            Pickup Now 
        </button>
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $nama = $_POST['nama'];
        $layanan = $_POST['layanan'];
        
        // Di sini Anda bisa menambahkan kode untuk simpan ke database
        echo "<p style='margin-top:20px; color: green;'>Pesanan untuk <strong>$nama</strong> ($layanan) telah diterima!</p>";
    }
    ?>
</div>
</bodyy>
<br>



</html>
<?php 
include 'layout/footer.php';
?>