<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminEditPrefillTest extends TestCase
{
    use RefreshDatabase;

    public function test_edit_post_form_prefills_existing_values(): void
    {
        $admin = User::factory()->admin()->create();
        $post = Post::factory()->create([
            'user_id' => $admin->id,
            'type' => 'pengumuman',
            'title' => 'Judul Lama Pengumuman',
            'slug' => 'judul-lama-pengumuman',
            'category' => 'Akademik',
            'excerpt' => 'Ringkasan lama',
            'content' => 'Isi konten lama yang harus tampil.',
            'caption' => 'Caption lama',
            'published_at' => now(),
        ]);

        $response = $this->actingAs($admin)->get(route('admin.posts.edit', $post));

        $response->assertOk();
        $response->assertSee('Judul Lama Pengumuman');
        $response->assertSee('judul-lama-pengumuman');
        $response->assertSee('Ringkasan lama');
        $response->assertSee('Isi konten lama yang harus tampil.');
        $response->assertSee('Caption lama');
        $response->assertSee('Akademik');
    }

    public function test_edit_study_program_form_prefills_existing_values(): void
    {
        $admin = User::factory()->admin()->create();
        $program = StudyProgram::factory()->create([
            'name' => 'Pendidikan Matematika',
            'slug' => 'pendidikan-matematika',
            'degree' => 'S1',
            'faculty' => 'Fakultas Ilmu Pendidikan',
            'accreditation' => 'Unggul',
            'description' => 'Deskripsi singkat lama',
            'profile' => 'Profil lengkap lama',
            'icon' => 'calculate',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.study-programs.edit', $program));

        $response->assertOk();
        $response->assertSee('Pendidikan Matematika');
        $response->assertSee('pendidikan-matematika');
        $response->assertSee('Fakultas Ilmu Pendidikan');
        $response->assertSee('Unggul');
        $response->assertSee('Deskripsi singkat lama');
        $response->assertSee('Profil lengkap lama');
        $response->assertSee('calculate');
    }

    public function test_edit_user_form_prefills_existing_values(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->editor()->create([
            'name' => 'Editor Lama',
            'email' => 'editor.lama@upn.ac.id',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.users.edit', $user));

        $response->assertOk();
        $response->assertSee('Editor Lama');
        $response->assertSee('editor.lama@upn.ac.id');
        $response->assertSee('value="editor"', false);
    }
}
