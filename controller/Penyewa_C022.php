<?php
class Penyewa_C022 extends Controller
{
    private $base = '/dpwl_silvia_022/';

    private function pindah($url, $pesan)
    {
        $this->session->set_flashdata('pesan', $pesan);
        header('Location: ' . $this->base . $url);
        exit;
    }

    // simpan file upload ke img/penyewa/, return nama file ('' kalau tidak ada / tidak valid)
    private function upload($field, $lama = '')
    {
        if (empty($_FILES[$field]['name']) || $_FILES[$field]['error'] !== 0) return $lama;
        $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png']) || $_FILES[$field]['size'] > 2 * 1024 * 1024) return $lama;
        $nama = uniqid($field . '_') . '.' . $ext;
        move_uploaded_file($_FILES[$field]['tmp_name'], './img/penyewa/' . $nama);
        if ($lama && file_exists('./img/penyewa/' . $lama)) unlink('./img/penyewa/' . $lama);
        return $nama;
    }

    public function index()
    {
        $m = $this->load->model('m_master/Penyewa_M022');
        $data['dtpenyewa'] = $m->semua();
        $data['psn'] = $this->session->set_flashdata('pesan');
        $this->load->view('penyewa_listview022', $data);
    }

    public function tambah()
    {
        $data['psn'] = $this->session->set_flashdata('pesan');
        $this->load->view('create_penyewaview022', $data);
    }

    public function simpan()
    {
        $m = $this->load->model('m_master/Penyewa_M022');
        $user = trim($_POST['user_plg022'] ?? '');
        if ($user === '' || empty($_POST['sandi022'])) {
            $this->pindah('Penyewa_C022/tambah', 'Username dan sandi wajib diisi');
        }
        if ($m->cekuser($user)) {
            $this->pindah('Penyewa_C022/tambah', 'Username sudah dipakai');
        }
        $d = [
            'user'   => $user,
            'sandi'  => password_hash($_POST['sandi022'], PASSWORD_DEFAULT),
            'nik'    => $_POST['nik022'] ?? '',
            'nama'   => $_POST['nm_lngkp022'] ?? '',
            'hp'     => $_POST['no_hp022'] ?? '',
            'alamat' => $_POST['almt_lngkp022'] ?? '',
            'ktp'    => $this->upload('ft_ktp022'),
            'sim'    => $this->upload('ft_sim_a022'),
        ];
        $ok = $m->simpan($d);
        $this->pindah('Penyewa_C022/index', $ok ? 'Data berhasil disimpan' : 'Data gagal disimpan');
    }

    public function edit()
    {
        $m = $this->load->model('m_master/Penyewa_M022');
        $data['p'] = $m->detail($this->get('id'));
        if (!$data['p']) $this->pindah('Penyewa_C022/index', 'Data tidak ditemukan');
        $data['psn'] = $this->session->set_flashdata('pesan');
        $this->load->view('edit_penyewaview022', $data);
    }

    public function ubah()
    {
        $m = $this->load->model('m_master/Penyewa_M022');
        $user = $_POST['user_plg022'] ?? '';
        $lama = $m->detail($user);
        if (!$lama) $this->pindah('Penyewa_C022/index', 'Data tidak ditemukan');

        $d = [
            'user'   => $user,
            'sandi'  => !empty($_POST['sandi022']) ? password_hash($_POST['sandi022'], PASSWORD_DEFAULT) : $lama['Sandi022'],
            'nik'    => $_POST['nik022'] ?? '',
            'nama'   => $_POST['nm_lngkp022'] ?? '',
            'hp'     => $_POST['no_hp022'] ?? '',
            'alamat' => $_POST['almt_lngkp022'] ?? '',
            'ktp'    => $this->upload('ft_ktp022', $lama['ft_ktp']),
            'sim'    => $this->upload('ft_sim_a022', $lama['ft_sim_a']),
        ];
        $ok = $m->ubah($d);
        $this->pindah('Penyewa_C022/index', $ok ? 'Data berhasil diubah' : 'Data gagal diubah');
    }

    public function hapus()
    {
        $m = $this->load->model('m_master/Penyewa_M022');
        $user = $_POST['user_plg022'] ?? '';
        $p = $m->detail($user);
        if ($p) {
            foreach (['ft_ktp', 'ft_sim_a'] as $f) {
                if ($p[$f] && file_exists('./img/penyewa/' . $p[$f])) unlink('./img/penyewa/' . $p[$f]);
            }
            $m->hapus($user);
        }
        $this->pindah('Penyewa_C022/index', 'Data berhasil dihapus');
    }
}