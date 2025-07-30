<?php

namespace App\Exports;

use App\Models\TJobApply;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class CandidateExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected $candidates;

    public function __construct($candidates)
    {
        $this->candidates = $candidates;
    }

    public function collection()
    {
        return $this->candidates;
    }

    public function headings(): array
    {
        return ["Nama", "Email", "No Telepon", "Umur", "Jenis Kelamin", "Pendidikan Terakhir", "Waktu Pemberitahuan", "Pengalaman", "Gaji Bulanan", "Alamat", "Status"];
    }

    public function map($candidate): array
    {
        return [
            $candidate->mu_name,
            $candidate->mu_email,
            $candidate->mu_mobile,
            $candidate->tsd_umur,
            $candidate->tsd_gender == "L" ? 'Laki-laki' : 'Perempuan',
            $candidate->education,
            $candidate->join_notice,
            $candidate->experience,
            $candidate->formatted_salary,
            $candidate->tsd_alamat,
            $candidate->tja_active == 1 ? 'Aktif' : 'Ditolak',
        ];
    }
}
