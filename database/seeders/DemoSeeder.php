<?php

namespace Database\Seeders;

use App\Models\DepositAccount;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\MaintenanceJob;
use App\Models\Property;
use App\Models\Resident;
use App\Models\Room;
use App\Models\RoomPrice;
use App\Models\RoomType;
use App\Models\Tenancy;
use App\Models\Tenant;
use App\Models\User;
use App\Services\BookingService;
use App\Services\ExpensePaymentService;
use App\Services\InvoiceBalanceService;
use App\Services\InvoicePaymentService;
use App\Services\MaintenanceScheduleService;
use App\Services\RecurringInvoiceService;
use App\Services\TenancyService;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    private CarbonImmutable $today;

    public function run(): void
    {
        $this->today = CarbonImmutable::today('Asia/Jakarta');

        DB::transaction(function (): void {
            $this->seedPlatformAdmin();
            $this->seedFirstOwner();
            $this->seedSecondOwner();
        });
    }

    private function seedPlatformAdmin(): void
    {
        $this->user('Admin KostKita', 'admin@kostkita.test', 'super_admin');
    }

    private function seedFirstOwner(): void
    {
        $owner = $this->user('Rina Wijaya', 'owner@kostkita.test');
        $tenant = Tenant::query()->create([
            'owner_user_id' => $owner->id,
            'display_name' => 'Kost Melati Group',
        ]);

        $residence = $this->property($tenant, 'Kost Melati Residence', 'Jl. Melati No. 12, Kemang, Jakarta Selatan');
        $annex = $this->property($tenant, 'Kost Melati Syariah', 'Jl. Cempaka Putih No. 4, Bandung');

        $standard = $this->roomType($tenant, $residence, 'Standard', 'Kamar 3x3 m dengan kasur single, meja kerja, dan lemari.');
        $deluxe = $this->roomType($tenant, $residence, 'Deluxe', 'Kamar 3x4 m dengan AC, kamar mandi dalam, dan balkon kecil.');
        $premium = $this->roomType($tenant, $residence, 'Premium', 'Kamar 4x4 m dengan AC, kamar mandi dalam, TV, dan area kerja.');
        $economy = $this->roomType($tenant, $annex, 'Ekonomis', 'Kamar 2,5x3 m dengan kipas angin dan kamar mandi bersama.');

        $this->price($tenant, $residence, $standard, 1_500_000, $owner);
        $this->price($tenant, $residence, $deluxe, 2_200_000, $owner);
        $this->price($tenant, $residence, $premium, 3_500_000, $owner);
        $this->price($tenant, $annex, $economy, 900_000, $owner);

        $rooms = $this->createRooms($tenant, $residence, [
            ['M-01', $standard, 'rentable'],
            ['M-02', $standard, 'rentable'],
            ['M-03', $deluxe, 'rentable'],
            ['M-04', $deluxe, 'rentable'],
            ['M-05', $premium, 'rentable'],
            ['M-06', $standard, 'rentable'],
            ['M-07', $deluxe, 'rentable'],
            ['M-08', $premium, 'out_of_service'],
            ['M-09', $standard, 'rentable'],
            ['M-10', $deluxe, 'rentable'],
        ]);

        $annexRooms = $this->createRooms($tenant, $annex, [
            ['S-01', $economy, 'rentable'],
            ['S-02', $economy, 'rentable'],
            ['S-03', $economy, 'rentable'],
            ['S-04', $economy, 'out_of_service'],
        ]);

        $residents = collect([
            'Dewi Lestari' => '+62 812-9000-1001',
            'Agus Pratama' => '+62 812-9000-1002',
            'Siti Rahma' => '+62 812-9000-1003',
            'Nadia Safitri' => '+62 812-9000-1004',
            'Andi Saputra' => '+62 812-9000-1005',
            'Maya Putri' => '+62 812-9000-1006',
            'Rudi Hartono' => '+62 812-9000-1007',
            'Fajar Nugroho' => '+62 812-9000-1008',
            'Intan Permata' => '+62 812-9000-1009',
        ])->map(fn (string $phone, string $name) => $this->resident($tenant, $name, $phone));

        $activeTenancies = [
            ['room' => $rooms['M-01'], 'resident' => $residents['Dewi Lestari'], 'monthsAgo' => 5, 'duration' => 12, 'deposit' => 1_500_000, 'rent' => 1_500_000],
            ['room' => $rooms['M-02'], 'resident' => $residents['Agus Pratama'], 'monthsAgo' => 3, 'duration' => 10, 'deposit' => 750_000, 'rent' => 1_550_000],
            ['room' => $rooms['M-03'], 'resident' => $residents['Siti Rahma'], 'monthsAgo' => 2, 'duration' => 12, 'deposit' => 2_200_000, 'rent' => 2_200_000],
            ['room' => $rooms['M-09'], 'resident' => $residents['Nadia Safitri'], 'monthsAgo' => 1, 'duration' => 8, 'deposit' => 0, 'rent' => 1_500_000],
            ['room' => $annexRooms['S-01'], 'resident' => $residents['Intan Permata'], 'monthsAgo' => 4, 'duration' => 9, 'deposit' => 900_000, 'rent' => 900_000],
        ];

        foreach ($activeTenancies as $index => $row) {
            $start = $this->today->subMonthsNoOverflow($row['monthsAgo']);
            $tenancy = $this->activeTenancy($tenant, $owner, $row['room'], $row['resident'], $start, $start->addMonthsNoOverflow($row['duration']), $row['rent'], $row['deposit']);
            $this->payDeposit($tenant, $owner, $tenancy, $row['deposit'], $index);
            $this->payInvoices($tenant, $owner, $tenancy, $index);
        }

        // Upcoming scheduled check-in: room blocks the range but has no invoice yet.
        $scheduledStart = $this->today->addDays(15);
        $this->tenancyService()->createDirect($tenant, $owner, [
            'room_id' => $rooms['M-07']->id,
            'resident_id' => $residents['Rudi Hartono']->id,
            'planned_start_date' => $scheduledStart->toDateString(),
            'planned_end_exclusive' => $scheduledStart->addMonthsNoOverflow(6)->toDateString(),
            'agreed_monthly_rent_rupiah' => 2_200_000,
            'required_deposit_rupiah' => 1_000_000,
            'payment_terms' => 'Pembayaran bulanan di muka.',
        ]);

        // A booked room awaiting check-in, a pending lead, and a cancelled lead.
        $confirmed = $this->bookingService()->createPending($tenant, $owner, [
            'room_id' => $rooms['M-04']->id,
            'resident_id' => $residents['Andi Saputra']->id,
            'planned_start_date' => $this->today->addDays(10)->toDateString(),
            'planned_end_exclusive' => $this->today->addDays(10)->addMonthsNoOverflow(12)->toDateString(),
            'agreed_monthly_rent_rupiah' => 2_200_000,
            'required_deposit_rupiah' => 2_200_000,
            'notes' => 'Sudah transfer DP, menunggu konfirmasi jadwal masuk.',
        ]);
        $this->bookingService()->confirm($tenant, $owner, $confirmed->id);

        $this->bookingService()->createPending($tenant, $owner, [
            'room_id' => $rooms['M-05']->id,
            'resident_id' => $residents['Maya Putri']->id,
            'planned_start_date' => $this->today->addDays(21)->toDateString(),
            'planned_end_exclusive' => $this->today->addDays(21)->addMonthsNoOverflow(6)->toDateString(),
            'agreed_monthly_rent_rupiah' => 3_500_000,
            'required_deposit_rupiah' => 1_750_000,
            'notes' => 'Survey kamar selesai, menunggu keputusan.',
        ]);

        $cancelled = $this->bookingService()->createPending($tenant, $owner, [
            'room_id' => $rooms['M-06']->id,
            'resident_id' => $residents['Fajar Nugroho']->id,
            'planned_start_date' => $this->today->addDays(35)->toDateString(),
            'planned_end_exclusive' => $this->today->addDays(35)->addMonthsNoOverflow(3)->toDateString(),
            'agreed_monthly_rent_rupiah' => 1_500_000,
            'required_deposit_rupiah' => 0,
        ]);
        $this->bookingService()->cancel($tenant, $owner, $cancelled->id, 'Calon penyewa memilih lokasi lain.');

        $this->seedMaintenance($tenant, $owner, $residence, $rooms);
        $this->seedExpenses($tenant, $owner, $residence, $annex, $rooms, $annexRooms);
    }

    private function seedSecondOwner(): void
    {
        $owner = $this->user('Budi Santoso', 'budi@kostkita.test');
        $tenant = Tenant::query()->create([
            'owner_user_id' => $owner->id,
            'display_name' => 'Kost Anggrek Bandung',
        ]);

        $property = $this->property($tenant, 'Kost Anggrek', 'Jl. Anggrek No. 8, Dago, Bandung');
        $type = $this->roomType($tenant, $property, 'Standar', 'Kamar furnished dengan kamar mandi dalam.');
        $this->price($tenant, $property, $type, 1_250_000, $owner);

        $rooms = $this->createRooms($tenant, $property, [
            ['A-01', $type, 'rentable'],
            ['A-02', $type, 'rentable'],
            ['A-03', $type, 'rentable'],
            ['A-04', $type, 'rentable'],
            ['A-05', $type, 'rentable'],
            ['A-06', $type, 'rentable'],
        ]);

        $first = $this->resident($tenant, 'Bayu Firmansyah', '+62 813-9000-2001');
        $second = $this->resident($tenant, 'Larasati Dewi', '+62 813-9000-2002');

        $start = $this->today->subMonthsNoOverflow(2);
        $tenancy = $this->activeTenancy($tenant, $owner, $rooms['A-01'], $first, $start, $start->addMonthsNoOverflow(9), 1_250_000, 1_000_000);
        $this->payDeposit($tenant, $owner, $tenancy, 1_000_000, 6);
        $this->payInvoices($tenant, $owner, $tenancy, 6);

        $booking = $this->bookingService()->createPending($tenant, $owner, [
            'room_id' => $rooms['A-02']->id,
            'resident_id' => $second->id,
            'planned_start_date' => $this->today->addDays(7)->toDateString(),
            'planned_end_exclusive' => $this->today->addDays(7)->addMonthsNoOverflow(6)->toDateString(),
            'agreed_monthly_rent_rupiah' => 1_250_000,
            'required_deposit_rupiah' => 1_250_000,
        ]);
        $this->bookingService()->confirm($tenant, $owner, $booking->id);

        $job = MaintenanceJob::query()->create([
            'tenant_id' => $tenant->id,
            'property_id' => $property->id,
            'room_id' => $rooms['A-03']->id,
            'category' => 'Instalasi listrik',
            'description' => 'Stopkontak kamar tidak berfungsi.',
            'status' => 'reported',
            'blocks_room' => false,
            'created_by' => $owner->id,
        ]);
        $this->maintenanceService()->schedule($tenant, $owner, $job->id, [
            'room_id' => $rooms['A-03']->id,
            'scheduled_start_date' => $this->today->addDays(3)->toDateString(),
            'scheduled_end_exclusive' => $this->today->addDays(4)->toDateString(),
            'blocks_room' => true,
        ]);
    }

    /** @param array<string, Room> $rooms */
    private function seedMaintenance(Tenant $tenant, User $owner, Property $property, array $rooms): void
    {
        $ac = MaintenanceJob::query()->create([
            'tenant_id' => $tenant->id,
            'property_id' => $property->id,
            'room_id' => $rooms['M-08']->id,
            'category' => 'AC',
            'description' => 'AC tidak dingin dan berbunyi keras. Perlu servis kompresor.',
            'status' => 'reported',
            'blocks_room' => false,
            'vendor_name' => 'CV Sejuk Abadi',
            'created_by' => $owner->id,
        ]);
        $this->maintenanceService()->schedule($tenant, $owner, $ac->id, [
            'room_id' => $rooms['M-08']->id,
            'scheduled_start_date' => $this->today->addDays(2)->toDateString(),
            'scheduled_end_exclusive' => $this->today->addDays(4)->toDateString(),
            'blocks_room' => true,
        ]);

        MaintenanceJob::query()->create([
            'tenant_id' => $tenant->id,
            'property_id' => $property->id,
            'room_id' => $rooms['M-03']->id,
            'category' => 'Plumbing',
            'description' => 'Keran wastafel menetes dan perlu penggantian karet.',
            'status' => 'reported',
            'blocks_room' => false,
            'created_by' => $owner->id,
        ]);

        $lamp = MaintenanceJob::query()->create([
            'tenant_id' => $tenant->id,
            'property_id' => $property->id,
            'room_id' => $rooms['M-06']->id,
            'category' => 'Kelistrikan',
            'description' => 'Lampu kamar mati total, sudah diganti.',
            'status' => 'reported',
            'blocks_room' => false,
            'vendor_name' => 'Teknisi Pak Joko',
            'created_by' => $owner->id,
        ]);
        $this->maintenanceService()->complete($tenant, $owner, $lamp->id);

        MaintenanceJob::query()->create([
            'tenant_id' => $tenant->id,
            'property_id' => $property->id,
            'room_id' => null,
            'category' => 'Kebersihan',
            'description' => 'Pembersihan talang dan area parkir menjelang musim hujan.',
            'status' => 'reported',
            'blocks_room' => false,
            'created_by' => $owner->id,
        ]);
    }

    /**
     * @param  array<string, Room>  $rooms
     * @param  array<string, Room>  $annexRooms
     */
    private function seedExpenses(Tenant $tenant, User $owner, Property $residence, Property $annex, array $rooms, array $annexRooms): void
    {
        $expenses = [
            ['property' => $residence, 'room' => null, 'kind' => 'operational', 'category' => 'Listrik', 'description' => 'Tagihan listrik area bersama dan kamar bulan lalu.', 'amount' => 2_450_000, 'daysAgo' => 9, 'paid' => true],
            ['property' => $residence, 'room' => null, 'kind' => 'operational', 'category' => 'Air', 'description' => 'Tagihan PDAM bulan berjalan.', 'amount' => 780_000, 'daysAgo' => 6, 'paid' => true],
            ['property' => $residence, 'room' => null, 'kind' => 'operational', 'category' => 'Internet', 'description' => 'Langganan internet 100 Mbps.', 'amount' => 550_000, 'daysAgo' => 4, 'paid' => false],
            ['property' => $residence, 'room' => null, 'kind' => 'operational', 'category' => 'Kebersihan', 'description' => 'Gaji petugas kebersihan mingguan.', 'amount' => 1_200_000, 'daysAgo' => 3, 'paid' => false],
            ['property' => $residence, 'room' => $rooms['M-08'], 'kind' => 'maintenance', 'category' => 'Servis AC', 'description' => 'Servis dan isi freon AC kamar M-08.', 'amount' => 650_000, 'daysAgo' => 2, 'paid' => true],
            ['property' => $annex, 'room' => $annexRooms['S-02'], 'kind' => 'maintenance', 'category' => 'Perbaikan pintu', 'description' => 'Ganti engsel dan kunci pintu kamar S-02.', 'amount' => 320_000, 'daysAgo' => 12, 'paid' => true],
            ['property' => $annex, 'room' => null, 'kind' => 'operational', 'category' => 'Internet', 'description' => 'Langganan internet bulan ini.', 'amount' => 350_000, 'daysAgo' => 1, 'paid' => false],
        ];

        foreach ($expenses as $index => $data) {
            $expense = Expense::query()->create([
                'tenant_id' => $tenant->id,
                'property_id' => $data['property']->id,
                'room_id' => $data['room']?->id,
                'kind' => $data['kind'],
                'category' => $data['category'],
                'description' => $data['description'],
                'amount_due_rupiah' => $data['amount'],
                'incurred_on' => $this->today->subDays($data['daysAgo'])->toDateString(),
                'created_by' => $owner->id,
            ]);
            if ($data['paid']) {
                $this->expenseService()->recordPayment($tenant, $owner, $expense->id, [
                    'amount_rupiah' => $data['amount'],
                    'occurred_on' => $this->today->subDays(max(0, $data['daysAgo'] - 1))->toDateString(),
                    'method' => $index % 2 === 0 ? 'bank_transfer' : 'cash',
                    'external_reference' => $index % 2 === 0 ? 'TRF-'.Str::upper(Str::random(6)) : null,
                    'description' => $data['description'],
                    'idempotency_key' => (string) Str::uuid(),
                ]);
            }
        }
    }

    private function user(string $name, string $email, string $role = 'owner'): User
    {
        $user = new User;
        $user->name = $name;
        $user->email = $email;
        $user->password = Hash::make('password');
        $user->role = $role;
        $user->account_status = 'active';
        $user->email_verified_at = now();
        $user->save();

        return $user;
    }

    private function property(Tenant $tenant, string $name, string $address): Property
    {
        return $tenant->properties()->create(['name' => $name, 'address' => $address]);
    }

    private function roomType(Tenant $tenant, Property $property, string $name, string $description): RoomType
    {
        return RoomType::query()->create([
            'tenant_id' => $tenant->id,
            'property_id' => $property->id,
            'name' => $name,
            'description' => $description,
            'status' => 'active',
        ]);
    }

    private function price(Tenant $tenant, Property $property, RoomType $type, int $amount, User $owner): void
    {
        RoomPrice::query()->forceCreate([
            'tenant_id' => $tenant->id,
            'property_id' => $property->id,
            'room_type_id' => $type->id,
            'monthly_rent_rupiah' => $amount,
            'effective_from' => $this->today->subMonthsNoOverflow(12)->toDateString(),
            'created_by' => $owner->id,
        ]);
    }

    /**
     * @param  list<array{0: string, 1: RoomType, 2: string}>  $definitions
     * @return array<string, Room>
     */
    private function createRooms(Tenant $tenant, Property $property, array $definitions): array
    {
        $rooms = [];
        foreach ($definitions as [$code, $type, $status]) {
            $rooms[$code] = $this->room($tenant, $property, $code, $type, $status);
        }

        return $rooms;
    }

    private function room(Tenant $tenant, Property $property, string $code, RoomType $type, string $status): Room
    {
        return Room::query()->create([
            'tenant_id' => $tenant->id,
            'property_id' => $property->id,
            'room_type_id' => $type->id,
            'code' => $code,
            'operational_status' => $status,
        ]);
    }

    private function resident(Tenant $tenant, string $name, string $phone): Resident
    {
        return Resident::query()->create([
            'tenant_id' => $tenant->id,
            'full_name' => $name,
            'whatsapp_number' => $phone,
            'contact_info' => $name === 'Dewi Lestari' ? 'dewi.lestari@example.com' : null,
        ]);
    }

    private function activeTenancy(Tenant $tenant, User $owner, Room $room, Resident $resident, CarbonImmutable $start, CarbonImmutable $end, int $rent, int $deposit): Tenancy
    {
        $tenancy = $this->tenancyService()->createDirect($tenant, $owner, [
            'room_id' => $room->id,
            'resident_id' => $resident->id,
            'planned_start_date' => $start->toDateString(),
            'planned_end_exclusive' => $end->toDateString(),
            'agreed_monthly_rent_rupiah' => $rent,
            'required_deposit_rupiah' => $deposit,
            'payment_terms' => 'Pembayaran bulanan di muka maksimal tanggal 5.',
            'notes' => 'Kontrak demo dibuat oleh seeder.',
        ]);

        $this->recurringInvoices()->generateFor($tenancy, $this->today);

        return $tenancy;
    }

    private function payDeposit(Tenant $tenant, User $owner, Tenancy $tenancy, int $amount, int $index): void
    {
        if ($amount <= 0) {
            return;
        }

        $account = DepositAccount::query()->where('tenant_id', $tenant->id)->where('tenancy_id', $tenancy->id)->first();
        if ($account === null) {
            return;
        }

        $this->paymentService()->recordReceipt($tenant, $owner, [
            'amount_rupiah' => $amount,
            'occurred_on' => $tenancy->actual_start_date->toDateString(),
            'method' => $index % 2 === 0 ? 'bank_transfer' : 'e_wallet',
            'external_reference' => 'DEP-'.str_pad((string) $account->id, 5, '0', STR_PAD_LEFT),
            'description' => 'Penerimaan deposit jaminan.',
            'idempotency_key' => 'demo-deposit-'.$account->id,
            'allocations' => [
                ['deposit_account_id' => $account->id, 'amount_rupiah' => $amount],
            ],
        ]);
    }

    private function payInvoices(Tenant $tenant, User $owner, Tenancy $tenancy, int $index): void
    {
        $balances = app(InvoiceBalanceService::class);
        $invoices = Invoice::query()
            ->where('tenant_id', $tenant->id)
            ->where('tenancy_id', $tenancy->id)
            ->with(['lines', 'adjustments'])
            ->orderBy('due_date')
            ->get()
            ->values();

        foreach ($invoices as $position => $invoice) {
            $outstanding = $balances->outstanding($invoice);
            if ($outstanding <= 0) {
                continue;
            }

            $isCurrentCycle = $position === $invoices->count() - 1;
            if ($isCurrentCycle) {
                continue;
            }

            $payPartial = $index === 1 && $position === 0;
            $amount = $payPartial ? intdiv($outstanding, 2) : $outstanding;

            $this->paymentService()->recordReceipt($tenant, $owner, [
                'amount_rupiah' => $amount,
                'occurred_on' => min($invoice->due_date->toDateString(), $this->today->toDateString()),
                'method' => $position % 3 === 0 ? 'bank_transfer' : ($position % 3 === 1 ? 'e_wallet' : 'cash'),
                'external_reference' => 'INV-'.$invoice->id.'-'.Str::upper(Str::random(4)),
                'description' => 'Pembayaran sewa '.$invoice->invoice_number,
                'idempotency_key' => 'demo-invoice-'.$invoice->id,
                'allocations' => [
                    ['invoice_id' => $invoice->id, 'amount_rupiah' => $amount],
                ],
            ]);
        }
    }

    private function bookingService(): BookingService
    {
        return app(BookingService::class);
    }

    private function tenancyService(): TenancyService
    {
        return app(TenancyService::class);
    }

    private function paymentService(): InvoicePaymentService
    {
        return app(InvoicePaymentService::class);
    }

    private function expenseService(): ExpensePaymentService
    {
        return app(ExpensePaymentService::class);
    }

    private function maintenanceService(): MaintenanceScheduleService
    {
        return app(MaintenanceScheduleService::class);
    }

    private function recurringInvoices(): RecurringInvoiceService
    {
        return app(RecurringInvoiceService::class);
    }
}
