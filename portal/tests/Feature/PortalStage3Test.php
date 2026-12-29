<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\TeachingMaterial;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortalStage3Test extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render_content_from_database(): void
    {
        $program = StudyProgram::factory()->create(['name' => 'S1 Pendidikan Guru Sekolah Dasar']);
        $facility = Facility::factory()->create(['name' => 'Perpustakaan Digital']);
        $news = Post::factory()->berita()->create(['title' => 'Berita Pilot UPN', 'category' => 'Akademik']);
        $announcement = Post::factory()->pengumuman()->create(['title' => 'Pengumuman Pilot UPN']);
        $material = TeachingMaterial::factory()->create([
            'title' => 'Modul Pilot Perangkat Ajar',
            'study_program_id' => $program->id,
        ]);

        Page::factory()->create(['key' => 'sambutan-pimpinan', 'title' => 'Sambutan Pimpinan']);
        Page::factory()->create(['key' => 'visi-misi', 'content' => "Visi:\nMenjadi universitas unggul.\n\nMisi:\n1. Berkarya untuk bangsa."]);
        Page::factory()->create(['key' => 'sejarah', 'content' => 'Sejarah panjang UPN.']);
        HeroSlide::factory()->create(['title' => 'Sorotan Pilot UPN']);
        Testimonial::factory()->create(['name' => 'Alumni Pilot', 'content' => 'Sangat membantu.']);
        SiteLink::factory()->create(['label' => 'SIAKAD Pilot', 'url' => 'https://siakad.upn.ac.id']);

        $this->get('/')->assertOk()->assertSee('Sorotan Pilot UPN')->assertSee('S1 Pendidikan Guru Sekolah Dasar');
        $this->get('/profil')->assertOk()->assertSee('Menjadi universitas unggul.');
        $this->get('/program-studi')->assertOk()->assertSee($program->name);
        $this->get('/program-studi/'.$program->slug)->assertOk()->assertSee($program->name);
        $this->get('/fasilitas')->assertOk()->assertSee($facility->name);
        $this->get('/fasilitas/'.$facility->slug)->assertOk()->assertSee($facility->name);
        $this->get('/berita')->assertOk()->assertSee($news->title);
        $this->get('/berita/'.$news->slug)->assertOk()->assertSee($news->title);
        $this->get('/pengumuman')->assertOk()->assertSee($announcement->title);
        $this->get('/pengumuman/'.$announcement->slug)->assertOk()->assertSee($announcement->title);
        $this->get('/perangkat-ajar')->assertOk()->assertSee($material->title);
        $this->get('/perangkat-ajar/'.$material->slug)->assertOk()->assertSee($material->title);
        $this->get('/')->assertSee('SIAKAD Pilot');
    }

    public function test_public_search_uses_where_like_and_hides_unpublished_content(): void
    {
        Post::factory()->berita()->create(['title' => 'Kurikulum Merdeka Berbasis Proyek', 'category' => 'Akademik']);
        Post::factory()->berita()->create(['title' => 'Festival Literasi Nusantara', 'category' => 'Kemahasiswaan']);
        Post::factory()->berita()->draft()->create(['title' => 'Draf Rahasia']);

        $this->get('/berita?q=Merdeka')->assertOk()->assertSee('Kurikulum Merdeka Berbasis Proyek')->assertDontSee('Festival Literasi Nusantara')->assertDontSee('Draf Rahasia');
        $this->get('/berita?kategori=Kemahasiswaan')->assertOk()->assertSee('Festival Literasi Nusantara')->assertDontSee('Kurikulum Merdeka Berbasis Proyek');
        $this->get('/berita/Draf-Rahasia')->assertNotFound();
    }

    public function test_editor_only_sees_post_management_and_cannot_access_admin_modules(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get('/admin')->assertOk()->assertSee('Berita & Pengumuman')->assertDontSee('Manajemen Pengguna');
        $this->actingAs($editor)->get(route('admin.posts.index'))->assertOk();
        $this->actingAs($editor)->get(route('admin.posts.create'))->assertOk();
        $this->actingAs($editor)->get(route('admin.teaching-materials.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.pages.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.study-programs.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.facilities.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.hero-slides.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.testimonials.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.site-links.index'))->assertForbidden();
    }

    public function test_admin_can_create_post_with_unique_slug_and_image_upload(): void
    {
        Storage::fake('local');
        $admin = User::factory()->admin()->create();

        $payload = [
            'type' => 'berita',
            'category' => 'Akademik',
            'title' => 'Judul Berita Baru',
            'excerpt' => 'Ringkasan berita baru.',
            'content' => "Paragraf pertama.\n\nParagraf kedua.",
            'is_published' => '1',
            'image' => UploadedFile::fake()->image('cover.jpg'),
        ];

        $this->actingAs($admin)->post(route('admin.posts.store'), $payload)->assertRedirect(route('admin.posts.index'));

        $post = Post::query()->where('title', 'Judul Berita Baru')->firstOrFail();
        $this->assertSame('judul-berita-baru', $post->slug);
        $this->assertNotNull($post->published_at);
        $this->assertTrue(Storage::disk()->exists($post->image_path));

        unset($payload['image']);
        $this->actingAs($admin)->post(route('admin.posts.store'), $payload)->assertRedirect(route('admin.posts.index'));

        $this->assertDatabaseHas('posts', ['title' => 'Judul Berita Baru', 'slug' => 'judul-berita-baru-2']);
        $this->get(route('berita.show', 'judul-berita-baru'))->assertOk()->assertSee('Paragraf pertama.');
    }

    public function test_admin_post_validation_rejects_invalid_payload(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.posts.store'), ['type' => 'berita'])
            ->assertSessionHasErrors(['category', 'title', 'content']);
    }

    public function test_admin_can_upload_teaching_material_and_public_download_increments_count(): void
    {
        Storage::fake('local');
        $admin = User::factory()->admin()->create();
        $program = StudyProgram::factory()->create();

        $this->actingAs($admin)->post(route('admin.teaching-materials.store'), [
            'study_program_id' => $program->id,
            'title' => 'Modul Ajar Pilot',
            'level' => 'SD / Fase B',
            'subject' => 'Matematika',
            'description' => 'Modul untuk uji unduhan.',
            'is_published' => '1',
            'file' => UploadedFile::fake()->createWithContent('modul.pdf', "%PDF-1.4\n1 0 obj << >> endobj\n%%EOF"),
        ])->assertRedirect(route('admin.teaching-materials.index'));

        $material = TeachingMaterial::query()->where('title', 'Modul Ajar Pilot')->firstOrFail();
        $this->assertTrue(Storage::disk()->exists($material->file_path));
        $this->assertSame(0, $material->download_count);
        $this->assertSame('PDF', $material->file_type);
        $this->assertSame('modul-ajar-pilot', $material->slug);

        $response = $this->get(route('perangkat-ajar.download', $material->slug));
        $response->assertOk();
        $response->assertDownload('modul-ajar-pilot.pdf');
        $this->assertSame(1, $material->fresh()->download_count);
    }

    public function test_teaching_material_download_count_increments_once_per_real_request(): void
    {
        Storage::fake('local');
        $program = StudyProgram::factory()->create();
        $material = TeachingMaterial::factory()->create([
            'study_program_id' => $program->id,
            'slug' => 'materi-uji-unduh',
            'file_path' => 'materials/materi-uji-unduh.pdf',
            'file_type' => 'PDF',
            'download_count' => 0,
            'is_published' => true,
        ]);

        Storage::disk()->put($material->file_path, "%PDF-1.4\n1 0 obj << >> endobj\n%%EOF");

        $this->get(route('perangkat-ajar.download', $material->slug))->assertOk();
        $this->assertSame(1, $material->fresh()->download_count);

        // Double GET berurutan (browser retry/duplikat cepat) tidak boleh menambah hitungan.
        $this->get(route('perangkat-ajar.download', $material->slug))->assertOk();
        $this->assertSame(1, $material->fresh()->download_count);

        $this->head(route('perangkat-ajar.download', $material->slug))->assertOk();
        $this->assertSame(1, $material->fresh()->download_count);

        $this->get(route('perangkat-ajar.download', $material->slug), [
            'Purpose' => 'prefetch',
        ])->assertOk();
        $this->assertSame(1, $material->fresh()->download_count);

        $this->get(route('perangkat-ajar.download', $material->slug), [
            'Sec-Purpose' => 'prefetch',
        ])->assertOk();
        $this->assertSame(1, $material->fresh()->download_count);

        // Range lanjutan (bukan awal bytes=0-) tidak dihitung sebagai unduhan baru.
        $this->get(route('perangkat-ajar.download', $material->slug), [
            'Range' => 'bytes=100-200',
        ])->assertOk();
        $this->assertSame(1, $material->fresh()->download_count);
    }

    public function test_admin_can_manage_all_remaining_modules(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        $this->post(route('admin.pages.store'), [
            'key' => 'halaman-pilot',
            'title' => 'Halaman Pilot',
            'content' => 'Isi halaman pilot.',
        ])->assertRedirect(route('admin.pages.index'));
        $this->assertDatabaseHas('pages', ['key' => 'halaman-pilot']);

        $this->post(route('admin.study-programs.store'), [
            'name' => 'S1 Pendidikan Sejarah',
            'degree' => 'S1',
            'faculty' => 'Fakultas Ilmu Pendidikan',
            'accreditation' => 'Akreditasi Baik Sekali',
            'icon' => 'history_edu',
            'description' => 'Program studi pilot.',
        ])->assertRedirect(route('admin.study-programs.index'));
        $this->assertDatabaseHas('study_programs', ['slug' => 's1-pendidikan-sejarah']);

        $this->post(route('admin.facilities.store'), [
            'name' => 'Studio Ajar Pilot',
            'description' => 'Fasilitas pilot.',
        ])->assertRedirect(route('admin.facilities.index'));
        $this->assertDatabaseHas('facilities', ['slug' => 'studio-ajar-pilot']);

        $this->post(route('admin.hero-slides.store'), [
            'title' => 'Slide Pilot',
            'subtitle' => 'Subtitle pilot.',
            'order' => 1,
        ])->assertRedirect(route('admin.hero-slides.index'));
        $this->assertDatabaseHas('hero_slides', ['title' => 'Slide Pilot']);

        $this->post(route('admin.testimonials.store'), [
            'name' => 'Alumni Pilot',
            'role' => 'Guru Penggerak',
            'content' => 'Testimoni pilot.',
        ])->assertRedirect(route('admin.testimonials.index'));
        $this->assertDatabaseHas('testimonials', ['name' => 'Alumni Pilot']);

        $this->post(route('admin.site-links.store'), [
            'label' => 'E-Learning Pilot',
            'url' => 'https://spada.upn.ac.id',
            'category' => 'layanan',
            'order' => 1,
        ])->assertRedirect(route('admin.site-links.index'));
        $this->assertDatabaseHas('site_links', ['label' => 'E-Learning Pilot']);

        $this->post(route('admin.users.store'), [
            'name' => 'Editor Pilot',
            'email' => 'editor.pilot@upn.ac.id',
            'role' => 'editor',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', ['email' => 'editor.pilot@upn.ac.id', 'role' => 'editor']);
    }

    public function test_hero_slide_primary_cta_uses_configured_button_url(): void
    {
        HeroSlide::factory()->create([
            'title' => 'Slide Uji Tautan',
            'button_text' => 'Daftar Program',
            'button_url' => '/program-studi',
        ]);

        $slide = HeroSlide::query()->where('title', 'Slide Uji Tautan')->firstOrFail();

        $this->assertSame('Daftar Program', $slide->primary_cta['label']);
        $this->assertSame(url('/program-studi'), $slide->primary_cta['url']);
        $this->get('/')->assertOk()->assertSee('Slide Uji Tautan');
    }

    public function test_admin_can_edit_and_delete_with_media_cleanup(): void
    {
        Storage::fake('local');
        $admin = User::factory()->admin()->create();
        $post = Post::factory()->berita()->create(['user_id' => $admin->id]);
        $oldPath = 'images/posts/old.jpg';
        Storage::disk()->put($oldPath, 'old');
        $post->update(['image_path' => $oldPath]);

        $this->actingAs($admin)->put(route('admin.posts.update', $post), [
            'type' => 'berita',
            'category' => 'Akademik',
            'title' => 'Judul Diperbarui',
            'content' => 'Konten diperbarui.',
            'is_published' => '1',
            'image' => UploadedFile::fake()->image('new.jpg'),
        ])->assertRedirect(route('admin.posts.index'));

        $this->assertFalse(Storage::disk()->exists($oldPath));
        $newPath = $post->fresh()->image_path;
        $this->assertTrue(Storage::disk()->exists($newPath));

        $this->actingAs($admin)->delete(route('admin.posts.destroy', $post))->assertRedirect(route('admin.posts.index'));
        $this->assertFalse(Storage::disk()->exists($newPath));
        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }
}
