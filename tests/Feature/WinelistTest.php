<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** The whole app, against the starting data (80 wines, user admin). */
class WinelistTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private function admin(): static
    {
        return $this->actingAs(User::where('username', 'admin')->firstOrFail());
    }

    public function test_guests_are_sent_to_the_login_page(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->get('/items')->assertRedirect('/login');
        $this->getJson('/api/allItemNumbers')->assertUnauthorized();
        $this->get('/login')->assertOk()->assertSee('Login Page')->assertDontSee('password</');
    }

    public function test_the_demo_user_can_log_in_and_out(): void
    {
        $this->post('/loginattempt', ['username' => 'admin', 'password' => 'password'])->assertRedirect('/items');
        $this->assertAuthenticated();
        $this->get('/')->assertRedirect('/items');
        $this->get('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_a_wrong_password_is_refused_and_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/loginattempt', ['username' => 'admin', 'password' => 'nope'])
                ->assertRedirect('/login')->assertSessionHas('error_message', 'Your Username / Password is incorrect');
        }
        $this->post('/loginattempt', ['username' => 'admin', 'password' => 'password'])->assertTooManyRequests();
        $this->assertGuest();
    }

    public function test_the_list_shows_every_wine(): void
    {
        $this->admin()->get('/items')->assertOk()
            ->assertSee('Gallo Livingston Cellars Cabernet Sauvignon')
            ->assertSee("Boone's Strawberry Hill")
            ->assertSee('Mogen David Blackberry');
        $this->assertSame(80, Item::count());
    }

    public function test_the_filter_matches_like_the_original(): void
    {
        $this->admin()->post('/items', ['itemNumber' => '116', 'itemName' => 'merlot', 'slotLocation' => '', 'packSize' => ''])
            ->assertRedirect('/items');

        // Item number from the start, name anywhere (case doesn't matter).
        $this->get('/items')->assertSee('Gallo Twin Valley Merlot')->assertDontSee('Gallo Livingston Cellars Merlot');
    }

    public function test_the_filter_is_not_sql(): void
    {
        $this->admin()->post('/items', ['itemNumber' => '" OR "1"="1', 'itemName' => '', 'slotLocation' => '', 'packSize' => '']);
        $this->get('/items')->assertOk()->assertDontSee('Gallo');

        // % is a percent sign, not "anything".
        $this->post('/items', ['itemNumber' => '%', 'itemName' => '', 'slotLocation' => '', 'packSize' => '']);
        $this->get('/items')->assertDontSee('Gallo');
    }

    public function test_items_can_be_added(): void
    {
        $this->admin()->post('/addnewitem', ['itemNumber' => '99001', 'itemName' => 'Test Red', 'slotLocation' => 'A01B02', 'packSize' => '750 ml'])
            ->assertRedirect('/items')->assertSessionHas('message', 'Item Added Successfully');
        $this->assertDatabaseHas('item', ['id' => '99001', 'name' => 'Test Red', 'slot_location' => 'A01B02', 'pack' => '750 ml']);
    }

    public function test_bad_items_are_refused(): void
    {
        $this->admin();
        // Already exists (ids ignore case, as in MySQL).
        $this->post('/addnewitem', ['itemNumber' => '11482', 'itemName' => 'Copy'])
            ->assertRedirect('/items')->assertSessionHas('error_message', fn ($m) => str_starts_with($m, 'You Janked it up!'));
        // No number or name; too long.
        $this->post('/addnewitem', ['itemNumber' => '', 'itemName' => 'X'])->assertSessionHas('error_message');
        $this->post('/addnewitem', ['itemNumber' => '12345678901', 'itemName' => 'X'])->assertSessionHas('error_message');
        $this->assertSame(80, Item::count());
    }

    public function test_items_can_be_edited(): void
    {
        $this->admin()->post('/edititem', ['id' => '11482'])->assertOk()->assertSee('Gallo Livingston Cellars Cabernet Sauvignon');

        $this->post('/updateitem', ['itemNumber' => '11482', 'itemName' => 'Renamed', 'slotLocation' => 'Z99Z99', 'packSize' => '1.5 lit'])
            ->assertRedirect('/items')->assertSessionHas('message', 'Item Updated Successfully');
        $this->assertSame('Renamed', Item::find('11482')->name);
    }

    public function test_a_failed_edit_goes_back_to_the_edit_page(): void
    {
        $this->admin()->post('/updateitem', ['itemNumber' => '11482', 'itemName' => ''])
            ->assertRedirect('/edititem')->assertSessionHas('itemObject', '11482');
        $this->get('/edititem')->assertOk()->assertSee('Gallo Livingston Cellars Cabernet Sauvignon');
    }

    public function test_items_can_be_deleted(): void
    {
        $this->admin()->post('/edititem', ['id' => '11482'])->assertSee('deleteButton');
        $this->post('/deleteitem', ['id' => '11482'])->assertRedirect('/items')->assertSessionHas('message', 'Item Deleted Successfully');
        $this->assertNull(Item::find('11482'));
        $this->post('/deleteitem', ['id' => '11482'])->assertSessionHas('error_message');
    }

    public function test_the_autocomplete_lists(): void
    {
        $this->admin();
        $this->assertCount(80, $this->getJson('/api/allItemNumbers')->assertOk()->json());
        $this->assertContains('Andre\' Brut', $this->getJson('/api/allItemDesc')->json());
        $packs = $this->getJson('/api/allPackSize')->json();
        $this->assertSame($packs, array_values(array_unique($packs)));
        $this->assertContains('6/4/187 ml', $packs);
    }

    public function test_names_are_escaped(): void
    {
        $this->admin()->post('/addnewitem', ['itemNumber' => 'x1', 'itemName' => '<script>alert(1)</script>']);
        $this->get('/items')->assertDontSee('<script>alert(1)</script>', false)->assertSee('&lt;script&gt;', false);
    }
}
