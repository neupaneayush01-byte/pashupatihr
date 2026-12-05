<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLES = ['admin', 'staff', 'agent'];

    public const STATUSES = ['active', 'inactive'];

    public const PERMISSIONS = [
        'candidates' => 'Candidates',
        'deployment_records' => 'Deployments',
        'job_demands' => 'Job Demands',
        'enquiries' => 'Enquiries',
        'payroll' => 'Staff Payroll',
        'rent' => 'Office Rent',
        'cms_customizer' => 'CMS Customizer',
        'create_staff_roles' => 'Create Staff (Receptionist / Kitchen / etc.)',
        'create_agents_only' => 'Create Agents (PIN Only)',
        'users' => 'Full User Management',
    ];

    public const STAFF_POSITION_PRESETS = [
        'Document Manager',
        'Receptionist',
        'Kitchen Staff',
        'PRO Officer',
        'Recruitment Coordinator',
        'Accounts Officer',
    ];

    public const ROLE_DEFAULT_PERMISSIONS = [
        'admin' => ['candidates', 'deployment_records', 'job_demands', 'enquiries', 'payroll', 'rent', 'users', 'create_staff_roles', 'create_agents_only'],
        'staff' => ['candidates'],
        'agent' => [],
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'agent_pin',
        'role',
        'position_title',
        'is_owner',
        'must_change_password',
        'status',
        'permissions',
        'photo',
        'salary',
        'last_login',
        'last_verified_at',
        'email_otp_code',
        'email_otp_expires_at',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'agent_pin',
        'remember_token',
        'email_otp_code',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login' => 'datetime',
            'last_verified_at' => 'datetime',
            'email_otp_expires_at' => 'datetime',
            'password' => 'hashed',
            'salary' => 'decimal:2',
            'is_owner' => 'boolean',
            'must_change_password' => 'boolean',
            'permissions' => 'array',
        ];
    }

    public function candidates(): HasMany
    {
        return $this->hasMany(Candidate::class, 'user_id');
    }

    public function payrollDues(): HasMany
    {
        return $this->hasMany(StaffPayrollDue::class, 'staff_id');
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function isOwner(): bool
    {
        return (bool) $this->is_owner || $this->email === 'cao.ayushneupane@gmail.com';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin' || $this->isOwner();
    }

    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }

    public function isAgent(): bool
    {
        return $this->role === 'agent';
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function displayRole(): string
    {
        if ($this->isOwner()) {
            return 'Owner · Super Admin';
        }

        return $this->position_title ? "{$this->position_title} (".ucfirst($this->role).')' : ucfirst($this->role);
    }

    /**
     * Check whether the user holds a given portal module permission.
     */
    public function hasPermission(string $permission): bool
    {
        if (! $this->isActive()) {
            return false;
        }

        if ($this->isOwner()) {
            return true;
        }

        if (is_array($this->permissions)) {
            return (bool) ($this->permissions[$permission] ?? false);
        }

        return in_array($permission, self::ROLE_DEFAULT_PERMISSIONS[$this->role] ?? [], true);
    }

    public function dashboardRoute(): string
    {
        if ($this->isOwner() || $this->isAdmin()) {
            return route('admin.dashboard');
        }

        if ($this->isStaff()) {
            return route('staff.dashboard');
        }

        return route('agent.dashboard');
    }

    public function photoUrl(): ?string
    {
        if (! $this->photo) {
            return null;
        }

        if (str_starts_with($this->photo, 'http') || str_starts_with($this->photo, '/')) {
            return $this->photo;
        }

        if (file_exists(public_path('storage/users/'.$this->photo))) {
            return asset('storage/users/'.$this->photo);
        }

        if (file_exists(public_path('uploads/users/'.$this->photo))) {
            return asset('uploads/users/'.$this->photo);
        }

        return null;
    }
}
