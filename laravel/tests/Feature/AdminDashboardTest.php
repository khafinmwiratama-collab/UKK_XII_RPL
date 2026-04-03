<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Aspiration;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private Category $category;

    public function setUp(): void
    {
        parent::setUp();

        // Buat admin user
        $this->admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);

        // Buat kategori
        $this->category = Category::create([
            'name' => 'Test Category'
        ]);

        // Buat siswa
        $student = User::create([
            'name' => 'Student Test',
            'email' => 'student@test.com',
            'password' => bcrypt('password'),
            'role' => 'siswa'
        ]);

        // Buat aspirasi
        Aspiration::create([
            'user_id' => $student->id,
            'category_id' => $this->category->id,
            'description' => 'Test Aspiration',
            'status' => 'Menunggu Proses Selesai'
        ]);
    }

    public function test_admin_can_access_dashboard()
    {
        $response = $this->actingAs($this->admin)->get('/admin/dashboard');
        $response->assertStatus(200);
        $response->assertViewIs('admin.dashboard');
    }

    public function test_admin_can_view_aspirations_list()
    {
        $response = $this->actingAs($this->admin)->get('/admin/aspirations');
        $response->assertStatus(200);
        $response->assertViewIs('admin.aspirations');
        $response->assertViewHas('aspirations');
    }

    public function test_admin_can_view_aspiration_detail()
    {
        $aspiration = Aspiration::first();
        $response = $this->actingAs($this->admin)->get("/admin/aspirations/{$aspiration->id}");
        $response->assertStatus(200);
        $response->assertViewIs('admin.aspiration-detail');
    }

    public function test_admin_can_update_aspiration_status()
    {
        $aspiration = Aspiration::first();
        $response = $this->actingAs($this->admin)->put(
            "/admin/aspirations/{$aspiration->id}/status",
            [
                'status' => 'Diproses',
                'admin_notes' => 'Processing this aspiration'
            ]
        );

        $response->assertStatus(302);
        $this->assertDatabaseHas('aspirations', [
            'id' => $aspiration->id,
            'status' => 'Diproses',
            'admin_notes' => 'Processing this aspiration'
        ]);
    }

    public function test_admin_can_view_aspirations_by_category()
    {
        $response = $this->actingAs($this->admin)->get('/admin/aspirations-by-category');
        $response->assertStatus(200);
        $response->assertViewIs('admin.aspirations-by-category');
    }

    public function test_admin_can_view_statistics()
    {
        $response = $this->actingAs($this->admin)->get('/admin/statistics');
        $response->assertStatus(200);
        $response->assertViewIs('admin.statistics');
    }

    public function test_student_cannot_access_admin_dashboard()
    {
        $student = User::create([
            'name' => 'Student Test 2',
            'email' => 'student2@test.com',
            'password' => bcrypt('password'),
            'role' => 'siswa'
        ]);

        $response = $this->actingAs($student)->get('/admin/dashboard');
        $response->assertStatus(403);
    }
}
