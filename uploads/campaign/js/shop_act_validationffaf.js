 $(function () {
   var bindDatePicker = function() {
        var today = new Date();
		$("#txt_dob").datepicker({
        format:'dd-mm-yyyy',
		endDate: today	
		})
	}
   bindDatePicker();
 });
 
 $(function () {
   var bindDatePicker = function() {
        var today = new Date();
		$("#txt_date_buissness").datepicker({
        format:'dd-mm-yyyy',
		endDate: today	
		})
	}
   bindDatePicker();
 });
 


function flip_details_fields(){
	/*if($('#sel_cat_est').val() == 'Proprietorship' || $('#sel_cat_est').val() == ''){
        //alert('hiii');
       $('#details_div').hide();
    }else{
       $('#details_div').show();
    }*/
    
	//if($('#sel_cat_est').val() == 'Partnership' || $('#sel_cat_est').val() == 'Private Limited Company'){
	if($('#sel_cat_est').val() == 'Proprietorship' || $('#sel_cat_est').val() == ''){
            //alert('hiii');
            $('#emp_mum_details').hide();
            $('#emp_details').val('1');
            $('#addmorediv_1').hide();
            $('#addmorediv_2').hide();
            $('#addmorediv_3').hide();
            $('#addmorediv_4').hide();
            
        }else{
            $('#emp_mum_details').show();
        }
    /*if($('#sel_cat_est').val() == 'Private Limited Company' || $('#sel_cat_est').val() == 'Public Limited Company'){
        //alert('hiii');
        $('#MOA').show();
    }else{
        $('#MOA').hide();
    }*/
    
    /*if($('#sel_cat_est').val() == 'Partnership' || $('#sel_cat_est').val() == 'Limited Liability Partnership'){
        //alert('hiii');
        $('#Partnership').show();
    }else{
        $('#Partnership').hide();
    }*/
    
   /* if($('#sel_cat_est').val() == 'Private Limited Company' || $('#sel_cat_est').val() == 'Public Limited Company' || $('#sel_cat_est').val() == 'Limited Liability Partnership'){
        //alert('hiii');
        $('#Certificate').show();
    }else{
        $('#Certificate').hide();
    }*/
}

function flip_Renewal_fields(){
	if($('input[name=sel_typ_reg]:checked').val() == "Renewal"){
        //alert('hiii');
        $('#renewal').show();
    }else{
        $('#renewal').hide();
    }
}

function add_more_emp_div(){

    if($('#emp_details').val() == '1'){
        $('#addmorediv_1').hide();
        $('#addmorediv_2').hide();
        $('#addmorediv_3').hide();
        $('#addmorediv_4').hide();
    }else if($('#emp_details').val() == '2'){
        $('#addmorediv_1').show();
        $('#addmorediv_2').hide();
        $('#addmorediv_3').hide();
        $('#addmorediv_4').hide();
    }else if($('#emp_details').val() == '3'){
        $('#addmorediv_1').show();
        $('#addmorediv_2').show();
        $('#addmorediv_3').hide();
        $('#addmorediv_4').hide();
    }else if($('#emp_details').val() == '4'){
        $('#addmorediv_1').show();
        $('#addmorediv_2').show();
        $('#addmorediv_3').show();
        $('#addmorediv_4').hide();
    }else if($('#emp_details').val() == '5'){
        $('#addmorediv_1').show();
        $('#addmorediv_2').show();
        $('#addmorediv_3').show();
        $('#addmorediv_4').show();
    }
}
function remove_photo_attach(){
	$('#photo_attach').val('');
	removeErrorMessage('photo_attach');
	is_photo_attach_size_ok = true;
	$('#remove_photo_attach').hide();
}

function remove_photo_sign(){
	$('#photo_sign').val('');
	removeErrorMessage('photo_sign');
	is_photo_sign_size_ok = true;
	$('#remove_photo_sign').hide();
}

function remove_photo_adhaar(){
	$('#photo_adhaar').val('');
	removeErrorMessage('photo_adhaar');
	is_photo_adhaar_size_ok = true;
	$('#remove_photo_adhaar').hide();
}

function remove_photo_old_lic(){
	$('#photo_old_lic').val('');
	removeErrorMessage('photo_old_lic');
	is_photo_old_lic_size_ok = true;
	$('#remove_photo_old_lic').hide();
}

var is_photo_attach_size_ok = true;
	//Bind file input for size check
	$('#photo_attach').bind('change', function() {
         if(this.files[0].size/1024 > 200){
            alert('Please select file size < 200KB');
            is_photo_attach_size_ok = false;
         }else{
            //alert('in');
            is_photo_attach_size_ok = true;
         }
         if(is_photo_attach_size_ok == true){
             var v=document.getElementById('photo_attach').value;
		     var ftype=v.split(".");
		        if(ftype[ftype.length-1]=="jpg" || ftype[ftype.length-1]=="png")
		        {
			        // alert('in');
			        is_photo_attach_size_ok = true;
		        }
		        else
		        {
			        alert("Please upload only '.jpg' and '.png' files");
			        is_photo_attach_size_ok = false;
		        }
		}
		$('#remove_photo_attach').show();
     });
     
var is_photo_sign_size_ok = true;
	//Bind file input for size check
	$('#photo_sign').bind('change', function() {
         if(this.files[0].size/1024 > 200){
            alert('Please select file size < 200KB');
            is_photo_sign_size_ok = false;
         }else{
            //alert('in');
            is_photo_sign_size_ok = true;
         }
         if(is_photo_sign_size_ok == true){
             var v=document.getElementById('photo_sign').value;
		     var ftype=v.split(".");
		        if(ftype[ftype.length-1]=="jpg" || ftype[ftype.length-1]=="png")
		        {
			        // alert('in');
			        is_photo_sign_size_ok = true;
		        }
		        else
		        {
			        alert("Please upload only '.jpg' and '.png' files");
			        is_photo_sign_size_ok = false;
		        }
		}
		$('#remove_photo_sign').show();
     });
   
var is_photo_adhaar_size_ok = true;
	//Bind file input for size check
	$('#photo_adhaar').bind('change', function() {
         if(this.files[0].size/1024 > 200){
            alert('Please select file size < 200KB');
            is_photo_adhaar_size_ok = false;
         }else{
            //alert('in');
            is_photo_adhaar_size_ok = true;
         }
         if(is_photo_adhaar_size_ok == true){
             var v=document.getElementById('photo_adhaar').value;
		     var ftype=v.split(".");
		        if(ftype[ftype.length-1]=="jpg" || ftype[ftype.length-1]=="png")
		        {
			        // alert('in');
			        is_photo_adhaar_size_ok = true;
		        }
		        else
		        {
			        alert("Please upload only '.jpg' and '.png' files");
			        is_photo_adhaar_size_ok = false;
		        }
		}
		$('#remove_photo_adhaar').show();
     });     
     
/*var is_photo_office_name_size_ok = true;
	//Bind file input for size check
	$('#photo_office_name').bind('change', function() {
         if(this.files[0].size/1024 > 200){
            alert('Please select file size < 200KB');
            is_photo_office_name_size_ok = false;
         }else{
            //alert('in');
            is_photo_office_name_size_ok = true;
         }
         if(is_photo_office_name_size_ok == true){
             var v=document.getElementById('photo_office_name').value;
		     var ftype=v.split(".");
		        if(ftype[ftype.length-1]=="jpg" || ftype[ftype.length-1]=="png")
		        {
			        // alert('in');
			        is_photo_office_name_size_ok = true;
		        }
		        else
		        {
			        alert("Please upload only '.jpg' and '.png' files");
			        is_photo_office_name_size_ok = false;
		        }
		}
     }); */     
     
var is_photo_old_lic_size_ok = true;
	//Bind file input for size check
	$('#photo_old_lic').bind('change', function() {
         if(this.files[0].size/1024 > 200){
            alert('Please select file size < 200KB');
            is_photo_old_lic_size_ok = false;
         }else{
            //alert('in');
            is_photo_old_lic_size_ok = true;
         }
         if(is_photo_old_lic_size_ok == true){
             var v=document.getElementById('photo_old_lic').value;
		     var ftype=v.split(".");
		        if(ftype[ftype.length-1]=="jpg" || ftype[ftype.length-1]=="png")
		        {
			        // alert('in');
			        is_photo_old_lic_size_ok = true;
		        }
		        else
		        {
			        alert("Please upload only '.jpg' and '.png' files");
			        is_photo_old_lic_size_ok = false;
		        }
		}
		$('#remove_photo_old_lic').show();
     });
     
/*var is_photo_moa_size_ok = true;
	//Bind file input for size check
	$('#photo_moa').bind('change', function() {
         if(this.files[0].size/1024 > 200){
            alert('Please select file size < 200KB');
            is_photo_moa_size_ok = false;
         }else{
            //alert('in');
            is_photo_moa_size_ok = true;
         }
         if(is_photo_moa_size_ok == true){
             var v=document.getElementById('photo_moa').value;
		     var ftype=v.split(".");
		        if(ftype[ftype.length-1]=="jpg" || ftype[ftype.length-1]=="png")
		        {
			        // alert('in');
			        is_photo_moa_size_ok = true;
		        }
		        else
		        {
			        alert("Please upload only '.jpg' and '.png' files");
			        is_photo_moa_size_ok = false;
		        }
		}
     });     
     
var is_photo_partnership_size_ok = true;
	//Bind file input for size check
	$('#photo_partnership').bind('change', function() {
         if(this.files[0].size/1024 > 200){
            alert('Please select file size < 200KB');
            is_photo_partnership_size_ok = false;
         }else{
            //alert('in');
            is_photo_partnership_size_ok = true;
         }
         if(is_photo_partnership_size_ok == true){
             var v=document.getElementById('photo_partnership').value;
		     var ftype=v.split(".");
		        if(ftype[ftype.length-1]=="jpg" || ftype[ftype.length-1]=="png")
		        {
			        // alert('in');
			        is_photo_partnership_size_ok = true;
		        }
		        else
		        {
			        alert("Please upload only '.jpg' and '.png' files");
			        is_photo_partnership_size_ok = false;
		        }
		}
     });  
                  
var is_photo_cer_reg_size_ok = true;
	//Bind file input for size check
	$('#photo_cer_reg').bind('change', function() {
         if(this.files[0].size/1024 > 200){
            alert('Please select file size < 200KB');
            is_photo_cer_reg_size_ok = false;
         }else{
            //alert('in');
            is_photo_cer_reg_size_ok = true;
         }
         if(is_photo_cer_reg_size_ok == true){
             var v=document.getElementById('photo_cer_reg').value;
		     var ftype=v.split(".");
		        if(ftype[ftype.length-1]=="jpg" || ftype[ftype.length-1]=="png")
		        {
			        // alert('in');
			        is_photo_cer_reg_size_ok = true;
		        }
		        else
		        {
			        alert("Please upload only '.jpg' and '.png' files");
			        is_photo_cer_reg_size_ok = false;
		        }
		}
     });
     
var is_photo_address_proof_size_ok = true;
	//Bind file input for size check
	$('#photo_address_proof').bind('change', function() {
         if(this.files[0].size/1024 > 200){
            alert('Please select file size < 200KB');
            is_photo_address_proof_size_ok = false;
         }else{
            //alert('in');
            is_photo_address_proof_size_ok = true;
         }
         if(is_photo_address_proof_size_ok == true){
             var v=document.getElementById('photo_address_proof').value;
		     var ftype=v.split(".");
		        if(ftype[ftype.length-1]=="jpg" || ftype[ftype.length-1]=="png")
		        {
			        // alert('in');
			        is_photo_address_proof_size_ok = true;
		        }
		        else
		        {
			        alert("Please upload only '.jpg' and '.png' files");
			        is_photo_address_proof_size_ok = false;
		        }
		}
     });*/     
               
function validate_main_form(){
		    var errorflag = true;
			//return true;
			//removeErrorMessage('txt_gst_no');
			removeErrorMessage('txt_firstname');
	        removeErrorMessage('txt_mname');
	        removeErrorMessage('txt_lastname');
	        removeErrorMessage("txt_mobile");
	        removeErrorMessage("txt_email");
	        removeErrorMessage("txt_aadharno");
	        removeErrorMessage("txt_dob");
	        removeErrorMessage("sel_gender");
	        removeErrorMessage("photo_attach");
	        removeErrorMessage("photo_sign");
	        removeErrorMessage("photo_adhaar");
	        removeErrorMessage("txt_addr");
	       // removeErrorMessage("txt_village");
	        removeErrorMessage("txt_taluka");
	        removeErrorMessage("state");
	        removeErrorMessage("District");
	        removeErrorMessage("txt_pin");
	        removeErrorMessage("txt_name_org");
	        removeErrorMessage("sel_cat_est");
	        removeErrorMessage("sel_typ_reg_err");
	        removeErrorMessage("sel_ownership_premises");
	        removeErrorMessage("txt_date_buissness");
	        removeErrorMessage("total_employee");
			/*
	        removeErrorMessage('txt_oth_name');
	        removeErrorMessage('txt_oth_addr');
	        removeErrorMessage('txt_oth_aadharno');
	        removeErrorMessage('txt_oth_mobile');
	        removeErrorMessage('txt_oth_email');
			*/
	        //removeErrorMessage('photo_address_proof');
	        removeErrorMessage("txt_addr_bus");
	        //removeErrorMessage("txt_village_bus");
	        removeErrorMessage("txt_taluka_bus");
	        removeErrorMessage("state_bus");
	        removeErrorMessage("District_bus");
	        removeErrorMessage("txt_pin_bus");
	        //removeErrorMessage("photo_office_name");
	        removeErrorMessage("photo_old_lic");
	        //removeErrorMessage("photo_moa");
	        //removeErrorMessage("photo_partnership");
	        //removeErrorMessage("photo_cer_reg");
	        removeErrorMessage("txt_sht_bus_act");
	       // removeErrorMessage('chk_agree_err');
	        
			removeErrorMessage("txt_first_name_2");
	        removeErrorMessage("txt_m_name_2");
	        removeErrorMessage("txt_last_name_2");
	        removeErrorMessage("txt_mobile_emp_2");
	        removeErrorMessage("txt_aadharno_emp_2");
	        removeErrorMessage("txt_pin_emp_2");
	        removeErrorMessage("district_name_2");
	        removeErrorMessage("state_2");
	        removeErrorMessage("txt_addr_emp_2");
	        
	        removeErrorMessage("txt_first_name_3");
	        removeErrorMessage("txt_m_name_3");
	        removeErrorMessage("txt_last_name_3");
	        removeErrorMessage("txt_mobile_emp_3");
	        removeErrorMessage("txt_aadharno_emp_3");
	        removeErrorMessage("txt_pin_emp_3");
	        removeErrorMessage("district_name_3");
	        removeErrorMessage("state_3");
	        removeErrorMessage("txt_addr_emp_3");
	        
	        removeErrorMessage("txt_first_name_4");
	        removeErrorMessage("txt_m_name_4");
	        removeErrorMessage("txt_last_name_4");
	        removeErrorMessage("txt_mobile_emp_4");
	        removeErrorMessage("txt_aadharno_emp_4");
	        removeErrorMessage("txt_pin_emp_4");
	        removeErrorMessage("district_name_4");
	        removeErrorMessage("state_4");
	        removeErrorMessage("txt_addr_emp_4");
	        
	        removeErrorMessage("txt_first_name_5");
	        removeErrorMessage("txt_m_name_5");
	        removeErrorMessage("txt_last_name_5");
	        removeErrorMessage("txt_mobile_emp_5");
	        removeErrorMessage("txt_aadharno_emp_5");
	        removeErrorMessage("txt_pin_emp_5");
	        removeErrorMessage("district_name_5");
	        removeErrorMessage("state_5");
	        removeErrorMessage("txt_addr_emp_5"); 

			removeErrorMessage("emp_details");
			
			
	        removeErrorMessage("txt_email_2");
	        removeErrorMessage("txt_email_3");
	        removeErrorMessage("txt_email_4");
	        removeErrorMessage("txt_email_5");
	         
	        /*if(!check_empty("txt_gst_no")){
		        if(!gstinValidator("txt_gst_no")){
    		        setErrorMessage("txt_gst_no","Please enter valid GSTIN"); 
    		        errorflag = false;
    	        }
	        }*/
	        
	        if(!check_empty('txt_firstname'))
		       {
		            if(!isAlphabet('txt_firstname')){
		                setErrorMessage('txt_firstname',"Only alphabets are allowed"); 
			            errorflag = false;
		            }
		        }
		        
		        if(!check_empty('txt_mname'))
		        {
			       
		            if(!isAlphabet('txt_mname')){
		                setErrorMessage('txt_mname',"Only alphabets are allowed"); 
			            errorflag = false;
		            }
		        }
		        
		        if(!check_empty('txt_lastname'))
		         {
		                if(!isAlphabet('txt_lastname')){
		                setErrorMessage('txt_lastname',"Only alphabets are allowed"); 
			            errorflag = false;
		            }
		        } 
	         
	        if(check_empty('txt_mobile')){
		        setErrorMessage('txt_mobile',"Please enter mobile number"); 
		        errorflag = false;
	        }else{
		        if(!isphone('txt_mobile')){
	                setErrorMessage('txt_mobile',"Please enter valid mobile number"); 
		            errorflag = false;
	            }else if(lengthRestriction('txt_mobile',10,10) == false){
			        setErrorMessage('txt_mobile',"Please enter valid 10 digit mobile number"); 
			        errorflag = false;
		        }
	        }
	        
            if(check_empty("txt_email")){
		        setErrorMessage("txt_email","Please enter email"); 
		        errorflag = false;
	        }else{
		        if(!emailValidator('txt_email'))
		        {
			        setErrorMessage('txt_email',"Please enter email"); 
			        errorflag = false;
		        }
	        }
	        
	        if(check_empty('txt_dob')){
	            setErrorMessage('txt_dob',"Please select Date of Birth"); 
	            errorflag = false;
	        }
	        
	        if(check_empty('txt_aadharno')){
	            setErrorMessage('txt_aadharno',"Please Enter Aadhar number"); 
	            errorflag = false;
	        }else{
	            if(!(check_Numbers_with_length('txt_aadharno',12,12))){
		            setErrorMessage('txt_aadharno',"Please enter valid 12 digit Aadhar number"); 
		            errorflag = false;
	            }
	        }
	        
	        if(check_empty('sel_gender')){
	            setErrorMessage('sel_gender',"Please select Gender"); 
	            errorflag = false;
	        }
	        
	        if(is_photo_attach_size_ok != true){
		        setErrorMessage('photo_attach',"<br/>Please upload only '.jpg' and '.png' image files less than 200KB"); 
		        errorflag = false;
		    }
		    
		    if(is_photo_sign_size_ok != true){
		        setErrorMessage('photo_sign',"<br/>Please upload only '.jpg' and '.png' image files less than 200KB"); 
		        errorflag = false;
		    }
		    
		    if(is_photo_adhaar_size_ok != true){
		        setErrorMessage('photo_adhaar',"<br/>Please upload only '.jpg' and '.png' image files less than 200KB"); 
		        errorflag = false;
		    }
	       
	        if(check_empty("txt_addr")){
	            setErrorMessage("txt_addr","Please enter address"); 
	            errorflag = false;
            }
            
            /*if(check_empty("txt_village")){
	            setErrorMessage("txt_village","Please enter villege"); 
	            errorflag = false;
            }*/
            
            if(check_empty("txt_taluka")){
	            setErrorMessage("txt_taluka","Please enter taluka"); 
	            errorflag = false;
            }
            
            if(check_empty("state")){
		        setErrorMessage("state","Please select state"); 
		        errorflag = false;
	        }
            
            if(check_empty("District")){
	            setErrorMessage("District","Please select district"); 
	            errorflag = false;
            }
            
            if(check_empty("txt_pin")){
	            setErrorMessage("txt_pin","Please enter pincode"); 
	            errorflag = false;
            }else{
		        if(!isphone('txt_pin')){
	                setErrorMessage('txt_pin',"Please enter valid PIN code"); 
		            errorflag = false;
	            }else if(lengthRestriction('txt_pin',6,6) == false){
			        setErrorMessage('txt_pin',"Please enter valid 6 digit PIN code"); 
			        errorflag = false;
		        }
	        }  
	        
	        if(check_empty("txt_name_org")){
		        setErrorMessage("txt_name_org","Please enter name of organisation"); 
		        errorflag = false;
	        }
	        
	        if(check_empty('sel_cat_est')){
	            setErrorMessage('sel_cat_est',"Please select category"); 
	            errorflag = false;
	        }
	        
	        if($('input[name=sel_typ_reg]:checked').val() == ""){
	            setErrorMessage('sel_typ_reg_err',"Please select Type of Registration"); 
	            errorflag = false;
	        }
	        
	        if(check_empty("sel_ownership_premises")){
		        setErrorMessage("sel_ownership_premises","Please select ownership premises"); 
		        errorflag = false;
	        }
	        
	        if(check_empty('txt_date_buissness')){
	            setErrorMessage('txt_date_buissness',"Please select Date of Commencement of Business"); 
	            errorflag = false;
	        }
	        
	        var no_of_men = parseInt(document.getElementById("no_of_men").value);
            var no_of_women = parseInt(document.getElementById("no_of_women").value);
	        
	        if(check_empty('no_of_men') || check_empty('no_of_women')){
	            setErrorMessage('total_employee',"<br/>Please Enter Men and Womens employees"); 
	            errorflag = false;
	        }else{
	           /* if(!isphone('no_of_men') && !isphone('no_of_women')){
	                setErrorMessage('total_employee',"Please enter integers.. "); 
		            errorflag = false;
	            }*/
	            if(no_of_men != "" && no_of_women != ""){
                  var sum = no_of_men + no_of_women ;
                  //alert(sum);
                    if(sum > '9'){
                        setErrorMessage('total_employee',"<br/>maximum 9 employee are allowed can be male / female");
	                    errorflag= false;
                         
                    }
                     
                }
	        }
	        
	       /* if($('#sel_cat_est').val() != 'Proprietorship'){
                if(check_empty("txt_oth_name")){
		            setErrorMessage("txt_oth_name","Please enter Name"); 
		            errorflag = false;
	            }else if(!isAlphabet('txt_oth_name')){
                    setErrorMessage('txt_oth_name',"Only alphabets are allowed"); 
	                errorflag = false;
	            }
	            if(check_empty('txt_oth_mobile')){
		            setErrorMessage('txt_oth_mobile',"Please enter mobile number"); 
		            errorflag = false;
	            }else{
		            if(!isphone('txt_oth_mobile')){
	                    setErrorMessage('txt_oth_mobile',"Please enter valid mobile number"); 
		                errorflag = false;
	                }else if(lengthRestriction('txt_oth_mobile',10,10) == false){
			            setErrorMessage('txt_oth_mobile',"Please enter valid 10 digit mobile number"); 
			            errorflag = false;
		            }
	            }
	            
                if(check_empty("txt_oth_email")){
		            setErrorMessage("txt_oth_email","Please enter email"); 
		            errorflag = false;
	            }else{
		            if(!emailValidator('txt_oth_email'))
		            {
			            setErrorMessage('txt_oth_email',"Please enter email"); 
			            errorflag = false;
		            }
	            }
	            
	            if(check_empty('txt_oth_addr')){
	                setErrorMessage('txt_oth_addr',"Please enter address"); 
	                errorflag = false;
	            }
	            
	            if(check_empty('txt_oth_aadharno')){
	                setErrorMessage('txt_oth_aadharno',"Please Enter Aadhar number"); 
	                errorflag = false;
	            }else{
	                if(!(check_Numbers_with_length('txt_oth_aadharno',12,12))){
		                setErrorMessage('txt_oth_aadharno',"Please enter valid 12 digit Aadhar number"); 
		                errorflag = false;
	                }
	            }
	            
	        }*/
	        
	        if(check_empty("txt_addr_bus")){
	            setErrorMessage("txt_addr_bus","Please enter address"); 
	            errorflag = false;
            }
            
            /*if(check_empty("txt_village_bus")){
	            setErrorMessage("txt_village_bus","Please enter villege"); 
	            errorflag = false;
            }*/
            
            if(check_empty("txt_taluka_bus")){
	            setErrorMessage("txt_taluka_bus","Please enter taluka"); 
	            errorflag = false;
            }
            
            if(check_empty("state_bus")){
		        setErrorMessage("state_bus","Please select state"); 
		        errorflag = false;
	        }
            
            if(check_empty("District_bus")){
	            setErrorMessage("District_bus","Please select district"); 
	            errorflag = false;
            }
            
            if(check_empty("txt_pin_bus")){
	            setErrorMessage("txt_pin_bus","Please enter pincode"); 
	            errorflag = false;
            }else{
		        if(!isphone('txt_pin_bus')){
	                setErrorMessage('txt_pin_bus',"Please enter valid PIN code"); 
		            errorflag = false;
	            }else if(lengthRestriction('txt_pin_bus',6,6) == false){
			        setErrorMessage('txt_pin_bus',"Please enter valid 6 digit PIN code"); 
			        errorflag = false;
		        }
	        }    
            
            /*if(is_photo_office_name_size_ok != true){
		        setErrorMessage('photo_office_name',"<br/>Please upload only '.jpg' and '.png' image files less than 200KB"); 
		        errorflag = false;
		    }*/
            
            if(is_photo_old_lic_size_ok != true){
		        setErrorMessage('photo_old_lic',"<br/>Please upload only '.jpg' and '.png' image files less than 200KB"); 
		        errorflag = false;
		    }
		    
		    /*if(is_photo_moa_size_ok != true){
		        setErrorMessage('photo_moa',"<br/>Please upload only '.jpg' and '.png' image files less than 200KB"); 
		        errorflag = false;
		    }
		    
		    if(is_photo_partnership_size_ok != true){
		        setErrorMessage('photo_partnership',"<br/>Please upload only '.jpg' and '.png' image files less than 200KB"); 
		        errorflag = false;
		    }
		    
		   if(is_photo_cer_reg_size_ok != true){
		        setErrorMessage('photo_cer_reg',"<br/>Please upload only '.jpg' and '.png' image files less than 200KB"); 
		        errorflag = false;
		    }
		    
		    if(is_photo_address_proof_size_ok != true){
		        setErrorMessage('photo_address_proof',"<br/>Please upload only '.jpg' and '.png' image files less than 200KB"); 
		        errorflag = false;
		    }*/
            
            if(check_empty("txt_sht_bus_act")){
		        setErrorMessage("txt_sht_bus_act","Please enter Short Description"); 
		        errorflag = false;
	        }
                 
            /*if(!$('#chk_agree').is(":checked")){
                setErrorMessage('chk_agree_err',"Please check Declaration"); 
	            errorflag = false;
            }*/

			if(check_empty('emp_details')){
                setErrorMessage('emp_details',"Please select Employee Details"); 
                errorflag = false;
            } 

			/*employee 2*/
            if($('#emp_details').val() > 1){
            
                if(check_empty('txt_first_name_2')){
                    setErrorMessage('txt_first_name_2',"Please enter First Name"); 
	                errorflag = false;
                }else{
	                    if(!isAlphabet('txt_first_name_2')){
	                        setErrorMessage('txt_first_name_2',"Only alphabets are allowed"); 
		                    errorflag = false;
	                    }
	            }
	                
                if(check_empty('txt_m_name_2')){
	                setErrorMessage('txt_m_name_2',"Please enter Middle Name"); 
	                errorflag = false;
                }else{   
                    if(!isAlphabet('txt_m_name_2')){
                        setErrorMessage('txt_m_name_2',"Only alphabets are allowed"); 
	                    errorflag = false;
                    }
                }
	                
                if(check_empty('txt_last_name_2')){
                    setErrorMessage('txt_last_name_2',"Please enter Last Name"); 
	                errorflag = false;
                }else{ 
                        if(!isAlphabet('txt_last_name_2')){
                        setErrorMessage('txt_last_name_2',"Only alphabets are allowed"); 
                        errorflag = false;
                    }
                } 
                
                if(check_empty('txt_addr_emp_2')){
                    setErrorMessage('txt_addr_emp_2',"Please enter Address"); 
	                errorflag = false;
                } 
                 
                if(check_empty('state_2')){
                    setErrorMessage('state_2',"Please select State"); 
	                errorflag = false;
                } 
                
                if(check_empty('district_name_2')){
                    setErrorMessage('district_name_2',"Please select District"); 
	                errorflag = false;
                } 
                 
                /* Validate Pin Code */
			    if(check_empty('txt_pin_emp_2')){
			        setErrorMessage('txt_pin_emp_2',"Enter PIN Code")
				    errorflag = false;
                }else{
				    if(!isphone('txt_pin_emp_2')){
					    setErrorMessage('txt_pin_emp_2',"Only number are allowed"); 
					     errorflag = false;
				    }else{
					    if(lengthRestriction('txt_pin_emp_2',6,6) == false)
					    {
						    setErrorMessage('txt_pin_emp_2',"Please enter valid 6 digit PIN Code"); 
						     errorflag = false;
					    }
				    }
			    }
					
					
			    if(check_empty('txt_aadharno_emp_2')){
			        setErrorMessage('txt_aadharno_emp_2',"Enter aadhar number")
				     errorflag = false;
                }else{
				    if(!(check_Numbers_with_length('txt_aadharno_emp_2',12,12)))
				    {
					    setErrorMessage('txt_aadharno_emp_2',"Please enter valid 12 digit aadhar number"); 
					     errorflag = false;
				    }
			    } 
                 
                if(check_empty('txt_mobile_emp_2')){
	                setErrorMessage('txt_mobile_emp_2',"Please enter mobile number"); 
	                errorflag = false;
                }else{
	                if(!isphone('txt_mobile_emp_2')){
                        setErrorMessage('txt_mobile_emp_2',"Please enter valid mobile number"); 
	                    errorflag = false;
                    }else if(lengthRestriction('txt_mobile_emp_2',10,10) == false){
		                setErrorMessage('txt_mobile_emp_2',"Please enter valid 10 digit mobile number"); 
		                errorflag = false;
	                }
                }
                
                if(!check_empty("txt_email_2")){
    		        if(!emailValidator('txt_email_2'))
    		        {
    			        setErrorMessage('txt_email_2',"Please enter email"); 
    			        errorflag = false;
    		        }
    	        }
                
           }  
            /*End employee 2*/
              
           /*Start employee 2,3*/  
	       if($('#emp_details').val() > 2){
            
                if(check_empty('txt_first_name_3')){
                    setErrorMessage('txt_first_name_3',"Please enter First Name"); 
	                errorflag = false;
                }else{
	                    if(!isAlphabet('txt_first_name_3')){
	                        setErrorMessage('txt_first_name_3',"Only alphabets are allowed"); 
		                    errorflag = false;
	                    }
	            }
	                
                if(check_empty('txt_m_name_3')){
	                setErrorMessage('txt_m_name_3',"Please enter Middle Name"); 
	                errorflag = false;
                }else{   
                    if(!isAlphabet('txt_m_name_3')){
                        setErrorMessage('txt_m_name_3',"Only alphabets are allowed"); 
	                    errorflag = false;
                    }
                }
	                
                if(check_empty('txt_last_name_3')){
                    setErrorMessage('txt_last_name_3',"Please enter Last Name"); 
	                errorflag = false;
                }else{ 
                        if(!isAlphabet('txt_last_name_3')){
                        setErrorMessage('txt_last_name_3',"Only alphabets are allowed"); 
                        errorflag = false;
                    }
                } 
                
                if(check_empty('txt_addr_emp_3')){
                    setErrorMessage('txt_addr_emp_3',"Please enter Address"); 
	                errorflag = false;
                } 
                 
                if(check_empty('state_3')){
                    setErrorMessage('state_3',"Please select State"); 
	                errorflag = false;
                } 
                
                if(check_empty('district_name_3')){
                    setErrorMessage('district_name_3',"Please select District"); 
	                errorflag = false;
                } 
                 
                /* Validate Pin Code */
			    if(check_empty('txt_pin_emp_3')){
			        setErrorMessage('txt_pin_emp_3',"Enter PIN Code")
				    errorflag = false;
                }else{
				    if(!isphone('txt_pin_emp_3')){
					    setErrorMessage('txt_pin_emp_3',"Only number are allowed"); 
					     errorflag = false;
				    }else{
					    if(lengthRestriction('txt_pin_emp_3',6,6) == false)
					    {
						    setErrorMessage('txt_pin_emp_3',"Please enter valid 6 digit PIN Code"); 
						     errorflag = false;
					    }
				    }
			    }
					
					
			    if(check_empty('txt_aadharno_emp_3')){
			        setErrorMessage('txt_aadharno_emp_3',"Enter aadhar number")
				     errorflag = false;
                }else{
				    if(!(check_Numbers_with_length('txt_aadharno_emp_3',12,12)))
				    {
					    setErrorMessage('txt_aadharno_emp_3',"Please enter valid 12 digit aadhar number"); 
					     errorflag = false;
				    }
			    } 
                 
                if(check_empty('txt_mobile_emp_3')){
	                setErrorMessage('txt_mobile_emp_3',"Please enter mobile number"); 
	                errorflag = false;
                }else{
	                if(!isphone('txt_mobile_emp_3')){
                        setErrorMessage('txt_mobile_emp_3',"Please enter valid mobile number"); 
	                    errorflag = false;
                    }else if(lengthRestriction('txt_mobile_emp_3',10,10) == false){
		                setErrorMessage('txt_mobile_emp_3',"Please enter valid 10 digit mobile number"); 
		                errorflag = false;
	                }
                }
                
                if(!check_empty("txt_email_3")){
    		        if(!emailValidator('txt_email_3'))
    		        {
    			        setErrorMessage('txt_email_3',"Please enter email"); 
    			        errorflag = false;
    		        }
    	        }
                
           }  
           
           /*Start employee 2,3,4*/  
	       if($('#emp_details').val() > 3){
            
              if(check_empty('txt_first_name_4')){
                    setErrorMessage('txt_first_name_4',"Please enter First Name"); 
	                errorflag = false;
                }else{
	                    if(!isAlphabet('txt_first_name_4')){
	                        setErrorMessage('txt_first_name_4',"Only alphabets are allowed"); 
		                    errorflag = false;
	                    }
	            }
	                
                if(check_empty('txt_m_name_4')){
	                setErrorMessage('txt_m_name_4',"Please enter Middle Name"); 
	                errorflag = false;
                }else{   
                    if(!isAlphabet('txt_m_name_4')){
                        setErrorMessage('txt_m_name_4',"Only alphabets are allowed"); 
	                    errorflag = false;
                    }
                }
	                
                if(check_empty('txt_last_name_4')){
                    setErrorMessage('txt_last_name_4',"Please enter Last Name"); 
	                errorflag = false;
                }else{ 
                        if(!isAlphabet('txt_last_name_4')){
                        setErrorMessage('txt_last_name_4',"Only alphabets are allowed"); 
                        errorflag = false;
                    }
                } 
                
                if(check_empty('txt_addr_emp_4')){
                    setErrorMessage('txt_addr_emp_4',"Please enter Address"); 
	                errorflag = false;
                } 
                 
                if(check_empty('state_4')){
                    setErrorMessage('state_4',"Please select State"); 
	                errorflag = false;
                } 
                
                if(check_empty('district_name_4')){
                    setErrorMessage('district_name_4',"Please select District"); 
	                errorflag = false;
                } 
                 
                /* Validate Pin Code */
			    if(check_empty('txt_pin_emp_4')){
			        setErrorMessage('txt_pin_emp_4',"Enter PIN Code")
				    errorflag = false;
                }else{
				    if(!isphone('txt_pin_emp_4')){
					    setErrorMessage('txt_pin_emp_4',"Only number are allowed"); 
					     errorflag = false;
				    }else{
					    if(lengthRestriction('txt_pin_emp_4',6,6) == false)
					    {
						    setErrorMessage('txt_pin_emp_4',"Please enter valid 6 digit PIN Code"); 
						     errorflag = false;
					    }
				    }
			    }
					
					
			    if(check_empty('txt_aadharno_emp_4')){
			        setErrorMessage('txt_aadharno_emp_4',"Enter aadhar number")
				     errorflag = false;
                }else{
				    if(!(check_Numbers_with_length('txt_aadharno_emp_4',12,12)))
				    {
					    setErrorMessage('txt_aadharno_emp_4',"Please enter valid 12 digit aadhar number"); 
					     errorflag = false;
				    }
			    } 
                 
                if(check_empty('txt_mobile_emp_4')){
	                setErrorMessage('txt_mobile_emp_4',"Please enter mobile number"); 
	                errorflag = false;
                }else{
	                if(!isphone('txt_mobile_emp_4')){
                        setErrorMessage('txt_mobile_emp_4',"Please enter valid mobile number"); 
	                    errorflag = false;
                    }else if(lengthRestriction('txt_mobile_emp_4',10,10) == false){
		                setErrorMessage('txt_mobile_emp_4',"Please enter valid 10 digit mobile number"); 
		                errorflag = false;
	                }
                }  
                if(!check_empty("txt_email_4")){
    		        if(!emailValidator('txt_email_4'))
    		        {
    			        setErrorMessage('txt_email_4',"Please enter email"); 
    			        errorflag = false;
    		        }
    	        }
                
           }  
           /*Start employee 2,3,4,5*/
           if($('#emp_details').val() > 4){
            
               
                if(check_empty('txt_first_name_5')){
                    setErrorMessage('txt_first_name_5',"Please enter First Name"); 
	                errorflag = false;
                }else{
	                    if(!isAlphabet('txt_first_name_5')){
	                        setErrorMessage('txt_first_name_5',"Only alphabets are allowed"); 
		                    errorflag = false;
	                    }
	            }
	                
                if(check_empty('txt_m_name_5')){
	                setErrorMessage('txt_m_name_5',"Please enter Middle Name"); 
	                errorflag = false;
                }else{   
                    if(!isAlphabet('txt_m_name_5')){
                        setErrorMessage('txt_m_name_5',"Only alphabets are allowed"); 
	                    errorflag = false;
                    }
                }
	                
                if(check_empty('txt_last_name_5')){
                    setErrorMessage('txt_last_name_5',"Please enter Last Name"); 
	                errorflag = false;
                }else{ 
                        if(!isAlphabet('txt_last_name_5')){
                        setErrorMessage('txt_last_name_5',"Only alphabets are allowed"); 
                        errorflag = false;
                    }
                } 
                
                if(check_empty('txt_addr_emp_5')){
                    setErrorMessage('txt_addr_emp_5',"Please enter Address"); 
	                errorflag = false;
                } 
                 
                if(check_empty('state_5')){
                    setErrorMessage('state_5',"Please select State"); 
	                errorflag = false;
                } 
                
                if(check_empty('district_name_5')){
                    setErrorMessage('district_name_5',"Please select District"); 
	                errorflag = false;
                } 
                 
                /* Validate Pin Code */
			    if(check_empty('txt_pin_emp_5')){
			        setErrorMessage('txt_pin_emp_5',"Enter PIN Code")
				    errorflag = false;
                }else{
				    if(!isphone('txt_pin_emp_5')){
					    setErrorMessage('txt_pin_emp_5',"Only number are allowed"); 
					     errorflag = false;
				    }else{
					    if(lengthRestriction('txt_pin_emp_5',6,6) == false)
					    {
						    setErrorMessage('txt_pin_emp_5',"Please enter valid 6 digit PIN Code"); 
						     errorflag = false;
					    }
				    }
			    }
					
					
			    if(check_empty('txt_aadharno_emp_5')){
			        setErrorMessage('txt_aadharno_emp_5',"Enter aadhar number")
				     errorflag = false;
                }else{
				    if(!(check_Numbers_with_length('txt_aadharno_emp_5',12,12)))
				    {
					    setErrorMessage('txt_aadharno_emp_5',"Please enter valid 12 digit aadhar number"); 
					     errorflag = false;
				    }
			    } 
                 
                if(check_empty('txt_mobile_emp_5')){
	                setErrorMessage('txt_mobile_emp_5',"Please enter mobile number"); 
	                errorflag = false;
                }else{
	                if(!isphone('txt_mobile_emp_5')){
                        setErrorMessage('txt_mobile_emp_5',"Please enter valid mobile number"); 
	                    errorflag = false;
                    }else if(lengthRestriction('txt_mobile_emp_5',10,10) == false){
		                setErrorMessage('txt_mobile_emp_5',"Please enter valid 10 digit mobile number"); 
		                errorflag = false;
	                }
                }
                
                if(!check_empty("txt_email_5")){
    		        if(!emailValidator('txt_email_5'))
    		        {
    			        setErrorMessage('txt_email_5',"Please enter email"); 
    			        errorflag = false;
    		        }
    	        }
                
           }  

	
	if(!errorflag){
		window.scroll(0,0);
	}
	//return false;
	return errorflag;
}
function load_cities(state_id){
			if(state_id != ""){
				$.ajax({
					url: serverpath+"ajax/load_cities.php",
					type: "POST",
					data: ({state_id: state_id}),
					cache: false,
					success: function(json)						
					{
						if(json.message == "Success"){
							$('#District').empty();
                            $('#District').append($('<option>').text("Select District").attr('value', ''));
							if(json.data.length > 0){
								for(var i=0; i<json.data.length; i++){
									$('#District').append($('<option>').text(json.data[i].city_name).attr('value', json.data[i].city_id));
								}
							}
						}
						
					}
				});
			}
		}
function load_cities_buissness_address(state_id){
			if(state_id != ""){
				$.ajax({
					url: serverpath+"ajax/load_cities_buissness_address.php",
					type: "POST",
					data: ({state_id: state_id}),
					cache: false,
					success: function(json)						
					{ //alert(json);
						if(json.message == "Success"){
							$('#District_bus').empty();
                            $('#District_bus').append($('<option>').text("Select District").attr('value', ''));
							if(json.data.length > 0){
								for(var i=0; i<json.data.length; i++){
									$('#District_bus').append($('<option>').text(json.data[i].city_name).attr('value', json.data[i].city_id));
								}
							}
						}
						
					}
				});
			}
		}		
function load_cities_mh(state_id,id=""){
//alert(state_id+'---'+id);
	if(state_id != ""){
		$.ajax({
			url: serverpath+"ajax/load_cities_for_mumbai.php",
			type: "POST",
			data: ({state_id: state_id}),
			cache: false,
			success: function(json)						
			{
				if(json.message == "Success"){
					if(json.data.length > 0){
					    $('#district_name_'+id+'').empty();
                        $('#district_name_'+id+'').append($('<option>').text("Select Disctrict").attr('value', ''));
						if(json.data.length > 0){
							for(var i=0; i<json.data.length; i++){
								$('#district_name_'+id+'').append($('<option>').text(json.data[i].city_name).attr('value', json.data[i].city_id));
							}
						}
					}
				}
			}
		});
	}
}		
/* var is_file_acc_proof_size_ok = false;
		    //Bind file input for size check
		    $('#app_identity_proof').bind('change', function() {
			           
                     if(this.files[0].size/1024 < 200){
                        is_file_acc_proof_size_ok = true;
                     }else{
                        alert('Please select file size < 200KB');
                     }
                     if(is_file_acc_proof_size_ok == true){
                         var v=document.getElementById('app_identity_proof').value;
				         var ftype=v.split(".");
				            if(ftype[ftype.length-1]=="jpg" || ftype[ftype.length-1]=="png")
				            {
					            // alert('in');
					            is_file_acc_proof_size_ok = true;
				            }
				            else
				            {
					            alert("Please upload only '.jpg' and '.png' files");
					            is_file_acc_proof_size_ok = false;
				            }
				    }
                 });
                 
*/                 
