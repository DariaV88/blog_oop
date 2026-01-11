     
            <div class="row tm-row tm-mb-120">
                <div class="col-12">
                    <h2 class="tm-color-primary tm-post-title tm-mb-60">Войти</h2>
                </div>
                <div class="col-lg-7 tm-contact-left">
                    <form method="POST" action="/login" class="mb-5 ml-auto mr-0 tm-contact-form"> 
                           
                     <?= get_csrf_field();?>

                        <div class="form-group row mb-4">
                        <label for="exampleInputEmail1" class="col-sm-3 col-form-label text-right tm-color-primary">Email</label>
                            <div class="col-sm-9">  
                            <input name="email" type="email" value="<?= old('email');?>" class="form-control"
                            id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Ввведите email" />
                            </div>
                        </div>

                        <div class="form-group row mb-4">
                        <label for="exampleInputPassword1" class="col-sm-3 col-form-label text-right tm-color-primary">Пароль</label>
                            <div class="col-sm-9">  
                            <input name="password" type="password" class="form-control" id="exampleInputPassword1" placeholder="Введите пароль" />                        
                            </div>
                        </div>
                        
                        <div class="form-group row text-right">
                            <div class="col-12">
                                <a href="/register">Регистрация</a> 
                                <button type="submit" class="tm-btn tm-btn-primary tm-btn-small ml-1" name="button-log">Войти</button>              
                            </div>                           
                        </div>                                
                    </form>
                </div>
            </div>      
