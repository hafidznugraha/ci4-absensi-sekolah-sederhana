<?php

namespace App\Controllers;

use App\Models\JadwalModel;
use App\Models\UserModel;
use Dompdf\Dompdf;

class Admin extends BaseController
{
    protected function generatePdf($view, $data, $filename = 'file.pdf', $orientation = 'portrait')
    {
        $dompdf = new Dompdf();

        $html = view($view, $data);

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', $orientation);
        $dompdf->render();

        $dompdf->stream($filename, ['Attachment' => false]);
        exit();
    }

    public function index()
    {
        return redirect()->to('/admin/dashboard');
    }

    public function dashboard()
    {
        $userModel   = new UserModel();
        $jadwalModel = new JadwalModel();

        $data = [
            'totalSiswa'  => $userModel->where('role', 'siswa')->countAllResults(),
            'totalGuru'   => $userModel->where('role', 'guru')->countAllResults(),
            'totalJadwal' => $jadwalModel->countAll(),
            'totalAkun'   => $userModel->countAll()
        ];

        return view('admin/dashboard', $data);
    }

    public function siswa()
    {
        $userModel = new UserModel();

        $data['siswa'] = $userModel
            ->where('role', 'siswa')
            ->findAll();

        return view('admin/siswa', $data);
    }

    public function rekapSiswaPdf()
    {
        $userModel = new UserModel();

        $data['siswa'] = $userModel
            ->where('role', 'siswa')
            ->findAll();

        return $this->generatePdf(
            'admin/rekap_siswa_pdf',
            $data,
            'rekap-data-siswa.pdf'
        );
    }

    public function tambahSiswa()
    {
        $db = \Config\Database::connect();

        $data = [
            'nama'       => $this->request->getPost('nama'),
            'nis'        => $this->request->getPost('nis'),
            'email'      => $this->request->getPost('email') . '@sekolah.com',
            'password'   => $this->request->getPost('password'),
            'role'       => 'siswa',
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $db->table('users')->insert($data);

        return redirect()->to(base_url('admin/siswa'))
            ->with('success', 'Siswa berhasil ditambahkan.');
    }

    public function updateSiswa()
    {
        $id          = $this->request->getPost('id');
        $emailPrefix = trim($this->request->getPost('email_prefix'));

        $data = [
            'nama'  => $this->request->getPost('nama'),
            'nis'   => $this->request->getPost('nis'),
            'email' => $emailPrefix . '@sekolah.com',
        ];

        $password = $this->request->getPost('password');

        if (!empty($password)) {
            $data['password'] = $password;
        }

        $userModel = new UserModel();
        $userModel->update($id, $data);

        return redirect()->to(base_url('admin/siswa'));
    }

    public function hapusSiswa($id)
    {
        $userModel = new UserModel();
        $userModel->delete($id);

        return redirect()->to(base_url('admin/siswa'));
    }

    public function guru()
    {
        $userModel = new UserModel();

        $data['guru'] = $userModel
            ->where('role', 'guru')
            ->findAll();

        return view('admin/guru', $data);
    }

    public function rekapGuruPdf()
    {
        $userModel = new UserModel();

        $data['guru'] = $userModel
            ->where('role', 'guru')
            ->findAll();

        return $this->generatePdf(
            'admin/rekap_guru_pdf',
            $data,
            'rekap-data-guru.pdf'
        );
    }

    public function tambahGuru()
    {
        $data = [
            'nama'     => $this->request->getPost('nama'),
            'email'    => $this->request->getPost('email_prefix') . '@guru.com',
            'password' => $this->request->getPost('password'),
            'role'     => 'guru'
        ];

        $userModel = new UserModel();
        $userModel->insert($data);

        return redirect()->to(base_url('admin/guru'));
    }

    public function updateGuru()
    {
        $id = $this->request->getPost('id');

        $data = [
            'nama'  => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email_prefix') . '@guru.com',
        ];

        $password = $this->request->getPost('password');

        if (!empty($password)) {
            $data['password'] = $password;
        }

        $userModel = new UserModel();
        $userModel->update($id, $data);

        return redirect()->to(base_url('admin/guru'));
    }

    public function hapusGuru($id)
    {
        $userModel = new UserModel();
        $userModel->delete($id);

        return redirect()->to(base_url('admin/guru'));
    }

    public function jadwal()
    {
        $jadwalModel = new JadwalModel();

        $data['jadwal'] = $jadwalModel
            ->orderBy("
                CASE
                    WHEN hari = 'Senin' THEN 1
                    WHEN hari = 'Selasa' THEN 2
                    WHEN hari = 'Rabu' THEN 3
                    WHEN hari = 'Kamis' THEN 4
                    WHEN hari = 'Jumat' THEN 5
                    ELSE 99
                END
            ", '', false)
            ->orderBy('jam_mulai', 'ASC')
            ->findAll();

        return view('admin/jadwal', $data);
    }

    public function tambahJadwal()
    {
        $jadwalModel = new JadwalModel();

        $hari       = $this->request->getPost('hari');
        $mapel      = $this->request->getPost('mapel');
        $jamMulai   = $this->request->getPost('jam_mulai');
        $jamSelesai = $this->request->getPost('jam_selesai');

        if ($error = $this->validateJadwal($jadwalModel, $hari, $jamMulai, $jamSelesai)) {
            return redirect()->back()->with('error', $error);
        }

        $jadwalModel->insert([
            'hari'        => $hari,
            'mapel'       => $mapel,
            'jam_mulai'   => $jamMulai,
            'jam_selesai' => $jamSelesai,
        ]);

        return redirect()->to(base_url('admin/jadwal'));
    }

    public function updateJadwal()
    {
        $jadwalModel = new JadwalModel();

        $id         = (int) $this->request->getPost('id');
        $hari       = $this->request->getPost('hari');
        $mapel      = $this->request->getPost('mapel');
        $jamMulai   = $this->request->getPost('jam_mulai');
        $jamSelesai = $this->request->getPost('jam_selesai');

        if ($error = $this->validateJadwal($jadwalModel, $hari, $jamMulai, $jamSelesai, $id)) {
            return redirect()->back()->with('error', $error);
        }

        $jadwalModel->update($id, [
            'hari'        => $hari,
            'mapel'       => $mapel,
            'jam_mulai'   => $jamMulai,
            'jam_selesai' => $jamSelesai,
        ]);

        return redirect()->to(base_url('admin/jadwal'));
    }

    /**
     * Validasi jam selesai dan bentrok jadwal di hari yang sama.
     */
    private function validateJadwal(JadwalModel $jadwalModel, string $hari, string $jamMulai, string $jamSelesai, ?int $excludeId = null): ?string
    {
        if ($jamSelesai <= $jamMulai) {
            return 'Jam selesai harus lebih besar dari jam mulai.';
        }

        $query = $jadwalModel->where('hari', $hari);
        if ($excludeId !== null) {
            $query->where('id !=', $excludeId);
        }

        $bentrok = $query
            ->groupStart()
            ->where("'$jamMulai' < jam_selesai")
            ->where("'$jamSelesai' > jam_mulai")
            ->groupEnd()
            ->first();

        if ($bentrok) {
            return 'Jadwal bentrok dengan jadwal lain di hari yang sama.';
        }

        return null;
    }

    public function hapusJadwal($id)
    {
        $jadwalModel = new JadwalModel();
        $jadwalModel->delete($id);

        return redirect()->to(base_url('admin/jadwal'));
    }

    public function rekapJadwalPdf()
    {
        $jadwalModel = new JadwalModel();

        $data['jadwal'] = $jadwalModel
            ->orderBy("
                CASE
                    WHEN hari = 'Senin' THEN 1
                    WHEN hari = 'Selasa' THEN 2
                    WHEN hari = 'Rabu' THEN 3
                    WHEN hari = 'Kamis' THEN 4
                    WHEN hari = 'Jumat' THEN 5
                    ELSE 99
                END
            ", '', false)
            ->orderBy('jam_mulai', 'ASC')
            ->findAll();

        return $this->generatePdf(
            'admin/rekap_jadwal_pdf',
            $data,
            'rekap-jadwal.pdf'
        );
    }
}