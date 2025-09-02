<?php
session_start();

// If session not set, check cookie
if (!isset($_SESSION['username'])) {
    if (isset($_COOKIE['username'])) {
        $_SESSION['username'] = $_COOKIE['username']; // Restore session from cookie
    } else {
        header('Location: admin.php');
        exit;
    }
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
            <!-- Inbox Section (default visible) -->
            <div class="section" id="inbox-section">
                <h2>Inbox</h2><br>
                            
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
                <div class="inbox-header" style="display:flex; align-items:center; padding:10px;">
                    <input type="checkbox" id="selectAll">
                    <label for="selectAll" style="margin-left:5px;">Select All</label>
                    <button type="submit" name="delete" id="deleteBtn" class="delete-btn"
                            style="margin-left:10px; background:#e74c3c; color:#fff; border:none; padding:5px 10px; cursor:pointer; display:none; border-radius:3px;">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </div>
                <div class="inbox-container">
                    <form method="POST" id="inboxForm">
                        <!-- scrollable wrapper -->
                        <div class="inbox-table-wrapper">
                            <table class="inbox-table">
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th>Name</th>
                                        <!-- <th>Services</th> -->
                                        <th class="message-heading">Message</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                                    <tr class="message-row" data-id="<?= $row['id']; ?>">
                                        <td><input type="checkbox" name="selected[]" value="<?= $row['id']; ?>" class="selectRow"></td>
                                        <td class="name"><?= htmlspecialchars($row['first_name'] . " " . $row['last_name']); ?></td>
                                        <!-- <td class="services"><?= htmlspecialchars($row['services']); ?></td> -->
                                        <td class="message">
                                            <?php 
                                                $words = preg_split('/\s+/u', $row['message']);
                                                $short_msg = implode(' ', array_slice($words, 0, 5));
                                                if(count($words) > 5) $short_msg .= '...';
                                                if(mb_strlen($short_msg) > 50) {
                                                $short_msg = mb_substr($short_msg, 0, 50) . '...';
                                                }
                                                echo htmlspecialchars($short_msg);
                                            ?>
                                        </td>
                                        <td class="date"><?= date("d M", strtotime($row['created_at'])); ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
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
                <div style="display:flex; align-items:center; justify-content:space-between;">
                    <h2 id="editSectionTitle">Edit Projects</h2>
                    <button id="backBtn" style="display:none; background:#555; color:#fff; border:none; padding:6px 12px; border-radius:5px; cursor:pointer;">
                    ← Back
                    </button>
                </div>
                <!-- Project Options (Default View) -->
                <div class="project-options" id="projectOptions" style="display:flex; gap:20px; margin-top:20px;">
                    <div class="card" id="addProjectCard" style="flex:1; border:1px solid #ccc; border-radius:10px; padding:20px; text-align:center; cursor:pointer;">
                    <h3>Add Project</h3>
                    <p>Create a new portfolio project.</p>
                    </div>
                    <div class="card" id="modifyProjectCard" style="flex:1; border:1px solid #ccc; border-radius:10px; padding:20px; text-align:center; cursor:pointer;">
                    <h3>Modify Projects</h3>
                    <p>Update or delete existing projects.</p>
                    </div>
                </div>
                <!-- Add Project Form -->
                <div id="addProjectForm" style="display:none; margin-top:20px;">
                    <form action="projects-handler.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="add">
                        
                        <label>Project Name:</label>
                        <input type="text" name="name" required><br><br>
                        
                        <label>Description:</label>
                        <textarea name="description" required></textarea><br><br>

                        <label>Tags (comma separated):</label>
                        <input type="text" name="tags"><br><br>

                        <label>Category:</label>
                        <input type="text" name="category"><br><br>
                        
                        <label>Year:</label>
                        <input type="number" name="year" min="2000" max="2099" required><br><br>

                        <label>GitHub Link:</label>
                        <input type="url" name="github_link"><br><br>
                        
                        <label>Demo Link:</label>
                        <input type="url" name="demo_link"><br><br>
                        
                        <label>Image:</label>
                        <input type="file" name="image" accept="image/*" required><br><br>
                        
                        <button type="submit">Save Project</button>
                    </form>
                </div>

                <div id="modifyProjectsList" style="display:none; margin-top:20px;">
                    <h3>All Projects</h3><br>
                    <div class="table-wrapper">
                        <table class="projects-table">
                            <thead>
                                <tr>
                                <th>ID</th>
                                <th>Project Name</th>
                                <th class="notOnsmaller">Category</th>
                                <th class="notOnsmaller">Year</th>
                                <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $projects = mysqli_query($conn, "SELECT * FROM projects ORDER BY id DESC");
                                while($p = mysqli_fetch_assoc($projects)) {
                                    echo "<tr>
                                            <td>{$p['id']}</td>
                                            <td>".htmlspecialchars($p['name'])."</td>
                                            <td class='notOnsmaller'>".htmlspecialchars($p['category'])."</td>
                                            <td class='notOnsmaller'>".htmlspecialchars($p['year'])."</td>
                                            <td class='actions'>
                                            <form action='projects-handler.php' method='POST' style='display:inline;' onsubmit='return confirm(\"Are you sure you want to delete this project?\");'>
                                                <input type='hidden' name='action' value='delete'>
                                                <input type='hidden' name='id' value='{$p['id']}'>
                                                <button type='submit' class='btn-delete'>Delete</button>
                                            </form>
                                            <button type='button' class='btn-modify modifyBtn' data-id='{$p['id']}'>Modify</button>
                                            </td>
                                        </tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Modify Project Modal -->
                <div id="modifyModal" class="modal" style="display:none;">
                    <div class="modal-content">
                        <div class="modal-header">
                        <h3>Edit Project</h3>
                        <span class="close-modal">&times;</span>
                        </div>
                        <div class="modal-body" id="modifyModalBody">
                        <!-- Edit form will load here via AJAX -->
                        </div>
                    </div>
                </div>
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
    <script src="dashboard.js"></script>
</body>
</html>