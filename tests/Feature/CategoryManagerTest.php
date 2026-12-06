<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryManagerTest extends TestCase
{
    use RefreshDatabase;

    private function asVaultUser()
    {
        return $this->withSession(['vault_authenticated' => true]);
    }

    public function test_category_can_be_created_with_pin_and_color(): void
    {
        $response = $this->asVaultUser()->post(route('categories.store'), [
            'name' => 'Akun',
            'color' => 'rose',
            'is_pinned' => '1',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('categories', [
            'name' => 'Akun',
            'color' => 'rose',
            'is_pinned' => true,
        ]);
    }

    public function test_category_can_be_created_with_custom_hex_color(): void
    {
        $response = $this->asVaultUser()->post(route('categories.store'), [
            'name' => 'Aksen',
            'color' => '#EC4899',
            'is_pinned' => '1',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('categories', [
            'name' => 'Aksen',
            'color' => '#EC4899',
            'is_pinned' => true,
        ]);
    }

    public function test_category_color_rejects_invalid_hex(): void
    {
        $response = $this->asVaultUser()
            ->from(route('vaults.index'))
            ->post(route('categories.store'), [
                'name' => 'Aksen',
                'color' => '#EC489G',
            ]);

        $response->assertRedirect(route('vaults.index'));
        $response->assertSessionHasErrors('color');
        $this->assertDatabaseMissing('categories', ['name' => 'Aksen']);
    }

    public function test_custom_hex_color_renders_across_category_badges(): void
    {
        Category::create(['name' => 'Aksen', 'color' => '#EC4899', 'is_pinned' => true]);
        Vault::create([
            'title' => 'Catatan Aksen',
            'category' => 'Aksen',
            'content' => 'Isi aksen',
            'is_pinned' => false,
        ]);

        $response = $this->asVaultUser()->get(route('vaults.index'));

        $response->assertOk();
        $response->assertSee('class="cat-badge cat-custom"', false);
        $response->assertSee('class="category-pill cat-custom"', false);
        $response->assertSee('class="cat-badge category-manage-badge cat-custom"', false);
        $response->assertSee('--custom-cat-color: #EC4899;', false);
        $response->assertSee('data-color="#EC4899"', false);
        $response->assertSee('id="customColorToggle"', false);
        $response->assertSee('id="customColorPanel"', false);
        $response->assertSee('id="customColorNative"', false);
        $response->assertSee('id="customColorHex"', false);
        $response->assertSee('id="customColorPreview"', false);
    }

    public function test_custom_color_selection_is_restored_after_validation_error(): void
    {
        Category::create(['name' => 'Aksen', 'color' => 'blue', 'is_pinned' => true]);

        $this->asVaultUser()
            ->from(route('vaults.index'))
            ->post(route('categories.store'), [
                'name' => 'Aksen',
                'color' => '#EC4899',
                'is_pinned' => '1',
            ])
            ->assertSessionHasErrors('name');

        $response = $this->asVaultUser()->get(route('vaults.index'));
        $html = $response->getContent();

        $response->assertOk();
        $this->assertMatchesRegularExpression('/class="custom-color-panel is-open"/', $html);

        $document = new \DOMDocument;
        libxml_use_internal_errors(true);
        $document->loadHTML($html);
        libxml_clear_errors();

        $xpath = new \DOMXPath($document);
        $checkedColors = $xpath->query('//input[starts-with(@id, "category-color-") and @checked]');

        $this->assertCount(1, $checkedColors);
        $this->assertSame('category-color-custom', $checkedColors->item(0)->getAttribute('id'));
        $this->assertSame('#EC4899', $checkedColors->item(0)->getAttribute('value'));
    }

    public function test_category_created_without_pin_is_unpinned(): void
    {
        $this->asVaultUser()->post(route('categories.store'), [
            'name' => 'Arsip',
            'color' => 'emerald',
        ]);

        $this->assertDatabaseHas('categories', [
            'name' => 'Arsip',
            'color' => 'emerald',
            'is_pinned' => false,
        ]);
    }

    public function test_category_pin_can_be_toggled(): void
    {
        $category = Category::create([
            'name' => 'Akun',
            'color' => 'blue',
            'is_pinned' => true,
        ]);

        $this->asVaultUser()->patch(route('categories.pin', $category))->assertRedirect();

        $this->assertFalse($category->fresh()->is_pinned);
    }

    public function test_deleting_category_reassigns_its_vaults_to_catatan(): void
    {
        Category::create(['name' => 'Catatan', 'color' => 'amber', 'is_pinned' => true]);
        $category = Category::create(['name' => 'Akun', 'color' => 'rose', 'is_pinned' => true]);
        $vault = Vault::create([
            'title' => 'Kredensial Akun',
            'category' => 'Akun',
            'content' => 'Email dan sandi',
            'is_pinned' => false,
        ]);

        $this->asVaultUser()->delete(route('categories.destroy', $category))->assertRedirect();

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
        $this->assertDatabaseHas('vaults', ['id' => $vault->id, 'category' => 'Catatan']);
    }

    public function test_unpinned_active_category_remains_visible_and_filterable(): void
    {
        Category::create(['name' => 'Kode', 'color' => 'blue', 'is_pinned' => true]);
        $category = Category::create(['name' => 'Akun', 'color' => 'rose', 'is_pinned' => false]);
        Vault::create([
            'title' => 'Catatan Akun',
            'category' => 'Akun',
            'content' => 'Isi akun',
            'is_pinned' => false,
        ]);
        Vault::create([
            'title' => 'Catatan Kode',
            'category' => 'Kode',
            'content' => 'Isi kode',
            'is_pinned' => false,
        ]);

        $response = $this->asVaultUser()->get(route('vaults.index', ['category' => 'Akun']));

        $response->assertOk();
        $response->assertSee('class="chip active"', false);
        $response->assertSee('cat-rose', false);
        $response->assertSee('data-bs-target="#categorySheet"', false);
        $response->assertSee('Catatan Akun');
        $response->assertDontSee('Catatan Kode');
    }
}
