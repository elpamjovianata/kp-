<?php
declare(strict_types=1);

namespace App\Models;

/** «abstract» Dosen */
abstract class Dosen extends User
{
    private string $nidn;
    private string $bidangKeahlian;

    protected function __construct(array $row)
    {
        parent::__construct($row);
        $this->nidn = $row['nidn'];
        $this->bidangKeahlian = $row['bidang_keahlian'];
    }

    public function getNidn(): string { return $this->nidn; }
    public function getBidangKeahlian(): string { return $this->bidangKeahlian; }
}
