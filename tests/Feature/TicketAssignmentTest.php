<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Ticket;
use App\Models\TicketAssignedStaff;
use App\Models\BusinessImpact;
use App\Models\TicketTypeOfIssue;

class TicketAssignmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_assign_and_unassign_staff()
    {
        // create admin user
        $admin = User::factory()->create(['id' => 1, 'name' => 'Admin User']);
        // ensure access_token column exists and set it
        $admin->access_token = 'admintoken123';
        $admin->save();

        // create staff user
        $staff = User::factory()->create();

        // ensure master data exists
        $impact = BusinessImpact::create(['title' => 'Low', 'status' => 1]);
        $type = TicketTypeOfIssue::create(['title' => 'Issue', 'status' => 1]);

        // create a ticket
        $ticket = Ticket::create([
            'title' => 'Test ticket',
            'user_id' => $admin->id,
            'type_of_issue_id' => $type->id,
            'business_impact_id' => $impact->id,
            'status' => 0,
        ]);
        $ticket->ticket_id = 'TIC-' . str_pad($ticket->id, 6, '0', STR_PAD_LEFT);
        $ticket->save();

        // assign staff
        $payload = [
            'access_token' => 'admintoken123',
            'ticket_id' => $ticket->ticket_id,
            'staff_user_id' => $staff->id,
        ];

        $response = $this->postJson('/api/v1/assign_ticket_staff', $payload);
        $response->assertStatus(200);
        $response->assertJson(['status' => '1']);

        $this->assertDatabaseHas('ticket_assigned_staffs', [
            'ticket_id' => $ticket->id,
            'staff_user_id' => $staff->id,
            'has_access_now' => 1,
        ]);

        // unassign
        $response = $this->postJson('/api/v1/unassign_ticket_staff', $payload);
        $response->assertStatus(200);
        $response->assertJson(['status' => '1']);

        $this->assertDatabaseHas('ticket_assigned_staffs', [
            'ticket_id' => $ticket->id,
            'staff_user_id' => $staff->id,
            'has_access_now' => 0,
        ]);
    }

    public function test_non_admin_cannot_assign()
    {
        $admin = User::factory()->create(['name' => 'Actor']);
        $admin->access_token = 'user_token_1';
        $admin->save();

        $staff = User::factory()->create();

        $impact = BusinessImpact::create(['title' => 'Low', 'status' => 1]);
        $type = TicketTypeOfIssue::create(['title' => 'Issue', 'status' => 1]);

        $ticket = Ticket::create([
            'title' => 'Test ticket',
            'user_id' => $admin->id,
            'type_of_issue_id' => $type->id,
            'business_impact_id' => $impact->id,
            'status' => 0,
        ]);
        $ticket->ticket_id = 'TIC-' . str_pad($ticket->id, 6, '0', STR_PAD_LEFT);
        $ticket->save();

        $payload = [
            'access_token' => 'user_token_1',
            'ticket_id' => $ticket->ticket_id,
            'staff_user_id' => $staff->id,
        ];

        $response = $this->postJson('/api/v1/assign_ticket_staff', $payload);
        $response->assertStatus(403);
    }
}
