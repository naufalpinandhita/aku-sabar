<?php

namespace Tests\Feature;

use App\Models\Queue;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QueueTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'email' => 'admin@mail.com',
        ]);

        for ($i = 1; $i <= 3; $i++) {
            Queue::create([
                'queue_number' => $i,
                'status' => $i === 1 ? 'serving' : 'waiting',
                'admin_id' => $i === 1 ? $this->admin->id : null,
                'called_at' => $i === 1 ? now() : null,
            ]);
        }
    }

    public function test_public_can_get_queues_json(): void
    {
        $response = $this->getJson('/api/queues');

        $response->assertStatus(200)
            ->assertJsonPath('current.queue_number', 1)
            ->assertJsonCount(3, 'queues');
    }

    public function test_guest_cannot_access_admin_dashboard(): void
    {
        $response = $this->get('/admin');

        $response->assertRedirect(route('login'));
    }

    public function test_admin_can_login_with_valid_credentials(): void
    {
        $response = $this->post('/login', [
            'email' => 'admin@mail.com',
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($this->admin);
        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_admin_can_call_next_queue(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.next'));

        $response->assertRedirect(route('admin.dashboard'));

        $this->assertDatabaseHas('queues', [
            'queue_number' => 1,
            'status' => 'completed',
        ]);
        $this->assertDatabaseHas('queues', [
            'queue_number' => 2,
            'status' => 'serving',
            'admin_id' => $this->admin->id,
        ]);
    }

    public function test_admin_can_go_back_to_previous_queue(): void
    {
        $this->actingAs($this->admin)->post(route('admin.next'));

        $response = $this->actingAs($this->admin)->post(route('admin.prev'));

        $response->assertRedirect(route('admin.dashboard'));

        $this->assertDatabaseHas('queues', [
            'queue_number' => 1,
            'status' => 'serving',
        ]);
        $this->assertDatabaseHas('queues', [
            'queue_number' => 2,
            'status' => 'waiting',
            'admin_id' => null,
        ]);
    }

    public function test_prev_at_first_queue_does_not_change_status(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.prev'));

        $response->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('info', 'Sudah berada di antrian terbaru.');

        $this->assertDatabaseHas('queues', [
            'queue_number' => 1,
            'status' => 'serving',
        ]);
    }

    public function test_guest_cannot_store_new_queue(): void
    {
        $response = $this->post(route('admin.store'));

        $response->assertRedirect(route('login'));
        $this->assertDatabaseMissing('queues', [
            'queue_number' => 4,
        ]);
    }

    public function test_admin_can_store_new_queue(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.store'));

        $response->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('info', 'Antrean 004 berhasil ditambahkan.');

        $this->assertDatabaseHas('queues', [
            'queue_number' => 4,
            'status' => 'waiting',
            'admin_id' => null,
        ]);
    }
}