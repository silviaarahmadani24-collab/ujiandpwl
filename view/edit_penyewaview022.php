<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Edit Data Penyewa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php if (!empty($psn)) echo "<script>alert('" . addslashes($psn) . "');</script>"; ?>
<div class="container-fluid p-4">
    <h5 class="mb-3">Edit Data Penyewa</h5>
    <div class="card">
        <div class="card-header bg-warning">Form Edit Data Penyewa</div>
        <div class="card-body">
            <form action="<?= base_url('Penyewa_C022/ubah') ?>" method="post" enctype="multipart/form-data">
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label><b>Username (User Pelanggan)</b></label>
                        <input type="text" name="user_plg022" class="form-control" value="<?= htmlspecialchars($p['user_plg022']) ?>" readonly>
                    </div>
                    <div class="form-group col-md-6">
                        <label><b>Kata Sandi (Password)</b></label>
                        <input type="password" name="sandi022" class="form-control" placeholder="Kosongkan jika tidak diganti">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label><b>NIK</b></label>
                        <input type="text" name="nik022" class="form-control" value="<?= htmlspecialchars($p['Nik022']) ?>" required>
                    </div>
                    <div class="form-group col-md-4">
                        <label><b>Nama Lengkap</b></label>
                        <input type="text" name="nm_lngkp022" class="form-control" value="<?= htmlspecialchars($p['nm_lngkp022']) ?>" required>
                    </div>
                    <div class="form-group col-md-4">
                        <label><b>No. Handphone</b></label>
                        <input type="text" name="no_hp022" class="form-control" value="<?= htmlspecialchars($p['no_hp022']) ?>" required>
                    </div>
                </div>
                <div class="form-group">
                    <label><b>Alamat Lengkap</b></label>
                    <textarea name="almt_lngkp022" class="form-control" rows="3" required><?= htmlspecialchars($p['almt_lngkp022']) ?></textarea>
                </div>
                <h6 class="mt-3">Dokumen Identitas</h6>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label><b>Foto KTP (ft_ktp)</b></label><br>
                        <?php if ($p['ft_ktp']) : ?><img src="<?= base_url('img/penyewa/' . $p['ft_ktp']) ?>" width="100"><br><?php endif; ?>
                        <input type="file" name="ft_ktp022" class="form-control-file" accept=".jpg,.jpeg,.png">
                        <small class="text-muted">Kosongkan jika tidak diganti.</small>
                    </div>
                    <div class="form-group col-md-6">
                        <label><b>Foto SIM A (ft_sim_a)</b></label><br>
                        <?php if ($p['ft_sim_a']) : ?><img src="<?= base_url('img/penyewa/' . $p['ft_sim_a']) ?>" width="100"><br><?php endif; ?>
                        <input type="file" name="ft_sim_a022" class="form-control-file" accept=".jpg,.jpeg,.png">
                        <small class="text-muted">Kosongkan jika tidak diganti.</small>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
                <a href="<?= base_url('Penyewa_C022/index') ?>" class="btn btn-secondary btn-sm">Kembali</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>