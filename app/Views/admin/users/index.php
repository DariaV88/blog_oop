     
        <div>
            <div class="button row mb-4">
                <span class="col-1"></span>
                <a href="#" class="col-3 btn btn-warning">Управление</a>
            </div>
            <h2 class="mx-auto">Управление пользователями</h2>
            <div class="row mt-40 title-table">
                <div class="col-1">ID</div>
                <div class="col-3">Email</div>
                <div class="col-2">Роль</div>
                <div class="col-4">Управление</div>
            </div>

            <?php foreach ($users as $user): ?>
            <div class="row">
                <div class="col-1"><?=$user['id'];?></div>
                <div class="col-3"><?=$user['email'];?></div>
                <div class="col-2">
                <?php if($user['is_admin']): ?>
                Администратор
                <?php else: ?>   
                Пользователь
                <?php endif; ?>
            </div>
                <div class="del col-2"><a href="/admin/users/update?id=<?=$user['id'];?>">Изменить</a></div>
                <div class="del col-2"><a href="/admin/users/delete?id=<?=$user['id'];?>">Удалить</a></div>
            </div>
            <?php endforeach; ?>

            <br>
            <?php $pagination; ?>

        </div>
