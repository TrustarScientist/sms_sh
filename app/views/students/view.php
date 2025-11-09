<h2>Student Detail</h2>
<?php if ($student): ?>
    <table class="table table-bordered">
        <tr><th>ID</th><td><?php echo e($student['id']); ?></td></tr>
        <tr><th>Full Name</th><td><?php echo e($student['full_name']); ?></td></tr>
        <tr><th>Class</th><td><?php echo e($student['class']); ?></td></tr>
        <tr><th>Parent</th><td><?php echo e($student['parent_name']); ?></td></tr>
    </table>
<?php else: ?>
    <p>Student not found.</p>
<?php endif; ?>