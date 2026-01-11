       
        <div class="posts col-9">
            <div class="button row mb-4">
                <a href="" class="col-2 btn btn-info">Создать</a>
                <span class="col-1"></span>
                <a href="" class="col-3 btn btn-warning">Управление</a>
            </div>
            <div class="row title-table">
            <h2 class="mx-auto mb-4">Создание записи</h2>
                <div class="mb-12 col-12 col-md-12 err">
                    
                    <form action="/admin/posts/create" method="post" enctype="multipart/form-data">

                    <?= get_csrf_field();?>

                    <?php 
                    $user = session()->get('user');
                    ?>

                    <input value="<?= $user['id'];?>
                    " name="user_id" type="hidden">

                    <div class="mb-4">
                    <label for="title" class="form-label">Название статьи</label>
                        <input value="" name="title" id="title" type="text" class="form-control" placeholder="Title" aria-label="Название статьи">
                    </div>

                   <textarea  name="content"></textarea>

                    <div class="input-group mb-4">
                        <input name="img" type="file" class="form-control" id="inputGroupFile02">
                    </div>

                    <select name="category_id" class="form-select mb-4" aria-label="Default select example">
                        <option selected>Категория:</option>
                        <?php foreach ($categories as $key => $category): ?>
                            <option value="<?=$category['id']; ?>"><?=$category['title'];?></option>
                        <?php endforeach; ?>
                    </select>

                    <div class="form-check mb-4">
                        <input name="status" class="form-check-input" type="checkbox" value="1" id="flexCheckChecked" checked>
                        <label class="form-check-label" for="flexCheckChecked">
                            Опубликовать
                        </label>
                    </div>
                    <div >
                        <button class="btn btn-primary" type="submit">Добавить запись</button>
                    </div>
                </form>
            </div>

        </div>
