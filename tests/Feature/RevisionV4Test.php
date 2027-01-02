<?php

namespace Tests\Feature;

use App\Jobs\ProcessVideoAnalysisJob;
use App\Models\MartialArt;
use App\Models\MatchAnalysis;
use App\Models\MatchVideo;
use App\Models\User;
use App\Services\VideoAnalysisService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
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

    public function test_link_video_analysis_enforces_max_3_rounds_and_max_10_saved_records(): void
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

        // Must mark athletes before submitting
        $this->actingAs($athlete)
            ->post(route('video-analysis.store'), [
                'martial_art_id' => $martialArt->id,
                'title' => 'Tanpa Penanda',
                'skill_level' => 'menengah',
                'athlete_weight' => 60,
                'round_count' => 1,
                'input_method' => 'link',
                'video_links' => ['https://example.com/r1.mp4'],
                'markers_json' => '[]',
            ])
            ->assertSessionHasErrors('markers_json');

        $markers = json_encode([
            ['round' => 1, 'mode' => '1_orang', 'athlete_x' => 40, 'athlete_y' => 50],
            ['round' => 2, 'mode' => '1_orang', 'athlete_x' => 42, 'athlete_y' => 52],
            ['round' => 3, 'mode' => '1_orang', 'athlete_x' => 45, 'athlete_y' => 55],
        ]);

        // Max 3 rounds enforced
        $this->actingAs($athlete)
            ->post(route('video-analysis.store'), [
                'martial_art_id' => $martialArt->id,
                'title' => 'Uji 4 Ronde',
                'skill_level' => 'menengah',
                'athlete_weight' => 60,
                'round_count' => 4,
                'input_method' => 'link',
                'video_links' => ['https://example.com/r1.mp4'],
                'markers_json' => $markers,
            ])
            ->assertSessionHasErrors('round_count');

        // Submit 11 link analyses; only latest 10 should remain in DB
        for ($i = 1; $i <= 11; $i++) {
            $token = Str::uuid()->toString();
            $tempPath = "temp-link-videos/{$athlete->id}_{$token}.mp4";
            Storage::disk('local')->put($tempPath, 'fake-video-bytes');

            $this->actingAs($athlete)->post(route('video-analysis.store'), [
                'martial_art_id' => $martialArt->id,
                'title' => "Pertandingan {$i}",
                'skill_level' => 'menengah',
                'athlete_weight' => 60,
                'round_count' => 3,
                'input_method' => 'link',
                'video_links' => [
                    "https://example.com/m{$i}-r1.mp4",
                    "https://example.com/m{$i}-r2.mp4",
                    "https://example.com/m{$i}-r3.mp4",
                ],
                'temp_tokens' => [$token],
                'markers_json' => $markers,
            ])->assertRedirect(route('video-analysis.index'));
        }

        Queue::assertPushed(ProcessVideoAnalysisJob::class);
        $this->assertSame(10, MatchAnalysis::where('user_id', $athlete->id)->count());
        $this->assertDatabaseMissing('match_analyses', ['title' => 'Pertandingan 1']);
        $this->assertDatabaseHas('match_analyses', ['title' => 'Pertandingan 11']);

        $latest = MatchAnalysis::where('user_id', $athlete->id)->latest('id')->firstOrFail();
        $this->assertSame('proses', $latest->status);

        // Temp file exists during proses
        $firstVideo = MatchVideo::whereIn('id', $latest->selected_video_ids)->firstOrFail();
        $this->assertSame('link', $firstVideo->source_type);
        $this->assertSame('https://example.com/m11-r1.mp4', $firstVideo->video_url);
        $tempFilePath = $firstVideo->file_path;
        $this->assertNotNull($tempFilePath);
        Storage::disk('local')->assertExists($tempFilePath);

        // Detail page locked while proses
        $this->actingAs($athlete)
            ->get(route('video-analysis.show', $latest->id))
            ->assertRedirect(route('video-analysis.index'));

        // Process analysis via service -> deletes temp video permanently, keeps only link
        app(VideoAnalysisService::class)->process($latest);
        $latest->refresh();
        $firstVideo->refresh();

        $this->assertSame('selesai', $latest->status);
        $this->assertNull($firstVideo->file_path);
        Storage::disk('local')->assertMissing($tempFilePath);
        $this->assertCount(3, $latest->result_data['rounds_analysis']);
        $this->assertArrayHasKey('kesimpulan', $latest->result_data['rounds_analysis'][1]);
        $this->assertArrayHasKey('kesimpulan', $latest->result_data['rounds_analysis'][2]);
        $this->assertArrayHasKey('kesimpulan', $latest->result_data['rounds_analysis'][3]);

        $this->actingAs($athlete)
            ->get(route('video-analysis.show', $latest->id))
            ->assertOk()
            ->assertSee('Ronde 1')
            ->assertSee('Ronde 2')
            ->assertSee('Ronde 3')
            ->assertSee('Kesimpulan Ronde')
            ->assertSee('https://example.com/m11-r1.mp4')
            ->assertDontSee('id="mainAnalysisPlayer"', false);
    }

    public function test_mp4_upload_saves_analysis_to_table_without_storing_video_file(): void
    {
        Storage::fake('local');
        Queue::fake();

        $athlete = User::factory()->create([
            'role' => 'atlet',
            'username' => 'atlet_mp4',
        ]);

        $martialArt = MartialArt::create([
            'name' => 'Pencak Silat',
            'code' => 'SLT',
            'is_active' => true,
        ]);

        $response = $this->actingAs($athlete)->post(route('video-analysis.store'), [
            'martial_art_id' => $martialArt->id,
            'title' => 'Latihan Pencak Silat MP4',
            'skill_level' => 'pemula',
            'athlete_weight' => 58,
            'round_count' => 2,
            'input_method' => 'mp4',
            'videos' => [
                UploadedFile::fake()->create('r1.mp4', 100, 'video/mp4'),
                UploadedFile::fake()->create('r2.mp4', 100, 'video/mp4'),
            ],
            'markers_json' => json_encode([
                ['round' => 1, 'mode' => '1_orang', 'athlete_x' => 40, 'athlete_y' => 50],
                ['round' => 2, 'mode' => '1_orang', 'athlete_x' => 45, 'athlete_y' => 55],
            ]),
        ]);

        $response->assertRedirect(route('video-analysis.index'));
        Queue::assertPushed(ProcessVideoAnalysisJob::class);

        $analysis = MatchAnalysis::firstOrFail();
        $this->assertSame('proses', $analysis->status);

        // Video file is NOT saved on disk (file_path is null)
        $video = MatchVideo::whereIn('id', $analysis->selected_video_ids)->firstOrFail();
        $this->assertSame('mp4', $video->source_type);
        $this->assertNull($video->file_path);

        // Process analysis -> enters table as selesai
        app(VideoAnalysisService::class)->process($analysis);
        $analysis->refresh();
        $this->assertSame('selesai', $analysis->status);

        $this->actingAs($athlete)
            ->get(route('video-analysis.show', $analysis->id))
            ->assertOk()
            ->assertSee('Latihan Pencak Silat MP4')
            ->assertSee('File video MP4 telah dihapus permanen')
            ->assertSee('Ronde 1')
            ->assertSee('Ronde 2');
    }

    public function test_non_martial_art_videos_like_cooking_are_rejected(): void
    {
        Storage::fake('local');

        $athlete = User::factory()->create([
            'role' => 'atlet',
            'username' => 'atlet_filter',
        ]);

        $martialArt = MartialArt::create([
            'name' => 'Boxing',
            'code' => 'BOX',
            'is_active' => true,
        ]);

        // 1. Reject cooking video on fetch-link
        $this->actingAs($athlete)
            ->postJson(route('video-analysis.fetch-link'), [
                'url' => 'https://example.com/tutorial-masak-nasi-goreng.mp4',
                'martial_art_id' => $martialArt->id,
            ])
            ->assertStatus(422)
            ->assertJsonFragment([
                'message' => 'Tidak bisa dianalisis karena bukan bela diri. Pastikan video yang dikirim benar-benar tentang bela diri (Boxing) sesuai pilihan yang ada.',
            ]);

        // 2. Reject cooking video on store
        $this->actingAs($athlete)
            ->post(route('video-analysis.store'), [
                'martial_art_id' => $martialArt->id,
                'title' => 'Masak Ayam Goreng Dapur',
                'skill_level' => 'pemula',
                'athlete_weight' => 60,
                'round_count' => 1,
                'input_method' => 'mp4',
                'videos' => [
                    UploadedFile::fake()->create('resep-masak.mp4', 100, 'video/mp4'),
                ],
                'markers_json' => json_encode([
                    ['round' => 1, 'mode' => '1_orang', 'athlete_x' => 40, 'athlete_y' => 50],
                ]),
            ])
            ->assertSessionHasErrors('title');

        $this->assertSame(0, MatchAnalysis::count());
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
        $this->actingAs($athlete)->get(route('video-analysis.create'))
            ->assertOk()
            ->assertSee('Maksimal 3 Ronde')
            ->assertSee('Masukan Video Per Ronde');
        $this->actingAs($athlete)->get(route('profile.edit'))->assertOk();
        $this->actingAs($athlete)->get('/analisis-video/fetch-link')->assertRedirect(route('video-analysis.create'));
    }
}
