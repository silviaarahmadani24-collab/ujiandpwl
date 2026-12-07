<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="<?= base_url('Mobil_C/index') ?>">Master Mobil</a>
                        </li>
                        <li class="breadcrumb-item active">Edit Mobil</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            <div class="card card-warning">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-car"></i>
                        Form Edit Data Mobil
                    </h3>
                </div>

                <form action="<?= base_url('Mobil_C/UpdateMobil') ?>" method="post"
                    enctype="multipart/form-data">

                    <div class="card-body">
                        <div class="form-group">
                            <label for="no_plat">No. Plat</label>
                            <input type="text" class="form-control" id="no_plat" name="no_plat"
                                value="<?= $mobil['no_plat'] ?>" readonly>
                        </div>

                        <div class="form-group">
                            <label for="nm_mobil">Nama Mobil</label>
                            <input type="text" class="form-control" id="nm_mobil" name="nm_mobil"
                                value="<?= $mobil['nm_mobil'] ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="nkursi">Jumlah Kursi</label>
                            <input type="number" class="form-control" id="nkursi" name="nkursi"
                                value="<?= $mobil['nkursi'] ?>" min="1" required>
                        </div>

                        <div class="form-group">
                            <label for="nbagasi">Jumlah Bagasi</label>
                            <input type="number" class="form-control" id="nbagasi" name="nbagasi"
                                value="<?= $mobil['nbagasi'] ?>" min="0" required>
                        </div>

                        <div class="form-group">
                            <label for="jns_mobil">Jenis Mobil</label>
                            <input type="text" class="form-control" id="jns_mobil" name="jns_mobil"
                                value="<?= $mobil['jns_mobil'] ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="transmisi">Transmisi</label>
                            <select class="form-control" id="transmisi" name="transmisi" required>
                                <option value="Manual" <?= $mobil['transmisi'] == 'Manual' ? 'selected' : '' ?>>Manual</option>
                                <option value="Matic" <?= $mobil['transmisi'] == 'Matic' ? 'selected' : '' ?>>Matic</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="thn_buat">Tahun Pembuatan</label>
                            <input type="number" class="form-control" id="thn_buat" name="thn_buat"
                                value="<?= $mobil['thn_buat'] ?>" min="1990" max="2100" required>
                        </div>

                        <h5><i class="fas fa-camera"></i> Foto Mobil</h5>
                        <p class="text-muted">Kosongkan jika tidak ingin mengganti foto.</p>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="ft_depan">Foto Depan</label><br>
                                    <img src="<?= base_url('img/' . $mobil['ft_depan']) ?>" style="width: 100px; height: auto;"><br>
                                    <input type="file" class="form-control" id="ft_depan" name="ft_depan" accept=".jpg,.jpeg,.png">
                                    <small class="text-muted">Format JPG, JPEG atau PNG</small>
                                    <input type="text" name="ft_depan_asli" value="<?= $mobil['ft_depan'] ?>" hidden>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="ft_blkg">Foto Belakang</label><br>
                                    <img src="<?= base_url('img/' . $mobil['ft_blkg']) ?>" style="width: 100px; height: auto;"><br>
                                    <input type="file" class="form-control" id="ft_blkg" name="ft_blkg" accept=".jpg,.jpeg,.png">
                                    <small class="text-muted">Format JPG, JPEG atau PNG</small>
                                    <input type="text" name="ft_blkg_asli" value="<?= $mobil['ft_blkg'] ?>" hidden>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="ft_interior">Foto Interior</label><br>
                                    <img src="<?= base_url('img/' . $mobil['ft_interior']) ?>" style="width: 100px; height: auto;"><br>
                                    <input type="file" class="form-control" id="ft_interior" name="ft_interior" accept=".jpg,.jpeg,.png">
                                    <small class="text-muted">Format JPG, JPEG atau PNG</small>
                                    <input type="text" name="ft_interior_asli" value="<?= $mobil['ft_interior'] ?>" hidden>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="hrg_hari">Biaya Per Hari</label>
                            <input type="number" class="form-control" id="hrg_hari" name="hrg_hari"
                                value="<?= $mobil['hrg_hari'] ?>" min="0" step="0.01" required>
                        </div>

                        <div class="form-group">
                            <label for="cttn_unit">Catatan Unit</label>
                            <textarea class="form-control" id="cttn_unit" name="cttn_unit" rows="3"><?= $mobil['cttn_unit'] ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="status_unit">Status Unit</label>
                            <select class="form-control" id="status_unit" name="status_unit" required>
                                <option value="Tersedia" <?= $mobil['status_unit'] == 'Tersedia' ? 'selected' : '' ?>>Tersedia</option>
                                <option value="Disewa" <?= $mobil['status_unit'] == 'Disewa' ? 'selected' : '' ?>>Disewa</option>
                                <option value="Perawatan" <?= $mobil['status_unit'] == 'Perawatan' ? 'selected' : '' ?>>Perawatan</option>
                            </select>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save"></i> Update
                        </button>
                        <a href="<?= base_url('Mobil_C/index') ?>" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>

        </div>
    </section>
</div>