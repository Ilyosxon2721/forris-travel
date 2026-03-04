<?php

namespace Tests\Feature;

use App\Mail\BookingConfirmedMail;
use App\Models\Booking;
use App\Models\BookingPassenger;
use App\Models\Tour;
use App\Models\TourDate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class BookingWizardTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create(['role' => 'client']);
        Mail::fake();
    }

    // ── Step 1: selectTour ──────────────────────────────────────────

    #[Test]
    public function guest_is_redirected_from_booking_to_login(): void
    {
        $tour = Tour::factory()->create();

        $this->get(route('booking.tour.select', $tour))
             ->assertRedirect(route('login'));
    }

    #[Test]
    public function auth_user_can_view_tour_select_page(): void
    {
        $tour = Tour::factory()->create(['status' => 'active']);
        TourDate::factory()->count(3)->create(['tour_id' => $tour->id]);

        $this->actingAs($this->user)
             ->get(route('booking.tour.select', $tour))
             ->assertOk()
             ->assertViewIs('booking.tour-select')
             ->assertViewHas('tour');
    }

    // ── Step 2: passengers ──────────────────────────────────────────

    #[Test]
    public function passengers_page_requires_valid_params(): void
    {
        $this->actingAs($this->user)
             ->get(route('booking.passengers'))
             ->assertSessionHasErrors(['tour_id', 'date_id', 'adults']);
    }

    #[Test]
    public function passengers_page_loads_with_valid_params(): void
    {
        $tour = Tour::factory()->create();
        $date = TourDate::factory()->create(['tour_id' => $tour->id, 'seats_available' => 10]);

        $this->actingAs($this->user)
             ->get(route('booking.passengers', [
                 'tour_id' => $tour->id,
                 'date_id' => $date->id,
                 'adults'  => 2,
             ]))
             ->assertOk()
             ->assertViewIs('booking.passengers')
             ->assertViewHas(['tour', 'date', 'adults']);
    }

    #[Test]
    public function passengers_page_rejects_when_not_enough_seats(): void
    {
        $tour = Tour::factory()->create();
        $date = TourDate::factory()->create(['tour_id' => $tour->id, 'seats_available' => 1]);

        $this->actingAs($this->user)
             ->get(route('booking.passengers', [
                 'tour_id' => $tour->id,
                 'date_id' => $date->id,
                 'adults'  => 5,
             ]))
             ->assertSessionHasErrors('adults');
    }

    // ── Step 3: summary ──────────────────────────────────────────

    #[Test]
    public function summary_stores_passengers_in_session(): void
    {
        $tour = Tour::factory()->create();
        $date = TourDate::factory()->create(['tour_id' => $tour->id]);

        $passengers = $this->makePassengers(2);

        $this->actingAs($this->user)
             ->post(route('booking.summary'), [
                 'tour_id'    => $tour->id,
                 'date_id'    => $date->id,
                 'passengers' => $passengers,
             ])
             ->assertOk()
             ->assertViewIs('booking.summary');
    }

    #[Test]
    public function summary_requires_all_passenger_fields(): void
    {
        $tour = Tour::factory()->create();
        $date = TourDate::factory()->create(['tour_id' => $tour->id]);

        $this->actingAs($this->user)
             ->post(route('booking.summary'), [
                 'tour_id'    => $tour->id,
                 'date_id'    => $date->id,
                 'passengers' => [
                     ['first_name' => 'Ivan'], // incomplete
                 ],
             ])
             ->assertSessionHasErrors();
    }

    // ── Step 4: confirm ──────────────────────────────────────────

    #[Test]
    public function confirm_creates_booking_and_passengers(): void
    {
        $tour = Tour::factory()->create();
        $date = TourDate::factory()->create([
            'tour_id'         => $tour->id,
            'price'           => 500,
            'seats_available' => 10,
        ]);

        $passengers = $this->makePassengers(2);

        // Seed session
        $this->actingAs($this->user)
             ->withSession([
                 'booking_data' => [
                     'tour_id'    => $tour->id,
                     'date_id'    => $date->id,
                     'passengers' => $passengers,
                     'adults'     => 2,
                 ],
             ])
             ->post(route('booking.confirm'), [
                 'tour_id' => $tour->id,
                 'date_id' => $date->id,
             ])
             ->assertRedirect();

        $this->assertDatabaseHas('bookings', [
            'user_id'     => $this->user->id,
            'booking_type' => 'tour',
            'total_price' => 1000.00, // 500 * 2
            'status'      => 'pending',
        ]);

        $booking = Booking::where('user_id', $this->user->id)->first();
        $this->assertNotNull($booking);
        $this->assertCount(2, $booking->passengers);
        $this->assertTrue($booking->passengers->first()->is_lead);
    }

    #[Test]
    public function confirm_decrements_seats_available(): void
    {
        $tour = Tour::factory()->create();
        $date = TourDate::factory()->create([
            'tour_id'         => $tour->id,
            'seats_available' => 10,
        ]);

        $passengers = $this->makePassengers(3);

        $this->actingAs($this->user)
             ->withSession([
                 'booking_data' => [
                     'tour_id'    => $tour->id,
                     'date_id'    => $date->id,
                     'passengers' => $passengers,
                     'adults'     => 3,
                 ],
             ])
             ->post(route('booking.confirm'), [
                 'tour_id' => $tour->id,
                 'date_id' => $date->id,
             ]);

        $date->refresh();
        $this->assertEquals(7, $date->seats_available);
    }

    #[Test]
    public function confirm_sends_confirmation_email(): void
    {
        $tour = Tour::factory()->create();
        $date = TourDate::factory()->create(['tour_id' => $tour->id, 'seats_available' => 5]);

        $passengers = $this->makePassengers(1);

        $this->actingAs($this->user)
             ->withSession([
                 'booking_data' => [
                     'tour_id'    => $tour->id,
                     'date_id'    => $date->id,
                     'passengers' => $passengers,
                     'adults'     => 1,
                 ],
             ])
             ->post(route('booking.confirm'), [
                 'tour_id' => $tour->id,
                 'date_id' => $date->id,
             ]);

        Mail::assertQueued(BookingConfirmedMail::class, fn ($mail) =>
            $mail->hasTo($this->user->email)
        );
    }

    #[Test]
    public function confirm_fails_without_session_data(): void
    {
        $tour = Tour::factory()->create();
        $date = TourDate::factory()->create(['tour_id' => $tour->id]);

        $this->actingAs($this->user)
             ->post(route('booking.confirm'), [
                 'tour_id' => $tour->id,
                 'date_id' => $date->id,
             ])
             ->assertRedirect(route('tours.index'));
    }

    // ── Promo code ──────────────────────────────────────────────────

    #[Test]
    public function promo_code_returns_discount_for_valid_code(): void
    {
        $promo = \App\Models\PromoCode::factory()->create([
            'code'           => 'TEST20',
            'discount_type'  => 'percent',
            'discount_value' => 20,
            'is_active'      => true,
        ]);

        $this->actingAs($this->user)
             ->postJson(route('booking.promo'), [
                 'code'  => 'TEST20',
                 'total' => 1000,
             ])
             ->assertOk()
             ->assertJsonStructure(['discount', 'final', 'promo_id', 'label'])
             ->assertJson(['discount' => 200.0]);
    }

    #[Test]
    public function promo_code_rejects_expired_code(): void
    {
        \App\Models\PromoCode::factory()->expired()->create(['code' => 'EXPIRED']);

        $this->actingAs($this->user)
             ->postJson(route('booking.promo'), [
                 'code'  => 'EXPIRED',
                 'total' => 1000,
             ])
             ->assertUnprocessable()
             ->assertJsonFragment(['error' => 'Промокод не найден или истёк.']);
    }

    #[Test]
    public function promo_code_rejects_exhausted_code(): void
    {
        \App\Models\PromoCode::factory()->exhausted()->create(['code' => 'USED']);

        $this->actingAs($this->user)
             ->postJson(route('booking.promo'), [
                 'code'  => 'USED',
                 'total' => 1000,
             ])
             ->assertUnprocessable();
    }

    // ── Cabinet ─────────────────────────────────────────────────────

    #[Test]
    public function cabinet_shows_only_own_bookings(): void
    {
        $otherUser = User::factory()->create();
        Booking::factory()->count(3)->create(['user_id' => $this->user->id]);
        Booking::factory()->count(2)->create(['user_id' => $otherUser->id]);

        $this->actingAs($this->user)
             ->get(route('cabinet.bookings'))
             ->assertOk()
             ->assertViewHas('bookings', fn ($bookings) => $bookings->count() === 3);
    }

    #[Test]
    public function user_cannot_view_other_users_booking(): void
    {
        $otherBooking = Booking::factory()->create();

        $this->actingAs($this->user)
             ->get(route('cabinet.booking.show', $otherBooking))
             ->assertForbidden();
    }

    // ── Helpers ─────────────────────────────────────────────────────

    private function makePassengers(int $count): array
    {
        return collect(range(1, $count))->map(fn ($i) => [
            'first_name'      => 'IVAN',
            'last_name'       => 'IVANOV',
            'birth_date'      => '1990-01-01',
            'passport_number' => 'AA' . str_pad($i, 7, '0', STR_PAD_LEFT),
            'passport_expiry' => now()->addYears(3)->format('Y-m-d'),
            'nationality'     => 'Узбекистан',
        ])->all();
    }
}
