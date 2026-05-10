<?php $menu = $menu ?? []; ?>

<section class="hero">
    <div class="hero-content">
        <p class="subtitle">Handcrafted Daily</p>
        <h1>Syndé Patisserie</h1>
        <div class="hero-btn">
            <a href="#menu" class="btn-secondary">Explore Flavors</a>
        </div>
    </div>
</section>

<section class="about">
    <div class="container">
        <h2>Kelezatan di Setiap Gigitan</h2>
        <p><p>Setiap kue tart dibuat dengan perpaduan rasa yang lezat, tekstur lembut, dan tampilan elegan untuk menemani berbagai momen spesial.</p></p>
    </div>
</section>

<section class="menu" id="menu">
    <div class="container">
        <span class="category-tag">Signature Collection</span>
        <h2 class="section-title">Our Best-Selling Desserts</h2>
        
        <div class="grid">
            <?php foreach($menu as $m): ?>
            <div class="card">
                <div class="card-img">
                    <img src="assets/images/<?= $m['gambar']; ?>" alt="<?= $m['nama']; ?>">
                </div>
                <div class="card-body">
                    <h3><?= $m['nama']; ?></h3>
                    <p class="price"><?= $m['harga']; ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="booking" id="booking">
    <div class="booking-container">
        <div class="booking-text">
            <h2>Custom Your Cake</h2>
            <p>Ingin desain khusus untuk hari spesialmu? Konsultasikan ide kue tart impianmu bersama chef kami secara gratis.</p>
        </div>
        <form class="booking-form">
            <input type="text" placeholder="Nama Lengkap" required>
            <input type="text" placeholder="WhatsApp (0812...)" required>
            <input type="date" title="Rencana Tanggal" required>
            <textarea placeholder="Ceritakan konsep kue yang diinginkan..." rows="4"></textarea>
            <button type="submit">Hubungi via WhatsApp</button>
        </form>
    </div>
</section>