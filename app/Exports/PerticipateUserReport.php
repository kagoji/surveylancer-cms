<?php

namespace App\Exports;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class PerticipateUserReport implements FromView
{
    /**
    * @return \Illuminate\Support\Collection
    */

    function __construct($allData) {
        $this->allData = $allData;
    }

    public function view(): View
    {
        $data = $this->allData;
        return view('excelsheet.pages.perticipate-excel-report', [
            'data' => $data
        ]);
    }
}
