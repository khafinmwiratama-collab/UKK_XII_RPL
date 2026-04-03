<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Aspiration;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentDashboardTest extends TestCase
{
    use RefreshDatabase;

    private User $student;
    private Category $category;

    public function setUp(): void
    {
        parent::setUp();

        // Buat siswa
        $this->student = User::create([
            'name' => 'Student Test',
            'email' => 'student@test.com',
            'password' => bcrypt('password'),
            'role' => 'siswa'
        ]);

        // Buat kategori
        $this->category = Category::create([
            'name' => 'Test Category'
        ]);
    }

    public function test_student_can_access_dashboard()
    {
        $response = $this->actingAs($this->student)->get('/student/dashboard');
        $response->assertStatus(200);
        $response->assertViewIs('student.dashboard');
    }

    public function test_student_can_view_aspirations_list()
    {
        $response = $this->actingAs($this->student)->get('/student/aspirations');
        $response->assertStatus(200);
        $response->assertViewIs('student.aspirations');
    }

    public function test_student_can_access_create_aspiration_form()
    {
        $response = $this->actingAs($this->student)->get('/student/aspirations/create');
        $response->assertStatus(200);
        $response->assertViewIs('student.create-aspiration');
    }

    public function test_student_can_create_aspiration()
    {
        $response = $this->actingAs($this->student)->post(
            '/student/aspirations',
            [
                'category_id' => $this->category->id,
                'description' => 'This is a test aspiration'
            ]
        );

        $response->assertStatus(302);
        $this->assertDatabaseHas('aspirations', [
            'user_id' => $this->student->id,
            'category_id' => $this->category->id,
            'description' => 'This is a test aspiration',
            'status' => 'Menunggu Proses Selesai'
        ]);
    }

    public function test_student_cannot_create_aspiration_without_category()
    {
        $response = $this->actingAs($this->student)->post(
            '/student/aspirations',
            [
                'category_id' => '',
                'description' => 'This is a test aspiration'
            ]
        );

        $response->assertSessionHasErrors('category_id');
    }

    public function test_student_cannot_create_aspiration_without_description()
    {
        $response = $this->actingAs($this->student)->post(
            '/student/aspirations',
            [
                'category_id' => $this->category->id,
                'description' => ''
            ]
        );

        $response->assertSessionHasErrors('description');
    }

    public function test_student_can_view_own_aspiration()
    {
        $aspiration = Aspiration::create([
            'user_id' => $this->student->id,
            'category_id' => $this->category->id,
            'description' => 'Test aspiration',
            'status' => 'Menunggu Proses Selesai'
        ]);

        $response = $this->actingAs($this->student)->get("/student/aspirations/{$aspiration->id}");
        $response->assertStatus(200);
        $response->assertViewIs('student.aspiration-detail');
    }

    public function test_student_can_view_history()
    {
        $aspiration = Aspiration::create([
            'user_id' => $this->student->id,
            'category_id' => $this->category->id,
            'description' => 'Completed aspiration',
            'status' => 'Selesai',
            'completed_at' => now()
        ]);

        $response = $this->actingAs($this->student)->get('/student/history');
        $response->assertStatus(200);
        $response->assertViewIs('student.history');
        $response->assertViewHas('completedAspirations');
    }

    public function test_student_can_view_progress()
    {
        $response = $this->actingAs($this->student)->get('/student/progress');
        $response->assertStatus(200);
        $response->assertViewIs('student.progress');
    }

    public function test_admin_cannot_access_student_dashboard()
    {
        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);

        $response = $this->actingAs($admin)->get('/student/dashboard');
        $response->assertStatus(403);
    }
}
