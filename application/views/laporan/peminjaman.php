<div class="content-wrapper">
    <section class="content-header">
        <h1>Laporan Peminjaman Barang</h1>
    </section>

    <section class="content">
        <div class="box">
            <div class="box-header with-border">
                <h3 class="box-title">
                    <i class="fa fa-filter"></i> Filter Periode
                </h3>
            </div>
            <div class="box-body">
                <?= form_open('laporan/peminjaman', ['class' => 'form-inline']) ?>
                <div class="form-group">
                    <label>Dari Tanggal:</label>
                    <input type="date" name="tanggal_dari" class="form-control"
                        value="<?= isset($tanggal_dari) ? $tanggal_dari : '' ?>" required>
                </div>
                <div class="form-group">
                    <label>Sampai Tanggal:</label>
                    <input type="date" name="tanggal_sampai" class="form-control"
                        value="<?= isset($tanggal_sampai) ? $tanggal_sampai : '' ?>" required>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-search"></i> Tampilkan
                </button>
                <a href="<?= site_url('laporan') ?>" class="btn btn-default">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>
                <?= form_close() ?>
            </div>
        </div>

        <?php if (isset($peminjaman) && count($peminjaman) > 0): ?>
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">
                        <i class="fa fa-list"></i> Hasil Laporan
                    </h3>
                    <div class="box-tools">
                        <a href="<?= site_url('laporan/print_peminjaman?dari=' . $tanggal_dari . '&sampai=' . $tanggal_sampai) ?>"
                            target="_blank" class="btn btn-primary">
                            <i class="fa fa-print"></i> Print Laporan
                        </a>
                    </div>
                </div>
                <div class="box-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="table-laporan">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>ID Peminjaman</th>
                                    <th>Nama Peminjam</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Tanggal Kembali</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1;
                                foreach ($peminjaman as $p): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td>#<?= $p->PEMINJAMAN_ID ?></td>
                                        <td><?= htmlspecialchars($p->NAMA_PEMINJAM, ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= $p->TANGGAL_PINJAM ?></td>
                                        <td><?= $p->TANGGAL_KEMBALI ?></td>
                                        <td>
                                            <span class="label label-<?= $p->STATUS_PEMINJAMAN == 'Dipinjam' ? 'warning' : 'success' ?>">
                                                <?= htmlspecialchars($p->STATUS_PEMINJAMAN, ENT_QUOTES, 'UTF-8') ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php elseif (isset($peminjaman)): ?>
            <div class="callout callout-info">
                <h4><i class="fa fa-info"></i> Info</h4>
                <p>Tidak ada data peminjaman pada periode yang dipilih.</p>
            </div>
        <?php endif; ?>
    </section>
</div>

<script>
    $(document).ready(function() {
        $('#table-laporan').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
            }
        });
    });
</script>