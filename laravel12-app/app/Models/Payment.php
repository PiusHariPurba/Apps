<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model {
    protected $fillable = ['task_id','offer_id','client_id','freelancer_id','amount','status','proof_image','payment_method','notes','verified_at'];
    protected $casts = ['amount' => 'float', 'verified_at' => 'datetime'];

    public function task(): BelongsTo { return $this->belongsTo(Task::class); }
    public function offer(): BelongsTo { return $this->belongsTo(Offer::class); }
    public function client(): BelongsTo { return $this->belongsTo(User::class, 'client_id'); }
    public function freelancer(): BelongsTo { return $this->belongsTo(User::class, 'freelancer_id'); }
}
