<?php require_once 'writer/classloader.php'; ?>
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
      .card-header{
        background: #4dffc7ff;
      }
    </style>
  </head>
  <body>
    <nav class="navbar navbar-expand-lg navbar-light p-4" style="background-image: linear-gradient(#03eeffff, #4dffc7ff);">
      <a class="navbar-brand" href="#">School Publication Homepage</a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
    </nav>
    <div class="container-fluid">
      <div class="display-4 text-center mt-5 mb-5">Hello there and welcome to the main homepage!</div>
      <div class="row">
        <div class="col-md-6">
          <div class="card shadow">
            <div class="card-body">
              <h1 class="text-center">Writer</h1>
              <img src="images/writerpic.png" class="img-fluid d-block mx-auto">
              <p>Content writers create clear, engaging, and informative content that helps businesses communicate their services or products effectively, build brand authority, attract and retain customers, and drive web traffic and conversions.</p>
              <a href="writer/register.php" class="d-block mx-auto" > Be a writer now!</a>
              <hr>
              <a href="writer/login.php" class="d-block mx-auto" > Login as writer</a>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="card shadow">
            <div class="card-body">
              <h1 class="text-center">Admin</h1>
              <img src="images/adminpic.png" class="img-fluid d-block mx-auto">
              <p>Admin writers play a key role in content team development. They are the highest-ranking editorial authority responsible for managing the entire editorial process, and aligning all published material with the publication’s overall vision and strategy. </p>
              <a href="admin/register.php" class="d-block mx-auto" > Be an admin now!</a>
              <hr>
              <a href="admin/login.php" class="d-block mx-auto" > Login as admin</a>
            </div>
          </div>
        </div>
      </div>
      <div class="display-4 text-center mt-4 mb-4 ">All articles are below!!</div>
      <div class="row justify-content-center">
        <div class="col-md-6">
        <?php $articles = $articleObj->getActiveArticles(); ?>
          <?php foreach ($articles as $article) { ?>
          <div class="card mt-4 shadow">
            <div class="card-body">
              <h1><?php echo $article['title']; ?></h1> 
              <?php if ($article['is_admin'] == 1) { ?>
                <p><small class="bg-primary text-white p-1">  
                  Message From Admin
                </small></p>
              <?php } ?>
              <small><strong><?php echo $article['username'] ?></strong> - <?php echo $article['created_at']; ?> </small>
              <p><?php echo $article['content']; ?> </p>
            </div>
          </div>  
          <?php } ?>   
        </div>
      </div>
    </div>
  </body>
  </html>