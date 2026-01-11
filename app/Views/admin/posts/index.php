       
        <div>
            <div class="button row mb-4">
                <a href="/admin/posts/create" class="col-2 btn btn-info">Создать</a>
                <span class="col-1"></span>
                <a href="" class="col-3 btn btn-warning">Управление</a>
            </div>
            <h2 class="mx-auto">Управление записями</h2>
            <div class="row mt-30 title-table">
                <div class="col-1">ID</div>
                <div class="col-2">Название</div>
                <div class="col-2">Автор</div>
                <div class="col-2">Категория</div>
                <div class="col-4">Управление</div>
            </div>
        </div>
        <?php foreach ($posts as $post): ?>
                <div class="row">
                    <div class="id col-1"><?=$post['id'] ?></div>
                    <div class="title col-2"><?=mb_substr($post['title'], 0, 50, 'UTF-8'). '...'  ?></div>
                    <div class="title col-2"><?=$usersMap[$post['user_id']]; ?></div>
                    <div class="title col-2"><?=$categoriesMap[$post['category_id']]; ?></div>
                    <div class="del col-2"><a href="/admin/posts/delete?id=<?=$post['id'];?>">Удалить</a></div>
                </div>
            <?php endforeach; ?>
