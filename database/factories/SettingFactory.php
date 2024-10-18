<?php

namespace Database\Factories;

use App\Models\Setting;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class SettingFactory extends Factory
{
    protected $model = Setting::class;

    public function definition(): array
    {
        return [
            'site_name' => $this->faker->name(),
            'site_url' => $this->faker->url(),
            'site_logo' => $this->faker->word(),
            'site_favicon' => $this->faker->word(),
            'default_language' => $this->faker->word(),
            'timezone' => $this->faker->word(),
            'meta_title' => $this->faker->word(),
            'meta_description' => $this->faker->text(),
            'meta_keywords' => $this->faker->word(),
            'google_analytics_id' => $this->faker->word(),
            'default_user_role' => $this->faker->word(),
            'registration_enabled' => $this->faker->boolean(),
            'password_reset_enabled' => bcrypt($this->faker->password()),
            'smtp_host' => $this->faker->word(),
            'smtp_port' => $this->faker->word(),
            'smtp_username' => $this->faker->userName(),
            'smtp_password' => bcrypt($this->faker->password()),
            'from_email' => $this->faker->unique()->safeEmail(),
            'from_name' => $this->faker->name(),
            'active_theme' => $this->faker->word(),
            'custom_css' => $this->faker->word(),
            'custom_js' => $this->faker->word(),
            'facebook_url' => $this->faker->url(),
            'twitter_url' => $this->faker->url(),
            'linkedin_url' => $this->faker->url(),
            'instagram_url' => $this->faker->url(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
