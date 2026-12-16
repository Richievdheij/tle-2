<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Donation;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

final class DonationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_guests_must_sign_in_for_all_donation_actions(): void
    {
        foreach (['/donate', '/donations', '/donations/2026/statement', '/donations/receipts/1'] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }

        $this->post('/donate', ['amount' => '25'])->assertRedirect(route('login'));
        $this->assertDatabaseCount('donations', 0);
    }

    public function test_account_and_status_come_from_the_server_and_a_double_submit_only_saves_once(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $this->actingAs($user)->get('/donate')->assertOk()->assertSeeText('Simulate donation');
        $data = ['amount' => '12,35', 'intent' => Str::uuid()->toString(), 'user_id' => $other->id, 'status' => 'paid'];
        $this->post('/donate', $data)->assertRedirect()->assertSessionHas('status');
        $this->post('/donate', $data)->assertRedirect();
        $gift = Donation::query()->sole();
        $this->assertSame($user->id, $gift->user_id);
        $this->assertSame('simulated', $gift->status);
        $this->assertSame(1235, $gift->cents());
        $this->get('/donations')->assertOk()->assertSeeText('12.35')->assertSeeText('Simulated');
        $this->get('/donations/receipts/'.$gift->id)->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->actingAs($other)->get('/donations/receipts/'.$gift->id)->assertNotFound();
    }

    public function test_empty_history_and_demo_account_deletion(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/donations')->assertOk()->assertSeeText('No donations yet');
        Donation::factory()->for($user)->create(['status' => 'simulated']);
        $this->delete(route('profile.destroy'), ['password' => 'password'])->assertSessionHasNoErrors();
        $this->assertDatabaseCount('donations', 0);
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_invalid_amounts_and_closed_events_cannot_create_donations(): void
    {
        $this->actingAs(User::factory()->create());
        foreach (['', '-12', '0', '0.001', '1e3', '1000000', '99,9.9', ['5']] as $amount) {
            $this->post('/donate', ['amount' => $amount, 'intent' => Str::uuid()->toString()])->assertSessionHasErrors('amount');
        }

        $event = Event::factory()->for(User::factory(), 'host')->create(['status' => 'ended']);
        $data = ['amount' => '25', 'intent' => Str::uuid()->toString(), 'event_id' => $event->id];
        $this->get('/donate?event='.$event->id)->assertNotFound();
        $this->post('/donate', $data)->assertNotFound();
        $this->assertDatabaseCount('donations', 0);
        $event->results()->create(['published_at' => now(), 'donations_open' => true]);
        $this->get('/donate?event='.$event->id)->assertOk()->assertSee($event->title);
        $this->post('/donate', $data)->assertRedirect();
        $this->assertDatabaseHas('donations', ['event_id' => $event->id, 'status' => 'simulated']);
    }

    public function test_statement_is_private_and_limits_rows_by_year_and_completed_status(): void
    {
        $owner = User::factory()->create(['first_name' => 'Zoë', 'last_name' => 'van (Dijk)']);
        $factory = Donation::factory()->for($owner)->state(['created_at' => '2025-12-31 23:59:59']);
        $factory->create(['amount' => '10.05']);
        $factory->create(['amount' => '0.15']);
        $factory->create(['amount' => '1.50', 'status' => 'simulated']);
        $pending = $factory->create(['amount' => '700.12', 'status' => 'pending']);
        $factory->create(['amount' => '300.12', 'created_at' => '2026-01-01 00:00:00']);
        $other = User::factory()->create();
        Donation::factory()->for($other)->create(['amount' => '200.15', 'created_at' => '2025-01-01']);
        $this->actingAs($owner)->get('/donations?year=2025')->assertOk()
            ->assertSeeText('10.20')->assertSeeText('1.50')->assertDontSeeText('200.15')->assertDontSeeText('300.12');
        $pdf = $this->get('/donations/2025/statement')->assertOk()->assertDownload('oceancleanse-2025.pdf')
            ->assertHeader('Content-Type', 'application/pdf')->getContent();
        $this->assertIsString($pdf);
        $this->assertStringStartsWith('%PDF-', $pdf);
        $pdf = $this->pdfText($pdf);
        $this->assertStringContainsString("Zo\xEB van \\(Dijk\\)", $pdf);
        foreach (['€10.05', '€0.15', '€10.20', '€1.50', 'Simulated'] as $text) {
            $this->assertStringContainsString($text, $pdf);
        }
        foreach (['€700.12', '€300.12', '€200.15'] as $text) {
            $this->assertStringNotContainsString($text, $pdf);
        }
        $this->get('/donations/receipts/'.$pending->id)->assertNotFound();
        $this->get('/donations/2020/statement')->assertNotFound();
        $this->get('/donations/bad/statement')->assertNotFound();
        $this->get('/donations?year=bad')->assertSessionHasErrors('year');
        $this->actingAs($other)->get('/donations/2026/statement')->assertNotFound();
    }

    public function test_multiple_pages_include_every_gift_in_the_pdf(): void
    {
        $user = User::factory()->create();
        Donation::factory()->for($user)->count(55)->create(['amount' => '9.99', 'created_at' => '2025-01-01']);
        $this->actingAs($user)->get('/donations?year=2025&page=2')->assertOk()->assertSeeText('549.45');
        $pdf = $this->get('/donations/2025/statement')->assertOk()->getContent();
        $this->assertIsString($pdf);
        $this->assertSame(55, substr_count($this->pdfText($pdf), '€9.99'));
        $this->assertGreaterThan(1, preg_match_all('/\/Type \/Page\b/', $pdf));
    }
}
