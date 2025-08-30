<?php
session_start();

// Check session; if not set, redirect to login
if (!isset($_SESSION['username'])) {
    header('Location: admin.php');
    exit;
}
    include 'config.php';
    $msg_count_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM contacts");
    $msg_count_row = mysqli_fetch_assoc($msg_count_result);
    $msg_count = $msg_count_row['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css">
    <link rel="stylesheet" href="dashboard-style.css">
</head>
<body>
    <div class="container">
        <div class="navigation">
            <div class="close-btn">
                <i class="fas fa-xmark"></i>
            </div>
            <ul>
                <li>
                    <a href="#">
                        <span class="icon"><i class="fas fa-tachometer-alt"></i></span>
                        <span class="title">Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="#">
                        <span class="icon"><i class="fa-solid fa-inbox"></i></span>
                        <span class="title">Inbox 
                            <?php if ($msg_count > 0): ?>
                                <span class="badge"><?= $msg_count; ?></span>
                            <?php endif; ?>
                        </span>
                    </a>
                </li>
                <li>
                    <a href="#">
                        <span class="icon"><i class="fas fa-edit"></i></span>
                        <span class="title">Edit Projects</span>
                    </a>
                </li>
                <li>
                    <a href="#">
                        <span class="icon"><i class="fas fa-sign-out"></i></span>
                        <span class="title">Sign Out</span>
                    </a>
            </ul>
        </div>
    </div>
    <div class="main">
        <div class="topbar">
            <div class="toggle">
                <i class="fas fa-bars"></i>
            </div>
        </div>
        <div class="main-content">
            <!-- <div class="section" id="dashboard-section">
                <h2>Dashboard</h2>
                <p>Welcome to the Dashboard.</p>
            </div> -->

            <!-- Inbox Section (default visible) -->
            <div class="section" id="inbox-section">
                <h2>Inbox</h2>

    <?php
    include 'config.php'; // database connection
    $msg_count_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM contacts");
    $msg_count_row = mysqli_fetch_assoc($msg_count_result);
    $msg_count = $msg_count_row['total'];
    // Delete selected messages
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
        if (!empty($_POST['selected'])) {
            $ids = array_map('intval', $_POST['selected']);
            $idList = implode(",", $ids);
            $sql = "DELETE FROM contacts WHERE id IN ($idList)";
            mysqli_query($conn, $sql) or die("Delete failed: " . mysqli_error($conn));
        }
    }

    // Fetch messages
    $result = mysqli_query($conn, "SELECT id, first_name, last_name, services, message, created_at 
                                   FROM contacts ORDER BY created_at DESC");
    ?>

    <div class="inbox-container" style="border:1px solid #ddd; border-radius:5px; margin-top:15px;">
        <form method="POST" id="inboxForm">
            <div class="inbox-header" style="display:flex; align-items:center; padding:10px; border-bottom:1px solid #ddd;">
            <input type="checkbox" id="selectAll">
            <label for="selectAll" style="margin-left:5px;">Select All</label>
            <button type="submit" name="delete" id="deleteBtn" class="delete-btn" 
                    style="margin-left:10px; background:#e74c3c; color:#fff; border:none; padding:5px 10px; cursor:pointer; display:none; border-radius:3px;">
                <i class="fas fa-trash"></i> Delete
            </button>
            </div>
            <table style="width:100%; border-collapse:collapse;">
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr style="border-bottom:1px solid #eee;" class="message-row" data-id="<?= $row['id']; ?>">
                <td style="padding:12px;"><input type="checkbox" name="selected[]" value="<?= $row['id']; ?>" class="selectRow"></td>
                <td class="name" style="font-weight:bold; width:20%; padding:12px;"><?= htmlspecialchars($row['first_name'] . " " . $row['last_name']); ?></td>
                <td class="services" style="color:#555; width:25%; padding:12px;"><?= htmlspecialchars($row['services']); ?></td>
                <td class="message" style="color:#333;padding:12px;word-break: break-word;">
                    <?php 
                        $words = preg_split('/\s+/u', $row['message']); // split by spaces (Unicode-safe)
                        $short_msg = implode(' ', array_slice($words, 0, 5));
                        if(count($words) > 5) $short_msg .= '...';

                        // Also truncate if no spaces, max 50 characters (Unicode-safe)
                        if(mb_strlen($short_msg) > 50) {
                            $short_msg = mb_substr($short_msg, 0, 50) . '...';
                        }
                        echo htmlspecialchars($short_msg);
                    ?>
                </td>
                <td class="date" style="color:#666; width:10%; text-align:right; padding:12px;">
                    <?= date("d M", strtotime($row['created_at'])); ?>
                </td>
            </tr>
            <?php endwhile; ?>
            </table>
        </form>
    </div>
    <!-- messages modal  -->
    <div id="messageModal" class="modal" style="display:none;">
        <div class="modal-content">
            <div class="modal-header">
                <button id="prevMsg" class="nav-btn">&larr;</button>
                <h3>Message Details</h3>
                <button id="nextMsg" class="nav-btn">&rarr;</button>
                <span class="close-modal">&times;</span>
            </div>
            <div class="modal-body">
                <p><strong>Name:</strong> <span id="modalName"></span></p>
                <p><strong>Email:</strong> <span id="modalEmail"></span></p>
                <br>
                <p><strong>Phone:</strong> <span id="modalPhone"></span></p>
                <p><strong>Services:</strong> <span id="modalServices"></span></p>
                <br>
                <hr>
                <br>
                <!-- <p><strong>Message:</strong></p> -->
                <p id="modalMessage" style="white-space:pre-line;"></p>
                <br>
                <hr>
                <br>
                <p><strong>Date:</strong> <span id="modalDate"></span></p>
            </div>
        </div>
    </div>
    <script>
      const selectAll = document.getElementById('selectAll');
      const checkboxes = document.querySelectorAll('.selectRow');
      const deleteBtn = document.getElementById('deleteBtn');

      function updateDeleteBtn() {
        const anyChecked = [...checkboxes].some(cb => cb.checked);
        deleteBtn.style.display = anyChecked ? 'inline-block' : 'none';
      }

      selectAll.addEventListener('change', () => {
        checkboxes.forEach(cb => cb.checked = selectAll.checked);
        updateDeleteBtn();
      });

      checkboxes.forEach(cb => cb.addEventListener('change', updateDeleteBtn));
    </script>
            </div>

            <!-- Edit Projects Section -->
            <div class="section" id="edit-section">
                <h2>Edit Projects</h2>
                <p>Edit your projects here.</p>
            </div>

            <!-- Sign Out Section -->
            <div class="section" id="signout-section">
                <h2>Sign Out</h2><br>
                <p>Click <a href="logout.php">here</a> to sign out.</p>
                <br>
                <hr>
                <br>
                <p>Click <a href="index.php">here</a> to go to the homepage.</p>
            </div>
        </div>
    </div>
    <script src="dashboard.js"></script>
</body>
</html>