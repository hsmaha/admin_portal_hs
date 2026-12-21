<?php
$target_dir = "uploads/";
$target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
$uploadOk = 1;
$imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
// Check if image file is a actual image or fake image
if(isset($_POST["submit"])) {
    if(!empty($_FILES["fileToUpload"])){
    $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
    if($check !== false) {
        // echo "File is an image - " . $check["mime"] . ".";
        $uploadOk = 1;
    } else {
        // echo "File is not an image.";
        $uploadOk = 0;
    }
    }
}
?>

<?php 
error_reporting(0);
include('class.phpmailer.php');


    

if (isset($_POST['submit'])) {



$fullname = $_POST['fullname'];
$email=$_POST['email'];
$phone = $_POST['phone'];
$qualification = $_POST['qualification'];
$completion = $_POST['completion'];
$ielts = $_POST['ielts'];
$city = $_POST['city'];
$sponsor = $_POST['sponsor'];

$destination = $_POST['destination'];




  

    foreach($_POST['employer'] as $key => $val)
  {
  
    $work_exp.= "<tr>
    <td bgcolor=\"#009241\"><p style=\"color:#fff;\"><strong>Employer:</strong></p></td>
  <td bgcolor=\"#cbcbcb\"><p>".$val."</td>
  </tr> 
<tr>
    <td bgcolor=\"#009241\"><p style=\"color:#fff;\"><strong>Position:</strong></p></td>
  <td bgcolor=\"#cbcbcb\"><p>".$_POST['position'][$key]."</td>
  </tr> 
<tr>
    <td bgcolor=\"#009241\"><p style=\"color:#fff;\"><strong>Year:</strong></p></td>
  <td bgcolor=\"#cbcbcb\"><p>".$_POST['year'][$key]."</td>
  </tr> ";
    
    
    
  } 


  


   
   $message = ("
  
<html>
<head>
<title></title>
</head>
<body>

<p style=\"color:black;  style=\"font-size:14px; font-family:Verdana;\">
 <table width=\"70%\">



  <tr>
    <td bgcolor=\"#009241\"><p style=\"color:#fff;\"><strong>Full Name:</strong></p></td>
  <td bgcolor=\"#cbcbcb\"><p>$fullname</td>
  </tr>

  
  <tr>
    <td bgcolor=\"#009241\"><p style=\"color:#fff;\"><strong>Email:</strong></p></td>
  <td bgcolor=\"#e1e1e1\"><p>$email</td>
  </tr>
  
   
   <tr>
    <td bgcolor=\"#009241\"><p style=\"color:#fff;\"><strong>Phone:</strong></p></td>
  <td bgcolor=\"#cbcbcb\"><p>$phone</td>
  </tr>
  
  
   <tr>
    <td bgcolor=\"#009241\"><p style=\"color:#fff;\"><strong>Last Qualification:</strong></p></td>
  <td bgcolor=\"#cbcbcb\"><p>$qualification</td>
  </tr>
  
  <tr>
    <td bgcolor=\"#009241\"><p style=\"color:#fff;\"><strong>Year of Completion:</strong></p></td>
  <td bgcolor=\"#cbcbcb\"><p>$completion</td>
  </tr>
  

  
  <tr>
    <td bgcolor=\"#009241\"><p style=\"color:#fff;\"><strong>Have you done IELTS?:</strong></p></td>
  <td bgcolor=\"#cbcbcb\"><p>$ielts</td>
  
  </tr>
  
  <tr>
    <td bgcolor=\"#009241\"><p style=\"color:#fff;\"><strong>Who will sponsor you?:</strong></p></td>
  <td bgcolor=\"#cbcbcb\"><p>$sponsor</td>
  </tr>
  
    
  <tr>
    <td bgcolor=\"#009241\"><p style=\"color:#fff;\"><strong>Preferred Study Destination:</strong></p></td>
  <td bgcolor=\"#cbcbcb\"><p>$destination</td>
  </tr>
  
 
  
  <tr>
    <td bgcolor=\"#009241\"><p style=\"color:#fff;\"><strong>City:</strong></p></td>
  <td bgcolor=\"#cbcbcb\"><p>$city</td>
  </tr>



  
  
   
 

</table>


 
</body>
</html> 
 ");

$mail = new PHPMailer();

$body = $message;

$mail->AddAddress('info@premierexpositions.com');
$mail->AddAddress('info@premierexpositions.com');
$mail->From = "info@premierexpositions.com";
$mail->FromName = 'UK Form';
$mail->Subject = "UK Form";
$mail->MsgHTML($body);


$mail->AddAttachment( $_FILES['fileToUpload']['tmp_name'], $_FILES['fileToUpload']['name'] );


// $mail->AddAttachment( $_FILES['cv']['tmp_name'], $_FILES['cv']['name'] );

if(!$mail->Send()) 
{
    echo "<script>alert('Email not sent. Please try leater!');window.open('https://hsconsultants.net/ukadmission','_top');</script>";
}
 /* Email End */
 
echo "<script>alert('Thank you, Email sent.');window.open('https://hsconsultants.net/ukadmission','_top');</script>";

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">
    

    <title>Register</title>
  <link href="css/form.css" rel="stylesheet">
    <!-- Bootstrap core CSS -->
    <link href="css/bootstrap.css" rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="css/grid.css" rel="stylesheet">
    
  
  <!-- Font core CSS -->
    <link rel="stylesheet" href="css/font-awesome.css">
  <link rel="stylesheet" href="css/font-awesome.min.css">
  <!--[if IE 7]>
    <link rel="stylesheet" href="css/font-awesome-ie7.min.css">
  <![endif]-->

  <style>
    #country
    {
           display: none;
    }
    .ieltsdiv
    {
      display: none;
    }
    .experiencediv
    {
      display: none;
    }
  </style>

   <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="/resources/demos/style.css">

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

  <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
  <script>
  $( function() {
    $( "#datepicker" ).datepicker({
      changeMonth: true,
      changeYear: true,
      yearRange: '1950:2010'
    });
  } );
  </script>

  

  <script>
    $(document).ready(function(){
      
      $(".immi").click(function(){

        $("#country").show();

        var radiovalue=$(this).val();

        if(radiovalue == "Immigration")
        {
           $("#countapp").html('<option value="">Select Country</option><option value="Australia">Australia</option><option value="Canada">Canada</option>');

        }
        if(radiovalue == "Study Abroad")
        {
          
          $("#countapp").html('<option value="">Select Country</option><option value="Australia">Australia</option><option value="Canada">Canada</option><option value="Cyprus">Cyprus</option><option value="UK">UK</option><option value="USA">USA</option><option value="Germany">Germany</option><option value="Ireland">Ireland</option><option value="Austria">Austria</option><option value="Europe">Europe</option><option value="Other">Other</option>');

        }

        
      });

      $(".ielts").click(function(){
        
        var ielts=$(".ielts:checked").val();

        if(ielts == "Yes")
        {
          $(".ieltsdiv").show();
        }
        if (ielts == "No") 
        {
          $(".ieltsdiv").hide();

        }

      });

       $(".experience").click(function(){
        
        var experi=$(".experience:checked").val();

        if(experi == "Yes")
        {
          $(".experiencediv").show();
        }
        if (experi == "No") 
        {
          $(".experiencediv").hide();

        }

      });
      




    }); 



  </script>

<script>
$(document).ready(function() {
    // var max_fields      = 4;
    var wrapper         = $(".input_fields_wrap"); //Fields wrapper
    var add_button      = $(".add_field_button"); //Add button ID
    
    var x = 0; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        /*if(x < max_fields){*/ //max input box allowed
            x++; //text box increment
            $(wrapper).append('<div class="row"><div class="col-sm-3"><div class="form-group"><label>Employer</label><input type="text" name="employer[]" class="form-control" tabindex="1"></div></div><div class="col-sm-3"><div class="form-group"><label>Position</label><input type="text" name="position[]" class="form-control" tabindex="1"></div></div><div class="col-sm-3"><div class="form-group"><label>Year</label><input type="text" name="year[]" class="form-control" tabindex="1" ></div></div><div class="append_div'+x+'" style="margin-top: 30px;"></div><div class="col-sm-3"><a href="#" class="remove_field"><img src="delimg.png" width="20" height="20"></a></div></div>').clone(); 
      
      //add input box
      /*if(x == 4)
     {
      $("#add").hide();
     }
        }*/
    
    
      
    });
  
   
    
    $(wrapper).on("click",".remove_field", function(e){ //user click on remove text
        e.preventDefault(); $(this).parent('div').parent('div').remove();
    // var al=$(this).parent('div').parent('div').attr("class");
      
     
     x--;
     if(x < 4)
     {
      $("#add").show();
     }
    });
  
  
});
</script>
  
  </head>

<body>


    <form role="form" method="post" enctype="multipart/form-data">
        
        
        
      
      <div class="row">
      
      <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
       
                <div class="form-group">
                       
                         
                              <input type="text" name="fullname"  placeholder="Full Name*" class="form-control" required>
                       
               
                    </div></div>
                    
                    
                    <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6"> 
        <div class="form-group">
                          
                                  <input type="email" name="email" class="form-control"  placeholder="Email*"  tabindex="1"  required >
                     </div></div>
                     
                     
                     
                      <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6"> 
                     <div class="form-group">
              
                                  
                                  <input type="text" name="phone" class="form-control"  placeholder="Phone*"  tabindex="1" required>
                   
              
				</div></div>
                
                
                
                <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6"> 
                
                <div class="form-group">
                       
                      
                              <input type="text" name="qualification" class="form-control" placeholder="Last Qualification*" required>
                       
               
                    </div>
                </div>
                    
      
      <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
       
                <div class="form-group">
                      
                              
                         <select name="completion" class="form-control" required>
                          <option value="">Year of Completion*</option>
  <option value="2013">2013</option>
  <option value="2014">2014</option>
  <option value="2015">2015</option>
  <option value="2016">2016</option>
  <option value="2017">2017</option>
  <option value="2018">2018</option>
  <option value="2019">2019</option>
  <option value="2020">2020</option>
  

  
</select>
                       
               
                    </div></div>
                    
                    
                    
                    <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
       
                <div class="form-group">
                       

                              
                         <select name="ielts" class="form-control" required>
                          <option value="">Have you done IELTS?*</option>
  <option value="Yes">Yes</option>
  <option value="No">No</option>

</select>
                       
               
                    </div></div>
                    
                    
                    
                    <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
       
                <div class="form-group">
                       
                         
                         <select name="sponsor" class="form-control" required>
                          <option value="">Who will sponsor you?*</option>
  <option value="Parents">Parents</option>
 <option value="Self">Self</option>
 <option value="Uncle/Aunt">Uncle/Aunt</option>
 <option value="Brother/Sister">Brother/Sister</option>
 <option value="Other">Other</option>

</select>
                       
               
                    </div></div>
                    
                    
                    <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
       
                <div class="form-group">
                       
                          
                         <select name="destination" class="form-control" required>
                          <option value="">Preferred Study Destination*</option>
  <option value="UK">UK</option>


</select>
                       
               
                    </div></div>
                    
                    
                    <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
       
                <div class="form-group">
                       
                            
                              
                         <select name="city" class="form-control" required>
                          <option value="">City From*</option>
  <option value="Karachi">Karachi</option>
  <option value="Lahore">Lahore</option>
  <option value="Islamabad">Islamabad</option>
  <option value="Hyderabad">Hyderabad</option>


</select>
                       
               
                    </div></div>
      
  
                    
      
        </div>
        


        
             <div class="form-group"><input type="submit"  name="submit" value="Submit" class="btn btn-primary btn-block btn-lg" tabindex="7"></div>

              
        
     
        

    </form>



</body>
</html>

