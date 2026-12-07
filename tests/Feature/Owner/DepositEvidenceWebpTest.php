<?php

namespace Tests\Feature\Owner;

use App\Models\DepositAccount;
use App\Models\DepositEvidence;
use App\Models\Invoice;
use App\Services\InvoicePaymentService;
use App\Services\TenancyService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Support\OwnerTestData;
use Tests\TestCase;

class DepositEvidenceWebpTest extends TestCase
{
    use OwnerTestData;
    use RefreshDatabase;

    public function test_image_evidence_is_converted_to_webp_while_pdf_evidence_is_kept(): void
    {
        Storage::fake('local');
        ['owner' => $owner, 'tenant' => $tenant, 'room' => $room] = $this->createOwnerWithRoom();
        $this->travelTo(Carbon::parse('2026-11-03 09:00:00', 'Asia/Jakarta'));
        $tenancy = app(TenancyService::class)->createDirect($tenant, $owner, [
            'room_id' => $room->id,
            'resident' => ['full_name' => 'Tenant Test', 'whatsapp_number' => '+628123456789'],
            'planned_start_date' => '2026-11-03',
            'planned_end_exclusive' => '2027-01-03',
            'agreed_monthly_rent_rupiah' => 1500000,
            'required_deposit_rupiah' => 500000,
        ]);
        $deposit = DepositAccount::query()->where('tenancy_id', $tenancy->id)->firstOrFail();
        $invoice = Invoice::query()->where('tenancy_id', $tenancy->id)->firstOrFail();

        $receipt = app(InvoicePaymentService::class)->reconcileExternalDepositOverpayment($tenant, $owner, [
            'deposit_account_id' => $deposit->id,
            'amount_rupiah' => 700000,
            'deposit_allocation_rupiah' => 500000,
            'occurred_on' => '2026-11-03',
            'method' => 'bank_transfer',
            'external_reference' => 'BANK-WEBP-001',
            'reason' => 'Dana masuk utuh sebelum dicatat di aplikasi.',
            'idempotency_key' => 'external:webp-001',
            'evidence' => [
                UploadedFile::fake()->image('bukti-transfer.jpg', 2400, 1200),
                UploadedFile::fake()->create('berita-acara.pdf', 5, 'application/pdf'),
            ],
        ]);

        $evidence = DepositEvidence::query()
            ->where('tenant_id', $tenant->id)
            ->where('cash_transaction_id', $receipt->id)
            ->orderBy('id')
            ->get();

        $this->assertCount(2, $evidence);
        $image = $evidence->firstWhere('mime_type', 'image/webp');
        $pdf = $evidence->firstWhere('mime_type', 'application/pdf');
        $this->assertNotNull($image);
        $this->assertNotNull($pdf);
        $this->assertSame('bukti-transfer.webp', $image->original_filename);
        $this->assertStringEndsWith('.webp', $image->storage_key);
        $this->assertSame('berita-acara.pdf', $pdf->original_filename);
        $this->assertStringEndsWith('.pdf', $pdf->storage_key);
        Storage::disk('local')->assertExists($image->storage_key);
        Storage::disk('local')->assertExists($pdf->storage_key);

        $dimensions = getimagesize(Storage::disk('local')->path($image->storage_key));
        $this->assertSame([1600, 800], [$dimensions[0], $dimensions[1]]);
        $this->assertSame('image/webp', $dimensions['mime']);

        $this->assertNotNull($invoice->id);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'deposit.evidence_uploaded',
            'subject_id' => $image->id,
        ]);
    }
}
