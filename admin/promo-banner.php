<?php require_once('header.php'); ?>

<?php
$error_message = '';
$success_message = '';

// SUCCESS MESSAGE
if(isset($_GET['success'])) {
    $success_message = "Operation completed successfully!";
}

// ================= DELETE =================
if(isset($_GET['delete'])) {

    $id = $_GET['delete'];

    $stmt = $pdo->prepare("SELECT * FROM tbl_banner WHERE id=?");
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if($row) {
        if(file_exists('../img/banner/'.$row['banner_image'])) {
            unlink('../img/banner/'.$row['banner_image']);
        }
        $pdo->prepare("DELETE FROM tbl_banner WHERE id=?")->execute([$id]);
    }

    header("Location: promo-banner.php?success=1");
    exit;
}

// ================= EDIT FETCH =================
$edit_data = null;

if(isset($_GET['edit'])) {
    $id = $_GET['edit'];

    $stmt = $pdo->prepare("SELECT * FROM tbl_banner WHERE id=?");
    $stmt->execute([$id]);
    $edit_data = $stmt->fetch(PDO::FETCH_ASSOC);
}

// ================= ADD / UPDATE =================
if(isset($_POST['submit'])) {

    $valid = 1;

    if(empty($_POST['position'])) {
        $valid = 0;
        $error_message .= "Position required<br>";
    }

    if($valid == 1) {

        $filename = $_POST['old_image'] ?? '';

        // IMAGE CHECK
        if($_FILES['banner_image']['name'] != '') {

            $path = $_FILES['banner_image']['name'];
            $tmp  = $_FILES['banner_image']['tmp_name'];

            $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));

            if(!in_array($ext, ['jpg','jpeg','png','gif'])) {
                $valid = 0;
                $error_message .= "Only jpg, jpeg, png, gif allowed<br>";
            } else {

                // DELETE OLD IMAGE
                if(!empty($_POST['old_image']) && file_exists('../img/banner/'.$_POST['old_image'])) {
                    unlink('../img/banner/'.$_POST['old_image']);
                }

                $filename = 'banner_'.time().'.'.$ext;
                move_uploaded_file($tmp, '../img/banner/'.$filename);
            }
        }

        if($valid == 1) {

            if(!empty($_POST['id'])) {
                // UPDATE
                $stmt = $pdo->prepare("UPDATE tbl_banner SET banner_image=?, banner_link=?, position=? WHERE id=?");
                $stmt->execute([
                    $filename,
                    $_POST['banner_link'],
                    $_POST['position'],
                    $_POST['id']
                ]);
            } else {
                // INSERT
                $stmt = $pdo->prepare("INSERT INTO tbl_banner (banner_image,banner_link,position,status) VALUES (?,?,?,?)");
                $stmt->execute([
                    $filename,
                    $_POST['banner_link'],
                    $_POST['position'],
                    1
                ]);
            }

            header("Location: promo-banner.php?success=1");
            exit;
        }
    }
}
?>

<section class="content-header">
    <h1>Promo Banner Manager</h1>
</section>

<section class="content">

    <!-- MESSAGE -->
    <?php if($error_message): ?>
        <div class="callout callout-danger"><?= $error_message ?></div>
    <?php endif; ?>

    <?php if($success_message): ?>
        <div class="callout callout-success"><?= $success_message ?></div>
    <?php endif; ?>

    <!-- FORM -->
    <div class="box box-info">
        <div class="box-header">
            <h3><?= $edit_data ? 'Edit Banner' : 'Add Banner' ?></h3>
        </div>

        <form method="post" enctype="multipart/form-data">
            <div class="box-body">

                <input type="hidden" name="id" value="<?= $edit_data['id'] ?? '' ?>">
                <input type="hidden" name="old_image" value="<?= $edit_data['banner_image'] ?? '' ?>">

                <div class="form-group">
                    <label>Position</label>
                    <select name="position" class="form-control" required>
                        <option value="">Select</option>
                        <option value="left_top" <?= ($edit_data['position'] ?? '')=='left_top'?'selected':'' ?>>Left Top</option>
                        <option value="left_bottom" <?= ($edit_data['position'] ?? '')=='left_bottom'?'selected':'' ?>>Left Bottom</option>
                        <option value="right_top" <?= ($edit_data['position'] ?? '')=='right_top'?'selected':'' ?>>Right Top</option>
                        <option value="right_bottom" <?= ($edit_data['position'] ?? '')=='right_bottom'?'selected':'' ?>>Right Bottom</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Banner Link</label>
                    <input type="text" name="banner_link" class="form-control"
                        value="<?= $edit_data['banner_link'] ?? '' ?>">
                </div>

                <div class="form-group">
                    <label>Banner Image</label>
                    <input type="file" name="banner_image">
                    <br>
                    <?php if(!empty($edit_data['banner_image'])): ?>
                        <img src="../img/banner/<?= $edit_data['banner_image'] ?>" width="120">
                    <?php endif; ?>
                </div>

                <button type="submit" name="submit" class="btn btn-success">
                    <?= $edit_data ? 'Update Banner' : 'Upload Banner' ?>
                </button>

            </div>
        </form>
    </div>

    <!-- LIST -->
    <div class="box box-info">
        <div class="box-header">
            <h3>All Banners</h3>
        </div>

        <div class="box-body">
            <table class="table table-bordered">
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Position</th>
                    <th>Link</th>
                    <th>Action</th>
                </tr>

                <?php
                $stmt = $pdo->prepare("SELECT * FROM tbl_banner ORDER BY id DESC");
                $stmt->execute();
                $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

                foreach($rows as $row):
                ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td>
                        <img src="../img/banner/<?= $row['banner_image'] ?>" width="120">
                    </td>
                    <td><?= $row['position'] ?></td>
                    <td><?= $row['banner_link'] ?></td>
                    <td>
                        <a href="promo-banner.php?edit=<?= $row['id'] ?>" class="btn btn-primary btn-xs">Edit</a>
                        <a href="promo-banner.php?delete=<?= $row['id'] ?>" 
                           onclick="return confirm('Are you sure?')" 
                           class="btn btn-danger btn-xs">
                           Delete
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>

            </table>
        </div>
    </div>

</section>

<?php require_once('footer.php'); ?>