@extends('layouts.app')

@section('page-title', 'Users Management')

@section('content')
<div class="users-container">
    <!-- Header Section -->
    <div class="page-header">
        <div class="header-content">
            <div class="header-text">
                <h1>Users Management</h1>
                <p>Manage all church members and their roles</p>
            </div>
            <a href="{{ route('users.create') }}" class="btn btn-primary btn-create">
                <i class="fas fa-user-plus me-2"></i>Add New User
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Search and Filters Section -->
    <div class="search-filters-card">
        <div class="search-section">
            <div class="search-input-group">
                <i class="fas fa-search search-icon"></i>
                <input type="text" id="userSearch" placeholder="Search users by name, email, username, or church..." class="search-input">
                <button class="clear-search" id="clearSearch">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        
        <div class="filters-section">
            <div class="filter-group">
                <label class="filter-label">Role</label>
                <select id="roleFilter" class="filter-select">
                    <option value="">All Roles</option>
                    <option value="admin">Admin</option>
                    <option value="chairperson">Chairperson</option>
                    <option value="secretary">Secretary</option>
                    <option value="member">Member</option>
                </select>
            </div>
            
            <div class="filter-group">
                <label class="filter-label">Church</label>
                <select id="churchFilter" class="filter-select">
                    <option value="">All Churches</option>
                    @foreach($users->pluck('church_name')->unique()->filter() as $church)
                        <option value="{{ $church }}">{{ $church }}</option>
                    @endforeach
                </select>
            </div>

            <div class="filter-group">
                <label class="filter-label">Status</label>
                <select id="statusFilter" class="filter-select">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>

            <button class="btn btn-outline-secondary" id="resetFilters">
                <i class="fas fa-redo me-2"></i>Reset
            </button>
        </div>
    </div>

    <!-- Users Statistics -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon total">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-info">
                <div class="stat-number">{{ $users->total() }}</div>
                <div class="stat-label">Total Users</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon admin">
                <i class="fas fa-user-shield"></i>
            </div>
            <div class="stat-info">
                <div class="stat-number">{{ $users->where('role', 'admin')->count() }}</div>
                <div class="stat-label">Admins</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon leaders">
                <i class="fas fa-user-tie"></i>
            </div>
            <div class="stat-info">
                <div class="stat-number">{{ $users->whereIn('role', ['chairperson', 'secretary'])->count() }}</div>
                <div class="stat-label">Leaders</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon members">
                <i class="fas fa-user"></i>
            </div>
            <div class="stat-info">
                <div class="stat-number">{{ $users->where('role', 'member')->count() }}</div>
                <div class="stat-label">Members</div>
            </div>
        </div>
    </div>

    <!-- Users Table Section -->
    <div class="users-section">
        <div class="section-header">
            <h3>All Users</h3>
            <div class="results-info">
                <span id="resultsCount">Showing {{ $users->count() }} of {{ $users->total() }} users</span>
                <div class="table-actions">
                    <button class="btn btn-outline-secondary btn-sm" id="exportUsers">
                        <i class="fas fa-download me-1"></i>Export
                    </button>
                </div>
            </div>
        </div>

        @if($users->count() > 0)
        <div class="table-responsive">
            <table class="users-table" id="usersTable">
                <thead>
                    <tr>
                        <th class="user-col">
                            <div class="table-header">
                                <span>User</span>
                                <button class="sort-btn" data-sort="name">
                                    <i class="fas fa-sort"></i>
                                </button>
                            </div>
                        </th>
                        <th class="username-col">
                            <div class="table-header">
                                <span>Username</span>
                                <button class="sort-btn" data-sort="username">
                                    <i class="fas fa-sort"></i>
                                </button>
                            </div>
                        </th>
                        <th class="email-col">
                            <div class="table-header">
                                <span>Email</span>
                                <button class="sort-btn" data-sort="email">
                                    <i class="fas fa-sort"></i>
                                </button>
                            </div>
                        </th>
                        <th class="role-col">
                            <div class="table-header">
                                <span>Role</span>
                                <button class="sort-btn" data-sort="role">
                                    <i class="fas fa-sort"></i>
                                </button>
                            </div>
                        </th>
                        <th class="church-col">
                            <div class="table-header">
                                <span>Church</span>
                                <button class="sort-btn" data-sort="church">
                                    <i class="fas fa-sort"></i>
                                </button>
                            </div>
                        </th>
                        <th class="phone-col">
                            <div class="table-header">
                                <span>Phone</span>
                            </div>
                        </th>
                        <th class="status-col">
                            <div class="table-header">
                                <span>Status</span>
                            </div>
                        </th>
                        <th class="actions-col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr class="user-row" 
                        data-name="{{ strtolower($user->name) }}"
                        data-email="{{ strtolower($user->email) }}"
                        data-username="{{ strtolower($user->username) }}"
                        data-church="{{ strtolower($user->church_name ?? '') }}"
                        data-role="{{ $user->role }}"
                        data-status="active">
                        <td class="user-cell">
                            <div class="user-info">
                                <div class="user-avatar">
                                    <img src="{{ $user->profile ? asset('profiles/' . $user->profile) : asset('default.png') }}" 
                                         alt="{{ $user->name }}" class="avatar-image">
                                </div>
                                <div class="user-details">
                                    <div class="user-name">{{ $user->name }}</div>
                                    <div class="user-location">{{ $user->location ?? 'No location' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="username-cell">
                            <span class="username">{{ $user->username }}</span>
                        </td>
                        <td class="email-cell">
                            <span class="email">{{ $user->email }}</span>
                        </td>
                        <td class="role-cell">
                            <span class="role-badge role-{{ $user->role }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td class="church-cell">
                            <span class="church-name">{{ $user->church_name ?? '-' }}</span>
                        </td>
                        <td class="phone-cell">
                            <span class="phone">{{ $user->phone ?? '-' }}</span>
                        </td>
                        <td class="status-cell">
                            <span class="status-badge status-active">
                                <i class="fas fa-circle me-1"></i>Active
                            </span>
                        </td>
                        <td class="actions-cell">
                            <div class="action-buttons">
                                <a href="{{ route('users.show', $user) }}" class="btn btn-info btn-sm btn-action" title="View Profile">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('users.edit', $user) }}" class="btn btn-warning btn-sm btn-action" title="Edit User">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @if(auth()->user()->role === 'admin' && $user->id !== auth()->id())
                                <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline delete-form">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm btn-action delete-btn" title="Delete User" onclick="return confirm('Are you sure you want to delete this user?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @else
                                <button class="btn btn-danger btn-sm btn-action" disabled title="Cannot delete your own account">
                                    <i class="fas fa-trash"></i>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="pagination-section">
            {{ $users->links() }}
        </div>
        @else
        <div class="empty-state">
            <i class="fas fa-users-slash empty-icon"></i>
            <h4>No Users Found</h4>
            <p>Get started by adding your first user.</p>
            <a href="{{ route('users.create') }}" class="btn btn-primary">
                <i class="fas fa-user-plus me-2"></i>Add First User
            </a>
        </div>
        @endif
    </div>
</div>

<style>
    .users-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 1rem;
    }

    /* Page Header */
    .page-header {
        margin-bottom: 2rem;
    }

    .header-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1.5rem;
    }

    .header-text h1 {
        font-size: 2.25rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 0.5rem;
    }

    .header-text p {
        color: #6b7280;
        font-size: 1.1rem;
        margin: 0;
    }

    .btn-create {
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        border-radius: 8px;
        white-space: nowrap;
    }

    /* Search and Filters */
    .search-filters-card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .search-section {
        margin-bottom: 1.5rem;
    }

    .search-input-group {
        position: relative;
        max-width: 500px;
    }

    .search-input {
        width: 100%;
        padding: 0.75rem 1rem 0.75rem 3rem;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 1rem;
        transition: all 0.2s;
    }

    .search-input:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(74, 109, 167, 0.1);
    }

    .search-icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #6b7280;
    }

    .clear-search {
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #6b7280;
        cursor: pointer;
        padding: 0.25rem;
        border-radius: 4px;
        transition: all 0.2s;
    }

    .clear-search:hover {
        background: #f3f4f6;
        color: #374151;
    }

    .filters-section {
        display: flex;
        align-items: center;
        gap: 1.5rem;
        flex-wrap: wrap;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .filter-label {
        font-weight: 500;
        color: #374151;
        font-size: 0.875rem;
    }

    .filter-select {
        padding: 0.5rem 1rem;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        background: white;
        font-size: 0.9rem;
        min-width: 150px;
    }

    /* Statistics Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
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

    .stat-icon.total { background: linear-gradient(135deg, #3b82f6, #1d4ed8); }
    .stat-icon.admin { background: linear-gradient(135deg, #ef4444, #dc2626); }
    .stat-icon.leaders { background: linear-gradient(135deg, #f59e0b, #d97706); }
    .stat-icon.members { background: linear-gradient(135deg, #10b981, #059669); }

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

    /* Users Section */
    .users-section {
        background: white;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.5rem;
        border-bottom: 1px solid #e2e8f0;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .section-header h3 {
        font-size: 1.25rem;
        font-weight: 600;
        color: #1f2937;
        margin: 0;
    }

    .results-info {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    #resultsCount {
        color: #6b7280;
        font-weight: 500;
    }

    .table-actions {
        display: flex;
        gap: 0.5rem;
    }

    /* Users Table */
    .table-responsive {
        overflow-x: auto;
    }

    .users-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
    }

    .users-table thead {
        background: #f8f9fa;
        border-bottom: 2px solid #e2e8f0;
    }

    .users-table th {
        padding: 1rem 1.5rem;
        text-align: left;
        font-weight: 600;
        color: #374151;
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        white-space: nowrap;
    }

    .users-table td {
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #f3f4f6;
        vertical-align: middle;
    }

    .users-table tbody tr {
        transition: all 0.2s ease;
    }

    .users-table tbody tr:hover {
        background: #f9fafb;
    }

    .users-table tbody tr:last-child td {
        border-bottom: none;
    }

    /* Table Header with Sort */
    .table-header {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .sort-btn {
        background: none;
        border: none;
        color: #9ca3af;
        cursor: pointer;
        padding: 0.25rem;
        border-radius: 4px;
        transition: all 0.2s;
    }

    .sort-btn:hover {
        color: #374151;
        background: #f3f4f6;
    }

    .sort-btn.active {
        color: var(--primary);
    }

    /* User Info Cell */
    .user-info {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: 2px solid #e2e8f0;
        overflow: hidden;
        flex-shrink: 0;
    }

    .avatar-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .user-details {
        flex: 1;
        min-width: 0;
    }

    .user-name {
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 0.125rem;
        line-height: 1.3;
    }

    .user-location {
        font-size: 0.75rem;
        color: #6b7280;
    }

    /* Role Badges */
    .role-badge {
        padding: 0.375rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        display: inline-block;
    }

    .role-admin { background: rgba(220, 53, 69, 0.1); color: #dc3545; }
    .role-chairperson { background: rgba(40, 167, 69, 0.1); color: #28a745; }
    .role-secretary { background: rgba(23, 162, 184, 0.1); color: #17a2b8; }
    .role-member { background: rgba(108, 117, 125, 0.1); color: #6c757d; }

    /* Status Badges */
    .status-badge {
        padding: 0.375rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
    }

    .status-active { background: rgba(16, 185, 129, 0.1); color: #065f46; }
    .status-inactive { background: rgba(107, 114, 128, 0.1); color: #374151; }

    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 0.5rem;
        flex-wrap: nowrap;
    }

    .btn-action {
        padding: 0.375rem 0.75rem;
        font-size: 0.8rem;
        border-radius: 6px;
        transition: all 0.2s;
    }

    .btn-action:hover {
        transform: translateY(-1px);
    }

    .delete-form {
        display: inline;
    }

    /* Column Widths */
    .user-col { min-width: 200px; }
    .username-col { min-width: 120px; }
    .email-col { min-width: 200px; }
    .role-col { min-width: 100px; }
    .church-col { min-width: 150px; }
    .phone-col { min-width: 120px; }
    .status-col { min-width: 100px; }
    .actions-col { min-width: 150px; }

    /* Pagination */
    .pagination-section {
        padding: 1.5rem;
        border-top: 1px solid #e2e8f0;
        display: flex;
        justify-content: center;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 3rem 2rem;
        color: #6b7280;
    }

    .empty-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
        color: #d1d5db;
    }

    .empty-state h4 {
        color: #374151;
        margin-bottom: 0.5rem;
        font-weight: 600;
    }

    .empty-state p {
        margin-bottom: 1.5rem;
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
        .users-table {
            min-width: 1000px;
        }
        
        .table-responsive {
            border-radius: 0;
        }
    }

    @media (max-width: 768px) {
        .users-container {
            padding: 0 0.5rem;
        }

        .header-content {
            flex-direction: column;
            align-items: stretch;
            text-align: center;
        }

        .search-filters-card {
            padding: 1.25rem;
        }

        .filters-section {
            flex-direction: column;
            align-items: stretch;
        }

        .filter-group {
            width: 100%;
        }

        .filter-select {
            min-width: auto;
        }

        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }

        .stat-card {
            padding: 1.25rem;
        }

        .section-header {
            flex-direction: column;
            align-items: stretch;
            gap: 1rem;
        }

        .results-info {
            justify-content: space-between;
        }

        .users-table th,
        .users-table td {
            padding: 0.75rem 1rem;
        }
    }

    @media (max-width: 480px) {
        .header-text h1 {
            font-size: 1.75rem;
        }

        .stat-card {
            flex-direction: column;
            text-align: center;
            gap: 0.75rem;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            font-size: 1.25rem;
        }

        .action-buttons {
            flex-direction: column;
            gap: 0.25rem;
        }

        .btn-action {
            padding: 0.5rem;
            justify-content: center;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Search and Filter Functionality
        const searchInput = document.getElementById('userSearch');
        const clearSearch = document.getElementById('clearSearch');
        const roleFilter = document.getElementById('roleFilter');
        const churchFilter = document.getElementById('churchFilter');
        const statusFilter = document.getElementById('statusFilter');
        const resetFilters = document.getElementById('resetFilters');
        const exportUsers = document.getElementById('exportUsers');
        
        const userRows = document.querySelectorAll('.user-row');
        const resultsCount = document.getElementById('resultsCount');
        const sortButtons = document.querySelectorAll('.sort-btn');

        let currentSort = { field: 'name', direction: 'asc' };

        function filterAndSortUsers() {
            const searchTerm = searchInput.value.toLowerCase();
            const roleValue = roleFilter.value;
            const churchValue = churchFilter.value;
            const statusValue = statusFilter.value;
            
            let visibleItems = [];
            let hiddenCount = 0;

            // Filter users
            userRows.forEach(row => {
                const name = row.dataset.name;
                const email = row.dataset.email;
                const username = row.dataset.username;
                const church = row.dataset.church;
                const role = row.dataset.role;
                const status = row.dataset.status;
                
                const matchesSearch = name.includes(searchTerm) || 
                                   email.includes(searchTerm) || 
                                   username.includes(searchTerm) ||
                                   church.includes(searchTerm);
                const matchesRole = !roleValue || role === roleValue;
                const matchesChurch = !churchValue || church === churchValue.toLowerCase();
                const matchesStatus = !statusValue || status === statusValue;

                if (matchesSearch && matchesRole && matchesChurch && matchesStatus) {
                    row.style.display = '';
                    visibleItems.push(row);
                } else {
                    row.style.display = 'none';
                    hiddenCount++;
                }
            });

            // Sort users
            sortUsers(visibleItems, currentSort.field, currentSort.direction);

            // Update results count
            const totalUsers = {{ $users->total() }};
            resultsCount.textContent = `Showing ${visibleItems.length} of ${totalUsers} users${hiddenCount > 0 ? ` (${hiddenCount} hidden)` : ''}`;
        }

        function sortUsers(items, field, direction) {
            items.sort((a, b) => {
                let aValue, bValue;
                
                switch(field) {
                    case 'name':
                        aValue = a.dataset.name;
                        bValue = b.dataset.name;
                        break;
                    case 'email':
                        aValue = a.dataset.email;
                        bValue = b.dataset.email;
                        break;
                    case 'username':
                        aValue = a.dataset.username;
                        bValue = b.dataset.username;
                        break;
                    case 'role':
                        aValue = a.dataset.role;
                        bValue = b.dataset.role;
                        break;
                    case 'church':
                        aValue = a.dataset.church;
                        bValue = b.dataset.church;
                        break;
                    default:
                        aValue = a.dataset.name;
                        bValue = b.dataset.name;
                }

                if (direction === 'asc') {
                    return aValue.localeCompare(bValue);
                } else {
                    return bValue.localeCompare(aValue);
                }
            });

            // Reorder DOM elements
            const tbody = document.querySelector('.users-table tbody');
            items.forEach(item => {
                tbody.appendChild(item);
            });
        }

        // Event listeners
        searchInput.addEventListener('input', filterAndSortUsers);
        roleFilter.addEventListener('change', filterAndSortUsers);
        churchFilter.addEventListener('change', filterAndSortUsers);
        statusFilter.addEventListener('change', filterAndSortUsers);

        clearSearch.addEventListener('click', function() {
            searchInput.value = '';
            filterAndSortUsers();
            searchInput.focus();
        });

        resetFilters.addEventListener('click', function() {
            searchInput.value = '';
            roleFilter.value = '';
            churchFilter.value = '';
            statusFilter.value = '';
            currentSort = { field: 'name', direction: 'asc' };
            
            // Reset sort buttons
            sortButtons.forEach(btn => {
                btn.classList.remove('active');
                btn.innerHTML = '<i class="fas fa-sort"></i>';
            });
            
            filterAndSortUsers();
        });

        // Sort functionality
        sortButtons.forEach(button => {
            button.addEventListener('click', function() {
                const field = this.dataset.sort;
                
                // Update current sort
                if (currentSort.field === field) {
                    currentSort.direction = currentSort.direction === 'asc' ? 'desc' : 'asc';
                } else {
                    currentSort.field = field;
                    currentSort.direction = 'asc';
                }

                // Update sort buttons
                sortButtons.forEach(btn => {
                    btn.classList.remove('active');
                    btn.innerHTML = '<i class="fas fa-sort"></i>';
                });

                this.classList.add('active');
                this.innerHTML = currentSort.direction === 'asc' ? 
                    '<i class="fas fa-sort-up"></i>' : 
                    '<i class="fas fa-sort-down"></i>';

                filterAndSortUsers();
            });
        });

        // Export functionality
        exportUsers.addEventListener('click', function() {
            alert('Export functionality would be implemented here. This could export to CSV or Excel.');
        });

        // Delete confirmation enhancement
        const deleteButtons = document.querySelectorAll('.delete-btn');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                if (!confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
                    e.preventDefault();
                }
            });
        });

        // Initialize filters
        filterAndSortUsers();
    });
</script>
@endsection