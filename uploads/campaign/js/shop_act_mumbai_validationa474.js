$(function () {
   var bindDatePicker = function() {
        var today = new Date();
		$("#txt_exp_date").datepicker({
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
 
function flip_ward_fields(){
    if($('#prev_ward').val() == 'Other'){
        //alert('hiii');
        $('#ohter_id').show();
    }else{
        $('#ohter_id').hide();
    }
} 

function add_more_div(addmorediv = '',addbtn = '',removebtn = ''){
    
    if(addmorediv != ''){
        $('#addmorediv_'+addmorediv+'').show();
        $('#'+addbtn).hide();
        $('#showbtn_'+removebtn+'').hide();
    }
}
function flip_fields(){
    //alert($('input[name=sel_typ_reg]:checked').val());
   if($('input[name=sel_typ_reg]:checked').val() == "Renewal")
        $('#renewal').show();
    else
        $('#renewal').hide();
           
           
      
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


function remove_div(addmorediv = '',showremovebtn = ''){   
    $('#addmorediv_'+addmorediv+'').hide();
    $('#add-more-'+addmorediv+'').show();
    $('#showbtn_'+showremovebtn+'').show();
}
function flip_details_fields(){
    //if($('#sel_cat_est').val() == 'Partnership' || $('#sel_cat_est').val() == 'Private Limited Company'){
            //alert('hiii');
        if($('#sel_cat_est').val() == 'Proprietorship' || $('#sel_cat_est').val() == ''){    
            $('#emp_mum_details').hide();
            $('#emp_details').val('1');
            $('#addmorediv_1').hide();
            $('#addmorediv_2').hide();
            $('#addmorediv_3').hide();
            $('#addmorediv_4').hide();
        }else{
            $('#emp_mum_details').show();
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

function validate_main_form(){
		    var errorflag = true;
			//return true;
	        removeErrorMessage("total_employee");
	        removeErrorMessage("txt_name_org");
	        //removeErrorMessage("txt_gst_no");
	        removeErrorMessage("txt_ward_other");
	        removeErrorMessage("District_bus");
	        removeErrorMessage("txt_pin_bus");
	        removeErrorMessage("sel_ward");
	        removeErrorMessage("txt_pan");
	        removeErrorMessage("txt_email");
	        removeErrorMessage("txt_date_buissness");
	        removeErrorMessage("txt_sht_bus_act");
	        removeErrorMessage("sel_typ_reg_err");
	        
	        removeErrorMessage("txt_first_name_1");
	        removeErrorMessage("txt_m_name_1");
	        removeErrorMessage("txt_last_name_1");
	        removeErrorMessage("txt_mobile_emp_1");
	        removeErrorMessage("txt_aadharno_emp_1");
	        removeErrorMessage("txt_pin_emp_1");
	        removeErrorMessage("district_name_1");
	        removeErrorMessage("state_1");
	        removeErrorMessage("txt_addr_emp_1");
	        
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
	        
	        
	        removeErrorMessage("txt_email_1");
	        removeErrorMessage("txt_email_2");
	        removeErrorMessage("txt_email_3");
	        removeErrorMessage("txt_email_4");
	        removeErrorMessage("txt_email_5");
	        
	        removeErrorMessage("photo_attach");
	        removeErrorMessage("photo_sign");
	        removeErrorMessage("photo_adhaar");
	        removeErrorMessage("sel_ownership_premises");
	        
	        if(check_empty("txt_name_org")){
		        setErrorMessage("txt_name_org","Please enter name of organisation"); 
		        errorflag = false;
	        }
	        
	        /*if(!check_empty("txt_gst_no")){
		        if(!gstinValidator("txt_gst_no")){
    		        setErrorMessage("txt_gst_no","Please enter valid GSTIN"); 
    		        errorflag = false;
    	        }
	        }*/
	        
	        if($('#prev_ward').val() == 'Other' && check_empty("txt_ward_other")){
	            setErrorMessage("txt_ward_other","Please enter Ward"); 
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
	        if($('input[name=sel_typ_reg]:checked').val() == ""){
	            setErrorMessage('sel_typ_reg_err',"Please select Type of Registration"); 
	            errorflag = false;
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
	        if(check_empty("sel_ward")){
	            setErrorMessage("sel_ward","Please select Ward"); 
	            errorflag = false;
            }
            if(check_empty("txt_pan")){
		        setErrorMessage("txt_pan","Please enter PAN No"); 
		        errorflag = false;
	        }else{
		        if(!panValidator('txt_pan'))
		        {
			        setErrorMessage('txt_pan',"Please enter valid PAN No"); 
			        errorflag = false;
		        }
	        }
	        if(check_empty('txt_date_buissness')){
	            setErrorMessage('txt_date_buissness',"Please select Date of Commencement of Business"); 
	            errorflag = false;
	        }
	        if(check_empty("txt_sht_bus_act")){
		        setErrorMessage("txt_sht_bus_act","Please enter Short Description"); 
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
	        
	        if(check_empty("sel_ownership_premises")){
		        setErrorMessage("sel_ownership_premises","Please select ownership premises"); 
		        errorflag = false;
	        }
	        
	        
	       /* if($('input[name=rad_est_fall]:checked').val() != "Public" && $('input[name=rad_est_fall]:checked').val() != "Private")
		    {
		        setErrorMessage('rad_est_fall_err',"Please select Whether Establishment fall under"); 
		        errorflag = false;
		    }*/
	        var no_of_men = parseInt(document.getElementById("no_of_men").value);
            var no_of_women = parseInt(document.getElementById("no_of_women").value);
	        
	        if(check_empty('no_of_men') || check_empty('no_of_women')){
	            setErrorMessage('total_employee',"<br/>Please Enter Men and Womens employees"); 
	            errorflag = false;
	        }else{
	          
	            //if(no_of_men != "" && no_of_women != ""){
                var sum = no_of_men + no_of_women ;
                if(sum > '9'){
                    setErrorMessage('total_employee',"<br/>maximum 9 employee are allowed can be male / female");
                    errorflag= false;
                     
                }
                  //alert(sum);
                   /*if($('input[name=sel_typ_reg]:checked').val() == "Renewal"){
	            			if(sum <= 9){
				                setErrorMessage('total_employee',"<br/>Application of Shop Licence is for more than 9 employees");
					            errorflag= false;
                    		}
	        		}else{
	        			//if(sum < 1){
			            //    setErrorMessage('total_employee',"<br/>Enter Employee can be male / female");
				        //    errorflag= false;
                		//}
	        		}*/
                     
                //}
	        }
	        
	       if(check_empty('emp_details')){
                setErrorMessage('emp_details',"Please select Employee Details"); 
                errorflag = false;
            } 
	        
	        if(check_empty('txt_first_name_1')){
                setErrorMessage('txt_first_name_1',"Please enter First Name"); 
	            errorflag = false;
            }else{
	                if(!isAlphabet('txt_first_name_1')){
	                    setErrorMessage('txt_first_name_1',"Only alphabets are allowed"); 
		                errorflag = false;
	                }
	        }
	            
            if(check_empty('txt_m_name_1')){
	            setErrorMessage('txt_m_name_1',"Please enter Middle Name"); 
	            errorflag = false;
            }else{   
                if(!isAlphabet('txt_m_name_1')){
                    setErrorMessage('txt_m_name_1',"Only alphabets are allowed"); 
	                errorflag = false;
                }
            }
	            
            if(check_empty('txt_last_name_1')){
                setErrorMessage('txt_last_name_1',"Please enter Last Name"); 
	            errorflag = false;
            }else{ 
                    if(!isAlphabet('txt_last_name_1')){
                    setErrorMessage('txt_last_name_1',"Only alphabets are allowed"); 
                    errorflag = false;
                }
            } 
            
            if(check_empty('txt_addr_emp_1')){
                setErrorMessage('txt_addr_emp_1',"Please enter Address"); 
	            errorflag = false;
            } 
             
            if(check_empty('state_1')){
                setErrorMessage('state_1',"Please select State"); 
	            errorflag = false;
            } 
            
            if(check_empty('district_name_1')){
                setErrorMessage('district_name_1',"Please select District"); 
	            errorflag = false;
            } 
             
            /* Validate Pin Code */
			if(check_empty('txt_pin_emp_1')){
			    setErrorMessage('txt_pin_emp_1',"Enter PIN Code")
				errorflag = false;
            }else{
				if(!isphone('txt_pin_emp_1')){
					setErrorMessage('txt_pin_emp_1',"Only number are allowed"); 
					 errorflag = false;
				}else{
					if(lengthRestriction('txt_pin_emp_1',6,6) == false)
					{
						setErrorMessage('txt_pin_emp_1',"Please enter valid 6 digit PIN Code"); 
						 errorflag = false;
					}
				}
			}
					
					
			if(check_empty('txt_aadharno_emp_1')){
			    setErrorMessage('txt_aadharno_emp_1',"Enter aadhar number")
				 errorflag = false;
            }else{
				if(!(check_Numbers_with_length('txt_aadharno_emp_1',12,12)))
				{
					setErrorMessage('txt_aadharno_emp_1',"Please enter valid 12 digit aadhar number"); 
					 errorflag = false;
				}
			} 
             
            if(check_empty('txt_mobile_emp_1')){
	            setErrorMessage('txt_mobile_emp_1',"Please enter mobile number"); 
	            errorflag = false;
            }else{
	            if(!isphone('txt_mobile_emp_1')){
                    setErrorMessage('txt_mobile_emp_1',"Please enter valid mobile number"); 
	                errorflag = false;
                }else if(lengthRestriction('txt_mobile_emp_1',10,10) == false){
		            setErrorMessage('txt_mobile_emp_1',"Please enter valid 10 digit mobile number"); 
		            errorflag = false;
	            }
            }
            
            if(!check_empty("txt_email_1")){
		        if(!emailValidator('txt_email_1'))
		        {
			        setErrorMessage('txt_email_1',"Please enter email"); 
			        errorflag = false;
		        }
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

function load_wards(pincode){
	if(pincode != ""){
		$.ajax({
			url: serverpath+"ajax/load_mum_pincodes.php",
			type: "POST",
			data: ({pincode: pincode}),
			cache: false,
			success: function(json)						
			{
				if(json.message == "Success"){
					$('#sel_ward').empty();
                    $('#sel_ward').append($('<option>').text("Select Ward").attr('value', ''));
                    //alert(json.data.length);
					if(json.data.length > 0){
						for(var i=0; i<json.data.length; i++){
							$('#sel_ward').append($('<option>').text(json.data[i]).attr('value', json.data[i]));
						}
					}
				}
				
			}
		});
	}
}
function load_cities(state_id,id=""){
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
/*function load_cities(state_id){
	if(state_id != ""){
		$.ajax({
			url: serverpath+"ajax/load_cities.php",
			type: "POST",
			data: ({state_id: state_id}),
			cache: false,
			success: function(json)						
			{
				if(json.message == "Success"){
				//alert("'#"+select_id+"'");
					$('#District').empty();
                    $('#District').append($('<option>').text("Select Disctrict").attr('value', ''));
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
*/		

