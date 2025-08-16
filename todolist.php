<?php
/**
 * Aplikasi Daftar Tugas (To-Do List)
 *
 * Skrip ini mengelola dan menampilkan daftar tugas.
 * Data disimpan dalam sesi PHP agar tetap ada antar request.
 * Tampilan menggunakan Bootstrap 5.
 * Tabel disempurnakan dengan plugin jQuery DataTables.
 */

// Memulai sesi untuk menyimpan data tugas.
session_start();

// 1. DATA: Initial array tugas di dalam sesi jika belum ada.
if (!isset($_SESSION['tasks'])) {
    $_SESSION['tasks'] = [
        ["id" => 1, "title" => "Belajar PHP Dasar", "status" => "Selesai"],
        ["id" => 2, "title" => "Membuat Aplikasi To-Do List", "status" => "Belum Selesai"],
        ["id" => 3, "title" => "Styling dengan Bootstrap", "status" => "Selesai"],
        ["id" => 4, "title" => "Implementasi DataTables", "status" => "Belum Selesai"],
    ];
}

// Initial variabel untuk mode edit
$editMode = false;
$taskToEdit = ['id' => '', 'title' => ''];

// --- PENANGAN AKSI ---

// Handle toggle status saat checkbox diklik.
if (isset($_GET['action']) && $_GET['action'] === 'toggle' && isset($_GET['id'])) {
    $toggleId = (int)$_GET['id'];
    foreach ($_SESSION['tasks'] as $key => $task) {
        if ($task['id'] === $toggleId) {
            $_SESSION['tasks'][$key]['status'] = ($task['status'] === 'Selesai') ? 'Belum Selesai' : 'Selesai';
            break;
        }
    }
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit;
}

// Handle penghapusan tugas.
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $deleteId = (int)$_GET['id'];
    $_SESSION['tasks'] = array_filter($_SESSION['tasks'], function($task) use ($deleteId) {
        return $task['id'] !== $deleteId;
    });
    // Mengindeks ulang array untuk mencegah masalah
    $_SESSION['tasks'] = array_values($_SESSION['tasks']);
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit;
}

// Handle saat masuk mode edit.
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $editId = (int)$_GET['id'];
    $editMode = true;
    $taskKey = array_search($editId, array_column($_SESSION['tasks'], 'id'));
    if ($taskKey !== false) {
        $taskToEdit = $_SESSION['tasks'][$taskKey];
    }
}

// Handle request POST untuk menambah atau memperbarui tugas.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle pembaruan tugas.
    if (isset($_POST['taskId']) && !empty($_POST['taskId'])) {
        $updateId = (int)$_POST['taskId'];
        $updatedTitle = htmlspecialchars($_POST['taskTitle']);
        foreach ($_SESSION['tasks'] as $key => $task) {
            if ($task['id'] === $updateId) {
                $_SESSION['tasks'][$key]['title'] = $updatedTitle;
                break;
            }
        }
    } 
    // Handle penambahan tugas baru.
    elseif (!empty($_POST['taskTitle'])) {
        $newTaskTitle = htmlspecialchars($_POST['taskTitle']);
        $lastId = empty($_SESSION['tasks']) ? 0 : max(array_column($_SESSION['tasks'], 'id'));
        $newTask = ["id" => $lastId + 1, "title" => $newTaskTitle, "status" => "Belum Selesai"];
        $_SESSION['tasks'][] = $newTask;
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}


/**
 * FUNGSI: Menampilkan tugas sebagai baris tabel HTML.
 *
 * @param array $tasks Daftar tugas yang akan ditampilkan.
 * @return void
 */
function tampilkanDaftar(array $tasks): void
{
    foreach ($tasks as $task) {
        $id = htmlspecialchars($task['id']);
        $title = htmlspecialchars($task['title']);
        $status = htmlspecialchars($task['status']);
        $isChecked = ($status == 'Selesai') ? 'checked' : '';
        $statusBadge = ($status == 'Selesai')
            ? "<span class='badge bg-success ms-2'>Selesai</span>"
            : "<span class='badge bg-warning text-dark ms-2'>Belum Selesai</span>";

        $statusCellContent = "<div class='form-check d-flex justify-content-center align-items-center'>
                               <input class='form-check-input' type='checkbox' style='transform: scale(1.5);' onchange=\"window.location.href='?action=toggle&id={$id}'\" {$isChecked}>
                               {$statusBadge}
                           </div>";
        
        $rowClass = ($status == 'Selesai') ? 'table-success text-muted' : '';

        // Tombol aksi
        $actionButtons = "<div class='d-flex justify-content-center'>
                              <a href='?action=edit&id={$id}' class='btn btn-sm btn-outline-primary me-2'>Edit</a>
                              <a href='?action=delete&id={$id}' class='btn btn-sm btn-outline-danger' onclick=\"return confirm('Apakah Anda yakin ingin menghapus tugas ini?');\">Hapus</a>
                          </div>";

        echo "<tr class='{$rowClass}'>
                <td class='text-center align-middle'>{$id}</td>
                <td class='align-middle'>{$title}</td>
                <td class='align-middle'>{$statusCellContent}</td>
                <td class='align-middle'>{$actionButtons}</td>
              </tr>";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP To-Do List with Bootstrap and DataTables</title>

    <!-- Bootstrap 5 CSS -->
    <link href="/assets/css/bootstrap.min.css" rel="stylesheet" xintegrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- DataTables Bootstrap 5 CSS -->
    <link href="/assets/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <!-- Custom Styles -->
    <style>
        body { background-color: #f8f9fa; font-family: 'Inter', sans-serif; }
        .container { margin-top: 50px; }
        .card { border-radius: 1rem; box-shadow: 0 6px 12px rgba(0,0,0,0.1); border: none; }
        .card-header { background: linear-gradient(45deg, #0d6efd, #6f42c1); color: white; border-top-left-radius: 1rem; border-top-right-radius: 1rem; padding: 1.5rem; }
        .card-body { padding: 2rem; }
        #taskTable_wrapper { padding-top: 1rem; }
        tr.table-success td:nth-child(2) { text-decoration: line-through; }
    </style>
</head>
<body>

    <div class="container">
        <div class="card">
            <div class="card-header">
                <h1 class="text-center mb-0 h2">Daftar Tugas</h1>
            </div>
            <div class="card-body">
                <!-- Form Tambah/Edit Tugas -->
                <div class="mb-4 p-4 bg-light rounded-3">
                    <h4 class="mb-3"><?php echo $editMode ? 'Edit Tugas' : 'Tambah Tugas'; ?></h4>
                    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
                        <?php if ($editMode): ?>
                            <input type="hidden" name="taskId" value="<?php echo htmlspecialchars($taskToEdit['id']); ?>">
                        <?php endif; ?>
                        <div class="row g-3 align-items-center">
                            <div class="col-md-9">
                                <label for="taskTitle" class="visually-hidden">Judul Tugas</label>
                                <input type="text" class="form-control form-control-lg" id="taskTitle" name="taskTitle" placeholder="Masukan tugas baru..." value="<?php echo htmlspecialchars($taskToEdit['title']); ?>" required>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-lg w-100 <?php echo $editMode ? 'btn-success' : 'btn-primary'; ?>">
                                    <?php echo $editMode ? 'Update' : 'Tambah'; ?>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <hr class="my-4">

                <!-- Tabel Tugas -->
                <div class="table-responsive">
                    <table id="taskTable" class="table table-striped table-bordered" style="width:100%">
                        <thead class="table-dark">
                            <tr>
                                <th class="text-center">ID</th>
                                <th>Tugas</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            tampilkanDaftar($_SESSION['tasks']);
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Library JavaScript yang Diperlukan -->
    <script type="text/javascript" src="/assets/js/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script type="text/javascript" src="/assets/js/bootstrap.bundle.min.js" xintegrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script type="text/javascript" src="/assets/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="/assets/js/dataTables.bootstrap5.min.js"></script>

    <!-- Initial DataTables -->
    <script>
    $(document).ready(function() {
        $('#taskTable').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true,
            "order": [[ 0, "asc" ]],
            // Nonaktifkan pengurutan pada kolom terakhir (Aksi)
            "columnDefs": [
                { "orderable": false, "targets": 3 }
            ]
        });
    });
    </script>

</body>
</html>
