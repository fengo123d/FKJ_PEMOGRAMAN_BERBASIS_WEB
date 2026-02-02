<?php 
// Konfigurasi untuk memanggil CSS style2.css dan menandai menu aktif
$css_file = "style2.css"; 
$current_page = "produk"; 
include 'header.php'; 
?>

    <section class="product-section-100g">
        <div class="product-container">

            <div class="product-image-box">
                <img src="Gobu KOPI.PNG" alt="Gobu Robusta 250g" class="prod-img"> 
            </div>

            <div class="product-details">
                <h2>GOBU <span class="bold">Robusta 100G</span></h2>
                <p>
                    Gobu Robusta 100g dirancang dalam ukuran yang elegan dan praktis, ideal untuk kamu yang ingin membawa kualitas dalam setiap perjalanan. Meski ringkas, kopi ini tetap menghadirkan karakter robusta yang kuat, aromatik, dan berbody tebal. Pilihan tepat bagi mereka yang menginginkan fleksibilitas.
                </p>
                
                <span class="type-label1">Tipe Kopi</span>
                <div class="grind-options">
                    <button class="grind-btn dark">KASAR</button>
                    <button class="grind-btn light">HALUS</button>
                </div>

                <div class="price1">Harga: <span id="price-100">12.000</span></div>

                <div class="counter-box">
                    <button class="counter-btn" onclick="changeQty100('qty100', -1, 12000, 'total100')">−</button>
                    
                    <span id="qty100">0</span>

                    <button class="counter-btn" onclick="changeQty100('qty100', 1, 12000, 'total100')">+</button>
                </div>

                <div class="total1">Total: Rp <span id="total100">0</span></div>

                <div class="action-area right">
                    <button class="buy-btn">Tambahkan Pesanan</button>
                </div>
            </div>
        </div>
    </section>

<div class="pembatas"></div>


    <section class="product-section-250g">
        <div class="product-container1">

            <div class="product-details1">
                <h2>GOBU <span class="bold">Robusta 250G</span></h2>
                <p>
                    Gobu Robusta 250g menawarkan pengalaman kopi robusta yang kaya, dengan aroma pekat dan karakter rasa yang penuh. Setiap biji dipilih dari panen terbaik dan di-roast secara presisi untuk menghasilkan cita rasa yang konsisten, intens, dan memuaskan. Sempurna bagi penikmat kopi yang menginginkan kualitas premium dalam setiap seduhan.
                </p>

                <span class="type-label2">Tipe Kopi</span>
                <div class="grind-options2">
                    <button class="grind-btn dark">KASAR</button>
                    <button class="grind-btn light">HALUS</button>
                </div>

                <div class="price2">Harga: <span id="price-250">21.000</span></div>

                <div class="counter-box2">
                    <button class="counter-btn" onclick="changeQty250('qty250', -1, 21000, 'total250')">−</button>
                    <span id="qty250">0</span>
                    <button class="counter-btn" onclick="changeQty250('qty250', 1, 21000, 'total250')">+</button>
                </div>

                <div class="total2">Total: Rp <span id="total250">0</span></div>

                <div class="action-area left">
                    <button class="buy-btn">Tambahkan Pesanan</button>
                </div>
            </div>

            <div class="product-image-box1">
                <img src="GOBU 250G POSTER.png" alt="Gobu Robusta 100g" class="prod-img">
            </div>
        </div>
    </section>

    <a href="https://wa.me/6285278134976" target="_blank" class="wa-floating"> 
         <img src="10464236.png" alt="Chat WhatsApp">
    </a>

<?php include 'footer.php'; ?>