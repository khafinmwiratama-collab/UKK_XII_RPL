<?php

namespace Tests\Unit;

use App\Models\User;
use App\Models\Aspiration;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_has_many_aspirations()
    {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@test.com',
            'password' => bcrypt('password'),
            'role' => 'siswa'
        ]);

        $category = Category::create(['name' => 'Test Category']);

        Aspiration::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'description' => 'Test aspiration 1',
            'status' => 'Menunggu Proses Selesai'
        ]);

        Aspiration::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'description' => 'Test aspiration 2',
            'status' => 'Diproses'
        ]);

        $this->assertCount(2, $user->aspirations);
    }

    public function test_aspiration_belongs_to_user()
    {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@test.com',
            'password' => bcrypt('password'),
            'role' => 'siswa'
        ]);

        $category = Category::create(['name' => 'Test Category']);

        $aspiration = Aspiration::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'description' => 'Test aspiration',
            'status' => 'Menunggu Proses Selesai'
        ]);

        $this->assertEquals($user->id, $aspiration->user->id);
    }

    public function test_aspiration_belongs_to_category()
    {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@test.com',
            'password' => bcrypt('password'),
            'role' => 'siswa'
        ]);

        $category = Category::create(['name' => 'Test Category']);

        $aspiration = Aspiration::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'description' => 'Test aspiration',
            'status' => 'Menunggu Proses Selesai'
        ]);

        $this->assertEquals($category->id, $aspiration->category->id);
    }

    public function test_category_has_many_aspirations()
    {
        $category = Category::create(['name' => 'Test Category']);

        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@test.com',
            'password' => bcrypt('password'),
            'role' => 'siswa'
        ]);

        Aspiration::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'description' => 'Test aspiration 1',
            'status' => 'Menunggu Proses Selesai'
        ]);

        Aspiration::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'description' => 'Test aspiration 2',
            'status' => 'Diproses'
        ]);

        $this->assertCount(2, $category->aspirations);
    }

    public function test_user_role_field_exists()
    {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);

        $this->assertEquals('admin', $user->role);
    }

    public function test_aspiration_status_field_exists()
    {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@test.com',
            'password' => bcrypt('password'),
            'role' => 'siswa'
        ]);

        $category = Category::create(['name' => 'Test Category']);

        $aspiration = Aspiration::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'description' => 'Test aspiration',
            'status' => 'Diproses'
        ]);

        $this->assertEquals('Diproses', $aspiration->status);
    }
}
