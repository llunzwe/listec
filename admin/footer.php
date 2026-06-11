<footer class="app-footer">
    <div class="container text-center py-3">
        <small class="copyright">Designed with <span class="sr-only">love</span><i class="fas fa-heart" style="color: #fb866a;"></i> by <a class="app-link" href="http://themes.3rdwavemedia.com" target="_blank">Xiaoying Riley</a> for developers</small>
    </div>
</footer>
</div><!--//app-wrapper-->

<!-- jQuery (Required for DataTables) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<?php
// Absolute admin base URL — safe from any subdirectory
$_adminBase = str_replace($_SERVER['DOCUMENT_ROOT'], '', __DIR__);
?>
<!-- Bootstrap 5 JS -->
<script src="<?php echo $_adminBase; ?>/assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

<!-- Portal App JS -->
<script src="<?php echo $_adminBase; ?>/assets/js/app.js"></script>

<script>
$(document).ready(function () {

    // ── Sidepanel toggle ─────────────────────────────────────────────────────
    $('#sidepanel-toggler').on('click', function (e) {
        e.preventDefault();
        $('#app-sidepanel').toggleClass('sidepanel-visible');
    });
    $('#sidepanel-close').on('click', function (e) {
        e.preventDefault();
        $('#app-sidepanel').removeClass('sidepanel-visible');
    });
    $('#sidepanel-drop').on('click', function () {
        $('#app-sidepanel').removeClass('sidepanel-visible');
    });

    // ── Dashboard stats cards ────────────────────────────────────────────────
    if ($('#totalStudents').length) {
        $.getJSON('api/students_datatable.php?stats=1', function (data) {
            if (data && !data.error) {
                $('#totalStudents').text(data.total   ?? 0);
                $('#activeStudents').text(data.active  ?? 0);
                $('#pendingStudents').text(data.pending ?? 0);
                $('#programsCount').text(data.programs ?? 0);
            }
        }).fail(function (xhr) {
            console.warn('Stats load failed:', xhr.status, xhr.responseText);
        });
    }

    // ── Students DataTable ───────────────────────────────────────────────────
    if ($('#studentsTable').length) {
        $('#studentsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: 'api/students_datatable.php',
                type: 'POST',
                error: function (xhr) {
                    if (xhr.status === 401) {
                        window.location.href = 'login.php';
                    } else {
                        console.error('DataTable Error:', xhr.status, xhr.responseText);
                        alert('Error loading student data. Check console for details.');
                    }
                }
            },
            columns: [
                { data: 'id' },
                { data: 'student_number' },
                { data: 'full_name' },
                { data: 'email' },
                { data: 'phone' },
                { data: 'program_name' },
                { data: 'study_mode' },
                { data: 'status' },
                { data: 'registered_date' },
                { data: 'actions', orderable: false, searchable: false }
            ],
            responsive: true,
            pageLength: 25,
            order: [[0, 'desc']],
            language: {
                processing: '<i class="fas fa-spinner fa-spin"></i> Loading...',
                emptyTable: 'No students found.'
            }
        });
    }

    // ── Auto-dismiss flash messages ──────────────────────────────────────────
    setTimeout(function () {
        $('.flash-message').fadeOut('slow');
    }, 4000);

});
</script>
</body>
</html>
