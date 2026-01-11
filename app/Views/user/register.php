
            <div class="row tm-row tm-mb-120">
                <div class="col-12">
                    <h2 class="tm-color-primary tm-post-title tm-mb-60">Регистрация</h2>
                </div>
                <div class="col-lg-7 tm-contact-left">
               
                    <form method="POST" action="/register" class="mb-5 ml-auto mr-0 tm-contact-form"> 

                    <?= get_csrf_field();?>
                                               
                        <div class="form-group row mb-4">
                        <label for="formGroupExampleInput" class="col-sm-3 col-form-label text-right tm-color-primary">Логин</label>
                            <div class="col-sm-9">  
                            <input class="form-control mr-0 ml-auto" name="login" value="<?= old('login');?>"
                            type="text" id="formGroupExampleInput" placeholder="Enter login"/>                         
                            </div>
                         <?= get_errors('login'); ?>   
                        </div>
                        

                        <div class="form-group row mb-4">
                        <label for="exampleInputEmail1" class="col-sm-3 col-form-label text-right tm-color-primary">Email</label>
                            <div class="col-sm-9">  
                            <input name="email" type="email" value="<?= old('email');?>" class="form-control"
                            id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter email" />
                            </div>
                         <?= get_errors('email'); ?>   
                        </div>

                        <div class="form-group row mb-4">
                        <label for="exampleInputPassword1" class="col-sm-3 col-form-label text-right tm-color-primary">Пароль</label>
                            <div class="col-sm-9">  
                            <input name="password" type="password" class="form-control" id="exampleInputPassword1" placeholder="Password" />                        
                            </div>
                         <?= get_errors('password'); ?>   
                        </div>

                        <div class="form-group row mb-4">
                        <label for="exampleInputPassword2" class="col-sm-3 col-form-label text-right tm-color-primary">Повторите пароль</label>
                            <div class="col-sm-9">  
                            <input name="pass-second" type="password" class="form-control" id="exampleInputPassword1" placeholder="Confirm password"/>                       
                            </div>
                         <?= get_errors('pass-second'); ?>   
                        </div>
                        
                        <div class="form-group row text-right">
                            <div class="col-12">
                                <button type="submit" class="tm-btn tm-btn-primary tm-btn-small">Регистрация</button>  
                                <a href="/login">Войти</a>                       
                            </div>                           
                        </div>                                
                    </form>

                    <?php 
                    session()->remove('form_data');
                    session()->remove('form_errors');
                    ?>

                </div>
            </div>      
