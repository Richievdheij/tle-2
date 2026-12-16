<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Donation;
use App\Models\EventParticipant;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;
use Tests\TestCase;

final class DonationManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_guests_hosts_and_other_supporters_cannot_manage_donations(): void
    {
        $owner = User::factory()->create();
        $plan = $this->monthly($owner);
        $gift = Donation::factory()->for($owner)->create();
        $urls = ['/support/donations', '/support/donations/'.$owner->id, '/support/donations/'.$owner->id.'/receipts/'.$gift->id];
        $url = '/donations/monthly/'.$plan->id;
        $cancel = ['action' => 'cancel', 'confirm' => '1'];

        foreach ($urls as $page) {
            $this->get($page)->assertRedirect(route('login'));
        }
        $this->patch($url, $cancel)->assertRedirect(route('login'));

        foreach (['host', 'supporter'] as $role) {
            $this->actingAs(User::factory()->create(['role' => $role]))->get('/donations')->assertDontSeeText('Manage donations');
            foreach ($urls as $page) {
                $this->get($page)->assertForbidden();
            }
            $this->patch($url, $cancel)->assertForbidden();
            $this->patch($url, ['action' => 'amount', 'amount' => '7'])->assertForbidden();
        }

        $this->assertSame('active', $plan->refresh()->status);
        $this->assertSame('15.00', $plan->amount);
        $this->assertDatabaseCount('subscription_changes', 0);
    }

    public function test_both_staff_roles_can_search_inspect_and_download_only_matching_receipts(): void
    {
        $owner = User::factory()->create(['first_name' => 'Mila', 'last_name' => 'Van Dijk', 'email' => 'mila@example.test']);
        $other = User::factory()->create();
        $plan = $this->monthly($owner);
        $gift = Donation::factory()->for($owner)->create(['subscription_id' => $plan->id, 'amount' => '19.42']);
        $otherGift = Donation::factory()->for($other)->create();
        $pending = Donation::factory()->for($owner)->create(['status' => 'pending']);
        $entry = EventParticipant::factory()->for($owner)->create();
        $url = '/support/donations/'.$owner->id;

        foreach (['admin', 'support'] as $role) {
            $this->actingAs(User::factory()->create(['role' => $role]))->get('/donations')->assertSeeText('Manage donations');
            foreach (['Mila Van', 'mila@example.test'] as $search) {
                $this->get('/support/donations?q='.urlencode($search))->assertOk()->assertSeeText($owner->email)->assertDontSeeText($other->email);
            }
            $this->get($url)->assertOk()->assertSeeText($owner->name)->assertSeeText('19.42')->assertSeeText('15.00')
                ->assertSeeText($entry->event()->firstOrFail()->title)->assertSeeText('Cancel monthly donation');
            $this->get($url.'/receipts/'.$gift->id)->assertOk()->assertDownload('oceancleanse-receipt-'.$gift->id.'.pdf');
            $this->get($url.'/receipts/'.$otherGift->id)->assertNotFound();
            $this->get($url.'/receipts/'.$pending->id)->assertNotFound();
            $this->get('/donations/receipts/'.$gift->id)->assertNotFound();
        }
    }

    public function test_staff_actions_are_audited_and_cancellation_preserves_history(): void
    {
        foreach (['admin', 'support'] as $role) {
            $actor = User::factory()->create(['role' => $role]);
            $owner = User::factory()->create();
            $plan = $this->monthly($owner);
            $gift = Donation::factory()->for($owner)->create(['subscription_id' => $plan->id, 'amount' => '15.00']);
            $url = '/donations/monthly/'.$plan->id;
            $this->actingAs($actor)->patch($url, ['action' => 'amount', 'amount' => '8,75', 'actor_id' => $owner->id])
                ->assertRedirect('/support/donations/'.$owner->id)->assertSessionHas('status');
            $this->assertSame('8.75', $plan->refresh()->amount);
            $this->assertDatabaseHas('subscription_changes', [
                'actor_id' => $actor->id, 'actor_name' => $actor->name, 'subscription_id' => $plan->id,
                'action' => 'amount', 'old_amount' => 15, 'new_amount' => 8.75,
            ]);
            $this->patch($url, ['action' => 'pause'])->assertSessionHas('status');
            $this->assertSame('paused', $plan->refresh()->status);
            $this->patch($url, ['action' => 'resume'])->assertSessionHas('status');
            $this->assertSame('active', $plan->refresh()->status);
            $this->patch($url, ['action' => 'cancel'])->assertSessionHasErrorsIn($plan->errorBag(), 'confirm');
            $this->assertDatabaseHas('subscriptions', ['id' => $plan->id, 'status' => 'active']);
            $this->patch($url, ['action' => 'cancel', 'confirm' => '1'])->assertSessionHas('status');
            $this->assertSame('cancelled', $plan->refresh()->status);
            $this->get('/support/donations/'.$owner->id)->assertSeeText($actor->name)->assertSeeText(now()->format('j M Y'))->assertDontSeeText('Cancel monthly donation');
            foreach (['resume', 'cancel', 'amount'] as $action) {
                $this->patch($url, ['action' => $action, 'confirm' => '1', 'amount' => '50'])->assertSessionHasErrorsIn($plan->errorBag(), 'action');
            }
            $this->assertSame(4, $plan->changes()->whereNotNull('created_at')->count());
            $this->assertSame('paid', $gift->refresh()->status);
            $this->assertSame('15.00', $gift->amount);
            $statement = $this->actingAs($owner)->get('/donations/'.now()->year.'/statement')->assertOk()->getContent();
            $this->assertStringContainsString('€15.00', $this->pdfText((string) $statement));
        }
    }

    public function test_invalid_changes_and_non_monthly_plans_are_rejected(): void
    {
        $owner = User::factory()->create();
        $plan = $this->monthly($owner);
        $this->actingAs(User::factory()->create(['role' => 'support']));
        $url = '/donations/monthly/'.$plan->id;
        foreach (['0', '-1', '2.756', '1000000', '1e3'] as $amount) {
            $this->patch($url, ['action' => 'amount', 'amount' => $amount])->assertSessionHasErrorsIn($plan->errorBag(), 'amount');
        }
        foreach (['resume', 'delete', 'refund'] as $action) {
            $this->patch($url, ['action' => $action])->assertSessionHasErrorsIn($plan->errorBag(), 'action');
        }
        $plan->update(['frequency' => 'yearly']);
        $this->patch($url, ['action' => 'cancel', 'confirm' => '1'])->assertForbidden();
        $this->assertDatabaseCount('subscription_changes', 0);
        $this->assertSame('active', $plan->refresh()->status);
    }

    public function test_a_wrong_amount_shows_only_at_the_plan_that_was_changed(): void
    {
        $owner = User::factory()->create();
        $other = $this->monthly($owner);
        $changed = $this->monthly($owner);
        $page = $this->actingAs($owner)->from('/donations')->followingRedirects()
            ->patch('/donations/monthly/'.$changed->id, ['action' => 'amount', 'amount' => '2.756'])
            ->assertOk()
            ->assertSeeHtml('id="amount-'.$changed->id.'-error"')
            ->assertDontSeeHtml('id="amount-'.$other->id.'-error"');

        $this->assertSame(1, substr_count((string) $page->getContent(), 'value="2.756"'));
    }

    public function test_monthly_demo_runs_once_when_due_and_respects_pause_and_cancellation(): void
    {
        $owner = User::factory()->create();
        $data = ['intent' => Str::uuid()->toString(), 'amount' => '12.35', 'frequency' => 'monthly'];
        $this->actingAs($owner)->post('/donate', $data)->assertSessionHas('status');
        $this->post('/donate', $data)->assertRedirect();
        $plan = $owner->subscriptions()->sole();
        $this->assertSame($plan->id, $owner->donations()->sole()->subscription_id);
        $this->get('/donations')->assertOk()->assertSeeText('Monthly donations')->assertSeeText('Pause');
        $url = '/donations/monthly/'.$plan->id;
        $this->patch($url, ['action' => 'pause'])->assertSessionHas('status');
        $this->travel(35)->days();
        $this->runSimulator();
        $this->assertDatabaseCount('donations', 1);
        $this->patch($url, ['action' => 'amount', 'amount' => '9.25'])->assertSessionHas('status');
        $this->patch($url, ['action' => 'resume'])->assertSessionHas('status');
        $this->runSimulator();
        $this->assertDatabaseCount('donations', 1);
        $this->travel(35)->days();
        $this->runSimulator();
        $this->runSimulator();
        $this->assertDatabaseCount('donations', 2);
        $this->assertDatabaseHas('donations', ['amount' => 9.25, 'status' => 'simulated', 'subscription_id' => $plan->id, 'user_id' => $owner->id]);
        $this->patch($url, ['action' => 'cancel', 'confirm' => '1'])->assertSessionHas('status');
        $this->travel(35)->days();
        $this->runSimulator();
        $this->assertDatabaseCount('donations', 2);
        $this->delete(route('profile.destroy'), ['password' => 'password'])->assertSessionHasNoErrors();
        $this->assertDatabaseCount('subscriptions', 0);
        $this->assertDatabaseCount('subscription_changes', 0);
    }

    public function test_staff_cancellation_before_the_due_date_keeps_the_first_gift_and_stops_future_entries(): void
    {
        $owner = User::factory()->create();
        $staff = User::factory()->create(['role' => 'support']);
        $this->actingAs($owner)->post('/donate', [
            'intent' => Str::uuid()->toString(), 'amount' => '29.95', 'frequency' => 'monthly',
        ])->assertSessionHas('status');
        $plan = $owner->subscriptions()->sole();
        $this->monthly(User::factory()->create());
        $this->actingAs($staff)->patch('/donations/monthly/'.$plan->id, ['action' => 'cancel', 'confirm' => '1'])
            ->assertSessionHas('status');
        $this->travel(40)->days();
        $this->runSimulator();
        $this->assertDatabaseCount('donations', 1);
        $this->assertDatabaseHas('donations', ['user_id' => $owner->id, 'status' => 'simulated', 'amount' => 29.95]);
        $this->assertDatabaseHas('subscription_changes', [
            'subscription_id' => $plan->id, 'actor_id' => $staff->id, 'old_status' => 'active', 'new_status' => 'cancelled',
        ]);
        $this->actingAs($owner)->get('/donations')->assertSeeText('Cancelled')->assertDontSeeText($staff->name);
    }

    private function runSimulator(): void
    {
        $this->assertSame(0, Artisan::call('donations:simulate'));
    }

    private function monthly(User $owner): Subscription
    {
        return Subscription::query()->create([
            'user_id' => $owner->id, 'amount' => '15.00', 'frequency' => 'monthly', 'status' => 'active',
        ]);
    }
}
