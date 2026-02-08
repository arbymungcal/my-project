@extends('layouts.app')

@section('content')
<div class="admin-dashboard-container">
    <!-- Dashboard Header -->
    <div class="dashboard-header">
        <div class="header-content">
            <div>
                <h2><i class="fas fa-shield-alt"></i> Admin Dashboard</h2>
                <p class="subtitle">Manage facilities and reservations</p>
            </div>
            <a href="{{ route('facilities.create') }}" class="btn-add-facility">
                <i class="fas fa-plus-circle"></i> Add New Facility
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert-custom alert-success">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif
    
    @if(session('error'))
        <div class="alert-custom alert-error">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
    @endif

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card stat-pending">
            <div class="stat-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-details">
                <h3>{{ $pendingReservations->count() }}</h3>
                <p>Pending Requests</p>
            </div>
        </div>
        <div class="stat-card stat-approved">
            <div class="stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-details">
                <h3>{{ $approvedReservations->count() }}</h3>
                <p>Approved Bookings</p>
            </div>
        </div>
        <div class="stat-card stat-facilities">
            <div class="stat-icon">
                <i class="fas fa-building"></i>
            </div>
            <div class="stat-details">
                <h3>{{ $facilities->count() }}</h3>
                <p>Total Facilities</p>
            </div>
        </div>
        <div class="stat-card stat-all">
            <div class="stat-icon">
                <i class="fas fa-list"></i>
            </div>
            <div class="stat-details">
                <h3>{{ $allReservations->count() }}</h3>
                <p>All Reservations</p>
            </div>
        </div>
    </div>

    <!-- Pending Reservations Section -->
    @if($pendingReservations->count() > 0)
    <div class="section-card urgent-section">
        <div class="section-header">
            <h3><i class="fas fa-exclamation-triangle"></i> Pending Reservation Requests</h3>
            <span class="count-badge">{{ $pendingReservations->count() }} pending</span>
        </div>
        
        <div class="table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th><i class="fas fa-building"></i> Facility</th>
                        <th><i class="fas fa-user"></i> Guest Name</th>
                        <th><i class="fas fa-phone"></i> Contact</th>
                        <th><i class="fas fa-align-left"></i> Description</th>
                        <th><i class="fas fa-cog"></i> Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pendingReservations as $reservation)
                    <tr>
                        <td><strong>{{ $reservation->facility->name }}</strong></td>
                        <td>{{ $reservation->guest_name }}</td>
                        <td>{{ $reservation->guest_contact }}</td>
                        <td>{{ Str::limit($reservation->description, 50) }}</td>
                        <td>
                            <div class="action-buttons">
                                <button type="button" class="btn-approve" data-bs-toggle="modal" data-bs-target="#approveModal{{ $reservation->id }}">
                                    <i class="fas fa-check"></i> Approve
                                </button>
                                <form action="{{ route('reservations.reject', $reservation) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn-reject" onclick="return confirm('Are you sure you want to reject this reservation?')">
                                        <i class="fas fa-times"></i> Reject
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    
                    <!-- Approve Modal -->
                    <div class="modal fade" id="approveModal{{ $reservation->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content custom-modal">
                                <div class="modal-header-custom">
                                    <h5><i class="fas fa-check-circle"></i> Approve Reservation</h5>
                                    <button type="button" class="btn-close-custom" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="{{ route('reservations.approve', $reservation) }}" method="POST">
                                    @csrf
                                    <div class="modal-body-custom">
                                        <div class="info-box">
                                            <p><strong>Facility:</strong> {{ $reservation->facility->name }}</p>
                                            <p><strong>Guest:</strong> {{ $reservation->guest_name }}</p>
                                            <p><strong>Purpose:</strong> {{ $reservation->description }}</p>
                                        </div>
                                        <div class="form-group-custom">
                                            <label for="available_date{{ $reservation->id }}">
                                                <i class="fas fa-calendar-alt"></i> Available Date *
                                            </label>
                                            <input type="date" class="form-control-custom" id="available_date{{ $reservation->id }}" name="available_date" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                                            <small>Select when the facility will be available again</small>
                                        </div>
                                    </div>
                                    <div class="modal-footer-custom">
                                        <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">
                                            <i class="fas fa-times"></i> Cancel
                                        </button>
                                        <button type="submit" class="btn-modal-confirm">
                                            <i class="fas fa-check"></i> Approve Reservation
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- Approved Reservations Section -->
    @if($approvedReservations->count() > 0)
    <div class="section-card">
        <div class="section-header">
            <h3><i class="fas fa-calendar-check"></i> Currently Reserved Facilities</h3>
            <span class="count-badge count-success">{{ $approvedReservations->count() }} active</span>
        </div>
        
        <div class="table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th><i class="fas fa-building"></i> Facility</th>
                        <th><i class="fas fa-user"></i> Reserved By</th>
                        <th><i class="fas fa-phone"></i> Contact</th>
                        <th><i class="fas fa-info-circle"></i> Purpose</th>
                        <th><i class="fas fa-calendar-alt"></i> Available Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($approvedReservations as $reservation)
                    <tr>
                        <td><strong>{{ $reservation->facility->name }}</strong></td>
                        <td>{{ $reservation->guest_name }}</td>
                        <td>{{ $reservation->guest_contact }}</td>
                        <td>{{ Str::limit($reservation->description, 40) }}</td>
                        <td>
                            <span class="date-badge-admin">
                                <i class="fas fa-calendar-day"></i>
                                {{ $reservation->available_date ? $reservation->available_date->format('M d, Y') : 'Not set' }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- My Facilities Section -->
    <div class="section-card">
        <div class="section-header">
            <h3><i class="fas fa-building"></i> My Facilities</h3>
            <a href="{{ route('facilities.create') }}" class="btn-add-small">
                <i class="fas fa-plus"></i> Add New
            </a>
        </div>
        
        @if($facilities->count() > 0)
        <div class="table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th><i class="fas fa-tag"></i> Name</th>
                        <th><i class="fas fa-map-marker-alt"></i> Location</th>
                        <th><i class="fas fa-users"></i> Capacity</th>
                        <th><i class="fas fa-clock"></i> Hours</th>
                        <th><i class="fas fa-toggle-on"></i> Status</th>
                        <th><i class="fas fa-cog"></i> Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($facilities as $facility)
                    <tr>
                        <td><strong>{{ $facility->name }}</strong></td>
                        <td>{{ $facility->location }}</td>
                        <td>{{ $facility->capacity }} people</td>
                        <td>{{ $facility->available_hours }} hours</td>
                        <td>
                            @if($facility->status === 'active')
                                <span class="status-badge-admin status-active">
                                    <i class="fas fa-check-circle"></i> Active
                                </span>
                            @else
                                <span class="status-badge-admin status-inactive">
                                    <i class="fas fa-times-circle"></i> Inactive
                                </span>
                            @endif
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('facilities.edit', $facility) }}" class="btn-edit">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                @if(!$facility->reservations()->exists())
                                <form action="{{ route('facilities.destroy', $facility) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete" onclick="return confirm('Are you sure you want to delete this facility? This action cannot be undone.')">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                                @else
                                <button class="btn-disabled" disabled title="Cannot delete facility with reservations">
                                    <i class="fas fa-lock"></i> Delete
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="empty-state">
            <i class="fas fa-building"></i>
            <p>No facilities yet.</p>
            <a href="{{ route('facilities.create') }}" class="btn-add-facility">
                <i class="fas fa-plus-circle"></i> Create Your First Facility
            </a>
        </div>
        @endif
    </div>

    <!-- All Reservations Section -->
    <div class="section-card">
        <div class="section-header">
            <h3><i class="fas fa-list-alt"></i> All Reservations</h3>
            <span class="count-badge">{{ $allReservations->count() }} total</span>
        </div>
        
        @if($allReservations->count() > 0)
        <div class="table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th><i class="fas fa-building"></i> Facility</th>
                        <th><i class="fas fa-user"></i> Guest Name</th>
                        <th><i class="fas fa-phone"></i> Contact</th>
                        <th><i class="fas fa-align-left"></i> Description</th>
                        <th><i class="fas fa-info-circle"></i> Status</th>
                        <th><i class="fas fa-calendar"></i> Submitted</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($allReservations as $reservation)
                    <tr>
                        <td><strong>{{ $reservation->facility->name }}</strong></td>
                        <td>{{ $reservation->guest_name }}</td>
                        <td>{{ $reservation->guest_contact }}</td>
                        <td>{{ Str::limit($reservation->description, 40) }}</td>
                        <td>
                            @if($reservation->status === 'pending')
                                <span class="status-badge-admin status-pending">
                                    <i class="fas fa-clock"></i> Pending
                                </span>
                            @elseif($reservation->status === 'approved')
                                <span class="status-badge-admin status-approved">
                                    <i class="fas fa-check-circle"></i> Approved
                                </span>
                            @elseif($reservation->status === 'rejected')
                                <span class="status-badge-admin status-rejected">
                                    <i class="fas fa-times-circle"></i> Rejected
                                </span>
                            @else
                                <span class="status-badge-admin status-cancelled">
                                    <i class="fas fa-ban"></i> Cancelled
                                </span>
                            @endif
                        </td>
                        <td>{{ $reservation->created_at->format('M d, Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <p>No reservations yet.</p>
        </div>
        @endif
    </div>
</div>

<style>
    :root {
        --hcc-blue: #1a3a52;
        --hcc-blue-dark: #0f2432;
        --hcc-blue-light: #2d5a7b;
        --hcc-gold: #d4af37;
        --hcc-gold-dark: #b8941f;
        --hcc-success: #10b981;
        --hcc-warning: #f59e0b;
        --hcc-danger: #ef4444;
    }

    .admin-dashboard-container {
        padding: 40px 20px;
        max-width: 1600px;
        margin: 0 auto;
    }

    .dashboard-header {
        background: linear-gradient(135deg, var(--hcc-blue) 0%, var(--hcc-blue-light) 100%);
        border-radius: 16px;
        padding: 40px;
        margin-bottom: 40px;
        box-shadow: 0 8px 24px rgba(26, 58, 82, 0.3);
        border-bottom: 4px solid var(--hcc-gold);
    }

    .header-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }

    .dashboard-header h2 {
        color: white;
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .dashboard-header .subtitle {
        color: var(--hcc-gold);
        font-size: 1.1rem;
        opacity: 0.95;
    }

    .btn-add-facility {
        background: linear-gradient(135deg, var(--hcc-blue) 0%, var(--hcc-blue-light) 100%);
        color: white;
        padding: 6px 12px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.8rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(26, 58, 82, 0.25);
        white-space: nowrap;
    }

    .btn-add-facility:hover {
        background: linear-gradient(135deg, var(--hcc-blue-dark) 0%, var(--hcc-blue) 100%);
        transform: translateY(-1px);
        box-shadow: 0 3px 10px rgba(26, 58, 82, 0.35);
        color: white;
    }

    .alert-custom {
        padding: 16px 24px;
        border-radius: 12px;
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        gap: 12px;
        font-weight: 500;
        animation: slideDown 0.5s ease;
    }

    .alert-success {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        border-left: 4px solid #047857;
    }

    .alert-error {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
        border-left: 4px solid #b91c1c;
    }

    /* Statistics Cards */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 24px;
        margin-bottom: 40px;
    }

    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 28px;
        display: flex;
        align-items: center;
        gap: 20px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        border: 2px solid transparent;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--hcc-blue);
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
    }

    .stat-pending::before { background: var(--hcc-warning); }
    .stat-approved::before { background: var(--hcc-success); }
    .stat-facilities::before { background: var(--hcc-blue); }
    .stat-all::before { background: var(--hcc-gold); }

    .stat-icon {
        width: 70px;
        height: 70px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        color: white;
        flex-shrink: 0;
    }

    .stat-pending .stat-icon { background: linear-gradient(135deg, var(--hcc-warning) 0%, #ea580c 100%); }
    .stat-approved .stat-icon { background: linear-gradient(135deg, var(--hcc-success) 0%, #059669 100%); }
    .stat-facilities .stat-icon { background: linear-gradient(135deg, var(--hcc-blue) 0%, var(--hcc-blue-light) 100%); }
    .stat-all .stat-icon { background: linear-gradient(135deg, var(--hcc-gold) 0%, var(--hcc-gold-dark) 100%); }

    .stat-details h3 {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--hcc-blue);
        margin: 0;
        line-height: 1;
    }

    .stat-details p {
        font-size: 0.95rem;
        color: #64748b;
        margin: 8px 0 0 0;
    }

    /* Section Cards */
    .section-card {
        background: white;
        border-radius: 16px;
        padding: 40px;
        margin-bottom: 40px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        border: 1px solid rgba(26, 58, 82, 0.1);
    }

    .urgent-section {
        border-left: 4px solid var(--hcc-warning);
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px solid var(--hcc-gold);
        flex-wrap: wrap;
        gap: 16px;
    }

    .section-header h3 {
        color: var(--hcc-blue);
        font-size: 1.6rem;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .section-header h3 i {
        color: var(--hcc-gold);
    }

    .count-badge {
        background: rgba(26, 58, 82, 0.1);
        color: var(--hcc-blue);
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 600;
    }

    .count-success {
        background: rgba(16, 185, 129, 0.1);
        color: var(--hcc-success);
    }

    .btn-add-small {
        background: linear-gradient(135deg, var(--hcc-blue) 0%, var(--hcc-blue-light) 100%);
        color: white;
        padding: 8px 16px;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.3s ease;
        font-size: 0.85rem;
        white-space: nowrap;
    }

    .btn-add-small:hover {
        background: linear-gradient(135deg, var(--hcc-blue-dark) 0%, var(--hcc-blue) 100%);
        transform: translateY(-2px);
        color: white;
    }

    /* Tables */
    .table-container {
        overflow-x: auto;
        border-radius: 12px;
        border: 1px solid rgba(26, 58, 82, 0.1);
    }

    .admin-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
    }

    .admin-table thead {
        background: linear-gradient(135deg, var(--hcc-blue) 0%, var(--hcc-blue-light) 100%);
        color: white;
    }

    .admin-table th {
        padding: 16px 20px;
        text-align: left;
        font-weight: 600;
        font-size: 0.9rem;
        white-space: nowrap;
    }

    .admin-table th i {
        margin-right: 6px;
        color: var(--hcc-gold);
    }

    .admin-table tbody tr {
        border-bottom: 1px solid #e5e7eb;
        transition: background-color 0.2s ease;
    }

    .admin-table tbody tr:hover {
        background-color: rgba(26, 58, 82, 0.03);
    }

    .admin-table td {
        padding: 16px 20px;
        color: #374151;
        font-size: 0.95rem;
    }

    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }

    .btn-approve, .btn-reject, .btn-edit, .btn-delete, .btn-disabled {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        text-decoration: none;
        white-space: nowrap;
        line-height: 1.4;
    }

    .btn-approve {
        background: linear-gradient(135deg, var(--hcc-success) 0%, #059669 100%);
        color: white;
    }

    .btn-approve:hover {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);
    }

    .btn-reject {
        background: linear-gradient(135deg, var(--hcc-danger) 0%, #dc2626 100%);
        color: white;
    }

    .btn-reject:hover {
        background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);
    }

    .btn-edit {
        background: linear-gradient(135deg, var(--hcc-blue) 0%, var(--hcc-blue-light) 100%);
        color: white;
    }

    .btn-edit:hover {
        background: linear-gradient(135deg, var(--hcc-blue-dark) 0%, var(--hcc-blue) 100%);
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(26, 58, 82, 0.3);
        color: white;
    }

    .btn-delete {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
    }

    .btn-delete:hover {
        background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);
    }

    .btn-disabled {
        background: #e5e7eb;
        color: #9ca3af;
        cursor: not-allowed;
        opacity: 0.6;
    }

    /* Status Badges */
    .status-badge-admin {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-pending {
        background: #fef3c7;
        color: #92400e;
    }

    .status-approved {
        background: #d1fae5;
        color: #065f46;
    }

    .status-rejected {
        background: #fee2e2;
        color: #991b1b;
    }

    .status-cancelled {
        background: #e5e7eb;
        color: #374151;
    }

    .status-active {
        background: #d1fae5;
        color: #065f46;
    }

    .status-inactive {
        background: #fee2e2;
        color: #991b1b;
    }

    .date-badge-admin {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        background: rgba(212, 175, 55, 0.15);
        color: var(--hcc-blue);
        border-radius: 8px;
        font-size: 0.9rem;
        font-weight: 500;
    }

    /* Custom Modal Styles */
    .custom-modal .modal-header-custom {
        background: linear-gradient(135deg, var(--hcc-blue) 0%, var(--hcc-blue-light) 100%);
        color: white;
        padding: 24px 32px;
        border-radius: 12px 12px 0 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-header-custom h5 {
        margin: 0;
        font-size: 1.3rem;
        font-weight: 600;
        color: white;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .modal-header-custom i {
        color: var(--hcc-gold);
    }

    .btn-close-custom {
        background: rgba(255, 255, 255, 0.2);
        border: none;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
    }

    .btn-close-custom::before,
    .btn-close-custom::after {
        content: '';
        position: absolute;
        width: 16px;
        height: 2px;
        background: white;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%) rotate(45deg);
    }

    .btn-close-custom::after {
        transform: translate(-50%, -50%) rotate(-45deg);
    }

    .btn-close-custom:hover {
        background: rgba(255, 255, 255, 0.3);
    }

    .modal-body-custom {
        padding: 32px;
    }

    .info-box {
        background: rgba(26, 58, 82, 0.04);
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 24px;
        border-left: 4px solid var(--hcc-gold);
    }

    .info-box p {
        margin: 8px 0;
        color: var(--hcc-blue);
        font-size: 0.95rem;
    }

    .form-group-custom {
        margin-bottom: 20px;
    }

    .form-group-custom label {
        display: block;
        margin-bottom: 8px;
        color: var(--hcc-blue);
        font-weight: 600;
        font-size: 0.95rem;
    }

    .form-group-custom label i {
        color: var(--hcc-gold);
        margin-right: 6px;
    }

    .form-control-custom {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
    }

    .form-control-custom:focus {
        outline: none;
        border-color: var(--hcc-blue);
        box-shadow: 0 0 0 3px rgba(26, 58, 82, 0.1);
    }

    .form-group-custom small {
        display: block;
        margin-top: 6px;
        color: #64748b;
        font-size: 0.85rem;
    }

    .modal-footer-custom {
        padding: 24px 32px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        display: flex;
        gap: 12px;
        justify-content: flex-end;
        border-radius: 0 0 12px 12px;
    }

    .btn-modal-cancel, .btn-modal-confirm {
        padding: 10px 24px;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
    }

    .btn-modal-cancel {
        background: #e2e8f0;
        color: var(--hcc-blue);
    }

    .btn-modal-cancel:hover {
        background: #cbd5e1;
        transform: translateY(-1px);
    }

    .btn-modal-confirm {
        background: linear-gradient(135deg, var(--hcc-success) 0%, #059669 100%);
        color: white;
    }

    .btn-modal-confirm:hover {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #64748b;
    }

    .empty-state i {
        font-size: 64px;
        color: var(--hcc-gold);
        margin-bottom: 20px;
        opacity: 0.6;
    }

    .empty-state p {
        font-size: 1.1rem;
        margin-bottom: 20px;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 768px) {
        .admin-dashboard-container {
            padding: 20px 10px;
        }

        .dashboard-header {
            padding: 24px;
        }

        .dashboard-header h2 {
            font-size: 1.8rem;
        }

        .header-content {
            flex-direction: column;
            align-items: flex-start;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        .section-card {
            padding: 24px;
        }

        .admin-table {
            font-size: 0.85rem;
        }

        .admin-table th,
        .admin-table td {
            padding: 12px;
        }
    }
</style>
@endsection
