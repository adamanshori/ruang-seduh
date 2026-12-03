<?php

namespace Tests\Feature;

use App\Models\CompanyProfile;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminReportPdfTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_menu_report_and_export_pdf(): void
    {
        $admin = User::factory()->create();
        CompanyProfile::factory()->create();
        Menu::factory()->create([
            'name' => 'Cappuccino',
            'category' => 'Kopi',
            'price' => 24000,
            'is_best_seller' => true,
        ]);

        $session = [
            'admin_user_id' => $admin->id,
            'admin_user_name' => $admin->name,
            'admin_user_email' => $admin->email,
        ];

        $this->withSession($session)
            ->get(route('admin.reports.menus'))
            ->assertOk()
            ->assertSee('Cappuccino');

        $pdfResponse = $this->withSession($session)
            ->get(route('admin.reports.menus.pdf'));

        $pdfResponse->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF-', (string) $pdfResponse->getContent());
    }
}
