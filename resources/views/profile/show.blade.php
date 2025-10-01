@extends('layouts.app')

@section('page-title', 'My Profile')

@section('content')
<div class="profile-container">
    <!-- Profile Header -->
    <div class="profile-header">
        <div class="header-content">
            <h1>My Profile</h1>
            <p>Manage your personal information and account settings</p>
        </div>
    </div>

    <div class="profile-content">
        <!-- Profile Card -->
        <div class="profile-card">
            <div class="profile-header-section">
                <div class="avatar-section">
                    <div class="profile-avatar">
                        <img src="{{ $user->profile ? asset('profiles/' . $user->profile) : asset('default.png') }}" 
                             alt="Profile Picture" class="avatar-image">
                        <div class="avatar-overlay">
                            <i class="fas fa-camera"></i>
                        </div>
                    </div>
                    <div class="avatar-info">
                        <h2>{{ $user->name }}</h2>
                        <p class="user-role">{{ ucfirst($user->role) }}</p>
                    </div>
                </div>
                <div class="profile-actions">
                    <a href="{{ route('profile.edit') }}" class="btn btn-primary btn-edit">
                        <i class="fas fa-edit me-2"></i>Edit Profile
                    </a>
                    <a href="{{ route('profile.change-password') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-key me-2"></i>Change Password
                    </a>
                </div>
            </div>

            <!-- Profile Details -->
            <div class="profile-details">
                <div class="details-grid">
                    <!-- Personal Information -->
                    <div class="detail-section">
                        <h3 class="section-title">
                            <i class="fas fa-user me-2"></i>Personal Information
                        </h3>
                        <div class="detail-list">
                            <div class="detail-item">
                                <div class="detail-label">
                                    <i class="fas fa-id-card"></i>
                                    Full Name
                                </div>
                                <div class="detail-value">{{ $user->name }}</div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">
                                    <i class="fas fa-at"></i>
                                    Username
                                </div>
                                <div class="detail-value">{{ $user->username }}</div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">
                                    <i class="fas fa-envelope"></i>
                                    Email Address
                                </div>
                                <div class="detail-value">{{ $user->email }}</div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">
                                    <i class="fas fa-phone"></i>
                                    Phone Number
                                </div>
                                <div class="detail-value">{{ $user->phone ?? 'Not provided' }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Church Information -->
                    <div class="detail-section">
                        <h3 class="section-title">
                            <i class="fas fa-church me-2"></i>Church Information
                        </h3>
                        <div class="detail-list">
                            <div class="detail-item">
                                <div class="detail-label">
                                    <i class="fas fa-place-of-worship"></i>
                                    Church Name
                                </div>
                                <div class="detail-value">{{ $user->church_name ?? 'Not provided' }}</div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">
                                    <i class="fas fa-map-marker-alt"></i>
                                    Location
                                </div>
                                <div class="detail-value">{{ $user->location ?? 'Not provided' }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Account Information -->
                    <div class="detail-section">
                        <h3 class="section-title">
                            <i class="fas fa-shield-alt me-2"></i>Account Information
                        </h3>
                        <div class="detail-list">
                            <div class="detail-item">
                                <div class="detail-label">
                                    <i class="fas fa-user-tag"></i>
                                    Role
                                </div>
                                <div class="detail-value">
                                    <span class="role-badge role-{{ $user->role }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">
                                    <i class="fas fa-calendar-plus"></i>
                                    Member Since
                                </div>
                                <div class="detail-value">{{ $user->created_at->format('M j, Y') }}</div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">
                                    <i class="fas fa-clock"></i>
                                    Last Updated
                                </div>
                                <div class="detail-value">{{ $user->updated_at->format('M j, Y') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Stats (Optional) -->
            @if(in_array(auth()->user()->role, ['admin', 'secretary', 'chairperson']))
            <div class="profile-stats">
                <h3 class="section-title">
                    <i class="fas fa-chart-bar me-2"></i>Quick Stats
                </h3>
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon meetings">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div class="stat-info">
                            <div class="stat-number">0</div>
                            <div class="stat-label">Meetings Created</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon participants">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-info">
                            <div class="stat-number">0</div>
                            <div class="stat-label">Participants Managed</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon contributions">
                            <i class="fas fa-comments"></i>
                        </div>
                        <div class="stat-info">
                            <div class="stat-number">0</div>
                            <div class="stat-label">Contributions Recorded</div>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<style>
    .profile-container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 0 1rem;
    }

    /* Profile Header */
    .profile-header {
        margin-bottom: 2rem;
        text-align: center;
    }

    .header-content h1 {
        font-size: 2.5rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 0.5rem;
    }

    .header-content p {
        color: #6b7280;
        font-size: 1.1rem;
        margin: 0;
    }

    /* Profile Card */
    .profile-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }

    /* Profile Header Section */
    .profile-header-section {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: white;
        padding: 2.5rem 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 2rem;
    }

    .avatar-section {
        display: flex;
        align-items: center;
        gap: 1.5rem;
    }

    .profile-avatar {
        position: relative;
        width: 120px;
        height: 120px;
        border-radius: 50%;
        border: 4px solid rgba(255, 255, 255, 0.2);
        overflow: hidden;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .profile-avatar:hover {
        border-color: rgba(255, 255, 255, 0.5);
        transform: scale(1.05);
    }

    .avatar-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .avatar-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
        color: white;
        font-size: 1.5rem;
    }

    .profile-avatar:hover .avatar-overlay {
        opacity: 1;
    }

    .avatar-info h2 {
        font-size: 1.75rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        color: white;
    }

    .user-role {
        background: rgba(255, 255, 255, 0.2);
        padding: 0.25rem 1rem;
        border-radius: 20px;
        font-size: 0.875rem;
        font-weight: 500;
        display: inline-block;
    }

    .profile-actions {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .btn-edit {
        background: rgba(255, 255, 255, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-edit:hover {
        background: rgba(255, 255, 255, 0.3);
        border-color: rgba(255, 255, 255, 0.5);
        transform: translateY(-1px);
        color: white;
    }

    /* Profile Details */
    .profile-details {
        padding: 2.5rem 2rem;
    }

    .details-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
    }

    .detail-section {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 1.5rem;
        border: 1px solid #e2e8f0;
    }

    .section-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 1.25rem;
        display: flex;
        align-items: center;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid #e2e8f0;
    }

    .detail-list {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .detail-item {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 0.75rem 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .detail-item:last-child {
        border-bottom: none;
    }

    .detail-label {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-weight: 500;
        color: #374151;
        font-size: 0.9rem;
        min-width: 120px;
    }

    .detail-label i {
        width: 16px;
        color: var(--primary);
    }

    .detail-value {
        text-align: right;
        color: #1f2937;
        font-weight: 500;
        flex: 1;
        margin-left: 1rem;
    }

    /* Role Badges */
    .role-badge {
        padding: 0.375rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
    }

    .role-admin { background: rgba(220, 53, 69, 0.1); color: #dc3545; }
    .role-chairperson { background: rgba(40, 167, 69, 0.1); color: #28a745; }
    .role-secretary { background: rgba(23, 162, 184, 0.1); color: #17a2b8; }
    .role-member { background: rgba(108, 117, 125, 0.1); color: #6c757d; }

    /* Profile Stats */
    .profile-stats {
        padding: 2rem;
        border-top: 1px solid #e2e8f0;
        background: #f8f9fa;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-top: 1rem;
    }

    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: white;
    }

    .stat-icon.meetings { background: linear-gradient(135deg, #3b82f6, #1d4ed8); }
    .stat-icon.participants { background: linear-gradient(135deg, #10b981, #059669); }
    .stat-icon.contributions { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }

    .stat-number {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1f2937;
        line-height: 1;
    }

    .stat-label {
        font-size: 0.875rem;
        color: #6b7280;
        margin-top: 0.25rem;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .profile-container {
            padding: 0 0.5rem;
        }

        .header-content h1 {
            font-size: 2rem;
        }

        .profile-header-section {
            padding: 2rem 1.5rem;
            flex-direction: column;
            text-align: center;
            gap: 1.5rem;
        }

        .avatar-section {
            flex-direction: column;
            gap: 1rem;
        }

        .profile-avatar {
            width: 100px;
            height: 100px;
        }

        .profile-actions {
            justify-content: center;
        }

        .profile-details {
            padding: 2rem 1.5rem;
        }

        .details-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }

        .detail-item {
            flex-direction: column;
            align-items: stretch;
            gap: 0.5rem;
        }

        .detail-value {
            text-align: left;
            margin-left: 0;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 480px) {
        .profile-header-section {
            padding: 1.5rem 1rem;
        }

        .profile-details {
            padding: 1.5rem 1rem;
        }

        .detail-section {
            padding: 1.25rem;
        }

        .profile-actions {
            flex-direction: column;
            width: 100%;
        }

        .profile-actions .btn {
            width: 100%;
            justify-content: center;
        }

        .stat-card {
            padding: 1.25rem;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            font-size: 1.25rem;
        }
    }

    /* Animation for profile card */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .profile-card {
        animation: fadeInUp 0.6s ease-out;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add click effect to profile avatar
        const profileAvatar = document.querySelector('.profile-avatar');
        if (profileAvatar) {
            profileAvatar.addEventListener('click', function() {
                this.style.transform = 'scale(1.1)';
                setTimeout(() => {
                    this.style.transform = 'scale(1.05)';
                }, 150);
            });
        }

        // Add hover effects to detail items
        const detailItems = document.querySelectorAll('.detail-item');
        detailItems.forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.backgroundColor = '#f1f5f9';
                this.style.transform = 'translateX(5px)';
            });
            
            item.addEventListener('mouseleave', function() {
                this.style.backgroundColor = '';
                this.style.transform = '';
            });
        });

        // Add loading animation to stats (if you implement real stats)
        const statNumbers = document.querySelectorAll('.stat-number');
        statNumbers.forEach(stat => {
            const target = parseInt(stat.textContent);
            let current = 0;
            const increment = target / 30;
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                stat.textContent = Math.floor(current);
            }, 50);
        });
    });
</script>
@endsection