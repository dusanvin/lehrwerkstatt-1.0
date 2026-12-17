<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Auth\Events\Registered;
use Cmgmyr\Messenger\Traits\Messagable;
use App\Models\LehrStud;
use App\Notifications\CustomVerifyEmail;
use Cmgmyr\Messenger\Models\Thread;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;
use App\Enums\UserRole;


class User extends Authenticatable implements MustVerifyEmail
{
    use Messagable, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'vorname',
        'nachname',
        'email',
        'password',
        'role',
        'survey_data',
        'is_evaluable',
        'is_available',
        'last_login_at',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'role' => UserRole::class,
        ];
    }

    public function image(): HasOne
    {
        return $this->hasOne(ImageFile::class);
    }

    protected function avatarUrl(): Attribute
    {
        return Attribute::make(
            get: function (): ?string {
                $image = $this->image;

                if (! $image || ! Storage::exists($image->filename)) {
                    return asset('img/avatar.jpg');
                }

                return route('images.show', [
                    'user_id' => $this->id,
                    'v' => $image->filename,
                ]);
            },
        );
    }


    // $user->survey_data as json object
    public function getSurveyDataAttribute($value)
    {
        return json_decode($value);
    }

    public function setSurveyDataAttribute($value)
    {
        $this->attributes['survey_data'] = json_encode($value);
    }

    public function getSurveyDataArray(): array
    {
        $raw = $this->attributes['survey_data'] ?? '';

        if (! is_string($raw) || $raw === '') {
            return [];
        }

        $decoded = json_decode($raw, true);

        return is_array($decoded) ? $decoded : [];
    }


    public function getFaecherAsStringAttribute()
    {
        if (isset($this->survey_data->faecher) && is_array($this->survey_data->faecher)) {
            return implode(', ', $this->survey_data->faecher);
        }
        else return '-';
    }

    public function getLandkreiseAsStringAttribute()
    {
        $landkreise = $this->survey_data->landkreise ?? null;

        if (!is_array($landkreise) || empty($landkreise)) {
            return '-';
        }

        return implode(', ', $landkreise);
    }


    public function SendEmailVerificationNotification()
    {
        $this->notify(new CustomVerifyEmail);
    }


    // returns all possible matchable user instances along with attributes from lehr_stud
    // $user->matchable: returns the loaded user instances along with the pivot attributes, $user->matchable(): allows further query methods
    public function matchable()
    {
        [$current_id, $related_id] = ['stud_id', 'lehr_id'];
        if ($this->role === UserRole::Lehr) {
            [$current_id, $related_id] = [$related_id, $current_id];
        }
        // the order of arguments is important: pivot_table, current_id, related_id
        // current user id gets inserted always as third argument, so the proper column name has to be provided
        // if it is a lehr user 'lehr_id', for stud user 'stud_id'
        // related user id is fourth argument
        // syncWithoutDetaching(id): id refers to the related models id
        return $this->belongsToMany(User::class, 'lehr_stud', $current_id, $related_id)
            ->withPivot(['is_accepted_lehr', 'is_accepted_stud',
                         'is_matched', 'is_notified', 
                         'mse', 'recommended', 'has_no_alternative_lehr', 'has_no_alternative_stud'])
            ->withTimestamps();
    }

    // access with $user->full_name
    public function getFullNameAttribute() {
        return $this->vorname.' '.$this->nachname;
    }

    // access with $user->unresolved_matching, ausstehendes Matching
    public function getUnresolvedMatchingAttribute() {
        return $this->matchable()->where('is_notified', true)
        ->where(function ($query) {
            $query->whereNull('is_accepted_lehr')
                  ->orWhere('is_accepted_lehr', true);
        })
        ->where(function ($query) {
            $query->whereNull('is_accepted_stud')
                  ->orWhere('is_accepted_stud', true);
        })
        ->first();
    }

    // User Opt-out
    public function excludeFromMatching() {
        $this->is_evaluable = false;
        LehrStud::where('lehr_id', $this->id)->orWhere('stud_id', $this->id)->delete();

        if (!$this->is_available) {
            $this->is_available = true;
            $this->matched_user->is_available = true;
            $this->matched_user->save();
        }
        $this->save();
    }

    // $user->unread_messages, Nav: Anzahl ungelesener Nachrichten
    public function getUnreadMessagesAttribute() {
        $threads = Thread::forUser($this->id)->get();
        $count = $threads->sum(fn($thread) => $thread->userUnreadMessagesCount($this->id));
        return $count;
    }


    public function hasMatchingAccepted($id) {
        if($this->role === UserRole::Lehr) {
            return $this->matchable()->where('stud_id', $id)->where('is_accepted_lehr', true)->exists();
        }
        if($this->role === UserRole::Stud) {
            return $this->matchable()->where('lehr_id', $id)->where('is_accepted_stud', true)->exists();
        }
        else return null;
    }


    public function hasMatchingDeclined($id) {
        if($this->role === UserRole::Lehr) {
            return $this->matchable()->where('stud_id', $id)->where('is_accepted_lehr', false)->exists();
        }
        if($this->role === UserRole::Stud) {
            return $this->matchable()->where('lehr_id', $id)->where('is_accepted_stud', false)->exists();
        }
        else return null;
    }

    public function getWunschtandemAttribute() {
        $survey_data = $this->survey_data;
        $wunschtandem = trim(($survey_data->vorname_wunschtandem ?? '').' '.($survey_data->nachname_wunschtandem ?? ''));
        return $wunschtandem ?: null;
    }

}
