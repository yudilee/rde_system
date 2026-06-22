<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Part;
use App\Models\ActivityLog;
use App\Notifications\LowStockAlert;
use Illuminate\Support\Facades\Notification;

class NotificationAndActivityLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_notifications_index_page_loads_and_displays_notifications()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Send a dummy notification
        $part = Part::factory()->create(['stock_qty' => 2]);
        $user->notify(new LowStockAlert($part));

        $response = $this->get(route('notifications.index'));
        $response->assertStatus(200);
        $response->assertSee('Low Stock Warning');
        $response->assertSee('Part ' . $part->part_number);
    }

    public function test_mark_as_read_marks_notification_as_read_and_redirects()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $part = Part::factory()->create(['stock_qty' => 2]);
        $user->notify(new LowStockAlert($part));

        $notification = $user->unreadNotifications->first();
        $this->assertNotNull($notification);

        $response = $this->post(route('notifications.read', $notification->id));
        $response->assertRedirect(route('parts.show', $part->id));

        $notification->refresh();
        $this->assertTrue($notification->read());
    }

    public function test_mark_all_as_read_marks_all_unread_notifications_as_read()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $part1 = Part::factory()->create(['stock_qty' => 1]);
        $part2 = Part::factory()->create(['stock_qty' => 2]);

        $user->notify(new LowStockAlert($part1));
        $user->notify(new LowStockAlert($part2));

        $this->assertEquals(2, $user->unreadNotifications->count());

        $response = $this->post(route('notifications.read-all'));
        $response->assertRedirect();

        $user->refresh();
        $this->assertEquals(0, $user->unreadNotifications->count());
    }

    public function test_creating_a_model_logs_activity()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $part = Part::factory()->create([
            'part_number' => 'LOGPART1',
            'description' => 'Logged Part',
        ]);

        $log = ActivityLog::where('model_type', Part::class)
            ->where('model_id', $part->id)
            ->where('action', 'created')
            ->first();

        $this->assertNotNull($log);
        $this->assertEquals('Created Part', $log->description);
    }

    public function test_updating_a_model_logs_activity_with_diff()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $part = Part::factory()->create([
            'part_number' => 'LOGPART2',
            'description' => 'Logged Part Original',
        ]);

        $part->update([
            'description' => 'Logged Part Updated',
        ]);

        $log = ActivityLog::where('model_type', Part::class)
            ->where('model_id', $part->id)
            ->where('action', 'updated')
            ->first();

        $this->assertNotNull($log);
        $this->assertEquals('Updated Part', $log->description);
        $this->assertEquals('Logged Part Original', $log->old_values['description']);
        $this->assertEquals('Logged Part Updated', $log->new_values['description']);
    }

    public function test_activity_log_index_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        Part::factory()->create([
            'part_number' => 'LOGPART3',
            'description' => 'Logged Part',
        ]);

        $response = $this->get(route('activity-logs.index'));
        $response->assertStatus(200);
        $response->assertSee('Created Part');
    }
}
