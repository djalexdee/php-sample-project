<?php

namespace Tests\Unit;

use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_can_be_created(): void
    {
        $employee = Employee::create([
            'name' => 'João Silva',
            'age' => 30,
            'role' => 'Desenvolvedor',
        ]);

        $this->assertDatabaseHas('employees', [
            'name' => 'João Silva',
            'age' => 30,
            'role' => 'Desenvolvedor',
        ]);

        $this->assertEquals('João Silva', $employee->name);
        $this->assertEquals(30, $employee->age);
        $this->assertEquals('Desenvolvedor', $employee->role);
    }

    public function test_employee_soft_delete(): void
    {
        $employee = Employee::create([
            'name' => 'João Silva',
            'age' => 30,
            'role' => 'Desenvolvedor',
        ]);

        $employee->delete();

        $this->assertSoftDeleted('employees', [
            'id' => $employee->id,
        ]);

        $this->assertNull(Employee::find($employee->id));
        $this->assertNotNull(Employee::withTrashed()->find($employee->id));
    }
}
