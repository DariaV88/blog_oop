      
        <div class="posts col-9">
            <div class="button row mb-4">
                <a href="#" class="col-3 btn btn-warning">Управление</a>
            </div>
            <div class="row mt-30 title-table">
            <h2 class="mx-auto">Редактирование пользователя</h2>
                <div class="mb-12 col-12 col-md-12 err">

                    <form method="POST" action="/admin/users/update?id=<?=$user['id'];?>"> 

                    <?= get_csrf_field();?>

                    <input value="<?=$user['id'];?>" name="id" type="hidden">

                        <div class="mb-4">
                        <label for="formGroupExampleInput">Логин</label>
                            <input class="form-control" name="login" value="<?=$user['login'];?>"
                            type="text" id="formGroupExampleInput" placeholder="Example input"/>                         
                        </div>   

                        <div class="mb-4">
                        <label for="exampleInputEmail1">Email</label> 
                            <input name="email" type="email" value="<?=$user['email'];?>" readonly class="form-control"
                            id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter email" />
                        </div>

                        <div class="form-check mb-4">
                        <input name="is_admin" class="form-check-input" value="1" type="checkbox" id="flexCheckChecked"
                        <?= $user['is_admin'] == 1 ? 'checked' : '';?>>
                        <label class="form-check-label" for="flexCheckChecked"> Администратор? </label>
                       </div>
                        
                        <div class="form-group row text-right">
                            <div class="col-12">
                                <button type="submit" class="tm-btn tm-btn-primary tm-btn-small">Обновить</button>                      
                            </div>                           
                        </div>                                
                    </form>
                </form>
            </div>

        </div>
