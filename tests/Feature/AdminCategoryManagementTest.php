<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminCategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $admin = Admin::create([
            'nama' => 'Test Admin',
            'email' => 'admin@example.test',
            'password' => Hash::make('password'),
        ]);

        $this->actingAs($admin, 'admin');
    }

    public function test_admin_can_create_main_and_child_categories(): void
    {
        $this->post(route('admin.categories.store'), [
            'nama' => 'Buku',
            'parent_id' => null,
        ])->assertRedirect(route('admin.categories.index'));

        $parent = Category::where('nama', 'Buku')->firstOrFail();

        $this->post(route('admin.categories.store'), [
            'nama' => 'Buku Referensi',
            'parent_id' => $parent->id,
        ])->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', [
            'nama' => 'Buku Referensi',
            'parent_id' => $parent->id,
        ]);
    }

    public function test_admin_can_view_category_management_forms(): void
    {
        $parent = Category::create(['nama' => 'Perlengkapan Kuliah']);
        $child = Category::create([
            'nama' => 'Alat Tulis',
            'parent_id' => $parent->id,
        ]);

        $this->get(route('admin.categories.index'))
            ->assertOk()
            ->assertSee('Perlengkapan Kuliah')
            ->assertSee('Alat Tulis');

        $this->get(route('admin.categories.create'))->assertOk();
        $this->get(route('admin.categories.edit', $parent))->assertOk();
        $this->get(route('admin.categories.edit', $child))->assertOk();
    }

    public function test_admin_dashboard_uses_shared_navigation(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(route('admin.categories.index'));
    }

    public function test_category_with_children_cannot_be_deleted(): void
    {
        $parent = Category::create(['nama' => 'Perlengkapan Kuliah']);
        Category::create([
            'nama' => 'Alat Tulis',
            'parent_id' => $parent->id,
        ]);

        $this->delete(route('admin.categories.destroy', $parent))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', [
            'id' => $parent->id,
        ]);
    }
}
