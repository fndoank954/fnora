<?php

namespace Tests\Feature;

use App\Jobs\ProcessVideoAnalysisJob;
use App\Models\MartialArt;
use App\Models\MatchAnalysis;
use App\Models\User;
use App\Services\VideoAnalysisService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RevisionV4Test extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_users_can_toggle_theme_and_admin_can_update_profile(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'username' => 'adminfnaro',
            'email' => 'fnaro0000@gmail.com',
            'theme' => 'light',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.profile'))
            ->assertOk()
            ->assertSee('Profil Admin');

        $this->actingAs($admin)
            ->put(route('admin.profile.update'), [
                'name' => 'Admin FNARO',
                'username' => 'adminfnaro',
                'email' => 'fnaro0000@gmail.com',
                'theme' => 'dark',
            ])
            ->assertRedirect();

        $this->assertSame('dark', $admin->fresh()->theme);

        $athlete = User::factory()->create([
            'role' => 'atlet',
            'username' => 'atlet_uji',
            'theme' => 'light',
        ]);

        $this->actingAs($athlete)
            ->postJson(route('profile.theme'), ['theme' => 'dark'])
            ->assertOk()
            ->assertJson(['theme' => 'dark']);

        $this->assertSame('dark', $athlete->fresh()->theme);
    }

    public function test_video_analysis_enforces_max_12_rounds_starts_as_proses_and_completes_with_round_analyses(): void
    {
        Storage::fake('local');
        Queue::fake();

        $athlete = User::factory()->create([
            'role' => 'atlet',
            'username' => 'atlet_video',
        ]);

        $martialArt = MartialArt::create([
            'name' => 'Boxing',
            'code' => 'BOX',
            'is_active' => true,
        ]);

        $this->actingAs($athlete)
            ->post(route('video-analysis.store'), [
                'martial_art_id' => $martialArt->id,
                'title' => 'Uji 13 Ronde',
                'skill_level' => 'menengah',
                'athlete_weight' => 60,
                'round_count' => 13,
                'videos' => [UploadedFile::fake()->create('r1.mp4', 100, 'video/mp4')],
            ])
            ->assertSessionHasErrors('round_count');

        $response = $this->actingAs($athlete)->post(route('video-analysis.store'), [
            'martial_art_id' => $martialArt->id,
            'title' => 'Sparring 3 Ronde',
            'skill_level' => 'menengah',
            'athlete_weight' => 60,
            'round_count' => 3,
            'videos' => [
                UploadedFile::fake()->create('r1.mp4', 100, 'video/mp4'),
                UploadedFile::fake()->create('r2.mp4', 100, 'video/mp4'),
                UploadedFile::fake()->create('r3.mp4', 100, 'video/mp4'),
            ],
        ]);

        $response->assertRedirect(route('video-analysis.index'));
        Queue::assertPushed(ProcessVideoAnalysisJob::class);

        $analysis = MatchAnalysis::firstOrFail();
        $this->assertSame('proses', $analysis->status);

        // Detail page cannot be opened while status is proses
        $this->actingAs($athlete)
            ->get(route('video-analysis.show', $analysis->id))
            ->assertRedirect(route('video-analysis.index'));

        // Process analysis via service
        app(VideoAnalysisService::class)->process($analysis);
        $analysis->refresh();

        $this->assertSame('selesai', $analysis->status);
        $this->assertArrayHasKey('rounds_analysis', $analysis->result_data);
        $this->assertCount(3, $analysis->result_data['rounds_analysis']);

        $this->actingAs($athlete)
            ->get(route('video-analysis.show', $analysis->id))
            ->assertOk()
            ->assertSee('Ronde 1')
            ->assertSee('Ronde 2')
            ->assertSee('Ronde 3');
    }

    public function test_all_main_pages_render_without_errors_for_admin_coach_and_athlete(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'username' => 'admin_test',
            'email' => 'fnaro0000@gmail.com',
            'theme' => 'light',
        ]);

        $coach = User::factory()->create([
            'role' => 'pelatih',
            'username' => 'coach_test',
            'max_athletes' => 5,
            'theme' => 'dark',
        ]);

        $athlete = User::factory()->create([
            'role' => 'atlet',
            'username' => 'athlete_test',
            'theme' => 'light',
        ]);

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.profile'))->assertOk();
        $this->actingAs($admin)->get(route('admin.athletes.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.coaches.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.users'))->assertOk();

        $this->actingAs($coach)->get(route('dashboard'))->assertOk();
        $this->actingAs($coach)->get(route('coaching.index'))->assertOk()->assertSee('Cari');
        $this->actingAs($coach)->get(route('training.index'))->assertOk();
        $this->actingAs($coach)->get(route('video-analysis.index'))->assertOk();
        $this->actingAs($coach)->get(route('profile.edit'))->assertOk();

        $this->actingAs($athlete)->get(route('dashboard'))->assertOk();
        $this->actingAs($athlete)->get(route('coaching.index'))->assertOk()->assertSee('Cari');
        $this->actingAs($athlete)->get(route('training.index'))->assertOk();
        $this->actingAs($athlete)->get(route('video-analysis.index'))->assertOk();
        $this->actingAs($athlete)->get(route('video-analysis.create'))->assertOk()->assertSee('Maksimal 12 Ronde');
        $this->actingAs($athlete)->get(route('profile.edit'))->assertOk();
    }
}
