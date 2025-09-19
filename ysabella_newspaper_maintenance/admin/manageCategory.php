<?php require_once 'classloader.php'; ?>
<!doctype html>
  <html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
             <!-- Imported font (ADDED THIS) -->
    <link href="https://fonts.googleapis.com/css2?family=Sour+Gummy:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <style>
      body {
        font-family: "Sour Gummy";
      }
    </style>
  </head>
  <body>
    <?php include 'includes/navbar.php'; ?>
    <div class="container-fluid">
      <div class="display-4 text-center">These are your categories</div>
      <div class="text-center">
        <?php  
          if (isset($_SESSION['message']) && isset($_SESSION['status'])) {

            if ($_SESSION['status'] == "200") {
              echo "<h1 style='color: green;'>{$_SESSION['message']}</h1>";
            }

            else {
              echo "<h1 style='color: red;'>{$_SESSION['message']}</h1>"; 
            }

          }
          unset($_SESSION['message']);
          unset($_SESSION['status']);
        ?>
<!-- add category -->
<form action="core/handleForms.php" method="post" class="form-inline mb-3">
    <input type="text" name="category_name" class="form-control mr-2"
           placeholder="New category name" required>
    <button type= "submit" name="insertCategoryBtn" value="add" class="btn btn-primary">Add Category</button>
</form>

<!-- list of categories -->
<table class="table table-bordered table-sm">
    <thead class="thead-light">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Date Added</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($categories as $cat): ?>
        <tr>
            <td><?= htmlspecialchars($cat['category_id']) ?></td>
            <td>
                <form action="core/handleForms.php" method="post" class="form-inline">
                    <input type="hidden" name="category_id" value="<?= $cat['category_id'] ?>">
                    <input type="text" name="category_name"
                           class="form-control mr-2"
                           value="<?= htmlspecialchars($cat['category_name']) ?>">
                    <button type="submit" name= "editCategoryBtn" class="btn btn-success btn-sm">Save</button>
                </form>
            </td>
            <td><?= $cat['date_added'] ?></td>
            <td>
                <form action="core/handleForms.php" method="post" style="display:inline;">
                    <input type="hidden" name="category_id" value="<?= $cat['category_id'] ?>">
                    <button type="submit" name="deleteCategoryBtn" class="btn btn-danger btn-sm"
                        onclick="return confirm('Delete this category?');">Delete
                    </button>
                </form>
                
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</body>
</html>
