<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Blog</title>
	<link rel="stylesheet" href="/assets/fontawesome/css/all.min.css"> <!-- https://fontawesome.com/ -->
	<link href="https://fonts.googleapis.com/css2?family=Source+Sans+Pro&display=swap" rel="stylesheet"> <!-- https://fonts.google.com/ -->
    <link href="/assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/css/templatemo-xtra-blog.css" rel="stylesheet">
</head>

<body>         
<header class="tm-header" <?= (isset($_SESSION['user']['is_admin']) && $_SESSION['user']['is_admin'] == 1) ? "style='background-color: #4e8ad4;'" : "" ?> id="tm-header">
        <div class="tm-header-wrapper">
            <button class="navbar-toggler" type="button" aria-label="Toggle navigation">
                <i class="fas fa-bars"></i>
            </button>
            <div class="tm-site-header">
                <div class="mb-3 mx-auto tm-site-logo"><i class="fas fa-times fa-2x"></i></div>            
                <h1 class="text-center">Блог</h1>
            </div>
            <nav class="tm-nav" id="tm-nav">  
            <?php
            
?></p>   
                <ul>
                    <li class="tm-nav-item"><a href="/home" class="tm-nav-link">
                        <i class="fas fa-home"></i>Главная</a>
                    </li>
                    <?php if(isset($_SESSION['user'])): ?>

                    <?php if (isset($_SESSION['user']['is_admin']) && $_SESSION['user']['is_admin'] == 1): ?>
                    <li class="tm-nav-item"><a href="/admin/users" class="tm-nav-link"><i class="fa fa-user-circle" aria-hidden="true"></i>
                    Пользователи</a></li>
                    <li class="tm-nav-item"><a href="/admin/posts" class="tm-nav-link"><i class="fa fa-file" aria-hidden="true"></i>
                    Посты</a></li>
                    <li class="tm-nav-item"><a href="/admin/categories" class="tm-nav-link"><i class="fa fa-tag" aria-hidden="true"></i>

                    Категории</a></li>

                    <?php else: ?>   
                    <li class="tm-nav-item"><a href="/posts" class="tm-nav-link"><i class="fas fa-user-alt"></i> Посты
                     <?= get_user()['login']; ?></a>
                    </li>

                    <li class="tm-nav-item"><a href="/posts/create" class="tm-nav-link"><i class="fas fa-print"></i>
                    Создать пост</a></li>
                    
                    <?php endif; ?>

                    <li class="tm-nav-item"><a href="/logout" class="tm-nav-link">
                        <i class="fas fa-backward"></i>Выход</a>
                    </li>

                <?php else: ?>
                    <li class="tm-nav-item"><a href="/register" class="tm-nav-link">
                        <i class="fas fa-users"></i>Вход</a>
                    </li>
                <?php endif; ?>

                </ul>
            </nav>
        </div>
    </header>

        <div class="container-fluid">
        <main class="tm-main">
            
    <?= get_alerts(); ?>    
    <?= $this->content; ?>
     <?= $pagination ?? ""; ?>    
    
    <footer class="row tm-row">
  <div class="col-md-6 col-12 tm-color-gray">
  </div>
  <div class="col-md-6 col-12 tm-color-gray tm-copyright">
    Copyright 
  </div>
</footer>

        </main>
    </div>
        <script src="<?= base_url('/assets/js/jquery.min.js'); ?>"></script>
    <script src="<?= base_url('/assets/js/templatemo-script.js'); ?>"></script>
            <script>
      $('#summernote').summernote({
        placeholder: 'Hello stand alone ui',
        tabsize: 2,
        height: 120,
        toolbar: [
          ['style', ['style']],
          ['font', ['bold', 'underline', 'clear']],
          ['color', ['color']],
          ['para', ['ul', 'ol', 'paragraph']],
          ['table', ['table']],
          ['insert', ['link', 'picture', 'video']],
          ['view', ['fullscreen', 'codeview', 'help']]
        ]
      });
    </script>

</body>
</html>