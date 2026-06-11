<?php
require_once '../config.php';
requireLogin();
$user = getCurrentUser();
?>
<?php include 'header.php'; ?>
    <div class="app-content pt-3 p-md-3 p-lg-4">
        <div class="container-xl">
            <div class="page-header">
                <div class="left">
                    <h1 class="app-page-title">Admin Dashboard</h1>
                    <p>Manage students, registrations, and system settings</p>
                </div>
                <div class="actions">
                    <a href="../public/register.php" target="_blank" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i> New Registration
                    </a>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row g-4 mb-4" id="statsGrid">
                <div class="col-6 col-lg-3">
                    <div class="app-card app-card-stat shadow-sm h-100">
                        <div class="app-card-body p-3 p-lg-4">
                            <h4 class="stats-type mb-1">Total Students</h4>
                            <div class="stats-figure" id="totalStudents">0</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="app-card app-card-stat shadow-sm h-100">
                        <div class="app-card-body p-3 p-lg-4">
                            <h4 class="stats-type mb-1">Active</h4>
                            <div class="stats-figure" id="activeStudents">0</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="app-card app-card-stat shadow-sm h-100">
                        <div class="app-card-body p-3 p-lg-4">
                            <h4 class="stats-type mb-1">Pending</h4>
                            <div class="stats-figure" id="pendingStudents">0</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="app-card app-card-stat shadow-sm h-100">
                        <div class="app-card-body p-3 p-lg-4">
                            <h4 class="stats-type mb-1">Programs</h4>
                            <div class="stats-figure" id="programsCount">0</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Students Table -->
            <div class="app-card shadow-sm mb-4">
                <div class="app-card-header p-3">
                    <h4 class="app-card-title">All Students</h4>
                </div>
                <div class="app-card-body p-4">
                    <table id="studentsTable" class="table table-hover" style="width:100%">
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>Student #</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Program</th>
                            <th>Mode</th>
                            <th>Status</th>
                            <th>Registered</th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
<?php include 'footer.php'; ?>