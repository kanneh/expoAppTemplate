<?php require "head.php" ?>

<body>

<?php require "header.php"?>

<?php include "hero.php" ?>

  <main id="main">

    <!-- ======= Clients Section ======= -->
    <!--<section id="clients" class="clients section-bg">
      <div class="container">

        <div class="row" data-aos="zoom-in">

          <div class="col-lg-2 col-md-4 col-6 d-flex align-items-center justify-content-center">
            <img src="assets/img/clients/client-1.png" class="img-fluid" alt="">
          </div>

          <div class="col-lg-2 col-md-4 col-6 d-flex align-items-center justify-content-center">
            <img src="assets/img/clients/client-2.png" class="img-fluid" alt="">
          </div>

          <div class="col-lg-2 col-md-4 col-6 d-flex align-items-center justify-content-center">
            <img src="assets/img/clients/client-3.png" class="img-fluid" alt="">
          </div>

          <div class="col-lg-2 col-md-4 col-6 d-flex align-items-center justify-content-center">
            <img src="assets/img/clients/client-4.png" class="img-fluid" alt="">
          </div>

          <div class="col-lg-2 col-md-4 col-6 d-flex align-items-center justify-content-center">
            <img src="assets/img/clients/client-5.png" class="img-fluid" alt="">
          </div>

          <div class="col-lg-2 col-md-4 col-6 d-flex align-items-center justify-content-center">
            <img src="assets/img/clients/client-6.png" class="img-fluid" alt="">
          </div>

        </div>

      </div>
    </section>--><!-- End Cliens Section -->

    <!-- ======= Tax Calender Section ======= -->
    <!-- <section id="taxcalender" class="about">
      <div class="container" data-aos="fade-up">

        <div class="section-title">
          <h2>Tax Calender</h2>
          <p>Click on cells marked with red circles to know more.</p>
        </div>

        <div class="row content">
          <div id="taxcalenderboard"></div>
        </div>
        <script type="text/javascript" src="/assets/js/calender.js"></script>
        <script src="/assets/js/apiclient.js"></script>
        <script src="/assets/js/documentviewer.js"></script>
        <script src="/assets/js/modal.js"></script>
        <link rel="stylesheet" type="text/css" href="/assets/css/modal.css">

        
        <script type="text/javascript">
          let calender=new Calender({year:(new Date()).getFullYear()});
          window.addEventListener("load",function(){
            calender.draw(document.getElementById("taxcalenderboard"));
            apiClient.get("nrastp/taxcalendar/?action=getall&title=&detail=","",function(dt){
                if(dt.error.length > 0){
                    console.log(dt.error);
                }else{
                  dt.data.forEach(ev=>{
                    ev.days.forEach(dy=>{
                      ev.day=dy;
                      ev.month=ev.months;

                      let evt=new CalenderEvent(ev);
                      calender.events.push(evt);
                    })
                  });
                  calender.draw(document.getElementById("taxcalenderboard")); 
                }
            });
          });
        </script>
      </div>
    </section> -->
    <!-- End About Us Section -->

    <!-- ======= Tax Calculators Section ======= -->
    <!-- <section id="taxcalculators" class="pricing section-bg">
      <div class="container" data-aos="fade-up">

        <div class="section-title">
          <h2>Tax Calculators</h2>
          <p>Calculate with NRA</p>
          <button class="btn" onclick="viewCalculator(0)">PAYE</button>
          <button class="btn" onclick="viewCalculator(1)">PIT</button>
          <button class="btn" onclick="viewCalculator(2)">WHT</button>
          <button class="btn" onclick="viewCalculator(3)">GST</button>
          <button class="btn" onclick="viewCalculator(4)">RIT</button>
        </div>

        <div class="row" style="padding:0;">
          <div class="calculator-panel col-lg-8 offset-lg-2">
            <div class="cl-inner">-->
              <!-- ========PAYE============= -->
              <!--<div class="cl-item shadow active">
                <div style="display: flex;">
                  <button class="prv btn">Prev</button>
                  <div class="h2 text-center border-bottom pt-3" style="flex-basis: 100%;">PAYE Calculator</div>
                  <button class="next btn">Next</button>
                </div>
                <div id="calpaye" class="p-3">
                  <div>
                    <div style="margin-bottom:30px;text-align: justify;">
                      Pay As You Earn (PAYE) Tax is tax paid by employees of organisations. The PAYE Tax calculation for residents for tax purposes is determined by rates specified by the First Schedule of the Income Tax Act 2000 as amended, with a maximum rate of 30%. Employers are obligated to withhold the PAYE Tax and pay to the National Revenue Authority by the 15th of the month following the month for which the tax was deducted.
                    </div>
                    <div class="w-75 m-auto">
                      <div class="mb-2">
                        <label class="callabel">Basic Salary</label>
                        <input type="text" class="form-control" name="salary" placeholder="Basic Salary">
                      </div>
                      <div class="mb-2">
                        <label class="callabel">Total Monthly Other Income</label>
                        <input type="text" class="form-control" name="otherincome" placeholder="Other Income">
                      </div>
                      <div class="mb-2">
                        <label class="callabel">Total Monthly Allowance</label>
                        <input type="text" class="form-control" name="allowance" placeholder="Total Allowance">
                      </div>
                      <div class="mb-2">
                        <label class="callabel">Total Monthly Deductions</label>
                        <input type="text" class="form-control" name="deductions" placeholder="Total Deductions">
                      </div>
                    </div>
                  </div>
                  <div class="m-auto" style="width: 90%;">
                    <div class="mt-3">
                      <button class="btn btn-primary btncal">Calculate</button>
                      <button class="btn btn-dark btnclear">Clear</button>
                    </div>
                    <hr class="mb-2">
                    <div class="row" style="padding: 0;">
                      <div class="col-md-6">
                        <div class="border-bottom border-right">
                          <div class="calrlabel text-primary">PAYE TAX</div>
                          <div class="calrvalue vpaye">NLe 0.00</div>
                        </div>
                        <div class="border-bottom border-right">
                          <div class="calrlabel text-primary">Other Taxes</div>
                          <div class="calrvalue votax">NLe 0.00</div>
                        </div>
                        <div class="border-right">
                          <div class="calrlabel text-primary">Take Home</div>
                          <div class="calrvalue vtakehome">NLe 0.00</div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="border-bottom">
                          <div class="calrlabel text-primary">NASSIT Employee</div>
                          <div class="calrvalue venassit">NLe 0.00</div>
                        </div>
                        <div class="border-bottom">
                          <div class="calrlabel text-primary">NASSIT Employer</div>
                          <div class="calrvalue vernassit">NLe 0.00</div>
                        </div>
                        <div>
                          <div class="calrlabel text-primary">Total NASSIT</div>
                          <div class="calrvalue vnassit">NLe 0.00</div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <script type="text/javascript">
                    window.addEventListener("load",function(){
                      let payepanel=document.querySelector("#calpaye");

                      let salary=payepanel.querySelector("input[name='salary']");
                      let otherincome=payepanel.querySelector("input[name='otherincome']");
                      let allowance=payepanel.querySelector("input[name='allowance']");
                      let deductions=payepanel.querySelector("input[name='deductions']");
                      let btncal=payepanel.querySelector(".btncal");
                      let btnclear=payepanel.querySelector(".btnclear");

                      let rpayee=payepanel.querySelector(".vpaye");
                      let remployeenassit=payepanel.querySelector(".venassit");
                      let remployernassit=payepanel.querySelector(".vernassit");
                      let rnassit=payepanel.querySelector(".vnassit");
                      let rotax=payepanel.querySelector(".votax");
                      let rtakehome=payepanel.querySelector(".vtakehome");

                      let calculatepaye=function(){
                        let sal=parseFloat(salary.value.length > 0?salary.value.replace(/,/g,""):"0");
                        let oin=parseFloat(otherincome.value.length > 0?otherincome.value.replace(/,/g,""):"0");
                        let alw=parseFloat(allowance.value.length > 0 ? allowance.value.replace(/,/g,""):"0");
                        let dec=parseFloat(deductions.value.length > 0 ? deductions.value.replace(/,/g,""):"0");

                        let nase= 0.05*sal;
                        let naser=nase*2;
                        let balsal= sal - nase;
                        let tincome=balsal + oin;

                        console.log(tincome);
                        let balaftmin = tincome - 600;
                        console.log(balaftmin)
                        let payetax=0;
                        if(balaftmin > 600){
                          payetax+=600*0.15;
                          balaftmin-=600;
                        }else if(balaftmin > 0){
                          payetax+=balaftmin*0.15;
                          balaftmin=0;
                        }
                        if(balaftmin > 600){
                          payetax+=600*0.2;
                          balaftmin-=600;
                        }else if(balaftmin > 0){
                          payetax+=balaftmin*0.2;
                          balaftmin=0;
                        }
                        if(balaftmin > 600){
                          payetax+=600*0.25;
                          balaftmin-=600;
                        }else if(balaftmin > 0){
                          payetax+=balaftmin*0.25;
                          balaftmin=0;
                        }
                        if(balaftmin > 0){
                          payetax+=balaftmin*0.3;
                        }

                        let th=tincome - payetax;

                        th+=alw-dec;

                        rpayee.innerHTML="NLe "+accountingValue(payetax);
                        rotax.innerHTML="NLe "+accountingValue(0.00);
                        rnassit.innerHTML="NLe "+accountingValue(nase+naser);
                        remployeenassit.innerHTML="NLe "+accountingValue(nase);
                        remployernassit.innerHTML="NLe "+accountingValue(naser);
                        rtakehome.innerHTML="NLe "+accountingValue(th);
                      }
                      new CommaSeperateInput({elem:salary});
                      new CommaSeperateInput({elem:otherincome});
                      new CommaSeperateInput({elem:allowance});
                      new CommaSeperateInput({elem:deductions});
                      btncal.addEventListener("click",calculatepaye);
                      btnclear.addEventListener("click",function(){
                        rpayee.innerHTML="NLe "+accountingValue(0);
                        rotax.innerHTML="NLe "+accountingValue(0.00);
                        rnassit.innerHTML="NLe "+accountingValue(0);
                        remployeenassit.innerHTML="NLe "+accountingValue(0);
                        remployernassit.innerHTML="NLe "+accountingValue(0);
                        rtakehome.innerHTML="NLe "+accountingValue(0);
                        salary.value="";
                        otherincome.value="";
                        allowance.value="";
                        deductions.value="";
                      })
                    });
                  </script>
                </div>
              </div>-->
              <!-- =======PIT============= -->
              <!--<div class="cl-item shadow">
                <div style="display: flex;">
                  <button class="prv btn">Prev</button>
                  <div class="h2 text-center border-bottom pt-3" style="flex-basis: 100%;">PIT Calculator</div>
                  <button class="next btn">Next</button>
                </div>
                <div class="p-3" id="calpit">
                  <div>
                    <div style="margin-bottom:30px;text-align: justify;">
                      Personal Income Tax (PIT) is an annual tax paid by individuals/sole proprietors in Sierra Leone on their personal income. The PIT calculation for tax purposes is determined by rates specified by the First Schedule of the Income Tax Act 2000 as amended, with a maximum rate of 30%. Idividuals are required to pay to the National Revenue Authority by not later than 120 days after the end of the year under review.
                    </div>
                    <div class="w-75 m-auto">
                      <div class="mb-2">
                        <label class="callabel">Total Annual Turnover</label>
                        <input type="text" class="form-control" name="otherincome" placeholder="Annual Turnover">
                      </div>
                      <div class="mb-2">
                        <label class="callabel">With</label>
                        <select class="form-control" name="businesswith">
                          <option value="yes">Proper Book Keeping</option>
                          <option value="no">No Book Keeping</option>
                        </select>
                      </div>
                    </div>
                  </div>
                  <div class="m-auto" style="width: 90%;">
                    <div class="mt-3">
                      <button class="btn btn-primary btncal">Calculate</button>
                      <button class="btn btn-dark btnclear">Clear</button>
                    </div>
                    <hr class="mb-2"> 
                    <div class="border-bottom mb-2">
                      <div class="calrlabel text-primary">Chargeable Income</div>
                      <div class="calrvalue vcincome">NLe 0.00</div>
                    </div>
                    <div class="border-bottom mb-2">
                      <div class="calrlabel text-primary">PIT</div>
                      <div class="calrvalue vpaye">NLe 0.00</div>
                    </div>
                    <div>
                      <div class="calrlabel text-primary">Income After Tax</div>
                      <div class="calrvalue vtakehome">NLe 0.00</div>
                    </div>
                  </div>
                </div>

                <script type="text/javascript">
                  window.addEventListener("load",function(){
                    let pitpanel=document.querySelector("#calpit");

                    let otherincome=pitpanel.querySelector("input[name='otherincome']");
                    let accstatus=pitpanel.querySelector("select[name='businesswith']");
                    let btncal=pitpanel.querySelector(".btncal");
                    let btnclear=pitpanel.querySelector(".btnclear");

                    let rpayee=pitpanel.querySelector(".vpaye");
                    let rchargeable=pitpanel.querySelector(".vcincome");
                    let rtakehome=pitpanel.querySelector(".vtakehome");

                    let calculatepaye=function(){
                      let oin=parseFloat(otherincome.value.length > 0?otherincome.value.replace(/,/g,""):"0");
                      let alw=accstatus.value;

                      let tincome=oin;
                      if (alw == "yes") {
                        tincome*=0.15;
                      }else {
                        tincome*=0.2;
                      }

                      let balaftmin = tincome - 7200;
                      let payetax=0;
                      if (tincome > 7200) {
                        if(balaftmin > 7200){
                          payetax+=7200*0.15;
                          balaftmin-=7200;
                        }else{
                          payetax+=balaftmin*0.15;
                          balaftmin=0;
                        }
                        if(balaftmin > 7200){
                          payetax+=7200*0.2;
                          balaftmin-=7200;
                        }else{
                          payetax+=balaftmin*0.15;
                          balaftmin=0;
                        }
                        if(balaftmin > 7200){
                          payetax+=7200*0.25;
                          balaftmin-=7200;
                        }else{
                          payetax+=balaftmin*0.15;
                          balaftmin=0;
                        }

                        payetax+=balaftmin*0.3;
                      }

                      let th=oin - payetax;

                      rpayee.innerHTML="NLe "+accountingValue(payetax);
                      rchargeable.innerHTML="NLe "+accountingValue(tincome);
                      rtakehome.innerHTML="NLe "+accountingValue(th);
                    }
                    new CommaSeperateInput({elem:otherincome});
                    btncal.addEventListener("click",calculatepaye);
                    btnclear.addEventListener("click",function(){
                      rpayee.innerHTML="NLe "+accountingValue(0);
                      rchargeable.innerHTML="NLe "+accountingValue(0);
                      rtakehome.innerHTML="NLe "+accountingValue(0);
                      otherincome.value="";
                    });
                  });
                </script>
              </div>-->
              <!-- ==========WHT=========== -->
              <!--<div class="cl-item shadow">
                <div style="display: flex;">
                  <button class="prv btn">Prev</button>
                  <div class="h2 text-center border-bottom pt-3" style="flex-basis: 100%;">With Holding Tax Calculator</div>
                  <button class="next btn">Next</button>
                </div>
                <div class="p-3" id="calwth">
                  <div>
                    <div style="margin-bottom:30px;text-align: justify;">
                      With Holding Tax (WHT) is a tax that is leaved on the value contracts offered in Sierra Leone inline with (section and tax law). For National contractors, it is 5% of the contract value whilest for foriegn contractors, it is 10% of the contract value. In addition to the 5% or 10%, there is 0.5% levy as contribution to the free health care and 1% education levy.
                    </div>
                    <div class="w-75 m-auto">
                      <div class="mb-2">
                        <label class="callabel">Contract Value</label>
                        <input type="text" class="form-control" name="otherincome" placeholder="Contract Value">
                      </div>
                      <div class="mb-2">
                        <label class="callabel">Type</label>
                        <select class="form-control" name="type">
                          <option value="yes">Local</option>
                          <option value="no">Foriegn</option>
                        </select>
                      </div>
                    </div>
                  </div>
                  <div class="m-auto" style="width: 90%;">
                    <div class="mt-3">
                      <button class="btn btn-primary btncal">Calculate</button>
                      <button class="btn btn-dark btnclear">Clear</button>
                    </div>
                    <hr class="mb-2">
                    <div class="mb-2 border-bottom">
                      <div class="calrlabel text-primary">Tax</div>
                      <div class="calrvalue vl5">NLe 0.00</div>
                    </div>
                    <div class="mb-2 border-bottom">
                      <div class="calrlabel text-primary">Health Care Contribution</div>
                      <div class="calrvalue vl55">NLe 0.00</div>
                    </div>
                    <div class="mb-2 border-bottom">
                      <div class="calrlabel text-primary">Education Levy</div>
                      <div class="calrvalue vl1">NLe 0.00</div>
                    </div>
                    <div class="mb-2">
                      <div class="calrlabel text-primary">Contract Value After Tax</div>
                      <div class="calrvalue vlv">NLe 0.00</div>
                    </div>
                  </div>
                </div>
                <script type="text/javascript">
                  window.addEventListener("load",function(){
                    let pitpanel=document.querySelector("#calwth");

                    let contractvalue=pitpanel.querySelector("input[name='otherincome']");
                    let contracttype=pitpanel.querySelector("select[name='type']");
                    let btncal=pitpanel.querySelector(".btncal");
                    let btnclear=pitpanel.querySelector(".btnclear");

                    let rl5=pitpanel.querySelector(".vl5");
                    let rl55=pitpanel.querySelector(".vl55");
                    let rl1=pitpanel.querySelector(".vl1");
                    let rlv=pitpanel.querySelector(".vlv");

                    let calculatepaye=function(){
                      let ctv=parseFloat(contractvalue.value.length > 0?contractvalue.value.replace(/,/g,""):"0");
                      let ctype=contracttype.value;

                      let l5=(ctv - 1000)*0.05;
                      if (ctype=="no") {
                        l5*=2;
                      }
                      let l55=(ctv - 1000)*0.005;
                      let l1=(ctv - 1000)*0.01;
                      let lv=ctv - (l5 + l55 + l1);

                      rl1.innerHTML="NLe "+accountingValue(l1);
                      rl5.innerHTML="NLe "+accountingValue(l5);
                      rl55.innerHTML="NLe "+accountingValue(l55);
                      rlv.innerHTML="NLe "+accountingValue(lv);
                    }
                    new CommaSeperateInput({elem:contractvalue});
                    btncal.addEventListener("click",calculatepaye);
                    btnclear.addEventListener("click",function(){
                      rl5.innerHTML="NLe "+accountingValue(0);
                      rl55.innerHTML="NLe "+accountingValue(0);
                      rlv.innerHTML="NLe "+accountingValue(0);
                      contractvalue.value="";
                    })
                  });
                </script>
              </div>-->
              <!-- ==========GST=========== -->
              <!--<div class="cl-item shadow">
                <div style="display: flex;">
                  <button class="prv btn">Prev</button>
                  <div class="h2 text-center border-bottom pt-3" style="flex-basis: 100%;">GST Calculator</div>
                  <button class="next btn">Next</button>
                </div>
                <div class="p-3" id="calgst">
                  <div>
                    <div style="margin-bottom:30px;text-align: justify;">
                      Goods and Services Tax (GST) is a tax that is leaved on goods sold or services offered in Sierra Leone inline with the Goods and Services Act 2015.
                    </div>
                    <div class="w-75 m-auto">
                      <div class="mb-2">
                        <label class="callabel">GST exclusive Sales</label>
                        <input type="text" class="form-control" name="sales" placeholder="Sales not including GST">
                      </div>
                      <div class="mb-2">Taxable Purchases & Expenses Excluding GST</div>
                      <hr class="bg-primary mb-2">
                      <div class="mb-2">
                        <label class="callabel">GST exclusive Local Purchase</label>
                        <input type="text" class="form-control" name="localpurchase" placeholder="local purchase not including GST">
                      </div>
                      <div class="mb-2">
                        <label class="callabel">GST exclusive Imports</label>
                        <input type="text" class="form-control" name="imports" placeholder="Imports not including GST">
                      </div>
                    </div>
                  </div>
                  <div class="m-auto" style="width: 90%;">
                    <div class="mt-3">
                      <button class="btn btn-primary btncal">Calculate</button>
                      <button class="btn btn-dark btnclear">Clear</button>
                    </div>
                    <hr class="mb-2">
                    <div class="row">
                      <div class="col-md-6">
                        <div class="mb-2 border-bottom">
                          <div class="calrlabel text-primary">GST on Sales (output tax)</div>
                          <div class="calrvalue vgstsales">NLe 0.00</div>
                        </div>
                        <div class="mb-2 border-bottom">
                          <div class="calrlabel text-primary">GST on Local Purchase</div>
                          <div class="calrvalue vgstlocalpurchase">NLe 0.00</div>
                        </div>
                        <div class="mb-2">
                          <div class="calrlabel text-primary">GST on Imports</div>
                          <div class="calrvalue vgstimports">NLe 0.00</div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="mb-2 border-bottom">
                          <div class="calrlabel text-primary">Input GST (Allowable Deduction)</div>
                          <div class="calrvalue vgstdeductions">NLe 0.00</div>
                        </div>
                        <div class="mb-2 border-bottom">
                          <div class="calrlabel text-primary">Net GST to be paid to NRA or credit due</div>
                          <div class="calrvalue vgstnet">NLe 0.00</div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <script type="text/javascript">
                  window.addEventListener("load",function(){
                    let pitpanel=document.querySelector("#calgst");

                    let sales=pitpanel.querySelector("input[name='sales']");
                    let localpurchase=pitpanel.querySelector("input[name='localpurchase']");
                    let imports=pitpanel.querySelector("input[name='imports']");
                    let btncal=pitpanel.querySelector(".btncal");
                    let btnclear=pitpanel.querySelector(".btnclear");

                    let gstsales=pitpanel.querySelector(".vgstsales");
                    let gstlocalpurchase=pitpanel.querySelector(".vgstlocalpurchase");
                    let gstimports=pitpanel.querySelector(".vgstimports");
                    let gstdeductions=pitpanel.querySelector(".vgstdeductions");
                    let gstnet=pitpanel.querySelector(".vgstnet");

                    let calculatepaye=function(){
                      let csales=parseFloat(sales.value.length > 0?sales.value.replace(/,/g,""):"0");
                      let clocalpurchase=parseFloat(localpurchase.value.length > 0?localpurchase.value.replace(/,/g,""):"0");
                      let cimports=parseFloat(imports.value.length > 0?imports.value.replace(/,/g,""):"0");

                      let salesgst=csales*0.15;
                      let localpurchasegst=clocalpurchase*0.15;
                      let importsgst=cimports*0.15;
                      let deductionsgst=localpurchasegst+importsgst;
                      let netgst=salesgst - deductionsgst;

                      gstsales.innerHTML="NLe "+accountingValue(salesgst);
                      gstlocalpurchase.innerHTML="NLe "+accountingValue(localpurchasegst);
                      gstimports.innerHTML="NLe "+accountingValue(importsgst);
                      gstdeductions.innerHTML="NLe "+accountingValue(deductionsgst);
                      gstnet.innerHTML="NLe "+accountingValue(netgst);
                    }
                    new CommaSeperateInput({elem:sales});
                    new CommaSeperateInput({elem:localpurchase});
                    new CommaSeperateInput({elem:imports});
                    btncal.addEventListener("click",calculatepaye);
                    btnclear.addEventListener("click",function(){
                      gstsales.innerHTML="NLe "+accountingValue(0);
                      gstlocalpurchase.innerHTML="NLe "+accountingValue(0);
                      gstimports.innerHTML="NLe "+accountingValue(0);
                      gstdeductions.innerHTML="NLe "+accountingValue(0);
                      gstnet.innerHTML="NLe "+accountingValue(0);
                      imports.value="";
                      sales.value="";
                      localpurchase.value="";
                    })
                  });
                </script>
              </div>-->
              <!-- ==========RIT========== -->
              <!--<div class="cl-item shadow">
                <div style="display: flex;">
                  <button class="prv btn">Prev</button>
                  <div class="h2 text-center border-bottom pt-3" style="flex-basis: 100%;">Rental Income Tax Calculator</div>
                  <button class="next btn">Next</button>
                </div>
                <div class="p-3" id="calrit">
                  <div>
                    <div style="margin-bottom:30px;text-align: justify;">
                      Rental Income Tax (RIT) is a tax that is leaved on income made from propety rentals in Sierra Leone according to Rental Tax Law 2017.
                    </div>
                    <div class="w-75 m-auto">
                      <div class="mb-2">
                        <label class="callabel">Total Rent Collected</label>
                        <input type="text" class="form-control" name="rent" placeholder="Gross rent">
                      </div>
                      <div class="mb-2">
                        <label class="callabel">Tax Withheld at Source</label>
                        <input type="text" class="form-control" name="rentwth" placeholder="Tax withheld">
                      </div>
                    </div>
                  </div>
                  <div class="m-auto" style="width: 90%;">
                    <div class="mt-3">
                      <button class="btn btn-primary btncal">Calculate</button>
                      <button class="btn btn-dark btnclear">Clear</button>
                    </div>
                    <hr class="mb-2">
                    <div class="mb-2 border-bottom">
                      <div class="calrlabel text-primary">Maintenance Allowance</div>
                      <div class="calrvalue vmaintenance">NLe 0.00</div>
                    </div>
                    <div class="mb-2 border-bottom">
                      <div class="calrlabel text-primary">Tax Due</div>
                      <div class="calrvalue vtax">NLe 0.00</div>
                    </div>
                    <div class="mb-2 border-bottom">
                      <div class="calrlabel text-primary">Net Tax to be paid to NRA or credit due</div>
                      <div class="calrvalue vnettax">NLe 0.00</div>
                    </div>
                  </div>
                </div>
                <script type="text/javascript">
                  window.addEventListener("load",function(){
                    let pitpanel=document.querySelector("#calrit");

                    let inrent=pitpanel.querySelector("input[name='rent']");
                    let inrentwth=pitpanel.querySelector("input[name='rentwth']");
                    let btncal=pitpanel.querySelector(".btncal");
                    let btnclear=pitpanel.querySelector(".btnclear");

                    let otmaintenance=pitpanel.querySelector(".vmaintenance");
                    let ottax=pitpanel.querySelector(".vtax");
                    let otnettax=pitpanel.querySelector(".vnettax");

                    let calculatepaye=function(){
                      let crent=parseFloat(inrent.value.length > 0?inrent.value.replace(/,/g,""):"0");
                      let crentwth=parseFloat(inrentwth.value.length > 0?inrentwth.value.replace(/,/g,""):"0");

                      let chargeablerent = crent - 7200;
                      let maitenance=chargeablerent*0.1;
                      let tax=(chargeablerent - maitenance)*0.1;
                      let nettax=tax - crentwth;

                      otmaintenance.innerHTML="NLe "+accountingValue(maitenance);
                      ottax.innerHTML="NLe "+accountingValue(tax);
                      otnettax.innerHTML="NLe "+accountingValue(nettax);
                    }
                    new CommaSeperateInput({elem:inrent});
                    new CommaSeperateInput({elem:inrentwth});
                    btncal.addEventListener("click",calculatepaye);
                    btnclear.addEventListener("click",function(){
                      otmaintenance.innerHTML="NLe "+accountingValue(0);
                      ottax.innerHTML="NLe "+accountingValue(0);
                      otnettax.innerHTML="NLe "+accountingValue(0);
                      inrentwth.value="";
                      inrent.value="";
                    })
                  });
                </script>
              </div>
            </div>
          </div>
        </div>
        <script type="text/javascript">
          function viewCalculator(index) {
            let calitems=document.querySelectorAll(".cl-item");
            calitems.forEach(cl=>cl.classList.remove("active"));
            calitems[Math.abs(index) % calitems.length].classList.add("active");
          }
          window.addEventListener("load",function(){
            let calitems=document.querySelectorAll(".cl-item");
            let nextbutton=document.querySelector(".calculator-panel").querySelectorAll(".next");
            let prvbutton=document.querySelector(".calculator-panel").querySelectorAll(".prv");
            let currentIndex=0;
            let refreshCalculators=function(){
              calitems.forEach(cl=>cl.classList.remove("active"));
              calitems[Math.abs(currentIndex) % calitems.length].classList.add("active");
            }
            prvbutton.forEach(bt=>{
              bt.addEventListener("click",function(){
                currentIndex=currentIndex - 1;
                refreshCalculators();
              });
            })
            nextbutton.forEach(bt=>{
              bt.addEventListener("click",function(){
                currentIndex=currentIndex + 1;
                refreshCalculators();
              });
            })
          });
        </script>
        <style type="text/css">
          @keyframes reveal {
            from {
              clip-path: inset(0 0 0 100%);
            }
            to {
              clip-path: inset(0 0 0 0);
            }
          }
          @keyframes hide {
            from {
              clip-path: inset(0 0 0 0);
            }
            to {
              clip-path: inset(0 0 0 100%);
            }
          }
          .cl-item{
            display: none;
            animation: hide 0.4s
          }
          .cl-item.active{
            display: block;
          }
          .calculator-panel {
            position: relative;
            min-height: 300px;
          }
          .calculator-panel .cl-inner {
              height: 100%;
          }
        </style>
      </div>
    </section> -->
    <!-- End Pricing Section -->

    <!-- ======= Step by Step Guide Section ======= -->
    <!-- <section id="why-us" class="why-us section-bg">
      <div class="container-fluid" data-aos="fade-up">
        <div class="section-title">
          <h2>Step by Step guides & FAQs</h2>
          <p>Ask and it shall be answered</p>
          <input type="text" name="faqsearch" placeholder="Type here to search FAQs and step by step guides" class="form-control">
        </div>
        <div id="editor" class="row"></div>
        <script src="/static/ckeditor/ckeditor.js"></script>
        <style type="text/css">
            .faq {
                margin-bottom: 10px;
                overflow: auto;
                max-height: 400px;
            }
        </style>
        <script>
            var items=[];
            window.addEventListener("load",function(){
                apiClient.get("nrastp/faqs/?action=getrecent","",function(dt){
                    if (dt.error.length > 0) {
                        alert(dt.error);
                    }else{
                        items=dt.data;
                        document.querySelector("#editor").innerHTML=dt.data.map((dtt,indx)=>`<div class="faq col-md-6 p-1"><div class="card p-2">${dtt.content}</div></div>`).join("");
                    }
                });
                document.querySelector("input[name='faqsearch']").addEventListener("input",function(){
                  apiClient.get("nrastp/faqs/?action=getrecent&content="+this.value,"",function(dt){
                      if (dt.error.length > 0) {
                          alert(dt.error);
                      }else{
                          items=dt.data;
                          document.querySelector("#editor").innerHTML=dt.data.map((dtt,indx)=>`<div class="faq col-md-6 p-1"><div class="card p-2">${dtt.content}</div></div>`).join("");
                      }
                  });
                })
            });
        </script>

      </div>
    </section> -->
    <!-- End Why Us Section -->

    <!-- ======= Skills Section ======= -->
    <!--<section id="skills" class="skills">
      <div class="container" data-aos="fade-up">

        <div class="row">
          <div class="col-lg-6 d-flex align-items-center" data-aos="fade-right" data-aos-delay="100">
            <img src="assets/img/skills.png" class="img-fluid" alt="">
          </div>
          <div class="col-lg-6 pt-4 pt-lg-0 content" data-aos="fade-left" data-aos-delay="100">
            <h3>Voluptatem dignissimos provident quasi corporis voluptates</h3>
            <p class="fst-italic">
              Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore
              magna aliqua.
            </p>

            <div class="skills-content">

              <div class="progress">
                <span class="skill">HTML <i class="val">100%</i></span>
                <div class="progress-bar-wrap">
                  <div class="progress-bar" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
              </div>

              <div class="progress">
                <span class="skill">CSS <i class="val">90%</i></span>
                <div class="progress-bar-wrap">
                  <div class="progress-bar" role="progressbar" aria-valuenow="90" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
              </div>

              <div class="progress">
                <span class="skill">JavaScript <i class="val">75%</i></span>
                <div class="progress-bar-wrap">
                  <div class="progress-bar" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
              </div>

              <div class="progress">
                <span class="skill">Photoshop <i class="val">55%</i></span>
                <div class="progress-bar-wrap">
                  <div class="progress-bar" role="progressbar" aria-valuenow="55" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
              </div>

            </div>

          </div>
        </div>

      </div>
    </section>--><!-- End Skills Section -->

    <!-- ======= Services Section ======= -->
    <!--<section id="services" class="services section-bg">
      <div class="container" data-aos="fade-up">

        <div class="section-title">
          <h2>Services</h2>
          <p>Magnam dolores commodi suscipit. Necessitatibus eius consequatur ex aliquid fuga eum quidem. Sit sint consectetur velit. Quisquam quos quisquam cupiditate. Et nemo qui impedit suscipit alias ea. Quia fugiat sit in iste officiis commodi quidem hic quas.</p>
        </div>

        <div class="row">
          <div class="col-xl-3 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
            <div class="icon-box">
              <div class="icon"><i class="bx bxl-dribbble"></i></div>
              <h4><a href="">Lorem Ipsum</a></h4>
              <p>Voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi</p>
            </div>
          </div>

          <div class="col-xl-3 col-md-6 d-flex align-items-stretch mt-4 mt-md-0" data-aos="zoom-in" data-aos-delay="200">
            <div class="icon-box">
              <div class="icon"><i class="bx bx-file"></i></div>
              <h4><a href="">Sed ut perspici</a></h4>
              <p>Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore</p>
            </div>
          </div>

          <div class="col-xl-3 col-md-6 d-flex align-items-stretch mt-4 mt-xl-0" data-aos="zoom-in" data-aos-delay="300">
            <div class="icon-box">
              <div class="icon"><i class="bx bx-tachometer"></i></div>
              <h4><a href="">Magni Dolores</a></h4>
              <p>Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia</p>
            </div>
          </div>

          <div class="col-xl-3 col-md-6 d-flex align-items-stretch mt-4 mt-xl-0" data-aos="zoom-in" data-aos-delay="400">
            <div class="icon-box">
              <div class="icon"><i class="bx bx-layer"></i></div>
              <h4><a href="">Nemo Enim</a></h4>
              <p>At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis</p>
            </div>
          </div>

        </div>

      </div>
    </section>--><!-- End Services Section -->

    <!-- ======= Cta Section ======= -->
    <!--<section id="cta" class="cta">
      <div class="container" data-aos="zoom-in">

        <div class="row">
          <div class="col-lg-9 text-center text-lg-start">
            <h3>Call To Action</h3>
            <p> Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
          </div>
          <div class="col-lg-3 cta-btn-container text-center">
            <a class="cta-btn align-middle" href="#">Call To Action</a>
          </div>
        </div>

      </div>
    </section>--><!-- End Cta Section -->

    <!-- ======= Portfolio Section ======= -->
    <!-- <section id="portfolio" class="portfolio">
      <div class="container" data-aos="fade-up">

        <div class="section-title">
          <h2>Check With NRA</h2>
          <p>Verify NRA issued documents</p>
        </div>
        <div id="vNoLogin">
          Be our partner today by signing up on this plateform. <br> As a registered member you can:
          <ol>
            <li>Verify TIN provided to you by other taxpayers</li>
            <li>Manage all your NRA liabilities from a single point.</li>
            <li>Calculate bulk taxes ie. PAYE for all your employees and can save your calculation for future use.</li>
          </ol>
          click <a href="/register.html">here</a> to start your partnership with NRA.
        </div>
        <div id="vLogin" style="display:none;">
          <div class="row mb-5">
            <div class="col-md-12">
              <p>Verify Tax Clearance Certificate</p>
              <input type="text" name="cnumber" placeholder="Certificate Number Here">
              <input type="text" name="vIndTIN" placeholder="TIN Here">
              <button class="btn" onclick="verifyCertificate(this)">Go</button>
              <div></div>
            </div>
          </div>
          <script type="text/javascript">
            function verifyCertificate(that) {
              waitdialog.show()
              let frm = new FormData();
              frm.append("cert",that.previousElementSibling.previousElementSibling.value);
              let businessname=that.previousElementSibling.value;
              apiClient.post("nrastp/itas/?action=certificate",frm,"",function(dt){
                waitdialog.hide();
                log(dt);
                if(dt.responseError.length > 0){
                  that.nextElementSibling.innerHTML=`<div class="alert alert-danger">An error occured please try again later</div>`;
                }else if(dt.response.resultCode === "FAILURE"){
                  that.nextElementSibling.innerHTML=`<div class="alert alert-danger">Invalid Entries</div>`;
                }else if(dt.response.resultCode === "SUCCESS"){
                  if (dt.response.TAXPAYER_TIN.toLowerCase() == businessname.toLowerCase()) {
                    if (dt.response.status) {
                      that.nextElementSibling.innerHTML=`<div class="alert alert-success">Valid</div>`;
                      return;
                    }
                    that.nextElementSibling.innerHTML=`<div class="alert alert-danger">Expired</div>`;
                    return;
                  }
                  that.nextElementSibling.innerHTML=`<div class="alert alert-danger">Invalid TIN for this certificate.</div>`;
                }
              });
            }
          </script>
          <div class="row">
            <div class="col-md-6">
              <p>Verify Individual TIN</p>
              <input type="text" name="vIndTIN" placeholder="TIN Here">
              <button class="btn" onclick="verifyIndividualTin(this)">Go</button>
              <div></div>
            </div>
            <div class="col-md-6">
              <p>Verify Business TIN</p>
              <input type="text" name="vBusTIN" placeholder="Business TIN Here">
              <input type="text" name="vBusName" placeholder="Business Name Here">
              <button class="btn" onclick="verifyBusinessTin(this)">Go</button>
              <div></div>
            </div>
          </div>
          <script type="text/javascript">
            function verifyIndividualTin(that) {
              waitdialog.show()
              let frm = new FormData();
              frm.append("tin",that.previousElementSibling.value);
              apiClient.post("nrastp/itas/?action=tin",frm,"",function(dt){
                waitdialog.hide();
                log(dt);
                if(dt.responseError.length > 0){
                  that.nextElementSibling.innerHTML=`<div class="alert alert-danger">An error occured please try again later ${dt.responseError}</div>`;
                }else if(dt.response.resultCode === "FAILURE"){
                  that.nextElementSibling.innerHTML=`<div class="alert alert-danger">Invalid</div>`;
                }else if(dt.response.resultCode === "SUCCESS"){
                  that.nextElementSibling.innerHTML=`<div class="alert alert-success">Valid</div>`;
                }
              });
            }
            function verifyBusinessTin(that) {
              waitdialog.show()
              let frm = new FormData();
              frm.append("tin",that.previousElementSibling.previousElementSibling.value);
              let businessname=that.previousElementSibling.value;
              apiClient.post("nrastp/itas/?action=tin",frm,"",function(dt){
                waitdialog.hide();
                log(dt);
                if(dt.responseError.length > 0){
                  that.nextElementSibling.innerHTML=`<div class="alert alert-danger">An error occured please try again later</div>`;
                }else if(dt.response.resultCode === "FAILURE"){
                  that.nextElementSibling.innerHTML=`<div class="alert alert-danger">Invalid Entries</div>`;
                }else if(dt.response.resultCode === "SUCCESS"){
                  if (dt.response.bname.toLowerCase() == businessname.toLowerCase()) {
                    that.nextElementSibling.innerHTML=`<div class="alert alert-success">Valid</div>`;
                    return;
                  }
                  that.nextElementSibling.innerHTML=`<div class="alert alert-danger">Invalid Business name & TIN combination.</div>`;
                }
              });
            }
          </script>
        </div>

      </div>
    </section> -->
    <!-- End Portfolio Section -->

    <!-- ======= Team Section ======= -->
    <!-- <section id="resources" class="team section-bg">
      <div class="container" data-aos="fade-up">

        <div class="section-title">
          <h2>Resources</h2>
          <p>Get familiar with the laws arround tax in Sierra Leone</p>
        </div>

        <div class="row">

          <div class="col-lg-6">
            <div class="member d-flex align-items-start" data-aos="zoom-in" data-aos-delay="100">
              <div class="card-body">
                  <div class="card-title">
                      <h4>Tax Laws</h4>
                  </div>
                  <div class="table-responsive">
                      <table class="table table-hover" id="RTaxLawTable">
                          <tbody>
                              
                          </tbody>
                      </table>
                  </div>
              </div>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="member d-flex align-items-start" data-aos="zoom-in" data-aos-delay="100">
              <div class="card-body">
                  <div class="card-title">
                      <h4>Finance Acts & Other Regulations</h4>
                  </div>
                  <div class="table-responsive">
                      <table class="table table-hover" id="ROtherPoliciesTable">
                          <tbody>
                              
                          </tbody>
                      </table>
                  </div>
              </div>
            </div>
          </div>

        </div>

        <script type="text/javascript">
          window.addEventListener("load",function(){
            apiClient.get("nrastp/taxlaws/?action=getrecent","",function(dt){
                if(dt.error.length > 0){
                    console.log(dt.error);
                }else{
                  let hstr="";
                  for (var i = 0; i < dt.data.length; i++) {
                    hstr+=`<tr style="cursor:pointer;" onclick="viewDocument('${dt.data[i].title}','${apiClient.baseurl+"nrastp/taxlaws/"+dt.data[i].path}')"><td>${i+1}</td><td>${dt.data[i].title}</td></tr>`;
                  }
                  document.querySelector("#RTaxLawTable").innerHTML=hstr;
                }
            });
            apiClient.get("nrastp/policies/?action=getrecent","",function(dt){
                if(dt.error.length > 0){
                    console.log(dt.error);
                }else{
                  let hstr="";
                  for (var i = 0; i < dt.data.length; i++) {
                    hstr+=`<tr style="cursor:pointer;" onclick="viewDocument('${dt.data[i].title}','${apiClient.baseurl+"nrastp/policies/"+dt.data[i].path}')"><td>${i+1}</td><td>${dt.data[i].title}</td></tr>`;
                  }
                  document.querySelector("#ROtherPoliciesTable").innerHTML=hstr;
                }
            });
          });
          function viewDocument(tt,pth) {
            new DocumentViewer({url:pth,title:tt});
          }
        </script>
      </div>
    </section> -->
    <!-- End Team Section -->

    <!-- ======= Frequently Asked Questions Section ======= -->
    <!--<section id="faq" class="faq section-bg">
      <div class="container" data-aos="fade-up">

        <div class="section-title">
          <h2>Frequently Asked Questions</h2>
          <p>Magnam dolores commodi suscipit. Necessitatibus eius consequatur ex aliquid fuga eum quidem. Sit sint consectetur velit. Quisquam quos quisquam cupiditate. Et nemo qui impedit suscipit alias ea. Quia fugiat sit in iste officiis commodi quidem hic quas.</p>
        </div>

        <div class="faq-list">
          <ul>
            <li data-aos="fade-up" data-aos-delay="100">
              <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse" class="collapse" data-bs-target="#faq-list-1">Non consectetur a erat nam at lectus urna duis? <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
              <div id="faq-list-1" class="collapse show" data-bs-parent=".faq-list">
                <p>
                  Feugiat pretium nibh ipsum consequat. Tempus iaculis urna id volutpat lacus laoreet non curabitur gravida. Venenatis lectus magna fringilla urna porttitor rhoncus dolor purus non.
                </p>
              </div>
            </li>

            <li data-aos="fade-up" data-aos-delay="200">
              <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse" data-bs-target="#faq-list-2" class="collapsed">Feugiat scelerisque varius morbi enim nunc? <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
              <div id="faq-list-2" class="collapse" data-bs-parent=".faq-list">
                <p>
                  Dolor sit amet consectetur adipiscing elit pellentesque habitant morbi. Id interdum velit laoreet id donec ultrices. Fringilla phasellus faucibus scelerisque eleifend donec pretium. Est pellentesque elit ullamcorper dignissim. Mauris ultrices eros in cursus turpis massa tincidunt dui.
                </p>
              </div>
            </li>

            <li data-aos="fade-up" data-aos-delay="300">
              <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse" data-bs-target="#faq-list-3" class="collapsed">Dolor sit amet consectetur adipiscing elit? <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
              <div id="faq-list-3" class="collapse" data-bs-parent=".faq-list">
                <p>
                  Eleifend mi in nulla posuere sollicitudin aliquam ultrices sagittis orci. Faucibus pulvinar elementum integer enim. Sem nulla pharetra diam sit amet nisl suscipit. Rutrum tellus pellentesque eu tincidunt. Lectus urna duis convallis convallis tellus. Urna molestie at elementum eu facilisis sed odio morbi quis
                </p>
              </div>
            </li>

            <li data-aos="fade-up" data-aos-delay="400">
              <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse" data-bs-target="#faq-list-4" class="collapsed">Tempus quam pellentesque nec nam aliquam sem et tortor consequat? <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
              <div id="faq-list-4" class="collapse" data-bs-parent=".faq-list">
                <p>
                  Molestie a iaculis at erat pellentesque adipiscing commodo. Dignissim suspendisse in est ante in. Nunc vel risus commodo viverra maecenas accumsan. Sit amet nisl suscipit adipiscing bibendum est. Purus gravida quis blandit turpis cursus in.
                </p>
              </div>
            </li>

            <li data-aos="fade-up" data-aos-delay="500">
              <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse" data-bs-target="#faq-list-5" class="collapsed">Tortor vitae purus faucibus ornare. Varius vel pharetra vel turpis nunc eget lorem dolor? <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
              <div id="faq-list-5" class="collapse" data-bs-parent=".faq-list">
                <p>
                  Laoreet sit amet cursus sit amet dictum sit amet justo. Mauris vitae ultricies leo integer malesuada nunc vel. Tincidunt eget nullam non nisi est sit amet. Turpis nunc eget lorem dolor sed. Ut venenatis tellus in metus vulputate eu scelerisque.
                </p>
              </div>
            </li>

          </ul>
        </div>

      </div>
    </section>--><!-- End Frequently Asked Questions Section -->


    <?php
        $mds = scandir(__DIR__."/../../modules");
        foreach ($mds as $mdd) {
            if($mdd != "." && $mdd != ".."){
                $mdconf = __DIR__."/../../modules/".$mdd."/config.php";
                $mdlanding = __DIR__."/../../modules/".$mdd."/landing.php";
                if(file_exists($mdlanding)){
                    include $mdconf;
                    include $mdlanding;
                }
            }
        }
    ?>
  </main><!-- End #main -->

<?php include "footer.php"; ?>

  <div id="preloader"></div>
  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <?php require "postscripts.php"; ?>

</body>

</html>