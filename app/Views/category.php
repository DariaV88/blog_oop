            <div class="row tm-row">
                <div class="col-12">
                    <form method="post" action="search.php" class="form-inline tm-mb-80 tm-search-form">                
                        <input class="form-control tm-search-input" name="search-term" type="text" placeholder="Поиск..." aria-label="Search">
                        <button class="tm-search-button" type="submit">
                            <i class="fas fa-search tm-search-icon" aria-hidden="true"></i>
                        </button>                                
                    </form>
                </div>                
            </div> 
   
            <h2 class="mb-5">Посты категории "<?=$category['title'];?>"</h2> 
            <div class="row tm-row">
            <?php foreach ($posts as $post): ?>    
                <article class="col-12 col-md-6 tm-post">
                    <hr class="tm-hr-primary">
                    <a href="/post?id=<?=$post['id'];?>" class="effect-lily tm-post-link tm-pt-60">
                        <div class="tm-post-link-inner">
                        <img src="<?=$post['img'] ?>" alt="<?=$post['title']?>" class="img-fluid">                           -->
                        </div>
                        <h2 class="tm-pt-30 tm-color-primary tm-post-title">
                            <a href="/post?id=<?=$post['id'];?>" ><?=mb_substr($post['title'], 0, 30, 'UTF-8') . '...'  ?></a>
                        </h2>  
                    </a>                    
                    <div class="d-flex justify-content-between tm-pt-45">
                        <span class="tm-color-primary"><?=$post['created_date'];?></span>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
