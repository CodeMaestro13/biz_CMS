function validate_top_contact_form(){
    var errorflag = true;
	/* remove errorflag */
	removeErrorMessage('txt_top_name');
	removeErrorMessage('txt_top_email');
	removeErrorMessage('txt_top_phone');
	//removeErrorMessage('txt_top_state');
	removeErrorMessage('txt_top_district');
	
	if(check_empty('txt_top_name'))
	{
		setErrorMessage('txt_top_name',"Please enter applicant name"); 
		errorflag = false;
	}else{
	    if(!isAlphabet('txt_top_name')){
	        setErrorMessage('txt_top_name',"Only alphabets are allowed"); 
		    errorflag = false;
	    }
	}			
	if(check_empty('txt_top_email'))
	{
		setErrorMessage('txt_top_email',"Please enter mail ID"); 
		errorflag = false;
	}else{
	    if(!emailValidator('txt_top_email')){
		    setErrorMessage('txt_top_email',"Please enter valid mail ID"); 
		    errorflag = false;
	    }
	}
	
	if(check_empty('txt_top_phone'))
	{
		setErrorMessage('txt_top_phone',"Please enter mobile number"); 
		errorflag = false;
	}else{
	    if(!isphone('txt_top_phone')){
	        setErrorMessage('txt_top_phone',"Please enter valid mobile number"); 
		    errorflag = false;
	    }else{
	        if(!lengthRestriction('txt_top_phone',10,10)){
	            setErrorMessage('txt_top_phone',"Mobile number must be 10 digit"); 
		        errorflag = false;
	        }
	    }
	}
	
	
	/*if(check_empty('txt_top_state'))
	{
		setErrorMessage('txt_top_state',"Please enter State"); 
		errorflag = false;
	}*/
	
	if(check_empty('txt_top_district') || $('#txt_top_district').val() == 0)
	{
		setErrorMessage('txt_top_district',"Please select District"); 
		errorflag = false;
	}
	return errorflag;
}
	
	
function top_load_cities(state_id){
    //alert(state_id)
	if(state_id != ""){
		$.ajax({
			url: serverpath+"ajax/load_cities.php",
			type: "POST",
			data: ({state_id: state_id}),
			cache: false,
			success: function(json)						
			{
				if(json.message == "Success"){
					$('#txt_top_district').empty();
                    $('#txt_top_district').append($('<option>').text("Select District").attr('value', ''));
					if(json.data.length > 0){
						for(var i=0; i<json.data.length; i++){
							$('#txt_top_district').append($('<option>').text(json.data[i].city_name).attr('value', json.data[i].city_id));
						}
					}
				}
				
			}
		});
	}
}	