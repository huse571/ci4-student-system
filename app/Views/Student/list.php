<!DOCTYPE html>
<html>
<head>
    <title>Students</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h2>Student List</h2>
    <form method="get" class="mb-3">
        <input type="text" name="search" placeholder="Search" class="form-control">
    </form>
    <a href="/student/create" class="btn btn-primary mb-3">Add Student</a>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $s): ?>
            <tr>
                <td><?= esc($s['name']) ?></td>
                <td><?= esc($s['email']) ?></td>
                <td><?= esc($s['course']) ?></td>
                <td>
                    <a href="/student/edit/<?= $s['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="/student/delete/<?= $s['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?= $pager->links() ?>
</body>
</html>