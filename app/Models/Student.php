<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nim', 'name', 'program_studi', 'faculty', 'semester', 'entry_year', 'phone', 'email', 'status', 'address'])]
class Student extends Model
{
    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class);
    }
}
