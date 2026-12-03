<?php

namespace Tests\Feature;

use Illuminate\Support\Env;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AgeCalculatorTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Stub the @vite directive so HTTP tests don't require a built
        // asset manifest (npm run build) to render views.
        $this->withoutVite();
    }

    public function test_calculator_page_loads(): void
    {
        $response = $this->get('/app');

        $response->assertStatus(200);
        $response->assertSee('Age Calculator');
        $response->assertSee('Target Date');
        $response->assertSee('<title>Calculator — Age Calculator</title>', false);
    }

    public function test_landing_page_keeps_default_title(): void
    {
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('<title>Age Calculator — Calculate the time between any two dates</title>', false);
    }

    public function test_calculator_page_with_query_params(): void
    {
        $response = $this->get('/app?date=2030-01-01&from=2025-01-01');

        $response->assertStatus(200);
        $response->assertSee('5 years from now');
        $response->assertSee('PROJECTED_EVENT');
    }

    public function test_direction_labels_are_exposed_for_the_client(): void
    {
        $this->get('/app')
            ->assertSee('data-label-past="ARCHIVED_RECORD"', false)
            ->assertSee('data-label-future="PROJECTED_EVENT"', false)
            ->assertSee('data-label-same="CURRENT_STATE"', false);
    }

    public function test_array_query_params_do_not_crash(): void
    {
        $this->get('/app?date[]=x')->assertStatus(200)->assertDontSee('from now');
        $this->get('/app?date=2030-01-01&from[]=x')->assertStatus(200);
    }

    public function test_invalid_target_date_is_ignored(): void
    {
        foreach (['tomorrow', '2025-02-30', 'garbage'] as $bad) {
            $this->get('/app?date='.urlencode($bad))
                ->assertStatus(200)
                ->assertDontSee('from now')
                ->assertDontSee('value="'.$bad.'"', false);
        }
    }

    public function test_invalid_from_date_falls_back_to_today(): void
    {
        $this->get('/app?date=2030-01-01&from=2025-02-30')
            ->assertStatus(200)
            ->assertSee('from now')
            ->assertDontSee('2025-02-30');
    }

    public function test_form_works_without_javascript(): void
    {
        $this->get('/app')
            ->assertSee('action="'.route('calculator').'" method="get"', false)
            ->assertSee('name="date"', false)
            ->assertSee('name="from"', false)
            // The origin toggle needs JS, so <noscript> reveals the origin field instead.
            ->assertSee('#from-date-container { display: block !important; }', false)
            ->assertSee('id="from-date-toggle"', false);
    }

    public function test_page_has_accessibility_hooks(): void
    {
        $this->get('/app')
            ->assertSee('<main', false)
            ->assertSee('id="sr-announcer" class="sr-only" role="status" aria-live="polite"', false)
            ->assertSee('alt=""', false)
            ->assertDontSee('alt="Logo"', false);
    }

    public function test_pages_work_without_a_database_even_if_env_asks_for_one(): void
    {
        // A host-generated .env often carries Laravel's stock database drivers.
        $this->withEnvironment([
            'SESSION_DRIVER' => 'database',
            'CACHE_STORE' => 'database',
            'QUEUE_CONNECTION' => 'database',
            'DB_CONNECTION' => 'sqlite',
            'DB_DATABASE' => '/nonexistent/database.sqlite',
        ], function (): void {
            $this->assertSame('array', config('session.driver'));
            $this->assertSame('file', config('cache.default'));
            $this->assertSame('sync', config('queue.default'));

            $this->get('/')->assertOk();
            $this->get('/app?date=2030-01-01&from=2025-01-01')->assertOk()->assertSee('5 years from now');
            $this->postJson('/calculate', ['date' => '2030-01-01'])->assertOk();
        });
    }

    public function test_production_urls_come_from_app_url_not_the_request_host(): void
    {
        $this->withEnvironment([
            'APP_ENV' => 'production',
            'APP_URL' => 'https://age-calculator.necessarythings.dev',
        ], function (): void {
            $this->get('http://spoofed.example/app')
                ->assertOk()
                ->assertSee('https://age-calculator.necessarythings.dev/images/logo.png', false)
                ->assertSee('action="https://age-calculator.necessarythings.dev/app"', false)
                ->assertDontSee('spoofed.example');
        });
    }

    /**
     * Boot a fresh application with the given environment variables, run the
     * callback, then restore the variables and the normal test application.
     *
     * @param  array<string, string>  $variables
     */
    private function withEnvironment(array $variables, callable $callback): void
    {
        $saved = [];
        foreach ($variables as $name => $value) {
            $saved[$name] = [getenv($name), $_ENV[$name] ?? null, $_SERVER[$name] ?? null];
            putenv("{$name}={$value}");
            $_ENV[$name] = $_SERVER[$name] = $value;
        }

        // Forget what was loaded from .env, so the next boot treats the values above as
        // externally defined and does not overwrite them (it would for APP_URL otherwise).
        Env::enablePutenv();

        try {
            $this->refreshApplication();
            $this->withoutVite();
            $callback();
        } finally {
            foreach ($saved as $name => [$env, $envArray, $server]) {
                $env === false ? putenv($name) : putenv("{$name}={$env}");
                if ($envArray === null) {
                    unset($_ENV[$name]);
                } else {
                    $_ENV[$name] = $envArray;
                }
                if ($server === null) {
                    unset($_SERVER[$name]);
                } else {
                    $_SERVER[$name] = $server;
                }
            }
            Env::enablePutenv();
            $this->refreshApplication();
            $this->withoutVite();
        }
    }

    public function test_unused_storage_routes_are_not_registered(): void
    {
        $this->assertFalse(Route::has('storage.local'));
        $this->assertFalse(Route::has('storage.local.upload'));
    }

    public function test_robots_txt_is_served_as_plain_text_without_cookies(): void
    {
        $response = $this->get('/robots.txt');

        $response->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertCookieMissing('XSRF-TOKEN')
            ->assertCookieMissing(config('session.cookie'));

        $this->assertSame("User-agent: *\nDisallow:\n", $response->getContent());
    }

    public function test_calculate_endpoint_returns_json(): void
    {
        $this->postJson('/calculate', ['date' => '2030-01-01', 'from' => '2025-01-01'])
            ->assertOk()
            ->assertJson([
                'years' => 5,
                'months' => 0,
                'days' => 0,
                'totalDays' => 1826,
                'direction' => 'future',
                'humanReadable' => '5 years from now',
            ]);
    }

    public function test_calculate_endpoint_validation_errors_are_json_even_for_form_posts(): void
    {
        // A plain form POST (no Accept: application/json) still gets JSON, not a redirect.
        $this->post('/calculate', ['date' => '2025-02-30'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['date']);

        $this->postJson('/calculate', ['date' => '2030-01-01', 'from' => 'tomorrow'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['from']);

        $this->postJson('/calculate', [])->assertStatus(422)->assertJsonValidationErrors(['date']);
    }
}
