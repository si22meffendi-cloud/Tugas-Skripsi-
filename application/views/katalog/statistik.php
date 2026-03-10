<!-- Statistics Page -->
<div class="container mt-4">
    <div class="text-center mb-4">
        <h2><i class="bi bi-bar-chart-fill text-primary"></i> Statistik Perpustakaan</h2>
        <p class="text-muted">Ringkasan data koleksi buku perpustakaan</p>
    </div>

    <div class="row g-4">
        <div class="col-md-6 col-lg-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white;">
                <div class="stat-number"><?php echo number_format($stats['total_buku']); ?></div>
                <div class="stat-label" style="color: rgba(255,255,255,0.8);">Total Judul Buku</div>
                <i class="bi bi-book" style="font-size: 2rem; opacity: 0.5;"></i>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #f093fb, #f5576c); color: white;">
                <div class="stat-number"><?php echo number_format($stats['total_eksemplar']); ?></div>
                <div class="stat-label" style="color: rgba(255,255,255,0.8);">Total Eksemplar</div>
                <i class="bi bi-journals" style="font-size: 2rem; opacity: 0.5;"></i>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #4facfe, #00f2fe); color: white;">
                <div class="stat-number"><?php echo number_format($stats['total_pengarang']); ?></div>
                <div class="stat-label" style="color: rgba(255,255,255,0.8);">Total Pengarang</div>
                <i class="bi bi-people" style="font-size: 2rem; opacity: 0.5;"></i>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #43e97b, #38f9d7); color: white;">
                <div class="stat-number"><?php echo number_format($stats['total_penerbit']); ?></div>
                <div class="stat-label" style="color: rgba(255,255,255,0.8);">Total Penerbit</div>
                <i class="bi bi-building" style="font-size: 2rem; opacity: 0.5;"></i>
            </div>
        </div>
    </div>

    <div class="text-center mt-5">
        <a href="<?php echo base_url('katalog'); ?>" class="btn btn-primary btn-lg">
            <i class="bi bi-book-half"></i> Lihat Katalog Buku
        </a>
    </div>
</div>
