<div class="content-wrapper">
    <section class="content-header">
        <h1>Laporan Data Barang</h1>
    </section>

    <section class="content">
        <div class="box">
            <div class="box-header with-border">
                <h3 class="box-title">
                    <i class="fa fa-cube"></i> Data Barang Inventaris
                </h3>
                <div class="box-tools">
                    <a href="<?= site_url('laporan/print_barang') ?>" target="_blank" class="btn btn-primary">
                        <i class="fa fa-print"></i> Print Laporan
                    </a>
                    <a href="<?= site_url('laporan') ?>" class="btn btn-default">
                        <i class="fa fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="box-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="table-laporan">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Lokasi</th>
                                <th>Kondisi</th>
                                <th>Jumlah</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($barang) > 0): ?>
                                <?php $no = 1;
                                foreach ($barang as $b): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= htmlspecialchars($b->KODE_BARANG, ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($b->NAMA_BARANG, ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($b->NAMA_KATEGORI, ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($b->NAMA_LOKASI, ENT_QUOTES, 'UTF-8') ?> (Lt. <?= $b->LANTAI ?>)</td>
                                        <td>
                                            <span class="label label-<?= $b->NAMA_KONDISI == 'Baik' ? 'success' : 'warning' ?>">
                                                <?= htmlspecialchars($b->NAMA_KONDISI, ENT_QUOTES, 'UTF-8') ?>
                                            </span>
                                        </td>
                                        <td><?= $b->JUMLAH ?></td>
                                        <td>
                                            <span class="label label-<?= $b->STATUS_BARANG == 'Tersedia' ? 'success' : 'warning' ?>">
                                                <?= htmlspecialchars($b->STATUS_BARANG, ENT_QUOTES, 'UTF-8') ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center">Tidak ada data</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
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