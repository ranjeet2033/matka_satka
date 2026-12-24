<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'player_uid',
        'avatar',
        'phone',
        'hide_email',
        'hide_phone',
        'kyc_status',
        'is_verified',
        'referred_by_id',
        'coins',
        'referral_balance',
        'referral_code',
        'status',
        'suspension_reason',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'hide_email' => 'boolean',
        'hide_phone' => 'boolean',
        'is_verified' => 'boolean',
        'coins' => 'integer',
        'referral_balance' => 'decimal:2',
    ];

    /**
     * Set username as sanitized lowercase
     */
    public function setUsernameAttribute($value): void
    {
        $this->attributes['username'] = strtolower(trim((string) $value));
    }

    /**
     * Formatted display username (with @ prefix)
     */
    public function getFormattedUsernameAttribute(): string
    {
        return '@' . ($this->username ?: 'user_' . $this->id);
    }

    /**
     * Deterministically generate a unique username from a display name
     */
    public static function generateUniqueUsername(string $name, ?int $ignoreId = null): string
    {
        $clean = strtolower(preg_replace('/[^a-z0-9_]/', '', str_replace([' ', '-'], '_', strtolower(trim($name)))));
        if (empty($clean)) {
            $clean = 'player';
        }
        $clean = substr($clean, 0, 35);

        $query = static::whereRaw('LOWER(username) = ?', [$clean]);
        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        if (!$query->exists()) {
            return $clean;
        }

        $suffix = $ignoreId ? (string) $ignoreId : '1';
        $candidate = substr($clean, 0, 30) . '_' . $suffix;
        $counter = 1;

        while (true) {
            $check = static::whereRaw('LOWER(username) = ?', [$candidate]);
            if ($ignoreId) {
                $check->where('id', '!=', $ignoreId);
            }
            if (!$check->exists()) {
                return $candidate;
            }
            $counter++;
            $candidate = substr($clean, 0, 28) . '_' . ($ignoreId ? $ignoreId . '_' : '') . $counter;
        }
    }

    /**
     * Battles created by this user
     */
    public function createdBattles()
    {
        return $this->hasMany(LudoBattle::class, 'creator_id');
    }

    /**
     * Battles joined by this user
     */
    public function joinedBattles()
    {
        return $this->hasMany(LudoBattle::class, 'joiner_id');
    }

    /**
     * Referrals invited by this user
     */
    public function referrals()
    {
        return $this->hasMany(LudoReferral::class, 'referrer_id');
    }

    /**
     * The user who referred this user
     */
    public function referrer()
    {
        return $this->belongsTo(User::class, 'referred_by_id');
    }

    public function colorPredictionBets()
    {
        return $this->hasMany(ColorPredictionBet::class, 'user_id')->latest('id');
    }

    /**
     * Check if user legitimately qualifies for the Pro Gamer badge
     * Criteria: At least 5 settled bets AND win rate >= 60%
     */
    public function isProGamer(): bool
    {
        $stats = $this->getColorPredictionStats();
        return $stats['total'] >= 5 && $stats['win_rate'] >= 60;
    }

    /**
     * Calculate legitimate Color Prediction game statistics
     */
    public function getColorPredictionStats(): array
    {
        $settled = ColorPredictionBet::where('user_id', $this->id)
            ->whereIn('status', ['won', 'lost']);

        $total = (clone $settled)->count();
        $won = (clone $settled)->where('status', 'won')->count();
        $lost = max(0, $total - $won);
        $winRate = $total > 0 ? round(($won / $total) * 100) : 0;
        $pointsEarned = (int) ColorPredictionBet::where('user_id', $this->id)
            ->where('status', 'won')
            ->sum('payout_amount');

        return [
            'total' => $total,
            'won' => $won,
            'lost' => $lost,
            'win_rate' => $winRate,
            'points_earned' => $pointsEarned,
        ];
    }

    /**
     * Backward-compatible alias for player stats
     */
    public function getBattleStats(): array
    {
        return $this->getColorPredictionStats();
    }

    public function kycSubmissions()
    {
        return $this->hasMany(LudoKycSubmission::class, 'user_id')->latest('id');
    }

    public function supportTickets()
    {
        return $this->hasMany(LudoSupportTicket::class, 'user_id')->latest('id');
    }

    public function openedDisputes()
    {
        return $this->hasMany(LudoDispute::class, 'opened_by_user_id')->latest('id');
    }

    public function withdrawalRequests()
    {
        return $this->hasMany(LudoWithdrawalRequest::class, 'user_id')->latest('id');
    }

    public function upiDeposits()
    {
        return $this->hasMany(LudoUpiDeposit::class, 'user_id')->latest('id');
    }
}
