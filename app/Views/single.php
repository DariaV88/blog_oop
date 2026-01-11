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
            
            <div class="row tm-row">
                <div class="col-12">
                <img style="max-width: 600px; max-height: 800px;" src="<?=$post['img'] ?>" alt="<?=$post['title']?>" class="img-fluid"> 
                </div>
            </div>
            <div class="row tm-row">
                <div class="col-lg-8 tm-post-col">
                    <div class="tm-post-full">                    
                        <div class="mb-4">
                            <h2 class="pt-2 tm-color-primary tm-post-title"><?=$post['title'];?></h2>
                            <span class="tm-color-primary">Опубликовано <?=$post['created_date'];?></span>
                            <span>BY <?=$user['login'];?></span>
                            <p><?=$post['content'];?></p>
                           
                        </div>
                    </div>
                </div>
                <aside class="col-lg-4 tm-aside-col">
                    <div class="tm-post-sidebar">
                        <hr class="mb-3 tm-hr-primary">
                        <h2 class="mb-4 tm-post-title tm-color-primary">Категории:</h2>
                        <ul class="tm-mb-75 pl-5 tm-category-list">
                        <?php foreach ($categories as $key => $category): ?>
                    <li>
                        <a class="tm-color-primary" href="/category?id=<?=$category['id'];?>"> - <?=$category['title']; ?></a>
                    </li>
                    <?php endforeach; ?>
                        </ul>
                        <hr class="mb-3 tm-hr-primary">
                    </div>                    
                </aside>
            </div>