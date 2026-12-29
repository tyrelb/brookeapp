<?php

namespace App\Livewire\Reports;

use App\Enums\PaymentMethod;
use App\Services\ReportBuilder;
use Carbon\Carbon;
use Flux\Flux;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Title('Monthly report')]
class Monthly extends Component
{
    #[Url]
    public string $month = '';

    /** Payment method whose payments are open in the details modal. */
    public ?string $detailMethod = null;

    public function mount(): void
    {
        if ($this->month === '' || ! preg_match('/^\d{4}-\d{2}$/', $this->month)) {
            $this->month = now()->format('Y-m');
        }
    }

    public function previous(): void
    {
        $this->month = Carbon::createFromFormat('Y-m', $this->month)->subMonth()->format('Y-m');
        $this->detailMethod = null;
    }

    public function next(): void
    {
        $this->month = Carbon::createFromFormat('Y-m', $this->month)->addMonth()->format('Y-m');
        $this->detailMethod = null;
    }

    public function updatedMonth(): void
    {
        $this->detailMethod = null;
    }

    public function showPayments(string $method): void
    {
        if (PaymentMethod::tryFrom($method) === null) {
            return;
        }

        $this->detailMethod = $method;
        Flux::modal('payment-details')->show();
    }

    public function render(ReportBuilder $reports)
    {
        [$year, $month] = array_map('intval', explode('-', $this->month));
        $method = PaymentMethod::tryFrom($this->detailMethod ?? '');

        return view('livewire.reports.monthly', [
            'report' => $reports->monthly(auth()->user(), $year, $month),
            'selectedMethod' => $method,
            'detailPayments' => $method ? $reports->monthlyPayments(auth()->user(), $year, $month, $method) : null,
            'gstRegistered' => auth()->user()->gst_registered,
        ]);
    }
}
