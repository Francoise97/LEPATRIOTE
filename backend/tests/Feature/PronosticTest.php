<?php

namespace Tests\Feature;

use App\Models\Pronostic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class PronosticTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_manage_pronostics(): void
    {
        $this->get(route('admin.pronostics.index'))->assertRedirect(route('login'));
        $this->post(route('admin.pronostics.store'), [])->assertRedirect(route('login'));
    }

    public function test_an_editor_can_create_a_pronostic(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);

        $this->actingAs($editor)
            ->post(route('admin.pronostics.store'), [
                'sport' => 'Football',
                'home_team' => 'Togo',
                'away_team' => 'Bénin',
                'match_at' => now()->addDays(2)->format('Y-m-d\TH:i'),
                'home_pct' => 45,
                'draw_pct' => 28,
                'away_pct' => 27,
                'home_form' => 'vvnvd',
                'result' => 'won',
            ])
            ->assertRedirect(route('admin.pronostics.index'));

        $pronostic = Pronostic::sole();
        $this->assertSame('VVNVD', $pronostic->home_form);
        $this->assertTrue($pronostic->is_correct);
    }

    public function test_probabilities_must_total_one_hundred(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);

        $this->actingAs($editor)
            ->from(route('admin.pronostics.create'))
            ->post(route('admin.pronostics.store'), [
                'sport' => 'Football',
                'home_team' => 'Togo',
                'away_team' => 'Bénin',
                'match_at' => now()->addDays(2)->format('Y-m-d\TH:i'),
                'home_pct' => 50,
                'draw_pct' => 30,
                'away_pct' => 30,
            ])
            ->assertRedirect(route('admin.pronostics.create'))
            ->assertSessionHasErrors('home_pct');

        $this->assertDatabaseCount('pronostics', 0);
    }

    public function test_upcoming_pronostics_are_sent_to_the_homepage(): void
    {
        Pronostic::create([
            'sport' => 'Football',
            'home_team' => 'Togo',
            'away_team' => 'Bénin',
            'match_at' => now()->addDays(2),
            'home_pct' => 45,
            'draw_pct' => 28,
            'away_pct' => 27,
            'is_correct' => true,
        ]);
        Pronostic::create([
            'sport' => 'Football',
            'home_team' => 'Ghana',
            'away_team' => 'Nigeria',
            'match_at' => now()->subDay(),
            'home_pct' => 40,
            'draw_pct' => 30,
            'away_pct' => 30,
            'is_correct' => false,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->where('pronostics', fn ($pronostics) => count($pronostics) === 1
                    && $pronostics[0]['homeTeam'] === 'Togo'
                    && $pronostics[0]['homeForm'] === []
                    && $pronostics[0]['awayForm'] === [])
                ->where('pronosticStats.overall', 50)
                ->where('pronosticStats.sports.0.name', 'Football')
                ->where('pronosticStats.sports.0.rate', 50)
            );
    }
}
