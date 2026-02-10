

<?php $__env->startSection('content'); ?>
<div class="dashboard-container">
    <div class="dashboard-header">
        <h2><i class="fas fa-tachometer-alt"></i> User Dashboard</h2>
        <p class="subtitle">Welcome back, <?php echo e(auth()->user()->name); ?>!</p>
    </div>

    <?php if(session('success')): ?>
        <div class="alert-custom alert-success">
            <i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>
    
    <?php if(session('error')): ?>
        <div class="alert-custom alert-error">
            <i class="fas fa-exclamation-circle"></i> <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>

    <!-- Available Facilities Section -->
    <div class="section-card">
        <div class="section-header">
            <h3><i class="fas fa-building"></i> Available Facilities</h3>
            <p>Reserve facilities that are currently available</p>
        </div>
        
        <div class="facility-grid">
            <?php $__empty_1 = true; $__currentLoopData = $facilities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $facility): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="facility-card">
                <div class="facility-icon">
                    <i class="fas fa-door-open"></i>
                </div>
                <h5><?php echo e($facility->name); ?></h5>
                <p class="facility-description"><?php echo e($facility->description); ?></p>
                <div class="facility-details">
                    <div class="detail-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span><?php echo e($facility->location); ?></span>
                    </div>
                    <div class="detail-item">
                        <i class="fas fa-users"></i>
                        <span><?php echo e($facility->capacity); ?> people</span>
                    </div>
                    <div class="detail-item">
                        <i class="fas fa-clock"></i>
                        <span><?php echo e($facility->available_hours); ?> hours</span>
                    </div>
                </div>
                <a href="<?php echo e(route('reservations.create', ['facility' => $facility->id])); ?>" class="btn-reserve">
                    <i class="fas fa-calendar-check"></i> Reserve Now
                </a>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="empty-state">
                <i class="fas fa-info-circle"></i>
                <p>No facilities available at the moment. All facilities are currently reserved.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- My Reservations Section -->
    <div class="section-card">
        <div class="section-header">
            <h3><i class="fas fa-calendar-alt"></i> My Reservations</h3>
            <p>Track your reservation requests and their status</p>
        </div>
        
        <?php if($reservations->count() > 0): ?>
        <div class="table-container">
            <table class="reservations-table">
                <thead>
                    <tr>
                        <th><i class="fas fa-building"></i> Facility</th>
                        <th><i class="fas fa-align-left"></i> Description</th>
                        <th><i class="fas fa-info-circle"></i> Status</th>
                        <th><i class="fas fa-calendar"></i> Submitted</th>
                        <th><i class="fas fa-calendar-check"></i> Available Date</th>
                        <th><i class="fas fa-cog"></i> Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $reservations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reservation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><strong><?php echo e($reservation->facility->name); ?></strong></td>
                        <td><?php echo e(Str::limit($reservation->description, 50)); ?></td>
                        <td>
                            <?php if($reservation->status === 'pending'): ?>
                                <span class="status-badge status-pending">
                                    <i class="fas fa-clock"></i> Pending
                                </span>
                            <?php elseif($reservation->status === 'approved'): ?>
                                <span class="status-badge status-approved">
                                    <i class="fas fa-check-circle"></i> Approved
                                </span>
                            <?php elseif($reservation->status === 'rejected'): ?>
                                <span class="status-badge status-rejected">
                                    <i class="fas fa-times-circle"></i> Rejected
                                </span>
                            <?php else: ?>
                                <span class="status-badge status-cancelled">
                                    <i class="fas fa-ban"></i> Cancelled
                                </span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo e($reservation->created_at->format('M d, Y')); ?></td>
                        <td>
                            <?php if($reservation->status === 'approved' && $reservation->available_date): ?>
                                <span class="date-badge">
                                    <i class="fas fa-calendar-day"></i> <?php echo e($reservation->available_date->format('M d, Y')); ?>

                                </span>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($reservation->status === 'pending'): ?>
                            <form action="<?php echo e(route('reservations.destroy', $reservation)); ?>" method="POST" style="display:inline;">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn-cancel" onclick="return confirm('Are you sure you want to cancel this reservation?')">
                                    <i class="fas fa-times"></i> Cancel
                                </button>
                            </form>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-calendar-times"></i>
            <p>You haven't made any reservations yet.</p>
            <a href="#available-facilities" class="btn-reserve">Browse Facilities</a>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
    :root {
        --hcc-blue: #1a3a52;
        --hcc-blue-dark: #0f2432;
        --hcc-blue-light: #2d5a7b;
        --hcc-gold: #d4af37;
        --hcc-gold-dark: #b8941f;
    }

    .dashboard-container {
        padding: 40px 20px;
        max-width: 1400px;
        margin: 0 auto;
    }

    .dashboard-header {
        text-align: center;
        margin-bottom: 50px;
        padding: 40px 20px;
        background: linear-gradient(135deg, var(--hcc-blue) 0%, var(--hcc-blue-light) 100%);
        border-radius: 16px;
        color: white;
        box-shadow: 0 8px 24px rgba(26, 58, 82, 0.3);
    }

    .dashboard-header h2 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 10px;
        color: white;
    }

    .dashboard-header .subtitle {
        font-size: 1.1rem;
        opacity: 0.95;
        color: var(--hcc-gold);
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

    .section-card {
        background: white;
        border-radius: 16px;
        padding: 40px;
        margin-bottom: 40px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        border: 1px solid rgba(26, 58, 82, 0.1);
    }

    .section-header {
        margin-bottom: 35px;
        padding-bottom: 20px;
        border-bottom: 2px solid var(--hcc-gold);
    }

    .section-header h3 {
        color: var(--hcc-blue);
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .section-header p {
        color: #6b7280;
        font-size: 1rem;
        margin: 0;
    }

    .facility-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 28px;
    }

    .facility-card {
        background: linear-gradient(135deg, #ffffff 0%, #f9fafb 100%);
        border: 2px solid rgba(26, 58, 82, 0.1);
        border-radius: 16px;
        padding: 28px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .facility-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--hcc-blue) 0%, var(--hcc-gold) 100%);
        transform: scaleX(0);
        transition: transform 0.3s ease;
    }

    .facility-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 32px rgba(26, 58, 82, 0.2);
        border-color: var(--hcc-blue);
    }

    .facility-card:hover::before {
        transform: scaleX(1);
    }

    .facility-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, var(--hcc-blue) 0%, var(--hcc-blue-light) 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        box-shadow: 0 4px 12px rgba(26, 58, 82, 0.3);
    }

    .facility-icon i {
        color: var(--hcc-gold);
        font-size: 28px;
    }

    .facility-card h5 {
        color: var(--hcc-blue);
        font-size: 1.4rem;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .facility-description {
        color: #4b5563;
        font-size: 0.95rem;
        margin-bottom: 20px;
        line-height: 1.6;
    }

    .facility-details {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-bottom: 24px;
        padding: 16px;
        background: rgba(26, 58, 82, 0.04);
        border-radius: 10px;
    }

    .detail-item {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #374151;
        font-size: 0.95rem;
    }

    .detail-item i {
        color: var(--hcc-gold);
        width: 20px;
        font-size: 16px;
    }

    .btn-reserve {
        display: block;
        width: 100%;
        padding: 10px 20px;
        background: linear-gradient(135deg, var(--hcc-blue) 0%, var(--hcc-blue-light) 100%);
        color: white;
        text-align: center;
        text-decoration: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        box-shadow: 0 2px 8px rgba(26, 58, 82, 0.25);
        white-space: nowrap;
    }

    .btn-reserve:hover {
        background: linear-gradient(135deg, var(--hcc-blue-dark) 0%, var(--hcc-blue) 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(26, 58, 82, 0.35);
        color: white;
    }

    .btn-reserve i {
        margin-right: 6px;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #6b7280;
        grid-column: 1 / -1;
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

    .table-container {
        overflow-x: auto;
        border-radius: 12px;
        border: 1px solid rgba(26, 58, 82, 0.1);
    }

    .reservations-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
    }

    .reservations-table thead {
        background: linear-gradient(135deg, var(--hcc-blue) 0%, var(--hcc-blue-light) 100%);
        color: white;
    }

    .reservations-table th {
        padding: 16px 20px;
        text-align: left;
        font-weight: 600;
        font-size: 0.95rem;
        white-space: nowrap;
    }

    .reservations-table th i {
        margin-right: 6px;
        color: var(--hcc-gold);
    }

    .reservations-table tbody tr {
        border-bottom: 1px solid #e5e7eb;
        transition: background-color 0.2s ease;
    }

    .reservations-table tbody tr:hover {
        background-color: rgba(26, 58, 82, 0.03);
    }

    .reservations-table td {
        padding: 16px 20px;
        color: #374151;
        font-size: 0.95rem;
    }

    .status-badge {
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

    .date-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        background: rgba(212, 175, 55, 0.15);
        color: var(--hcc-blue);
        border-radius: 6px;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .btn-cancel {
        padding: 6px 12px;
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        white-space: nowrap;
    }

    .btn-cancel:hover {
        background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);
    }

    .text-muted {
        color: #9ca3af;
        font-style: italic;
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
        .dashboard-header h2 {
            font-size: 1.8rem;
        }
        
        .section-card {
            padding: 24px;
        }
        
        .facility-grid {
            grid-template-columns: 1fr;
        }
        
        .table-container {
            font-size: 0.85rem;
        }
        
        .reservations-table th,
        .reservations-table td {
            padding: 12px;
        }
    }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\my-project\resources\views/dashboards/user.blade.php ENDPATH**/ ?>