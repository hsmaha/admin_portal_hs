<!-- //<?php
echo $ids[0];
 var_dump($ids[0]);

?> //-->

<!DOCTYPE html>
<html lang="">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tabs</title>
    <!-- CSS -->
    <!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css"> -->
  <!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script> -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" integrity="sha384-1q8mTJOASx8j1Au+a5WDVnPi2lkFfwwEAa8hDDdjZlpLegxhjVME1fgjWPGmkzs7" crossorigin="anonymous">
<link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
<!-- JavaScript -->

    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous"> -->
    <!-- <style type="text/css">
        .product{
            margin: 55px;
            text-align: center;
            font-size: 20px;
            padding: 15px;
            border-radius: 10px;
            color: #fff;
            background-color: #008B8B;
        }
        .category{
            display: flex;
        }
        body{
            background-color: #d2d2d2;
        }
        .categorys{
            background-color: #fff;
            height: 500px;
        }
    </style> -->
</head>
<body>
    <!-- Tabs navs -->
    
    <div role="tabpanel" >
      <ul class="nav nav-tabs d-flex justify-content-center" role="tablist">
     
                            @foreach($ids as $id)
                            
                                @foreach($combo as $key => $cd_id)
                                    @if($id == $cd_id['id'] && $cd_id['name'] != "Humail")
                            <li role="presentation" class="tabClass text-center " >
                            <a id="{{ $cd_id['id']}}" href="#home{{ $cd_id['id']}}" aria-controls="home" role="tab" data-toggle="tab" class="abc" style="font-size:13px;color:gray">{{ $cd_id['name']}}</a>
                            </li>
                                    @endif
                                @endforeach
                         @endforeach
                        </ul> 
                        <div class="tab-content" >
                            @foreach ($combo as $key => $item)
                                    <div role="tabpanel" class="tab-pane {{$key == 0 ? 'active' : ''}}" id="home{{ $item['id'] }}"  style="width:98%">
                                    <!-- <ul>
                                        <li>{{ $item['name']}}</li>
                                        
                                    </ul> -->
                                    <div class="row">
                                        <div class="col-sm"></div>
                                        <div class="col-sm"> <h2>Visa Grant Commission | {{ $item['name']}}</h2></div>
                                        <div class="col-sm"></div>

                                    </div>
                                    <div id="dataAlert">
                                        
                                    </div>
                                   <div class="row">
                                        <!-- <div class="col-1"></div> -->
                                        <div class="col-12">
                                            <div class="table-responsive" style="height:630px">
                                            <table  class="table table-striped mt-4 mb-8 mr-4 ml-4 ">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th>Action</th>
                                                    <th>Commission Amount</th>
                                                    <th>Student ID</th>
                                                    <th>Student Name</th>
                                                    <th>University</th>
                                                    <th>Program Name</th>
                                                    <th>Study Program</th>
                                                    <th>Date of Birth</th>
                                                    <th>Intake Month</th>
                                                    <th>Intake Year</th>
                                                    <th>Region</th>
                                                    <th>Country</th>
                                                    <th>Pathway</th>
                                                    <th>Visa Number/Coe Number</th>
                                                    <th>Visa Grant Date</th>
                                                    <th>ID</th>

                                                    
                                                        </tr>
                                                    </thead> 
                                                    @foreach($enquiry as $e)
                                                    @foreach($e as $key => $en)
                                                    @if($en->user->name === $item['name'])
                                                    
                                                    <tbody>
                                                        <tr>
                                                            
                                                            <td><button id="bt{{$en->id}}" class="btn btn-secondary" onclick="Update({{$en->id}},{{$en->province['id']}},{{$item['id']}})"><span id="spin{{$en->id}}"></span>Update Record</button></td>
                                                            <td><input type="number" name="commi{{$en->id}}" id="commi{{$en->id}}" placeholder="Enter amount here"/><br> <button id="btn{{$en->id}}" class="btn btn-success mt-2 float-right" onclick="Approve({{$en->id}},'{{$item['name']}}',{{$item['id']}})">Approve</button></td>
                                                            <td><input type="text" id="student_id{{$en->id}}" name="student_id{{$en->id}}" value="{{$en->student_id ? $en->student_id : ' - '}}"/></td>
                                                            <td id="std_name{{$en->id}}">{{ $en->name ? $en->name : " - " }}</td>
                                                            <td id="university{{$en->id}}" class="text-center">{{ $en->university != null ? $en->university['title'] : "-"}}</td>
                                                            <td id="program{{$en->id}}" class="text-center">{{ $en->program ? $en->program : "-"}}</td>
                                                            <td id="program_study{{$en->id}}" class="text-center">{{ $en->program_study ? $en->program_study : "-"}}</td>
                                                            
                                                            <td class="text-center"><input type="date" id="dob{{$en->id}}" name="dob{{$en->id}}" value='{{ $en->date_of_birth ? $en->date_of_birth : " - "}}'/></td>
                                                            <td class="text-center">
                                                                <select id="intake_month{{$en->id}}" name="intake_month{{$en->id}}" >
                                                                <option value="{{ $en->target_enquiry != null ? $en->target_enquiry['intake_month']  : null }}"> {{ $en->target_enquiry != null ? $en->target_enquiry['intake_month_name']  : "Select a month" }}</option>
                                                                <option value="0">January</option>
                                                                <option value="1">Feburary</option>
                                                                <option value="2">March</option>
                                                                <option value="3">April</option>
                                                                <option value="4">May</option>
                                                                <option value="5">June</option>
                                                                <option value="6">July</option>
                                                                <option value="7">August</option>
                                                                <option value="8">September</option>
                                                                <option value="9">October</option>
                                                                <option value="10">November</option>
                                                                <option value="11">December</option>
                                                            </select>
                                                            <!-- <input type="text" value='{{ $en->intake_month_name  ? $en->intake_month_name : " - " }}'/></td> -->
                                                            <td class="text-center"><input type="text" id="intake_year{{$en->id}}" name="intake_year{{$en->id}}" value='{{$en->target_enquiry != null ? $en->target_enquiry["intake_year"] : " - "}}'/></td>
                                                            <td id="province{{$en->id}}" class="text-center">{{ $en->province['name']}}</td>
                                                            <td id="country{{$en->id}}" class="text-center">{{ $en->country != null ? $en->country['name'] : "-" }}</td>
                                                            <td id="pathway{{$en->id}}" class="text-center">{{ $en->pathway ? $en->pathway : "-"}}</td>
                                                            <td class="text-center"><input id="ref{{$en->id}}" name="ref{{$en->id}}" type="text" value="{{ $en->reference_number ?  $en->reference_number : '-'}}" /></td>
                                                            <td class="text-center"><input id="visa{{$en->id}}" name="visa{{$en->id}}" type="date" value="{{ $en->visa_date ? $en->visa_date : '-'}}"/></td>
                                                            <td id="enq_id{{$en->id}}" >{{ $en->id ? $en->id : " - " }}</td>
                                                           
                                                        </tr>
                                                    </tbody>
                                                  
                                                    @endif
                                                    @endforeach
                                                    @endforeach
                                                </table>
                                                </div>

                                        </div>
                                        <!-- <div class="col-1"></div> -->
                                            
                                    </div>
                                        <div class="row m-4" >
                                                <div class="col-sm"></div>
                                                <div class="col-sm text-center">
                                                    <button class="btn pr-4 pl-4" style="padding:9px; font-size:15px; background-color:#6a5acd; color:white" onclick="Savereload('{{$item['name']}}',{{$item['id']}})">Save & Generate Invoice</button>
                                                    <p class="text-black h5">Click here to save and generate invoice </p>
                                                </div>
                                                <div class="col-sm"></div>
                                        </div>
                                   
                            </div>
                            @endforeach
                            </div>
   </div>
   <script src="https://unpkg.com/axios/dist/axios.min.js"></script>            
   <script type="text/javascript">
    var i=[] ;
     function greet(id) {
                                // var d = document.getElementById(id);
    // d.classList.remove("bg-success");
    console.log('Hey there clicker!',id);
    var activeClass=id;
    var d = document.getElementById(id);
    d.className += " bg-success text-light";
          // el.ariaSelected
        }
        function idReturn(id){
            var abc=id;
            return abc;
        }
        function Remove(id){
            var gfg_down =
                document.getElementById(id);
                gfg_down?.parentNode?.removeChild(gfg_down);
        }

        // --------------------- start
        function Approve(id,counselor_name,c_id) {

        console.log("approve",id);
        let amount = $('#commi'+id).val();
        let student_id = $('#student_id'+id).val();
        let std_name = $('#std_name'+id).text();
        let university = $('#university'+id).text();
        let program = $('#program'+id).text();
        let program_study = $('#program_study'+id).text();
        let dob = $('#dob'+id).val();
        let intake_month = $('#intake_month'+id).val();
        let intake_year = $('#intake_year'+id).val();
        let province = $('#province'+id).text();
        let country = $('#country'+id).text();
        let pathway = $('#pathway'+id).text();
        let ref = $('#ref'+id).val();
        let visa = $('#visa'+id).val();
        let enq_id = $('#enq_id'+id).text();
            
        
        i.push({'amount':amount,'student_id':student_id,'std_name':std_name,'university':university,'program':program,'program_study':program_study,'dob':dob,'intake_month':intake_month,'intake_year':intake_year,'province':province,'country':country,'pathway':pathway,'ref':ref,'visa':visa,'enq_id':enq_id,'counselor':counselor_name,'c_id':c_id });
        console.log('i',i);

        console.log("approvel",amount);
        if(amount != ""){
           
        
            axios.post('/api/admin/approve/'+id,{
                amount:amount
            })
            .then(res => { 
            console.log(res.data.status)
            if(res.data.status == 200 ){
                
                var error_div =document.getElementById(id);
                error_div?.parentNode?.removeChild(error_div);
                var Replacebtn =document.getElementById('btn'+id);
                Replacebtn?.parentNode?.removeChild(Replacebtn);
                var d1 = document.getElementById('commi'+id);
                d1.insertAdjacentHTML('afterend', '<small id='+id+' class="text-success">Approved</small>');
                
            }else{
                var error_div =document.getElementById(id);
                error_div?.parentNode?.removeChild(error_div);
                var d1 = document.getElementById('commi'+id);
                d1.insertAdjacentHTML('afterend', '<small id='+id+' class="text-danger">Something went wrong</small>');
                }
            })
            .catch(err => console.log(err));  
        }else{
        var error_div =document.getElementById(id);
        error_div?.parentNode?.removeChild(error_div);
        var d1 = document.getElementById('commi'+id);
        d1.insertAdjacentHTML('afterend', '<small id='+id+' class="text-danger">Amount should be provided</small>');
        
        }
        }
        
        function Update(id , pr_id, uid) {
            console.log('array',i);
            var d1 = document.getElementById('spin'+id);
        d1.insertAdjacentHTML('afterend', '<span id="'+id+'spinn" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');
        
            console.log("update",id);
            
            let dob = $('#dob'+id).val();
            let intake_month = $('#intake_month'+id).val();
            let intake_year = $('#intake_year'+id).val();
            let ref = $('#ref'+id).val();
            let visa = $('#visa'+id).val();
            let std_id = $('#student_id'+id).val();
            console.log("data",intake_month," ",intake_year+'2');
            if(intake_month != ""){
                if(intake_year != "" && intake_year != " - "){
                    axios.post('/api/admin/update_enquiry/'+id,{
                            dob:dob,
                            intake_month:intake_month,
                            intake_year:intake_year,
                            ref:ref,
                            visa:visa,
                            province:pr_id,
                            uid:uid,
                            std_id:std_id
                        })
                            .then(res => {
                                console.log(res)
                                var spinner =document.getElementById(id+'spinn');
                                document.getElementById('bt'+id)?.removeChild(spinner);
                                var intake_year_error_div =document.getElementById('intake_year_error'+id);
                                intake_year_error_div?.parentNode?.removeChild(intake_year_error_div);
                                var intake_month_error_div =document.getElementById('intake_month_error'+id);
                                intake_month_error_div?.parentNode?.removeChild(intake_month_error_div);
                                
                                var dalert = document.getElementById('alert');
                                Toastify({
                                    text: "Record has been updated",
                                    duration: 3000,
                                    destination: "https://github.com/apvarun/toastify-js",
                                    newWindow: true,
                                    close: true,
                                    gravity: "top", // `top` or `bottom`
                                    positionRight: true, // `true` or `false`
                                    backgroundColor: "green",
                                    }).showToast();
                            
                            })
                            .catch(err => console.log(err));  
            
                }else{
                    var spinner =document.getElementById(id+'spinn');
                    document.getElementById('bt'+id)?.removeChild(spinner);
                    var error_div =document.getElementById('intake_year_error'+id);
                    error_div?.parentNode?.removeChild(error_div);
                    var intake_month_error_div =document.getElementById('intake_month_error'+id);
                    intake_month_error_div?.parentNode?.removeChild(intake_month_error_div);
                    var intakyear = document.getElementById('intake_year'+id);
                    intakyear.insertAdjacentHTML('afterend', '<small id="intake_year_error'+id+'" class="text-danger">Please select intake year</small>');
        
                }
            }else if(intake_year != "" && intake_year != " - "){
                if(intake_month != ""){
                    axios.post('/api/admin/update_enquiry/'+id,{
                        dob:dob,
                        intake_month:intake_month,
                        intake_year:intake_year,
                        ref:ref,
                        visa:visa,
                        province:pr_id,
                        uid:uid,
                        std_id:std_id
                    })
                        .then(res => {
                            console.log(res)
                            var spinner =document.getElementById(id+'spinn');
                            document.getElementById('bt'+id)?.removeChild(spinner);

                            var intake_month_error_div =document.getElementById('intake_month_error'+id);
                            intake_month_error_div?.parentNode?.removeChild(intake_month_error_div);
                            var intake_year_error_div =document.getElementById('intake_year_error'+id);
                            intake_year_error_div?.parentNode?.removeChild(intake_year_error_div);
                                
                            var dalert = document.getElementById('alert');
                            Toastify({
                                text: "Record has been updated",
                                duration: 3000,
                                destination: "https://github.com/apvarun/toastify-js",
                                newWindow: true,
                                close: true,
                                gravity: "top", // `top` or `bottom`
                                positionRight: true, // `true` or `false`
                                backgroundColor: "green",
                                }).showToast();
                        
                        })
                        .catch(err => console.log(err));  
                    
                }else{
                    var spinner =document.getElementById(id+'spinn');
                    document.getElementById('bt'+id)?.removeChild(spinner);
                    var error_div =document.getElementById('intake_month_error'+id);
                    error_div?.parentNode?.removeChild(error_div);
                    var error_div =document.getElementById('intake_year_error'+id);
                    error_div?.parentNode?.removeChild(error_div);
                    var intakeD = document.getElementById('intake_month'+id);
                    intakeD.insertAdjacentHTML('afterend', '<small id="intake_month_error'+id'" class="text-danger">Please select intake month</small>');
        
                }
            }else{
                axios.post('/api/admin/update_enquiry/'+id,{
                dob:dob,
                intake_month:intake_month,
                intake_year:intake_year,
                ref:ref,
                visa:visa,
                province:pr_id,
                uid:uid,
                std_id:std_id
            })
                .then(res => {
                    console.log(res)
                    var spinner =document.getElementById(id+'spinn');
                    document.getElementById('bt'+id)?.removeChild(spinner);

                    var error_div =document.getElementById('intake_month_error'+id);
                    error_div?.parentNode?.removeChild(error_div);
                    var error_div2 =document.getElementById('intake_year_error'+id);
                    error_div2?.parentNode?.removeChild(error_div2);

                    var dalert = document.getElementById('alert');
                    Toastify({
                        text: "Record has been updated",
                        duration: 3000,
                        destination: "https://github.com/apvarun/toastify-js",
                        newWindow: true,
                        close: true,
                        gravity: "top", // `top` or `bottom`
                        positionRight: true, // `true` or `false`
                        backgroundColor: "green",
                        }).showToast();
                    
                })
                .catch(err => console.log(err));  
               
            }
           
        }
        function Savereload(c_name , id){
           console.log('array final',i);
            console.log('tab',c_name,id);
            axios.post('/api/admin/commission_invoice/'+id+c_name,{
                data:i,
                name:c_name
            })
            .then(res => {
                console.log(res); 
                 })
                .catch(err => console.log(err));  
           }
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/js/bootstrap.min.js"></script>
<script src="https://code.jquery.com/jquery-3.1.1.slim.min.js" integrity="sha384-A7FZj7v+d/sdmMqp/nOQwliLvUsJfDHW+k9Omg/a/EheAdgtzNs3hpfag6Ed950n" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/tether/1.4.0/js/tether.min.js" integrity="sha384-DztdAPBWPRXSA/3eYEEUWrWCy7G5KFbe8fFjk5JAIxUYHKkDx6Qin1DkWx51bBrb" crossorigin="anonymous"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-alpha.6/js/bootstrap.min.js" integrity="sha384-vBWWzlZJ8ea9aCX4pEW3rVHjgjt7zpkNpZk+02D9phzyeVkE+jo0ieGizqPLForn" crossorigin="anonymous"></script>
</body>
</html>
 






