<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HealthPointWithdrawal extends Model
{
    protected $guarded = [];

    protected $appends = ['bill_file_urls', 'proof_file_url'];

    protected function casts(): array
    {
        return ['requested_points' => 'decimal:2', 'approved_points' => 'decimal:2', 'bill_files' => 'array', 'processed_at' => 'datetime'];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function processedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function getBillFileUrlsAttribute(): array
    {
        return collect($this->bill_files ?? [])->map(fn ($p) => asset('storage/'.$p))->all();
    }

    public function getProofFileUrlAttribute(): ?string
    {
        return $this->proof_file ? asset('storage/'.$this->proof_file) : null;
    }
}
