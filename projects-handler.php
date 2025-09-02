<?php
include 'config.php';

    // ADD PROJECT
    if (isset($_POST['action']) && $_POST['action'] === 'add') {
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $description = mysqli_real_escape_string($conn, $_POST['description']);
        $tags = mysqli_real_escape_string($conn, $_POST['tags']);
        $category = mysqli_real_escape_string($conn, $_POST['category']);
        $year = intval($_POST['year']);
        $github = !empty($_POST['github_link']) ? mysqli_real_escape_string($conn, $_POST['github_link']) : NULL;
        $demo = !empty($_POST['demo_link']) ? mysqli_real_escape_string($conn, $_POST['demo_link']) : NULL;

        $imageName = basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $imageName);

        $sql = "INSERT INTO projects (name, description, tags, category, year, github_link, demo_link, image) 
                VALUES ('$name','$description','$tags','$category','$year','$github','$demo','$imageName')";
        mysqli_query($conn, $sql);
        header("Location: dashboard.php#edit-section");
        exit;
    }

    // DELETE PROJECT
    if (isset($_POST['action']) && $_POST['action'] === 'delete') {
        $id = intval($_POST['id']);
        mysqli_query($conn, "DELETE FROM projects WHERE id=$id");
        header("Location: dashboard.php#edit-section");
        exit;
    }

    // MODIFY (fetch & show form)
    if (isset($_GET['action']) && $_GET['action'] === 'edit') {
    $id = intval($_GET['id']);
    $res = mysqli_query($conn, "SELECT * FROM projects WHERE id=$id");
    $project = mysqli_fetch_assoc($res);
?>
    <form class="modify-class" action="projects-handler.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" value="<?= $project['id'] ?>">
            
            <label>Project Name:</label>
            <input type="text" name="name" value="<?= htmlspecialchars($project['name']) ?>"><br><br>
            
            <label>Description:</label>
            <textarea name="description"><?= htmlspecialchars($project['description']) ?></textarea><br><br>
            <label>Tags (comma separated):</label>
            <input type="text" name="tags" value="<?= htmlspecialchars($project['tags']) ?>"><br><br>

            <label>Category:</label>
            <input type="text" name="category" value="<?= htmlspecialchars($project['category']) ?>"><br><br>

            <label>Year:</label>
            <input type="number" name="year" value="<?= htmlspecialchars($project['year']) ?>"><br><br>

            <label>GitHub Link:</label>
            <input type="url" name="github_link" value="<?= htmlspecialchars($project['github_link']) ?>"><br><br>
            
            <label>Demo Link:</label>
            <input type="url" name="demo_link" value="<?= htmlspecialchars($project['demo_link']) ?>"><br><br>
            
            <label>Image:</label>
            <input type="file" name="image" accept="image/*"><br>
            <p class="current-image">(Current: <?= $project['image'] ?>)</p><br><br>
            
            <button type="submit">Update Project</button>
        </form>
    <?php
    exit;
}

// UPDATE PROJECT
if ($_POST['action'] === 'update') {
    $id = intval($_POST['id']);
    $name = $_POST['name'];
    $description = $_POST['description'];
    $tags = $_POST['tags'];
    $category = $_POST['category'];
    $year = $_POST['year'];
    $github = $_POST['github_link'] ?: NULL;
    $demo = $_POST['demo_link'] ?: NULL;

    $imageSql = "";
    if (!empty($_FILES['image']['name'])) {
        $imageName = basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $imageName);
        $imageSql = ", image='$imageName'";
    }

    $sql = "UPDATE projects SET name='$name', description='$description', tags='$tags', category='$category', 
            year='$year', github_link='$github', demo_link='$demo' $imageSql WHERE id=$id";
    mysqli_query($conn, $sql);
    header("Location: dashboard.php#edit-section");
    exit;
}
?>
