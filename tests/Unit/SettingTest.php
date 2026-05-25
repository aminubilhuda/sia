<?php

namespace Tests\Unit;

use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingTest extends TestCase
{
    use RefreshDatabase;

    public function test_get_value_returns_default_when_not_found(): void
    {
        $this->assertEquals('default', Setting::getValue('non_existent_key', 'default'));
    }

    public function test_get_value_returns_stored_value(): void
    {
        Setting::create([
            'key' => 'test_key',
            'value' => 'test_value',
            'grup' => 'testing',
            'is_active' => true,
        ]);

        $this->assertEquals('test_value', Setting::getValue('test_key'));
    }

    public function test_get_value_returns_null_for_inactive(): void
    {
        Setting::create([
            'key' => 'inactive_key',
            'value' => 'should_not_return',
            'grup' => 'testing',
            'is_active' => false,
        ]);

        $this->assertNull(Setting::getValue('inactive_key'));
    }

    public function test_get_group_returns_all_keys_in_group(): void
    {
        Setting::create(['key' => 'group_a', 'value' => 'val_a', 'grup' => 'test_group', 'is_active' => true]);
        Setting::create(['key' => 'group_b', 'value' => 'val_b', 'grup' => 'test_group', 'is_active' => true]);

        $result = Setting::getGroup('test_group');

        $this->assertEquals(['group_a' => 'val_a', 'group_b' => 'val_b'], $result);
    }

    public function test_cache_flushes_on_save(): void
    {
        Setting::create([
            'key' => 'cached_key',
            'value' => 'original',
            'grup' => 'testing',
            'is_active' => true,
        ]);

        $this->assertEquals('original', Setting::getValue('cached_key'));

        $setting = Setting::where('key', 'cached_key')->first();
        $setting->update(['value' => 'updated']);

        $this->assertEquals('updated', Setting::getValue('cached_key'));
    }

    public function test_cache_flushes_on_delete(): void
    {
        $setting = Setting::create([
            'key' => 'delete_key',
            'value' => 'to_delete',
            'grup' => 'testing',
            'is_active' => true,
        ]);

        $this->assertEquals('to_delete', Setting::getValue('delete_key'));

        $setting->delete();

        $this->assertNull(Setting::getValue('delete_key'));
    }
}
