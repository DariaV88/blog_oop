      
        <div class="posts col-9">
            <div class="row title-table">  
            <h2 class="mx-auto mb-4">Редактирование записи</h2>
                <div class="mb-12 col-12 col-md-12 err">

                    <form action="/admin/posts/update" method="post" enctype="multipart/form-data">

                     <?= get_csrf_field();?>

                    <div class="mb-4">

                    <input value="<?=$post['id'];;?>" name="id" type="hidden">

                    <label for="title" class="form-label">Название статьи</label>
                        <input value="<?=$post['title']; ?>" name="title" id="title" type="text" class="form-control" placeholder="Title" aria-label="Название статьи">
                    </div>

                    <textarea id="summernote" name="content"><?=$post['content']; ?></textarea>
                        
                    <div class="input-group mb-4">
                        <input name="img" type="file" class="form-control" id="inputGroupFile02">
                        <label class="input-group-text" for="inputGroupFile02">Загрузить</label>
                    </div>
                    
                    <select name="category_id" class="form-select mb-4" aria-label="Default select example">
                     
                        <?php foreach ($categories as $key => $category): ?>
                            <?php if ($post['category_id'] == $category['id']): ?>
                                <option value="<?= $category['id']; ?>" selected><?= $category['title']; ?></option>
                            <?php else: ?>
                                <option value="<?= $category['id']; ?>"><?= $category['title']; ?></option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>

                                        <div class="form-check mb-4">
                    <?php if ($post['status']  == 0): ?>
                        <input name="status" class="form-check-input" type="checkbox"  value="0" id="flexCheckChecked">
                        <label class="form-check-label" for="flexCheckChecked">
                            В черновик
                        </label>
                    <?php else: ?>
                        <input name="status" class="form-check-input" type="checkbox"  value="1" id="flexCheckChecked" checked>
                        <label class="form-check-label" for="flexCheckChecked">
                            Опубликовать
                        </label>
                    <?php endif; ?>
                </div>
                    <div >
                        <button class="btn btn-primary" type="submit">Сохранить запись</button>
                    </div>
                </form>
            </div>

        </div>
