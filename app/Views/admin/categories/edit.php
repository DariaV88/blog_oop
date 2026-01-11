       
        <div class="posts col-9">
            <div class="button row mb-4">
                <a href="" class="col-2 btn btn-info">Создать</a>
                <span class="col-1"></span>
                <a href="" class="col-3 btn btn-warning">Управление</a>
            </div>
            <div class="row mt-30 title-table">
            <h2 class="mx-auto">Изменение категории</h2>
                <div class="mb-12 col-12 col-md-12 err">

                    <form action="/admin/categories/update?id=<?=$category['id'];?>" method="post">

                    <?= get_csrf_field();?>

                    <input value="<?=$category['id'];?>" name="id" type="hidden">

                    <div class="col mb-4">
                        <input value="<?=$category['title'];?>" name="title" type="text" class="form-control" placeholder="Имя категории" aria-label="Название категории">
                    </div>

                    <div class="col col-6">
                        <button class="btn btn-primary" type="submit">Изменить категорию</button>
                    </div>

                </form>
            </div>

        </div>
