<?php

namespace App\Services;

use App\Models\Setting;

class SettingService
{
    /**
     * Get all settings as a key-value associative array.
     *
     * @return array
     */
    public function all()
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        
        // Define fallback defaults in case seeding was not run
        $defaults = [
            'library_name' => 'Bookly',
            'contact_email' => 'contact@bookly.com',
            'max_borrow_days' => '14',
            'max_borrow_books' => '5',
        ];

        return array_merge($defaults, $settings);
    }

    /**
     * Update multiple settings.
     *
     * @param array $settings
     * @return void
     */
    public function update(array $settings)
    {
        foreach ($settings as $key => $value) {
            // Keep keys and cast values to strings or null
            Setting::setValue((string)$key, $value !== null ? (string)$value : null);
        }
    }
}
