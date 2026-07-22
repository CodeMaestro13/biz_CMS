function validate_contactForm(){
 	var errorflag = true;
 	
 	removeErrorMessage('txt_name');
	removeErrorMessage('mobile_no');
	removeErrorMessage('email');
	removeErrorMessage('address');
 
 	if(check_empty('txt_name'))
	{
		setErrorMessage('txt_name',"Please enter name"); 
		errorflag = false;
	}else{
		if(!isAlphabet('txt_name')){
			setErrorMessage('txt_name',"Only alphabets are allowed"); 
			errorflag = false;
		}
	}
	
	if(check_empty('address'))
	{
		setErrorMessage('address',"Please enter address"); 
		errorflag = false;
	}
	
	if(check_empty('mobile_no'))
	{
		setErrorMessage('mobile_no',"Please enter mobile number"); 
		errorflag = false;
	}else{
		if(!isphone('mobile_no')){
			setErrorMessage('mobile_no',"Please enter valid mobile number"); 
			errorflag = false;
		}else if(lengthRestriction('mobile_no',10,10) == false)
		{
			setErrorMessage('mobile_no',"Please enter valid 10 digit mobile number"); 
			errorflag = false;
		}
	}

	if(check_empty('email'))
	{
		setErrorMessage('email',"Please enter email"); 
		errorflag = false;
	}else{
		if(!emailValidator('email'))
		{
			setErrorMessage('email',"Please enter valid email"); 
			errorflag = false;
		}
	}
	
	if(!errorflag){
	    //alert('Please check your form for errors');
		window.scroll(0,0);
	}
	return errorflag;
 
 }
