<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Employee;

class EmployeeTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_is_redirected_to_login()
    {
        $response = $this->get(route('employees.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_index_page_lists_employees()
    {
        $user = User::factory()->create();
        $employees = Employee::factory(3)->create();

        $this->actingAs($user);
        $response = $this->get(route('employees.index'));

        $response->assertStatus(200);
        foreach ($employees as $employee) {
            $response->assertSee($employee->employee_code);
        }
    }

    public function test_create_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get(route('employees.create'));
        $response->assertStatus(200);
    }

    public function test_store_creates_employee_with_valid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $data = [
            'employee_code' => 'EMP001',
            'name' => 'John Doe',
            'job_title' => 'Technician',
        ];

        $response = $this->post(route('employees.store'), $data);
        $response->assertRedirect(route('employees.index'));
        $this->assertDatabaseHas('employees', ['employee_code' => 'EMP001']);
    }

    public function test_store_fails_with_duplicate_employee_code()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        Employee::factory()->create(['employee_code' => 'DUP01']);

        $response = $this->post(route('employees.store'), [
            'employee_code' => 'DUP01',
            'name' => 'Duplicate',
        ]);

        $response->assertSessionHasErrors('employee_code');
    }

    public function test_store_fails_without_required_fields()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post(route('employees.store'), []);
        $response->assertSessionHasErrors(['employee_code', 'name']);
    }

    public function test_show_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $employee = Employee::factory()->create();

        $response = $this->get(route('employees.show', $employee));
        $response->assertStatus(200);
        $response->assertSee($employee->employee_code);
    }

    public function test_edit_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $employee = Employee::factory()->create();

        $response = $this->get(route('employees.edit', $employee));
        $response->assertStatus(200);
    }

    public function test_update_modifies_employee_with_valid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $employee = Employee::factory()->create(['name' => 'Old Name']);

        $response = $this->put(route('employees.update', $employee), [
            'employee_code' => $employee->employee_code,
            'name' => 'New Name',
        ]);

        $response->assertRedirect(route('employees.index'));
        $this->assertDatabaseHas('employees', [
            'id' => $employee->id,
            'name' => 'New Name',
        ]);
    }

    public function test_update_fails_without_required_fields()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $employee = Employee::factory()->create();

        $response = $this->put(route('employees.update', $employee), [
            'employee_code' => '',
            'name' => '',
        ]);

        $response->assertSessionHasErrors(['employee_code', 'name']);
    }

    public function test_destroy_deletes_employee()
    {
        $user = \App\Models\User::factory()->create(['role' => 'admin']);
        $this->actingAs($user);

        $employee = Employee::factory()->create();

        $response = $this->delete(route('employees.destroy', $employee));
        $response->assertRedirect(route('employees.index'));
        $this->assertSoftDeleted($employee);
    }
}
