
<?php
session_start();

// 1. DỮ LIỆU YÊU CẦU MƯỢN SÁCH
if (!isset($_SESSION['requests'])) {
    $_SESSION['requests'] = array(
        array('id'=>1, 'book'=>'Algorithms & Programming', 'reader'=>'Trần Minh Khoa', 'time'=>'09:15', 'status'=>'Pending'),
        array('id'=>2, 'book'=>'Macroeconomics', 'reader'=>'Nguyễn Thị Lan', 'time'=>'10:30', 'status'=>'Pending'),
        array('id'=>3, 'book'=>'Dumb Luck', 'reader'=>'Lê Hoàng Nam', 'time'=>'11:00', 'status'=>'Pending')
    );
}

// 2. XỬ LÝ DUYỆT / TỪ CHỐI
if (isset($_POST['approve']) || isset($_POST['decline'])) {
    $id = $_POST['request_id'];

    foreach ($_SESSION['requests'] as $key => $request) {
        if ($request['id'] == $id) {
            $_SESSION['requests'][$key]['status'] =
                isset($_POST['approve']) ? 'Approved' : 'Declined';
        }
    }
}

// 3. ĐẾM YÊU CẦU ĐANG CHỜ
$pending = 0;
foreach ($_SESSION['requests'] as $request) {
    if ($request['status'] == 'Pending') $pending++;
}

// 4. DỮ LIỆU SÁCH SẮP ĐẾN HẠN / QUÁ HẠN
$loans = array(
    array('book'=>'Clean Code', 'reader'=>'Nguyễn Văn An', 'due'=>'30/12/2026', 'status'=>'Overdue'),
    array('book'=>'Database Systems', 'reader'=>'Trần Thị Hoa', 'due'=>'31/12/2026', 'status'=>'Due Soon')
);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <!-- LIÊN KẾT CSS -->
    <link rel="stylesheet" href="style.css">

    <!-- THƯ VIỆN ICON -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="admin-container">

    <!-- 5. SIDEBAR - THANH MENU -->
    <aside class="sidebar">
        <h2>Wisdom Library</h2>
        <a href="index.php">Dashboard</a>
        <a href="Book/index.php">Book Management</a>
        <a href="Member/index.php">Member Management</a>
        <a href="Borrow/index.php">Borrow Management</a>
        <a href="../logout.php">Logout</a>
    </aside>

    <!-- 6. NỘI DUNG CHÍNH -->
    <main class="main-content">

        <!-- HEADER -->
        <header class="header">
            <h1>Dashboard</h1>
            <span>Administrator</span>
        </header>

        <!-- 7. BẢNG ĐIỀU KHIỂN -->
        <section class="dashboard">
            <h2>Overview</h2>

            <!-- 8. CÁC THẺ THỐNG KÊ -->
            <div class="stats-container">
                <div class="stat-card">Total Books <h3>12,480</h3></div>
                <div class="stat-card">Total Members <h3>1,245</h3></div>
                <div class="stat-card">Borrowed Books <h3>320</h3></div>
                <div class="stat-card">Pending Requests <h3><?php echo $pending; ?></h3></div>
            </div>

            <!-- 9. BẢNG YÊU CẦU MƯỢN SÁCH -->
            <div class="content-card">
                <h2>Latest Borrow Requests</h2>

                <table>
                    <tr>
                        <th>Book Name</th>
                        <th>Member</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>

                    <?php foreach ($_SESSION['requests'] as $request) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($request['book']); ?></td>
                        <td><?php echo htmlspecialchars($request['reader']); ?></td>
                        <td><?php echo $request['time']; ?></td>
                        <td><?php echo $request['status']; ?></td>
                        <td>
                            <?php if ($request['status'] == 'Pending') { ?>
                            <form method="POST">
                                <input type="hidden" name="request_id" value="<?php echo $request['id']; ?>">
                                <button name="approve">Approve</button>
                                <button name="decline">Decline</button>
                            </form>
                            <?php } else { ?>
                                Completed
                            <?php } ?>
                        </td>
                    </tr>
                    <?php } ?>
                </table>
            </div>

            <!-- 10. BẢNG SÁCH SẮP ĐẾN HẠN / QUÁ HẠN -->
            <div class="content-card">
                <h2>Due Soon & Overdue Loans</h2>

                <table>
                    <tr>
                        <th>Book Name</th>
                        <th>Member</th>
                        <th>Due Date</th>
                        <th>Status</th>
                    </tr>

                    <?php foreach ($loans as $loan) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($loan['book']); ?></td>
                        <td><?php echo htmlspecialchars($loan['reader']); ?></td>
                        <td><?php echo $loan['due']; ?></td>
                        <td><?php echo $loan['status']; ?></td>
                    </tr>
                    <?php } ?>
                </table>
            </div>

        </section>
    </main>
</div>

</body>
</html>
