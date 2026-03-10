<!-- Hero Section with Search -->
<section class="hero-section">
    <div class="container text-center">
        <h1><i class="bi bi-book-half"></i> Katalog Buku Perpustakaan</h1>
        <p class="lead mb-4">Temukan buku yang Anda cari dari koleksi perpustakaan kami</p>
        <div class="search-box">
            <form method="get" action="<?php echo base_url('katalog'); ?>" class="d-flex">
                <input type="text" name="keyword" class="form-control" 
                       placeholder="Cari berdasarkan judul, pengarang, penerbit, ISBN..."
                       value="<?php echo htmlspecialchars($keyword ?: ''); ?>">
                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-search"></i> Cari
                </button>
            </form>
        </div>
    </div>
</section>

<div class="container">
    <!-- Result Info -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="result-info">
            <?php if (!empty($keyword)): ?>
                Hasil pencarian "<strong><?php echo htmlspecialchars($keyword); ?></strong>": 
                <strong><?php echo number_format($total_rows); ?></strong> buku ditemukan
                <a href="<?php echo base_url('katalog'); ?>" class="ms-2 text-decoration-none">
                    <i class="bi bi-x-circle"></i> Hapus filter
                </a>
            <?php else: ?>
                Menampilkan <strong><?php echo number_format($total_rows); ?></strong> buku
            <?php endif; ?>
        </div>
        <div class="result-info">
            Halaman <?php echo $current_page; ?> dari <?php echo $total_pages; ?>
        </div>
    </div>

    <!-- Book Cards Grid -->
    <?php if (empty($books)): ?>
        <div class="text-center py-5">
            <i class="bi bi-search" style="font-size: 3rem; color: #dee2e6;"></i>
            <h4 class="mt-3 text-muted">Tidak ada buku ditemukan</h4>
            <p class="text-muted">Coba gunakan kata kunci yang berbeda</p>
            <a href="<?php echo base_url('katalog'); ?>" class="btn btn-primary">
                <i class="bi bi-arrow-left"></i> Kembali ke Katalog
            </a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($books as $book): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card book-card">
                        <div class="card-header">
                            <h6><?php echo htmlspecialchars($book->judul); ?></h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-2">
                                <span class="book-info-label">Pengarang</span><br>
                                <span class="book-info-value">
                                    <i class="bi bi-person-fill text-primary"></i>
                                    <?php echo htmlspecialchars($book->pengarang ?: '-'); ?>
                                </span>
                            </div>
                            <div class="mb-2">
                                <span class="book-info-label">Penerbit</span><br>
                                <span class="book-info-value">
                                    <i class="bi bi-building text-secondary"></i>
                                    <?php echo htmlspecialchars($book->penerbit ?: '-'); ?>
                                </span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <?php if (!empty($book->tahun_terbit)): ?>
                                    <span class="badge badge-tahun"><?php echo htmlspecialchars($book->tahun_terbit); ?></span>
                                <?php endif; ?>
                                <span class="badge badge-eksemplar">
                                    <i class="bi bi-journals"></i> <?php echo $book->eksemplar; ?> eksemplar
                                </span>
                            </div>
                            <?php if (!empty($book->nomor_induk)): ?>
                                <div class="mb-2">
                                    <span class="book-info-label">No. Induk</span><br>
                                    <span class="book-info-value text-muted small"><?php echo htmlspecialchars($book->nomor_induk); ?></span>
                                </div>
                            <?php endif; ?>
                            <a href="<?php echo base_url('katalog/detail/' . $book->id); ?>" class="btn btn-outline-primary btn-sm w-100 mt-2">
                                <i class="bi bi-eye"></i> Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
            <nav class="mt-4 d-flex justify-content-center">
                <ul class="pagination">
                    <?php if ($current_page > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="<?php echo base_url('katalog?page=' . ($current_page - 1) . (!empty($keyword) ? '&keyword=' . urlencode($keyword) : '')); ?>">
                                <i class="bi bi-chevron-left"></i>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php
                    $start_page = max(1, $current_page - 2);
                    $end_page = min($total_pages, $current_page + 2);
                    
                    if ($start_page > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="<?php echo base_url('katalog?page=1' . (!empty($keyword) ? '&keyword=' . urlencode($keyword) : '')); ?>">1</a>
                        </li>
                        <?php if ($start_page > 2): ?>
                            <li class="page-item disabled"><span class="page-link">...</span></li>
                        <?php endif; ?>
                    <?php endif; ?>

                    <?php for ($i = $start_page; $i <= $end_page; $i++): ?>
                        <li class="page-item <?php echo ($i == $current_page) ? 'active' : ''; ?>">
                            <a class="page-link" href="<?php echo base_url('katalog?page=' . $i . (!empty($keyword) ? '&keyword=' . urlencode($keyword) : '')); ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>

                    <?php if ($end_page < $total_pages): ?>
                        <?php if ($end_page < $total_pages - 1): ?>
                            <li class="page-item disabled"><span class="page-link">...</span></li>
                        <?php endif; ?>
                        <li class="page-item">
                            <a class="page-link" href="<?php echo base_url('katalog?page=' . $total_pages . (!empty($keyword) ? '&keyword=' . urlencode($keyword) : '')); ?>"><?php echo $total_pages; ?></a>
                        </li>
                    <?php endif; ?>

                    <?php if ($current_page < $total_pages): ?>
                        <li class="page-item">
                            <a class="page-link" href="<?php echo base_url('katalog?page=' . ($current_page + 1) . (!empty($keyword) ? '&keyword=' . urlencode($keyword) : '')); ?>">
                                <i class="bi bi-chevron-right"></i>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>
