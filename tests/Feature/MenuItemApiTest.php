<?php

namespace Tests\Feature;

use App\Models\MenuItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuItemApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_menu_items(): void
    {
        MenuItem::factory()->count(3)->create();

        $response = $this->getJson('/api/menu-items');

        $response->assertOk()
            ->assertJsonCount(3, 'data')
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'name', 'description', 'price', 'category', 'is_available', 'image_url', 'created_at', 'updated_at'],
                ],
                'meta' => ['total'],
            ]);
    }

    public function test_can_show_a_single_menu_item(): void
    {
        $menuItem = MenuItem::factory()->create();

        $response = $this->getJson("/api/menu-items/{$menuItem->id}");

        $response->assertOk()
            ->assertJsonPath('data.id', $menuItem->id)
            ->assertJsonPath('data.name', $menuItem->name);
    }

    public function test_show_returns_404_for_missing_menu_item(): void
    {
        $response = $this->getJson('/api/menu-items/999999');

        $response->assertNotFound();
    }

    public function test_can_create_a_menu_item(): void
    {
        $payload = [
            'name' => 'Ceviche Mixto',
            'description' => 'Mariscos frescos marinados en limón.',
            'price' => 15.90,
            'category' => 'entradas',
            'is_available' => true,
            'image_url' => 'https://example.com/ceviche.jpg',
        ];

        $response = $this->postJson('/api/menu-items', $payload);

        $response->assertCreated()
            ->assertJsonPath('data.name', 'Ceviche Mixto')
            ->assertJsonPath('data.category', 'entradas');

        $this->assertDatabaseHas('menu_items', [
            'name' => 'Ceviche Mixto',
            'category' => 'entradas',
        ]);
    }

    public function test_creating_a_menu_item_requires_name_price_and_category(): void
    {
        $response = $this->postJson('/api/menu-items', []);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'price', 'category']);
    }

    public function test_can_update_a_menu_item_with_put(): void
    {
        $menuItem = MenuItem::factory()->create(['price' => 10]);

        $response = $this->putJson("/api/menu-items/{$menuItem->id}", [
            'name' => 'Nombre Actualizado',
            'price' => 19.99,
            'category' => $menuItem->category,
        ]);

        $response->assertOk()
            ->assertJsonPath('data.name', 'Nombre Actualizado')
            ->assertJsonPath('data.price', 19.99);

        $this->assertDatabaseHas('menu_items', [
            'id' => $menuItem->id,
            'name' => 'Nombre Actualizado',
        ]);
    }

    public function test_can_partially_update_a_menu_item_with_patch(): void
    {
        $menuItem = MenuItem::factory()->create(['is_available' => true]);

        $response = $this->patchJson("/api/menu-items/{$menuItem->id}", [
            'is_available' => false,
        ]);

        $response->assertOk()
            ->assertJsonPath('data.is_available', false)
            ->assertJsonPath('data.name', $menuItem->name);
    }

    public function test_can_delete_a_menu_item(): void
    {
        $menuItem = MenuItem::factory()->create();

        $response = $this->deleteJson("/api/menu-items/{$menuItem->id}");

        $response->assertNoContent();

        $this->assertDatabaseMissing('menu_items', ['id' => $menuItem->id]);
    }

    public function test_can_filter_menu_items_by_category(): void
    {
        MenuItem::factory()->count(2)->create(['category' => 'postres']);
        MenuItem::factory()->count(3)->create(['category' => 'bebidas']);

        $response = $this->getJson('/api/menu-items/category/postres');

        $response->assertOk()
            ->assertJsonCount(2, 'data');

        collect($response->json('data'))->each(
            fn (array $item) => $this->assertSame('postres', $item['category'])
        );
    }
}
