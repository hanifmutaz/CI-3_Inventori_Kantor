<div class="content-wrapper">
    <section class="content-header">
        <h1>Data Pengembalian Barang</h1>
    </section>

    <section class="content">
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <?= $this->session->flashdata('success') ?>
            </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <?= $this->session->flashdata('error') ?>
            </div>
        <?php endif; ?>

        <div class="box">
            <div class="box-header">
                <h3 class="box-title">
                    <i class="fa fa-list"></i> Daftar Pengembalian
                </h3>
            </div>
            <div class="box-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="table-pengembalian">
                        <thead>
                            <tr>
                                <th width="50">No</th>
                                <th>ID Pengembalian</th>
                                <th>Nama Peminjam</th>
                                <th>Tanggal Dikembalikan</th>
                                <th>Catatan</th>
                                <th width="100">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($pengembalian) > 0): ?>
                                <?php $no = 1;
                                foreach ($pengembalian as $p): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td>
                                            <span class="label label-success">
                                                #<?= $p->PENGEMBALIAN_ID ?>
                                            </span>
                                        </td>
                                        <td>
                                            <i class="fa fa-user"></i>
                                            <?= htmlspecialchars($p->NAMA_PEMINJAM, ENT_QUOTES, 'UTF-8') ?>
                                        </td>
                                        <td>
                                            <i class="fa fa-calendar"></i>
                                            <?= $p->TANGGAL_DIKEMBALIKAN ?>
                                        </td>
                                        <td><?= htmlspecialchars($p->CATATAN, ENT_QUOTES, 'UTF-8') ?></td>
                                        <td>
                                            <a href="<?= site_url('pengembalian/detail/' . $p->PENGEMBALIAN_ID) ?>"
                                                class="btn btn-sm btn-info">
                                                <i class="fa fa-eye"></i> Detail
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center">Belum ada data pengembalian</td>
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
        $('#table-pengembalian').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
            },
            "order": [
                [0, "desc"]
            ]
        });
    });
</script>