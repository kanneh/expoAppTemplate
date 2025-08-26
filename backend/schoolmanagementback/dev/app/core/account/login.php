<?php
    $error="";
    if($_SERVER['REQUEST_METHOD'] == "POST"){
        $username=$_POST['username'];
        $password=hashPassword($_POST['password']);
        $msecret = $appRep->getByUsernameAndPassword($username,$password);
        if($msecret){
            $_SESSION['appuser'] = json_encode($msecret);
            $ev_mod = 'core';
            $ev_act = 'login';
            $ev_obj = $msecret;
            $ev_msg = 'User logged in';
            dispatchEvent('user_login',[
                'module'=>$ev_mod,
                'action'=>$ev_act,
                'object'=>$ev_obj,
                'message'=>$ev_msg
            ]);
            header("Location: ".getCoreUrl("dashboard/"));
        }else{
            $error="Invalid Username/Password";
        }
    }
    require __DIR__."/../header.php";
?>
<body class="h-100">
    
    <!--*******************
        Preloader start
    ********************-->
    <div id="preloader">
        <div class="loader">
            <svg class="circular" viewBox="25 25 50 50">
                <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="3" stroke-miterlimit="10" />
            </svg>
        </div>
    </div>
    <!--*******************
        Preloader end
    ********************-->

    



    <div class="login-form-bg h-100">
        <div class="container h-100">
            <div class="row justify-content-center h-100">
                <div class="col-xl-6">
                    <div class="form-input-content">
                        <div class="card login-form mb-0">
                            <div class="card-body pt-5">
                                <a class="text-center" href="/"> <h4>NRA Pay</h4></a>
        
                                <form class="mt-5 mb-5 login-input" method="post">
                                    <?php if($error): ?>
                                        <div class="alert alert-danger">
                                            <?php echo $error; ?>
                                        </div>
                                    <?php endif ?>
                                    <div class="form-group">
                                        <input type="text" class="form-control" placeholder="Username" name="username">
                                    </div>
                                    <div class="form-group">
                                        <input type="password" class="form-control" placeholder="Password" name="password">
                                    </div>
                                    <button class="btn login-form__btn submit w-100">Sign In</button>
                                </form>
                                <p class="mt-5 login-form__footer">Dont have account? <a href="/register.html" class="text-primary">Sign Up</a> now</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    

    <script src="/assets/js/apiclient.js"></script>

    <script type="text/javascript">
      window.addEventListener("load",function(){
        // document.querySelector("form").addEventListener("submit",function(){
        //   event.preventDefault();
        //   let frm=new FormData(this);
        //   let that = this;
        //   apiClient.post("nrastp/?action=login",frm,"",function(dt){
        //     if (dt.error && dt.error.length > 0) {
        //       console.log(that);
        //       that.querySelector(".alert").classList.remove("d-none");
        //       that.querySelector(".alert").innerText = dt.error;
        //     }else{
        //       setCookie("nrastpuser",JSON.stringify(dt.user));
        //       window.location.assign("/dashboard/index.html");
        //     }
        //   });
        // })
      });
    </script>
    <script type="text/javascript">
        window.addEventListener("load",function(){
            setCookie("nrastpuser","",-1);
        });
    </script>

    <!--**********************************
        Scripts
    ***********************************-->
    
</body>
</html>





