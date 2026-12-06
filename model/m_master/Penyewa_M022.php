<?php
class Penyewa_M022 extends Model
{
    public function semua()
    {
        $q = $this->db->prepare("SELECT user_plg022, Nik022, nm_lngkp022, no_hp022, almt_lngkp022, ft_ktp, ft_sim_a FROM penyewa");
        $q->execute();
        return $q->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function cekuser($user)
    {
        $q = $this->db->prepare("SELECT user_plg022 FROM penyewa WHERE user_plg022 = ?");
        $q->bind_param("s", $user);
        $q->execute();
        return $q->get_result()->num_rows > 0;
    }

    public function detail($user)
    {
        $q = $this->db->prepare("SELECT * FROM penyewa WHERE user_plg022 = ?");
        $q->bind_param("s", $user);
        $q->execute();
        return $q->get_result()->fetch_assoc();
    }

    public function simpan($d)
    {
        $q = $this->db->prepare("INSERT INTO penyewa (user_plg022, Sandi022, Nik022, nm_lngkp022, no_hp022, almt_lngkp022, ft_ktp, ft_sim_a) VALUES (?,?,?,?,?,?,?,?)");
        $q->bind_param("ssssssss", $d['user'], $d['sandi'], $d['nik'], $d['nama'], $d['hp'], $d['alamat'], $d['ktp'], $d['sim']);
        return $q->execute();
    }

    public function ubah($d)
    {
        $q = $this->db->prepare("UPDATE penyewa SET Sandi022=?, Nik022=?, nm_lngkp022=?, no_hp022=?, almt_lngkp022=?, ft_ktp=?, ft_sim_a=? WHERE user_plg022=?");
        $q->bind_param("ssssssss", $d['sandi'], $d['nik'], $d['nama'], $d['hp'], $d['alamat'], $d['ktp'], $d['sim'], $d['user']);
        return $q->execute();
    }

    public function hapus($user)
    {
        $q = $this->db->prepare("DELETE FROM penyewa WHERE user_plg022 = ?");
        $q->bind_param("s", $user);
        return $q->execute();
    }
}