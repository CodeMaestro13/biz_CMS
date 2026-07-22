
            <div class="modal-body">
                <div class="container-fluid shadow p-3 pt-3 mb-1 bg-white rounded ">
                    <h2 class="font-weight-bold text-center text-dark"> Add New Lead </h2>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">Enter Name</label>
                                <input type="text" class="form-control" id="leadname" aria-describedby="nameHelp" placeholder="Enter Name">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="Email">Enter Email</label>
                                <input type="email" class="form-control" id="leadEmail" aria-describedby="EmailHelp" placeholder="Enter Email">
                                <span class="text-danger" id="erleadmail" style="display:none">Enter Valid Email</span>   
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="Mobile">Enter Mobile</label>
                                <input type="text" class="form-control" id="leadMobile" aria-describedby="MobileHelp" placeholder="Enter Mobile">
                                <span class="text-danger" id="errleadmobile" style="display:none">Enter Valid Number</span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="exampleFormControlSelect1">Select Status <?php // print_r($_SESSION['admin_id']); ?> </label>
                                <select class="form-control" id="Leadstatus">
                                    <?php foreach($statusList as $status) { ?>
                                        <option value="<?= $status['status_id'] ?>">
                                            <?= $status['name'] ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="selectBDE">Select BDE</label>
                                <select class="form-control" id="leadBDE">
                                    <?php foreach($bdeList as $status){?>
                                        <option <?= ($status['admin_id'] == $_SESSION['admin_id']) ? 'selected' : '' ?> value="<?=$status['admin_id']?>"><?=$status['name']?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="Business Details">Enter Business Details</label>
                                <textarea type="text" class="form-control" id="leadBusinessDetails" aria-describedby="Business DetailsHelp" placeholder="Enter Business Details"></textarea>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="name">Enter Discription</label>
                                <textarea class="form-control" id="leaddiscription" placeholder="Enter Discription"></textarea>
                            </div>
                        </div>
                        <div class="col-md-12 text-center">                                
                            <button class="btn btn-primary" onclick="add_new_Lead()" >Submit</button>
                            <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>

            <style>
                .add_red_border{
                    border:1px solid red;
                }
            </style>

            <script>
                function add_new_Lead()
                {
                    let name = document.getElementById('leadname').value
                    let mail = document.getElementById('leadEmail').value
                    let mobile = document.getElementById('leadMobile').value
                    let status = document.getElementById('Leadstatus').value
                    let bdeid = document.getElementById('leadBDE').value
                    let businessDetails = document.getElementById('leadBusinessDetails').value 
                    let leaddiscription = document.getElementById('leaddiscription').value
                    
                    let mob = /^[1-9]{1}[0-9]{9}$/;
                    if (mob.test(mobile) == false) {
                        // alert("Please enter valid mobile number.");
                        document.getElementById('errleadmobile').style.display = 'block';
                        document.getElementById('leadMobile').classList.add('add_red_border');
                    }else{
                        document.getElementById('leadMobile').classList.remove('add_red_border');
                        document.getElementById('errleadmobile').style.display = 'none';
                    }

                    if(name == '')
                    {
                        document.getElementById('leadname').classList.add('add_red_border');
                    }else{
                        document.getElementById('leadname').classList.remove('add_red_border');
                    }

                    if(mail == '' )
                    {
                        document.getElementById('leadEmail').classList.add('add_red_border');
                    }else{
                        document.getElementById('leadEmail').classList.remove('add_red_border');
                    }

                    if(mobile == '')
                    {
                        document.getElementById('leadMobile').classList.add('add_red_border');
                    }else{
                        document.getElementById('leadMobile').classList.remove('add_red_border');
                    }

                    let filter = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;

                    if (!filter.test(mail)) {
                        document.getElementById('leadEmail').classList.add('add_red_border');
                        document.getElementById('erleadmail').style.display = 'block';
                    }else{
                        document.getElementById('leadEmail').classList.remove('add_red_border');
                        document.getElementById('erleadmail').style.display = 'none';
                    }

                    if(leaddiscription == '')
                    {
                        document.getElementById('leaddiscription').classList.add('add_red_border');
                    }else{
                        document.getElementById('leaddiscription').classList.remove('add_red_border');
                    }

                    if(filter.test(mail) == false || mob.test(mobile) == false || name == '' || mail == '' || mobile == '' || leaddiscription == '')
                    {
                        console.log('recheck');
                    }else{
                        $.ajax({
                            method: "POST",
                            url: "<?=base_url('admin/saveNewLead')?>",
                            data: {'name':name,'mail':mail,'mobile':mobile,'status':status,'bdeid':bdeid,'businessDetails':businessDetails,'leaddiscription':leaddiscription},
                            dataType: "json",
                            success: function(result){
                                // console.log(result);                                
                                window.location.reload();
                            }
                        });
                    }
                }
            </script>

                <!-- /.container-fluid -->