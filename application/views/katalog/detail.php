<!-- Book Detail Page -->
<div class="container mt-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>">Beranda</a></li>
            <li class="breadcrumb-item"><a href="<?php echo base_url('katalog'); ?>">Katalog</a></li>
            <li class="breadcrumb-item active"><?php echo htmlspecialchars($book->judul); ?></li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-header text-white" style="background: linear-gradient(135deg, #2c3e50, #3498db); border-radius: 12px 12px 0 0; padding: 25px;">
                    <h3 class="mb-0"><i class="bi bi-book"></i> <?php echo htmlspecialchars($book->judul); ?></h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped detail-table mb-0">
                        <tbody>
                            <tr>
                                <th><i class="bi bi-hash"></i> Nomor Urut</th>
                                <td><?php echo htmlspecialchars($book->nomor_urut ?: '-'); ?></td>
                            </tr>
                            <tr>
                                <th><i class="bi bi-upc-scan"></i> Nomor Induk</th>
                                <td><?php echo htmlspecialchars($book->nomor_induk ?: '-'); ?></td>
                            </tr>
                            <tr>
                                <th><i class="bi bi-person-fill"></i> Pengarang</th>
                                <td><?php echo htmlspecialchars($book->pengarang ?: '-'); ?></td>
                            </tr>
                            <tr>
                                <th><i class="bi bi-book-half"></i> Judul</th>
                                <td><strong><?php echo htmlspecialchars($book->judul); ?></strong></td>
                            </tr>
                            <?php if (!empty($book->cetakan)): ?>
                            <tr>
                                <th><i class="bi bi-printer"></i> Cetakan</th>
                                <td><?php echo htmlspecialchars($book->cetakan); ?></td>
                            </tr>
                            <?php endif; ?>
                            <tr>
                                <th><i class="bi bi-building"></i> Penerbit</th>
                                <td><?php echo htmlspecialchars($book->penerbit ?: '-'); ?></td>
                            </tr>
                            <tr>
                                <th><i class="bi bi-calendar3"></i> Tahun Terbit</th>
                                <td>
                                    <?php if (!empty($book->tahun_terbit)): ?>
                                        <span class="badge bg-warning text-dark"><?php echo htmlspecialchars($book->tahun_terbit); ?></span>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <th><i class="bi bi-geo-alt"></i> Sumber / Asal</th>
                                <td><?php echo htmlspecialchars($book->sumber_asal ?: '-'); ?></td>
                            </tr>
                            <tr>
                                <th><i class="bi bi-journals"></i> Eksemplar</th>
                                <td>
                                    <span class="badge bg-success"><?php echo $book->eksemplar; ?> eksemplar</span>
                                </td>
                            </tr>
                            <?php if (!empty($book->harga)): ?>
                            <tr>
                                <th><i class="bi bi-cash"></i> Harga</th>
                                <td>Rp <?php echo number_format((int)$book->harga, 0, ',', '.'); ?></td>
                            </tr>
                            <?php endif; ?>
                            <?php if (!empty($book->isbn)): ?>
                            <tr>
                                <th><i class="bi bi-upc"></i> ISBN</th>
                                <td><?php echo htmlspecialchars($book->isbn); ?></td>
                            </tr>
                            <?php endif; ?>
                            <?php if (!empty($book->tanggal)): ?>
                            <tr>
                                <th><i class="bi bi-calendar-event"></i> Tanggal</th>
                                <td><?php echo htmlspecialchars($book->tanggal); ?></td>
                            </tr>
                            <?php endif; ?>
                            <?php if (!empty($book->tanggal_penerimaan)): ?>
                            <tr>
                                <th><i class="bi bi-calendar-check"></i> Tanggal Penerimaan</th>
                                <td><?php echo htmlspecialchars($book->tanggal_penerimaan); ?></td>
                            </tr>
                            <?php endif; ?>
                            <?php if (!empty($book->keterangan)): ?>
                            <tr>
                                <th><i class="bi bi-info-circle"></i> Keterangan</th>
                                <td><?php echo htmlspecialchars($book->keterangan); ?></td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4 mt-4 mt-lg-0">
            <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-body text-center p-4">
                    <div style="font-size: 4rem; color: #3498db;">
                        <i class="bi bi-book"></i>
                    </div>
                    <h5 class="mt-2"><?php echo htmlspecialchars($book->judul); ?></h5>
                    <p class="text-muted"><?php echo htmlspecialchars($book->pengarang ?: 'Penulis tidak diketahui'); ?></p>
                    <hr>
                    <div class="d-grid gap-2">
                        <a href="<?php echo base_url('katalog'); ?>" class="btn btn-primary">
                            <i class="bi bi-arrow-left"></i> Kembali ke Katalog
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
