<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Employee;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $this->seed(DatabaseSeeder::class);

        return User::where('email', 'admin@sebalife.com')->first();
    }

    private function payload(string $tag, array $extra = []): array
    {
        return array_merge([
            'name' => "Cust $tag", 'email' => "$tag@example.com", 'phone' => '017000000'.$tag,
            'password' => 'secret123', 'is_active' => true,
        ], $extra);
    }

    public function test_admin_creates_employee_with_reference_code_and_customer_with_card(): void
    {
        $this->actingAs($this->admin());

        $this->postJson('/admin/api/employees', ['name' => 'Rahim', 'email' => 'r@example.com', 'password' => 'secret123', 'is_active' => true])
            ->assertCreated();
        $emp = Employee::first();
        $this->assertSame('EMP0001', $emp->employee_code);

        $this->postJson('/admin/api/customers', $this->payload('11', ['employee_id' => $emp->id]))->assertCreated();
        $c = Customer::first();
        $this->assertSame('SL00000001', $c->card_number);
        $this->assertSame($emp->id, $c->employee_id);
        $this->assertSame('General Member', $c->membership_name);
    }

    public function test_employee_only_manages_own_customers_and_is_set_as_reference(): void
    {
        $a = Employee::create(['name' => 'A', 'email' => 'a@e.com', 'password' => 'secret123']);
        $b = Employee::create(['name' => 'B', 'email' => 'b@e.com', 'password' => 'secret123']);
        $mine = Customer::create($this->payload('21', ['employee_id' => $a->id]));
        $theirs = Customer::create($this->payload('22', ['employee_id' => $b->id]));

        $this->postJson('/employee/api/login', ['email' => 'a@e.com', 'password' => 'secret123'])->assertOk();

        // employee_id in the body is ignored: the logged-in employee always becomes the reference
        $this->postJson('/employee/api/customers', $this->payload('23', ['employee_id' => $b->id]))->assertCreated();
        $this->assertSame($a->id, Customer::where('email', '23@example.com')->value('employee_id'));

        $this->getJson('/employee/api/customers')->assertOk()->assertJsonCount(2, 'data');
        $this->putJson("/employee/api/customers/{$mine->id}", $this->payload('21', ['name' => 'Renamed']))->assertOk();
        $this->assertSame('Renamed', $mine->fresh()->name);
        $this->assertSame($a->id, $mine->fresh()->employee_id);

        $this->putJson("/employee/api/customers/{$theirs->id}", $this->payload('22'))->assertNotFound();
        $this->deleteJson("/employee/api/customers/{$theirs->id}")->assertNotFound();
        $this->deleteJson("/employee/api/customers/{$mine->id}")->assertOk();
    }

    public function test_employee_portal_requires_login_and_customers_cannot_use_it(): void
    {
        $this->getJson('/employee/api/customers')->assertUnauthorized();

        $c = Customer::create($this->payload('31'));
        $this->postJson('/customer/api/login', ['email' => '31@example.com', 'password' => 'secret123'])->assertOk();
        $this->getJson('/employee/api/customers')->assertUnauthorized();
        $this->getJson('/customer/api/me')->assertOk()->assertJsonPath('user.card_number', $c->fresh()->card_number);
    }

    public function test_customer_registration_with_and_without_reference(): void
    {
        $emp = Employee::create(['name' => 'A', 'email' => 'a@e.com', 'password' => 'secret123']);

        $data = [
            'first_name' => 'Web', 'last_name' => 'User', 'email' => 'w@example.com', 'phone' => '01711111111',
            'password' => 'secret123', 'password_confirmation' => 'secret123',
            'id_choice' => 'age', 'age' => 30, 'gender' => 'male', 'district' => 'Dhaka', 'thana' => 'Savar',
            'nominees' => [['name' => 'Nominee One', 'relation' => 'Spouse', 'phone' => '01799999999'], ['name' => '']],
        ];

        $this->post('/register', $data + ['reference' => 'EMP9999'])->assertSessionHasErrors('reference');
        $this->assertSame(0, Customer::count());

        $this->post('/register', $data + ['reference' => $emp->employee_code])->assertRedirect('/customer');
        $c = Customer::first();
        $this->assertSame($emp->id, $c->employee_id);
        $this->assertNotNull($c->card_number);
        $this->assertSame('Web User', $c->name);
        $this->assertSame(30, $c->age);
        $this->assertSame('male', $c->gender);
        $this->assertSame(1, $c->nominees()->count());
        $this->assertSame('Nominee One', $c->nominees()->first()->name);
        $this->assertAuthenticatedAs($c, 'customer');

        $data2 = $data;
        unset($data2['reference'], $data2['nominees']);
        $data2 = array_merge($data2, ['email' => 'x@example.com', 'phone' => '01722222222']);
        $this->post('/register', $data2)->assertRedirect('/customer');
        $this->assertNull(Customer::where('email', 'x@example.com')->value('employee_id'));
    }

    public function test_admin_permissions_protect_new_modules(): void
    {
        $this->seed(DatabaseSeeder::class);
        $limited = User::create(['name' => 'L', 'email' => 'l@x.com', 'password' => 'secret123']);
        $this->actingAs($limited)->getJson('/admin/api/customers')->assertForbidden();
        $this->getJson('/admin/api/employees')->assertForbidden();
        $this->getJson('/admin/api/packages')->assertForbidden();
    }

    public function test_employee_can_self_register_from_the_website(): void
    {
        $this->get('/employee/register')->assertOk();

        $this->post('/employee/register', [
            'name' => 'New Staff', 'email' => 'staff@example.com', 'phone' => '01711112222',
            'password' => 'secret123', 'password_confirmation' => 'secret123',
        ])->assertRedirect('/employee');

        $emp = Employee::where('email', 'staff@example.com')->first();
        $this->assertNotNull($emp);
        $this->assertSame('EMP0001', $emp->employee_code);
        $this->assertAuthenticatedAs($emp, 'employee');
    }

    public function test_admin_creates_customer_with_kyc_fields_and_nominees_that_can_be_resynced(): void
    {
        $this->actingAs($this->admin());

        $r = $this->postJson('/admin/api/customers', [
            'first_name' => 'Karim', 'last_name' => 'Hasan', 'email' => 'karim@example.com', 'phone' => '01766667777',
            'password' => 'secret123', 'gender' => 'male', 'age' => 28, 'id_type' => 'nid', 'id_number' => '1234567890',
            'district' => 'Dhaka', 'thana' => 'Savar', 'customer_address' => 'House 1',
            'nominees' => [['name' => 'Nom A', 'relation' => 'Father', 'phone' => '01700000001'], ['name' => 'Nom B', 'relation' => 'Mother']],
        ])->assertCreated();

        $c = Customer::where('email', 'karim@example.com')->first();
        $this->assertSame('Karim Hasan', $c->name);
        $this->assertSame(2, $c->nominees()->count());

        $this->putJson("/admin/api/customers/{$c->id}", [
            'first_name' => 'Karim', 'last_name' => 'Hasan', 'email' => 'karim@example.com', 'phone' => '01766667777',
            'nominees' => [['name' => 'Nom C', 'relation' => 'Brother']],
        ])->assertOk();

        $c->refresh();
        $this->assertSame(1, $c->nominees()->count());
        $this->assertSame('Nom C', $c->nominees()->first()->name);
    }
}
