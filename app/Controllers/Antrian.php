<?php

namespace App\Controllers;

use App\Models\AntrianModel;

class Antrian extends BaseController
{
    public function index()
    {
        return view('antrian', ['nomor' => (new AntrianModel())->sekarang()]);
    }

    public function selanjutnya()
    {
        $nomor = (new AntrianModel())->selanjutnya();

        return $nomor === null
            ? $this->gagal('Nomor antrian sudah mencapai batas maksimum.')
            : $this->balas($nomor);
    }

    public function manual()
    {
        $input = (string) $this->request->getPost('nomor');

        if (! ctype_digit($input) || (int) $input < 1 || (int) $input > AntrianModel::MAKS) {
            return $this->gagal('Isi nomor antara 1 sampai ' . AntrianModel::MAKS . '.');
        }

        (new AntrianModel())->atur((int) $input);

        return $this->balas((int) $input);
    }

    public function ulang()
    {
        return $this->balas((new AntrianModel())->sekarang());
    }

    private function balas(int $nomor)
    {
        return $this->response->setJSON(['nomor' => $nomor, 'csrf' => csrf_hash()]);
    }

    private function gagal(string $pesan)
    {
        return $this->response->setStatusCode(422)
            ->setJSON(['pesan' => $pesan, 'csrf' => csrf_hash()]);
    }
}
