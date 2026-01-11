       
        <div>
            <div class="button row mb-4">
                <a href="/posts/create" class="col-2 btn btn-info">Создать</a>
                <span class="col-1"></span>
                <a href="" class="col-3 btn btn-warning">Управление</a>
            </div>
            <h2 class="mx-auto">Мои посты</h2>
            <div class="row mt-30 title-table">
                <div class="col-2">Название</div>
                <div class="col-2">Категория</div>
                <div class="col-4">Управление</div>
            </div>
        </div>
        <?php foreach ($posts as $post): ?>
                <div class="row">
                    <div class="title col-2"><?=mb_substr($post['title'], 0, 50, 'UTF-8'). '...'  ?></div>
                    <div class="title col-2"><?=$categoriesMap[$post['category_id']]; ?></div>
                    <div class="del col-2"><a href="/posts/update?id=<?=$post['id'];?>">Изменить</a></div>
                    <div class="del col-2"><a href="/posts/delete?id=<?=$post['id'];?>">Удалить</a></div>
                </div>
            <?php endforeach; ?>
