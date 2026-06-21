<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingManagementTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'email' => 'youssef.elamrani@gmail.com'
        ]);

        // Seed settings
        Setting::setValue('library_name', 'Bookly');
        Setting::setValue('contact_email', 'contact@bookly.com');
        Setting::setValue('max_borrow_days', '14');
        Setting::setValue('max_borrow_books', '5');
    }

    /** @test */
    public function guest_cannot_access_settings()
    {
        $response = $this->get(route('admin.settings.edit'));
        $response->assertRedirect(route('login'));

        $responsePost = $this->post(route('admin.settings.update'), []);
        $responsePost->assertRedirect(route('login'));
    }

    /** @test */
    public function admin_can_view_settings_form()
    {
        $response = $this->actingAs($this->admin)->get(route('admin.settings.edit'));
        $response->assertStatus(200);
        $response->assertSee('Bookly');
        $response->assertSee('contact@bookly.com');
    }

    /** @test */
    public function admin_can_update_settings_successfully()
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.settings.update'), [
                'library_name' => 'Médiathèque de Paris',
                'contact_email' => 'contact@mediatheque.fr',
                'max_borrow_days' => '21',
                'max_borrow_books' => '10'
            ]);

        $response->assertRedirect(route('admin.settings.edit'));
        $response->assertSessionHas('success');

        // Check values in DB
        $this->assertEquals('Médiathèque de Paris', Setting::getValue('library_name'));
        $this->assertEquals('contact@mediatheque.fr', Setting::getValue('contact_email'));
        $this->assertEquals('21', Setting::getValue('max_borrow_days'));
        $this->assertEquals('10', Setting::getValue('max_borrow_books'));
    }

    /** @test */
    public function setting_validation_checks_field_types()
    {
        $response = $this->actingAs($this->admin)
            ->from(route('admin.settings.edit'))
            ->post(route('admin.settings.update'), [
                'library_name' => '', // blank name
                'contact_email' => 'not-an-email', // invalid email
                'max_borrow_days' => '-5', // negative
                'max_borrow_books' => '100' // too many
            ]);

        $response->assertRedirect(route('admin.settings.edit'));
        $response->assertSessionHasErrors([
            'library_name', 'contact_email', 'max_borrow_days', 'max_borrow_books'
        ]);
    }
}
