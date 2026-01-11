      
        <div>
            <div class="button row mb-4">
                <a href="/admin/categories/create" class="col-2 btn btn-info">Создать</a>
                <span class="col-1"></span>
                <a href="" class="col-3 btn btn-warning">Управление</a>
            </div>
            <h2 class="mx-auto">Управление категориями</h2>
            <div class="row mt-30 title-table">
                <div class="col-1">ID</div>
                <div class="col-5">Название</div>
                <div class="col-4">Управление</div>
            </div>
            <?php foreach ($categories as $key => $category): ?>
            <div class="row">
                <div class="id col-1"><?=$key + 1; ?></div>
                <div class="title col-5"><?=$category['title']; ?></div>
                <div class="red col-2"><a href="/admin/categories/update?id=<?=$category['id']; ?>">Редактировать</a></div>
                <div class="del col-2"><a href="/admin/categories/delete?id=<?=$category['id']; ?>">Удалить</a></div>
            </div>
            <?php endforeach;?>
        </div>
