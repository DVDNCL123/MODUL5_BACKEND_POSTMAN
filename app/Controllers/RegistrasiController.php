<?php namespace App\Controllers;

use App\Models\MemberModel;

class RegistrasiController extends BaseController {

    public function create()
    {
        $model = new MemberModel();
        // Mengambil data JSON dari body request
        $data = $this->request->getJSON();

        // Validasi input sederhana (Nama, email, password harus ada)
        if (!isset($data->nama) || !isset($data->email) || !isset($data->password)) {
            // Kirim respons error jika data tidak lengkap
            return $this->failResponse("Nama, email, dan password diperlukan", 400);
        }
        
        // **START: Tambahan Validasi Panjang Password**
        if (strlen($data->password) < 8) {
            return $this->failResponse("Password minimal 8 karakter", 400); // [cite: 335]
        }
        // **END: Tambahan Validasi Panjang Password**

        // Pengecekan duplikasi email
        if ($model->where('email', $data->email)->first()) {
            return $this->failResponse("Email sudah terdaftar", 400);
        }

        try {
            // Hashing ditangani otomatis oleh Model
            $model->insert([
                'nama' => $data->nama,
                'email' => $data->email,        
                'password' => $data->password
            ]);

            // Kirim respons sukses dengan kode 201 Created
            return $this->successResponse("Registrasi berhasil", [], 201);

        } catch (\Exception $e) {
            return $this->failResponse("Gagal mendaftar: " . $e->getMessage(), 500);
        }
    }
}