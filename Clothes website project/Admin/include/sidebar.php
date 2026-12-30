<div class="row">
            <div class="col-12 col-md-2 top_side m-0 p-0">
                   <h3 class="text-center pt-4 pb-3">Perfect Fit <span>.</span></h3>
                   <span class="fas fa-bars" onclick="bars()" id="bars"></span>
                   
                <div id="menu" >
                    <nav>
                       <div id="dash">
                            <a href="#"> <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                       </div>

                        <a href="#" onclick="show1()"> <i class="fa-brands fa-product-hunt"></i> Products </a>

                        <div id="menu1">
                            <a href="add.php"> <i class="fas fa-plus"></i> Add</a>
                            <a href="productlist.php"> <i class="fas fa-eye"></i> View</a>
                        </div>

                        <a href="#" onclick="show2()"> <i class="fa fa-shopping-cart"></i> Orders </a>


                        <div id="menu2">
                            <a href="orderview.php"> <i class="fas fa-eye"></i> View</a>
                        </div> 

                        <a href="#" onclick="show3()"> <i class="fas fa-users"></i> Customers 
                        </a>

                        <div id="menu3">
                            <a href="userdetailview.php"> <i class="fas fa-eye"></i> View</a>
                        </div>

                        <a href="#" onclick="show4()"> <i class="far fa-calendar-check" id="pay"></i> Transactions </a>

                        <div id="menu4">
                            <a href="#"> <i class="fas fa-eye"></i> View</a>
                        </div>
                        </a>
            
                    </nav>
                </div>
            </div>



        <style>
            .top_side{
                box-shadow: rgba(0, 0, 0, 0.15) 2.4px 2.4px 3.2px;
            }
            .top_side h3{
                color: #000;
            }
            .top_side span{
                color:#FFB200!important;
            }
           #dash{
            background-color: #FFB200;
            border-radius: 10px;
            width: 80%;
            display: block;
            margin: auto;
           }
           #dash a{
            color: #fff!important;
           }
            
            #menu nav a{
            color: #fff;
            text-decoration: none;
            display: block;
            font-size: 14px;
            padding-top: 13px;
            padding-bottom: 13px;
            font-weight: 600;
            padding-left: 15px!important;
            color: #000;

        }
        #menu nav i{
            padding-right: 15px;
        }

        #menu1 , #menu2, #menu3, #menu4 ,#menu5, #menu6, #menu7 {
            background-color: #FFB200;
            display: none;
            color: #fff!important;
            border-radius: 10px;
            width: 80%;
            margin: auto;

        }
        </style>


<script>
    function bars(){
    if(document.getElementById('menu').style.display == 'block'){
        document.getElementById('menu').style.display = 'none';
    }else{
        document.getElementById('menu').style.display = 'block';
    }
}

function show1(){
    if(document.getElementById('menu1').style.display == 'block'){
        document.getElementById('menu1').style.display = 'none';
        document.getElementById('drop1').className = 'fas fa-angle-left';

    }else{
        document.getElementById('menu1').style.display = 'block';
        
        document.getElementById('menu2').style.display = 'none';
        document.getElementById('menu3').style.display = 'none';
        document.getElementById('menu4').style.display = 'none';
        document.getElementById('menu5').style.display = 'none';
        document.getElementById('menu6').style.display = 'none';
    }

}

function show2(){
    if(document.getElementById('menu2').style.display == 'block'){
        document.getElementById('menu2').style.display = 'none';
        document.getElementById('drop2').className = 'fas fa-angle-left';

    }else{
        document.getElementById('menu2').style.display = 'block';
        document.getElementById('menu1').style.display = 'none';
        document.getElementById('menu3').style.display = 'none';
        document.getElementById('menu4').style.display = 'none';
        document.getElementById('menu5').style.display = 'none';
        document.getElementById('menu6').style.display = 'none';
    }

}
function show3(){
    if(document.getElementById('menu3').style.display == 'block'){
        document.getElementById('menu3').style.display = 'none';
        document.getElementById('drop3').className = 'fas fa-angle-left';

    }else{
        document.getElementById('menu3').style.display = 'block';
        document.getElementById('menu1').style.display = 'none';
        document.getElementById('menu2').style.display = 'none';
        document.getElementById('menu4').style.display = 'none';
        document.getElementById('menu5').style.display = 'none';
        document.getElementById('menu6').style.display = 'none';
    }

}
function show4(){
    if(document.getElementById('menu4').style.display == 'block'){
        document.getElementById('menu4').style.display = 'none';
        document.getElementById('drop4').className = 'fas fa-angle-left';

    }else{
        document.getElementById('menu4').style.display = 'block';
        document.getElementById('menu2').style.display = 'none';
        document.getElementById('menu3').style.display = 'none';
        document.getElementById('menu1').style.display = 'none';
        document.getElementById('menu5').style.display = 'none';
        document.getElementById('menu6').style.display = 'none';
    }

}
function show5(){
    if(document.getElementById('menu5').style.display == 'block'){
        document.getElementById('menu5').style.display = 'none';
        document.getElementById('drop5').className = 'fas fa-angle-left';

    }else{
        document.getElementById('menu5').style.display = 'block';
        document.getElementById('menu1').style.display = 'none';
        document.getElementById('menu2').style.display = 'none';
        document.getElementById('menu3').style.display = 'none';
        document.getElementById('menu4').style.display = 'none';
        document.getElementById('menu6').style.display = 'none';

    }

}
</script>
