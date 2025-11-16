<?php

namespace Modules\Patient\Tests\Unit;

use Tests\TestCase;
use Modules\Patient\Models\Patient;
use Illuminate\Database\Eloquent\Relations\HasMany;
use PHPUnit\Framework\Attributes\Test; 

class PatientModelRelationshipTest extends TestCase
{
    #[Test] 
    public function a_patient_has_many_orders(): void
    {
        $patient = new Patient();

        $relation = $patient->orders();

        $this->assertInstanceOf(HasMany::class, $relation);
        $this->assertEquals('patient_id', $relation->getForeignKeyName());
    }
}