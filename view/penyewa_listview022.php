<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Data Penyewa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php if (!empty($psn)) echo "<script>alert('" . addslashes($psn) . "');</script>"; ?>
<div class="container-fluid p-4">
    <h5 class="mb-3">DATA PENYEWA</h5>
    <div class="card"><div class="card-body">
        <a href="<?= base_url('Penyewa_C022/tambah') ?>" class="btn btn-primary btn-sm mb-3">+ Tambah Data Penyewa</a>
        <div class="table-responsive">
        <table class="table table-sm table-bordered">
            <thead>
                <tr>
                    <th>Username</th><th>NIK</th><th>Nama Lengkap</th><th>No. HP</th>
                    <th>Alamat Lengkap</th><th>Foto Identitas (KTP &amp; SIM A)</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($dtpenyewa as $p) : ?>
                <tr>
                    <td><?= htmlspecialchars($p['user_plg022']) ?></td>
                    <td><?= htmlspecialchars($p['Nik022']) ?></td>
                    <td><?= htmlspecialchars($p['nm_lngkp022']) ?></td>
                    <td><?= htmlspecialchars($p['no_hp022']) ?></td>
                    <td><?= htmlspecialchars($p['almt_lngkp022']) ?></td>
                    <td>
                        KTP:<br>
                        <?php if ($p['ft_ktp']) : ?><img src="<?= base_url('img/penyewa/' . $p['ft_ktp']) ?>" width="60"><?php endif; ?><br>
                        SIM A:<br>
                        <?php if ($p['ft_sim_a']) : ?><img src="<?= base_url('img/penyewa/' . $p['ft_sim_a']) ?>" width="60"><?php endif; ?>
                    </td>
                    <td>
                        <a href="<?= base_url('Penyewa_C022/edit') ?>?id=<?= urlencode($p['user_plg022']) ?>" class="btn btn-warning btn-sm">Edit</a>
                        <form action="<?= base_url('Penyewa_C022/hapus') ?>" method="post" class="d-inline"
                              onsubmit="return confirm('Yakin hapus data ini?');">
                            <input type="hidden" name="user_plg022" value="<?= htmlspecialchars($p['user_plg022']) ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    </div></div>
</div>
</body>
</html>