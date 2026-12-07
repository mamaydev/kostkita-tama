<?php

namespace Tests\Feature\Settings;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ProfileUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_update_the_public_whatsapp_number(): void
    {
        $owner = User::factory()->create()->refresh();
        $tenant = Tenant::query()->create([
            'owner_user_id' => $owner->id,
            'display_name' => 'Pemilik Melati',
        ]);

        $this->actingAs($owner)
            ->patch('/settings/profile', [
                'name' => 'Pemilik Baru',
                'email' => $owner->email,
                'whatsapp_number' => '0812-3456-7890',
            ])
            ->assertRedirect('/settings/profile')
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('tenants', [
            'id' => $tenant->id,
            'whatsapp_number' => '6281234567890',
        ]);
    }

    public function test_invalid_whatsapp_number_is_rejected(): void
    {
        $owner = User::factory()->create()->refresh();
        Tenant::query()->create([
            'owner_user_id' => $owner->id,
            'display_name' => 'Pemilik Melati',
        ]);

        $this->actingAs($owner)
            ->patch('/settings/profile', [
                'name' => $owner->name,
                'email' => $owner->email,
                'whatsapp_number' => 'bukan-nomor',
            ])
            ->assertSessionHasErrors('whatsapp_number');
    }

    public function test_profile_page_exposes_the_saved_whatsapp_number_to_owners(): void
    {
        $owner = User::factory()->create()->refresh();
        $tenant = Tenant::query()->create([
            'owner_user_id' => $owner->id,
            'display_name' => 'Pemilik Melati',
            'whatsapp_number' => '6281234567890',
        ]);

        $this->actingAs($owner)
            ->get('/settings/profile')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('settings/Profile')
                ->where('whatsappNumber', $tenant->whatsapp_number));
    }

    public function test_super_admin_does_not_receive_a_tenant_whatsapp_number(): void
    {
        $superAdmin = User::factory()->create(['role' => 'super_admin'])->refresh();

        $this->actingAs($superAdmin)
            ->get('/settings/profile')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('settings/Profile')
                ->where('whatsappNumber', null));
    }
}
