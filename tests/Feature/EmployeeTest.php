<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;
use Tymon\JWTAuth\Facades\JWTAuth;

class EmployeeTest extends TestCase
{
    use RefreshDatabase;

    protected function getAuthToken(): string
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('password123'),
        ]);

        $token = JWTAuth::fromUser($user);
        return $token;
    }

    public function test_can_create_employee(): void
    {
        $token = $this->getAuthToken();

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/employees', [
            'name' => 'João Silva',
            'age' => 30,
            'role' => 'Desenvolvedor',
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'name' => 'João Silva',
                'age' => 30,
                'role' => 'Desenvolvedor',
            ]);

        $this->assertDatabaseHas('employees', [
            'name' => 'João Silva',
            'age' => 30,
            'role' => 'Desenvolvedor',
        ]);
    }

    public function test_can_list_employees(): void
    {
        $token = $this->getAuthToken();

        Employee::factory()->count(3)->create();

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/employees');

        $response->assertStatus(200)
            ->assertJsonCount(3);
    }

    public function test_can_get_employee_by_id(): void
    {
        $token = $this->getAuthToken();

        $employee = Employee::factory()->create([
            'name' => 'João Silva',
            'age' => 30,
            'role' => 'Desenvolvedor',
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson("/api/employees/{$employee->id}");

        $response->assertStatus(200)
            ->assertJson([
                'id' => $employee->id,
                'name' => 'João Silva',
                'age' => 30,
                'role' => 'Desenvolvedor',
            ]);
    }

    public function test_can_update_employee(): void
    {
        $token = $this->getAuthToken();

        $employee = Employee::factory()->create([
            'name' => 'João Silva',
            'age' => 30,
            'role' => 'Desenvolvedor',
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->putJson("/api/employees/{$employee->id}", [
            'name' => 'João Silva',
            'age' => 31,
            'role' => 'Desenvolvedor Senior',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'age' => 31,
                'role' => 'Desenvolvedor Senior',
            ]);

        $this->assertDatabaseHas('employees', [
            'id' => $employee->id,
            'age' => 31,
            'role' => 'Desenvolvedor Senior',
        ]);
    }

    public function test_can_delete_employee(): void
    {
        $token = $this->getAuthToken();

        $employee = Employee::factory()->create();

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->deleteJson("/api/employees/{$employee->id}");

        $response->assertStatus(200)
            ->assertJson(['message' => 'Funcionário removido com sucesso']);

        $this->assertSoftDeleted('employees', [
            'id' => $employee->id,
        ]);
    }

    public function test_requires_authentication(): void
    {
        $response = $this->getJson('/api/employees');
        $response->assertStatus(401);
    }
}
