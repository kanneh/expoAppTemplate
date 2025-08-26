<!-- ======= Header ======= -->
<header id="header" class="fixed-top ">
    <div class="container d-flex align-items-center">

      <h1 class="logo me-auto"><a href="<?php echo getAppUrl("") ?>">PSSL School ERP</a></h1>
      <!-- Uncomment below if you prefer to use an image logo -->
      <!-- <a href="index.html" class="logo me-auto"><img src="assets/img/logo.png" alt="" class="img-fluid"></a>-->

      <nav id="navbar" class="navbar">
        <ul>
        <li><a class="nav-link scrollto active" href="#hero">Home</a></li>
          <!-- <li><a class="nav-link scrollto" href="#taxcalender">Tax Calender</a></li>
          <li><a class="nav-link scrollto" href="#taxcalculators">Tax Calculators</a></li>
          <li><a class="nav-link scrollto" href="#resources">Resources</a></li>
          <li><a class="nav-link scrollto" href="#contact">Contact</a></li>
          <li><a class="nav-link scrollto" href="/verify">Verify</a></li> -->
            <?php
                $mds = scandir(__DIR__."/../../modules");
                foreach ($mds as $mdd) {
                    if($mdd != "." && $mdd != ".."){
                        $mdconf = __DIR__."/../../modules/".$mdd."/config.php";
                        $mdmenubar = __DIR__."/../../modules/".$mdd."/menubar.php";
                        if(file_exists($mdmenubar)){
                            include $mdconf;
                            include $mdmenubar;
                        }
                    }
                }
            ?>
          <?php if($currentUser->id): ?>
            <li id="mnDashboard"><a class="getstarted scrollto" href="<?php echo getCoreUrl("dashboard/") ?>">Back to Dashboard</a></li>
          <?php else: ?>
            <!-- <li id="mnSignup"><a class="nav-link scrollto" href="register.html">Sign Up</a></li> -->
            <li id="mnSignin"><a class="nav-link scrollto" href="<?php echo getCoreUrl('account/login.php'); ?>">Sign In</a></li>
            <li id="mnGetst"><a class="getstarted scrollto" href="#taxcalculators">Get Started</a></li>
          <?php endif ?>
        </ul>
        <i class="bi bi-list mobile-nav-toggle"></i>
      </nav><!-- .navbar -->
      <script type="text/javascript">
          window.addEventListener("load",function(){
              let ccu=getCookie("nrastpuser");
              if(ccu != null){
                  document.querySelector("#mnSignup").style.display="none";
                  document.querySelector("#mnSignin").style.display="none";
                  document.querySelector("#mnGetst").style.display="none";
                  document.querySelector("#mnDashboard").style.display="block";
              }
              // let wn = window.open("http://localhost:3000/",'','popup,noreferrer,width=500,height=500,menubar=no,resizable=no,titlebar=no,toolbar=no,location=no,left=100,top=200');
              // log(wn);
              // wn.addEventListener("load",function(){
              //   alert("Child Loaded");
              //   let frms = wn.document.querySelectorAll("form");
              //   frms.forEach(frm=>{
              //     frm.addEventListener("submit",function(){
              //       event.preventDefault();
              //       alert("Form Submited");
              //     })
              //   })
              // })
          });
      </script>
    </div>
  </header><!-- End Header -->