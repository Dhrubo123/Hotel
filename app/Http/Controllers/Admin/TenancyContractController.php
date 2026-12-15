<?php

namespace App\Http\Controllers\Admin;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Role;
use App\Models\TenancyContract;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TenancyContractController extends Controller
{
    private const SUMMARY = ['id', 'booking_id', 'details', 'revision', 'issued_at', 'signed_at'];

    public function index(Request $request)
    {
        $this->authorizeTenancy();
        $search = $request->validate(['search' => 'nullable|string|max:100'])['search'] ?? '';
        $bookingList = Booking::with([
            'tenant:id,tenant_name',
            'room.building:id,name',
            'tenancyContract:id,booking_id,issued_at,signed_at',
        ])->where(function ($query) {
            $query->where(fn ($eligible) => $eligible->where('status', '!=', Status::BOOKING_CANCELED)
                ->whereHas('tenant')->whereHas('room.building'))
                ->orWhereHas('tenancyContract');
        })->when($search !== '', function ($query) use ($search) {
            $query->where(fn ($match) => $match->where('booking_number', 'like', '%' . $search . '%')
                ->orWhereHas('tenant', fn ($tenant) => $tenant->where('tenant_name', 'like', '%' . $search . '%')));
        })->latest('id')->paginate(20)->withQueryString();

        $pageTitle = 'Tenancy Contract';
        return view('admin.booking.tenancy.index', compact('pageTitle', 'bookingList', 'search'));
    }

    public function show(Booking $booking)
    {
        $this->authorizeTenancy();
        $contract = $booking->tenancyContract()->first(self::SUMMARY);
        if (!$contract) {
            $this->checkBooking($booking);
        }
        $details = $contract?->details ?? $this->bookingDetails($booking);
        $pageTitle = 'Monthly Tenancy Contract';
        $canEdit = !$contract?->issued_at && (int) $booking->status !== Status::BOOKING_CANCELED;

        return view('admin.booking.tenancy.show', compact('pageTitle', 'booking', 'contract', 'details', 'canEdit'))
            ->with('money', fn (int $cents) => number_format($cents / 100, 2));
    }

    public function saveDraft(Request $request, Booking $booking)
    {
        $this->authorizeTenancy();
        $data = $request->validate([
            'revision' => 'required|integer|min:0',
            'tenant_name' => 'required|string|max:255',
            'nationality' => 'nullable|string|max:100',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:40',
            'identification' => 'nullable|required_without:passport|string|max:255',
            'passport' => 'nullable|string|max:100',
            'unit_type' => 'required|string|max:100',
            'documented_on' => 'required|date_format:Y-m-d',
            'starts_on' => 'required|date_format:Y-m-d',
            'ends_on' => 'required|date_format:Y-m-d|after:starts_on',
            'monthly_rent' => 'required|decimal:0,2|gt:0|max:99999999.99',
            'dewa_mode' => 'required|in:included,excluded',
            'dewa_allowance' => 'exclude_unless:dewa_mode,included|required|numeric|decimal:0,2|min:0|lte:monthly_rent',
            'deposit' => 'required|decimal:0,2|min:0|max:99999999.99',
            'deposit_treatment' => 'required|in:held,due',
            'office_charge' => 'required|decimal:0,2|min:0|max:99999999.99',
        ]);

        DB::transaction(function () use ($booking, $data) {
            $booking = Booking::lockForUpdate()->findOrFail($booking->id);
            $this->checkBooking($booking);
            $contract = $booking->tenancyContract()->lockForUpdate()->first(self::SUMMARY) ?? new TenancyContract();
            if ($contract->issued_at) {
                throw ValidationException::withMessages(['contract' => 'This contract has already been issued.']);
            }
            $this->checkRevision($contract, $data['revision']);

            $details = $contract->details ?? $this->bookingDetails($booking);
            $details = array_replace($details, array_diff_key($data, ['revision' => null]));
            $details['dewa_allowance'] = $data['dewa_allowance'] ?? 0;
            $details['amounts'] = $this->amounts($details);
            $contract->booking_id = $booking->id;
            $contract->details = $details;
            $contract->revision = (int) $contract->revision + 1;
            $contract->save();
        }, 3);

        return to_route('admin.booking.tenancy.show', $booking)->withNotify([['success', 'Contract draft saved']]);
    }

    public function issue(Request $request, Booking $booking)
    {
        $this->authorizeTenancy();
        $data = $request->validate(['revision' => 'required|integer|min:1']);

        DB::transaction(function () use ($booking, $data) {
            $booking = Booking::lockForUpdate()->findOrFail($booking->id);
            $contract = $booking->tenancyContract()->lockForUpdate()->firstOrFail(self::SUMMARY);
            if ($contract->issued_at) {
                return;
            }
            $this->checkBooking($booking);
            $this->checkRevision($contract, $data['revision']);
            $contract->issued_at = now();
            $contract->issued_by = auth()->guard('admin')->id();
            $contract->issued_pdf = base64_encode($this->renderPdf($contract));
            $contract->save();
        }, 3);

        return to_route('admin.booking.tenancy.show', $booking)->withNotify([['success', 'Tenancy contract issued']]);
    }

    public function pdf(Booking $booking)
    {
        $this->authorizeTenancy();
        $contract = $booking->tenancyContract()->firstOrFail([...self::SUMMARY, 'issued_pdf']);
        $bytes = $contract->issued_at ? base64_decode($contract->issued_pdf) : $this->renderPdf($contract);
        $name = ($contract->issued_at ? 'Tenancy-Contract-' : 'Tenancy-Draft-') . $contract->id . '.pdf';

        return $this->pdfResponse($bytes, $name, 'inline');
    }

    public function printCopy(Booking $booking)
    {
        $this->authorizeTenancy();
        $contract = $booking->tenancyContract()->whereNotNull('issued_at')->firstOrFail(self::SUMMARY);

        return $this->pdfResponse($this->renderPdf($contract), 'Tenancy-Print-Copy-' . $contract->id . '.pdf', 'inline');
    }

    public function uploadSigned(Request $request, Booking $booking)
    {
        $this->authorizeTenancy();
        $request->validate(['signed_contract' => 'required|file|mimes:pdf|max:5120']);
        $bytes = $request->file('signed_contract')->get();

        DB::transaction(function () use ($booking, $bytes) {
            $contract = $booking->tenancyContract()->whereNotNull('issued_at')->lockForUpdate()->firstOrFail(self::SUMMARY);
            if ($contract->signed_at) {
                throw ValidationException::withMessages(['signed_contract' => 'A signed copy is already on file.']);
            }
            $contract->signed_pdf = base64_encode($bytes);
            $contract->signed_at = now();
            $contract->save();
        }, 3);

        return to_route('admin.booking.tenancy.show', $booking)->withNotify([['success', 'Signed copy uploaded']]);
    }

    public function downloadSigned(Booking $booking)
    {
        $this->authorizeTenancy();
        $contract = $booking->tenancyContract()->whereNotNull('signed_at')->firstOrFail(['id', 'signed_pdf']);

        return $this->pdfResponse(base64_decode($contract->signed_pdf), 'Signed-Tenancy-Contract-' . $contract->id . '.pdf', 'attachment');
    }

    private function authorizeTenancy(): void
    {
        abort_unless(auth()->guard('admin')->check() && Role::hasPermission(['admin.booking.room']), 403);
    }

    private function checkBooking(Booking $booking): void
    {
        $booking->loadMissing(['tenant', 'room.building', 'room.roomType']);
        if ((int) $booking->status === Status::BOOKING_CANCELED || !$booking->tenant || !$booking->room?->building
            || !filled($booking->room->flat_name ?: $booking->room->room_number)) {
            throw ValidationException::withMessages(['contract' => 'Choose a non-cancelled booking with a tenant, flat and building.']);
        }
    }

    private function checkRevision(TenancyContract $contract, int $revision): void
    {
        if ((int) $contract->revision !== $revision) {
            throw ValidationException::withMessages(['contract' => 'This draft has changed. Reload the page to review the latest version.']);
        }
    }

    private function bookingDetails(Booking $booking): array
    {
        $room = $booking->room;
        $tenant = $booking->tenant;

        return [
            'booking_number' => $booking->booking_number,
            'building_name' => $room->building->name,
            'unit_number' => $room->flat_name ?: $room->room_number,
            'unit_type' => $room->roomType?->name,
            'tenant_name' => $tenant->tenant_name,
            'nationality' => $tenant->nationality,
            'email' => $tenant->email,
            'phone' => $tenant->phone,
            'identification' => $tenant->emirates_id,
            'passport' => $tenant->passport_number,
            'documented_on' => now()->toDateString(),
            'starts_on' => $booking->check_in,
            'ends_on' => $booking->check_out,
            'monthly_rent' => null,
            'dewa_mode' => 'included',
            'dewa_allowance' => '500.00',
            'deposit' => number_format((float) $booking->security_deposit, 2, '.', ''),
            'deposit_treatment' => null,
            'office_charge' => number_format((float) $booking->admin_charge, 2, '.', ''),
            'template' => config('tenancy_contract'),
        ];
    }

    private function amounts(array $details): array
    {
        $monthly = $this->cents($details['monthly_rent']);
        $dewa = $this->cents($details['dewa_allowance']);
        $deposit = $this->cents($details['deposit']);
        $officeCharge = $this->cents($details['office_charge']);
        return [
            'monthly' => $monthly,
            'net_rent' => $monthly - $dewa,
            'dewa' => $dewa,
            'deposit' => $deposit,
            'office_charge' => $officeCharge,
            'total_due' => $monthly + $officeCharge + ($details['deposit_treatment'] === 'due' ? $deposit : 0),
        ];
    }

    private function cents(string $amount): int
    {
        [$whole, $fraction] = array_pad(explode('.', $amount, 2), 2, '');
        return ((int) $whole * 100) + (int) str_pad($fraction, 2, '0');
    }

    private function renderPdf(TenancyContract $contract): string
    {
        $details = $contract->details;
        $total = $details['amounts']['total_due'];
        $dirhams = intdiv($total, 100);
        $fils = $total % 100;
        $amountInWords = ucfirst($this->numberWords($dirhams)) . ($dirhams === 1 ? ' dirham' : ' dirhams')
            . ($fils ? ' and ' . $this->numberWords($fils) . ' fils' : '') . ' only.';
        $logo = base64_encode(file_get_contents(resource_path('images/tenancy-contract-logo.png')));

        $document = compact('contract', 'details', 'amountInWords', 'logo');
        $pdf = Pdf::loadView('admin.booking.tenancy.pdf', $document)->setPaper('a4', 'portrait');
        $pdf->render();
        if ($pdf->getDomPDF()->getCanvas()->get_page_count() > 1) {
            $pdf = Pdf::loadView('admin.booking.tenancy.pdf', $document + ['compactLayout' => true])->setPaper('a4', 'portrait');
            $pdf->render();
        }
        $dompdf = $pdf->getDomPDF();
        $canvas = $dompdf->getCanvas();
        $footer = ($contract->issued_at ? "Tenancy Contract TC-{$contract->id}" : 'Draft Tenancy Contract')
            . ' | Page {PAGE_NUM} of {PAGE_COUNT}';
        $canvas->page_text(34, $canvas->get_height() - 18, $footer, $dompdf->getFontMetrics()->getFont('Helvetica'), 7);

        return $pdf->output();
    }

    private function numberWords(int $number): string
    {
        $small = ['zero', 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine', 'ten',
            'eleven', 'twelve', 'thirteen', 'fourteen', 'fifteen', 'sixteen', 'seventeen', 'eighteen', 'nineteen'];
        $tens = [2 => 'twenty', 'thirty', 'forty', 'fifty', 'sixty', 'seventy', 'eighty', 'ninety'];
        if ($number < 20) {
            return $small[$number];
        }
        if ($number < 100) {
            return $tens[intdiv($number, 10)] . ($number % 10 ? '-' . $small[$number % 10] : '');
        }
        foreach ([1000000 => 'million', 1000 => 'thousand', 100 => 'hundred'] as $size => $word) {
            if ($number >= $size) {
                return $this->numberWords(intdiv($number, $size)) . ' ' . $word
                    . ($number % $size ? ' ' . $this->numberWords($number % $size) : '');
            }
        }
    }

    private function pdfResponse(string $bytes, string $name, string $disposition)
    {
        return response($bytes, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => $disposition . '; filename="' . $name . '"',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
