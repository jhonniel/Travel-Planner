<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'date_of_birth',
        'profile_image',
        'avatar',
        'bio',
        'location',
        'theme_preference',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'date_of_birth' => 'date',
        ];
    }

    // Relationships
    public function createdTravels()
    {
        return $this->hasMany(Travel::class, 'created_by');
    }

    public function travelCollaborations()
    {
        return $this->hasMany(TravelCollaborator::class);
    }

    public function travels()
    {
        return $this->belongsToMany(Travel::class, 'travel_user')
                    ->withPivot(['role', 'accepted', 'joined_at'])
                    ->withTimestamps();
    }

    public function itineraries()
    {
        return $this->hasMany(Itinerary::class, 'created_by');
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class, 'payer_id');
    }

    public function expenseShares()
    {
        return $this->hasMany(ExpenseShare::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function attachments()
    {
        return $this->hasMany(Attachment::class, 'uploaded_by');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function unreadNotifications()
    {
        return $this->notifications()->unread();
    }

    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }

    public function creditTransactions()
    {
        return $this->hasMany(CreditTransaction::class);
    }

    public function getOrCreateWallet(): Wallet
    {
        return $this->wallet ?? $this->wallet()->create([
            'balance' => 0.00,
            'currency' => \App\Models\SystemSetting::getDefaultCurrency(),
            'is_active' => true,
        ]);
    }

    // Helper methods
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function getProfileImageUrlAttribute()
    {
        return $this->avatar ? asset('storage/' . $this->avatar) : asset('images/default-avatar.svg');
    }

    public function getAvatarUrlAttribute()
    {
        return $this->avatar ? asset('storage/' . $this->avatar) : asset('images/default-avatar.svg');
    }

    // Lent relationships
    public function lentsLent()
    {
        return $this->hasMany(Lent::class, 'lender_id');
    }

    public function lentsBorrowed()
    {
        return $this->hasMany(Lent::class, 'borrower_id');
    }

    // Lent helper methods
    public function getTotalLentAmount()
    {
        return $this->lentsLent()->where('status', 'active')->sum('amount');
    }

    public function getTotalBorrowedAmount()
    {
        return $this->lentsBorrowed()->where('status', 'active')->sum('amount');
    }

    public function getTotalDebtAmount()
    {
        return $this->lentsBorrowed()
                    ->where('status', 'active')
                    ->sum(\DB::raw('amount - paid_amount'));
    }

    public function getTotalToReceiveAmount()
    {
        return $this->lentsLent()
                    ->where('status', 'active')
                    ->sum(\DB::raw('amount - paid_amount'));
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function latestReview()
    {
        return $this->hasOne(Review::class)->latest();
    }

    public function travelTemplates()
    {
        return $this->hasMany(TravelTemplate::class);
    }

    public function copiedTemplates()
    {
        return $this->hasMany(CopiedTemplate::class);
    }
}
