<?php

namespace App\Models;

use CodeIgniter\Model;

class AntrianModel extends Model
{
    public const MAKS = 9999;

    protected $table      = 'antrian';
    protected $primaryKey = 'tanggal';

    public function sekarang(): int
    {
        $row = $this->db->table($this->table)
            ->where('tanggal', date('Y-m-d'))->get()->getRowArray();

        return (int) ($row['nomor'] ?? 0);
    }

    private function siapkanHariIni(): void
    {
        $this->db->table($this->table)->ignore(true)
            ->insert(['tanggal' => date('Y-m-d'), 'nomor' => 0]);
    }

    /** Naik 1 secara atomik. null jika sudah mencapai batas. */
    public function selanjutnya(): ?int
    {
        $this->siapkanHariIni();
        $this->db->transStart();
        $this->db->table($this->table)
            ->set('nomor', 'nomor + 1', false)
            ->where('tanggal', date('Y-m-d'))
            ->where('nomor <', self::MAKS)
            ->update();
        $nomor = $this->db->affectedRows() > 0 ? $this->sekarang() : null;
        $this->db->transComplete();

        return $nomor;
    }

    public function atur(int $nomor): void
    {
        $this->siapkanHariIni();
        $this->db->table($this->table)
            ->where('tanggal', date('Y-m-d'))
            ->update(['nomor' => $nomor]);
    }
}
