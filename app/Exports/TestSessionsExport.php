<?php

namespace App\Exports;

use App\Models\TestSession;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TestSessionsExport implements FromCollection, WithHeadings, WithMapping
{
    protected $testId;
    protected $startDate;
    protected $endDate;

    public function __construct($testId = null, $startDate = null, $endDate = null)
    {
        $this->testId   = $testId;
        $this->startDate = $startDate;
        $this->endDate   = $endDate;
    }

    public function collection()
    {
        $query = TestSession::with(['test', 'test.questions']);

        // filter test
        if ($this->testId) {
            $query->where('test_id', $this->testId);
        }

        // filter tanggal
        if ($this->startDate && $this->endDate) {
            $query->whereBetween('created_at', [
                $this->startDate . ' 00:00:00',
                $this->endDate   . ' 23:59:59'
            ]);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'Nama Kandidat',
            'Nama Tes',
            'Skor',
            'Total Soal',
            'Status',
            'Tanggal'
        ];
    }

    public function map($session): array
    {
        return [
            $session->candidate_name,
            $session->test->name,
            $session->score,
            $session->test->questions->count(),
            $session->status,
            $session->created_at->format('d-m-Y H:i'),
        ];
    }
}
