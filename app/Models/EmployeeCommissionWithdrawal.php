<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeCommissionWithdrawal extends Model
{
    protected $guarded = [];

    protected $appends = ['proof_file_url'];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'processed_at' => 'datetime'];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function processedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function getProofFileUrlAttribute(): ?string
    {
        return $this->proof_file ? asset('storage/'.$this->proof_file) : null;
    }
}
