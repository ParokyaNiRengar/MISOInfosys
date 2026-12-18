<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\Equipment;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class QrTagFeatureTest extends TestCase
{
    use DatabaseTransactions;

    public function test_public_tag_page_displays_equipment_read_only()
    {
        $employee = Employee::create([
            'employee_code' => 'EMP-QR-01',
            'name' => 'Pedro Penduko',
            'department' => 'MISO',
            'position' => 'IT Officer',
        ]);

        $equipment = Equipment::create([
            'barcode' => 'MISO-QR-1001',
            'name' => 'Dell Latitude 5430',
            'category' => 'Laptop',
            'serial_number' => 'SN-998877',
            'employee_id' => $employee->id,
            'is_broken' => false,
            'notes' => 'Issued for field inspection',
        ]);

        $response = $this->get('/tag/' . $equipment->barcode);

        $response->assertStatus(200);
        $response->assertSee('Dell Latitude 5430');
        $response->assertSee('MISO-QR-1001');
        $response->assertSee('SN-998877');
        $response->assertSee('Pedro Penduko');
        $response->assertSee('Serviceable / Working');
        $response->assertSee('Read-Only Property View');
    }

    public function test_public_tag_returns_404_for_unknown_barcode()
    {
        $this->get('/tag/NON-EXISTENT-TAG')->assertStatus(404);
    }

    public function test_qr_stickers_page_renders_equipment_stickers()
    {
        $equipment = Equipment::create([
            'barcode' => 'MISO-QR-2002',
            'name' => 'Epson L3210 Printer',
            'category' => 'Printer',
            'is_broken' => false,
        ]);

        $response = $this->get('/equipment/qr-stickers?ids=' . $equipment->id);

        $response->assertStatus(200);
        $response->assertSee('Epson L3210 Printer');
        $response->assertSee('MISO-QR-2002');
        $response->assertSee('/tag/MISO-QR-2002');
    }

    public function test_lookup_endpoint_supports_full_tag_url()
    {
        $equipment = Equipment::create([
            'barcode' => 'MISO-QR-3003',
            'name' => 'Cisco Catalyst Switch',
            'category' => 'Networking',
            'is_broken' => false,
        ]);

        $tagUrl = url('/tag/' . $equipment->barcode);

        $response = $this->getJson('/api/equipment/lookup?barcode=' . urlencode($tagUrl));

        $response->assertStatus(200)
            ->assertJson([
                'found' => true,
                'equipment' => [
                    'id' => $equipment->id,
                    'barcode' => 'MISO-QR-3003',
                    'name' => 'Cisco Catalyst Switch',
                ],
            ]);
    }
}
