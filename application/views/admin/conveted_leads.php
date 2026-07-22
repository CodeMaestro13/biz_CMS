
       <?php $this->load->view('admin/sidebar');?>
       

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <?php $this->load->view('admin/navbar'); ?>
                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <form>
                        <div class="row">    

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Select Payment</label>
                                    <select name="payment" class="form-control">
                                        <option selected value="">Select Payment</option>
                                        <option <?=$_GET['payment'] == 'Pending' ? 'selected':'' ?> value="Pending">Pending</option>
                                        <option <?=$_GET['payment'] == 'PAID' ? 'selected':'' ?> value="PAID">PAID</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Select From Date</label>
                                    <input type="date" value="<?=$_GET['from_date']?>" name="from_date" class="form-control">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Select To Date</label>
                                    <input type="date" name="to_date" value="<?=$_GET['to_date']?>" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleDataList" class="form-label">Enter Name</label>
                                    <input class="form-control" value="<?=$_GET['name']?>" name="name" placeholder="Search By Name">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleDataList" class="form-label">Enter Mobile</label>
                                    <input class="form-control" value="<?=$_GET['mobile']?>" name="mobile" placeholder="Search By Mobile">
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                    <!-- <a href="<?=base_url('admin/Converted_leads')?>"> <button type="button" class="btn btn-danger">Clear</button> </a> -->
                                    <button type="button" class="btn btn-danger" onclick="window.location.href = '<?=base_url('admin/Converted_leads')?>';"><i class="fa fa-refresh fa-spin" style="font-size:24px"></i></button>
                                    <button type="button" data-toggle="modal" data-target="#exampleModal1" onclick="addLeadData()" class="btn btn-warning">Add Lead</button>
                                    <button type="button" data-toggle="modal" data-target="#exampleModal2" onclick="addLeadcsv()" class="btn btn-info">Add Bulk Lead</button>
                                </div>
                            </div>
                        </div>
                    </form>
                    <div>
                       <?php
                        // Define an array of background colors
                        $backgroundColors = array("primary", "warning", "warning", "warning", "danger", "success");

                        foreach($statusData as $row => $stat) {
                            // Get the index of the background color based on the row
                            ?>
                            <button type="button" class="btn btn-<?=$backgroundColors[$row]?> mb-3">
                                <?=$stat['name']?> <span class="badge badge-light"><?=$stat['count']?></span>
                            </button>
                        <?php } ?>
                    </div>
                    <table class="table table-bordered table-hover shadow-lg p-3 mb-5 bg-white rounded table-responsive-lg">
                        <thead>
                            <tr>
                            <th scope="col" style="font-size:13px">SN.</th>
                            <th scope="col" style="font-size:13px">Name</th>
                            <th scope="col" style="font-size:13px">Address</th>
                            <th scope="col" style="font-size:13px">Business Det.</th>
                            <th scope="col" style="font-size:13px">Payment Det.</th>
                            <th scope="col" style="font-size:13px">Status</th>
                            <th scope="col" style="font-size:13px">Last Activity</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($leads){ foreach($leads as $row => $lead){ ?>
                                <tr>
                                    <th style="text-align:center;font-size:13px" scope="row"><?=$row+1?></th>
                                    <td style="text-align:center;font-size:13px"><?=$lead['name']?> <button class="badge cursor-pointer p-1 badge-sm bg-info text-dark" data-toggle="modal" data-target="#exampleModal" onclick="getLeadData(<?=$lead['shopacttblID']?>)"><i class="fa fa-edit"></i></button> <br> <?=$lead['mobile']?> <br> <?=$lead['email']?></td>
                                    <td style="text-align:center;font-size:13px"><?=$lead['city']?> <br> <?=$lead['taluka']?> <br> <?=$lead['state']?> <br> <?=$lead['district']?> <br> <?=$lead['Pincode']?> </td>
                                    <td style="text-align:center;font-size:13px"><?=$lead['businessName']?> <br> <?=$lead['business_disciption']?> </td>
                                    <td style="text-align:center;font-size:13px"> <button class=" btn btn-sm <?=$lead['payment_status'] == 'PAID'?'btn-success':'btn-danger' ?>" > <?=$lead['payment_status'] ? $lead['payment_status'] : 'Panding'  ?> </button> <br> <?=$lead['txnid']?>  </td>
                                    <td style="text-align:center;font-size:13px"><?=$lead['status']?></td>
                                    <td style="text-align:center;font-size:13px"><?=$lead['discription'] ? $lead['discription'] : 'No Discription'  ?> <br> <?=$lead['last_activity'] ? $lead['last_activity'] : 'Lead Not Handled'  ?> </td>
                                </tr>
                            <?php }}else{ ?>
                                <tr>
                                    <th scope="row" colspan="7" style="text-align:center" >No Data Found</th>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                    <center>
                        <div class="pagination">
                            <?php echo $pagination_links; ?>
                        </div>
                    </center>

                </div>
                <!-- /.container-fluid -->
                

                    


                    <style>

.pagination {
    display: inline-block;
    margin: 1px 0; /* Added margin for better spacing */
}

.pagination a {
    color: black;
    float: left;
    padding: 8px 16px;
    text-decoration: none;
    transition: background-color .3s;
    border: 1px solid #ddd;
    font-size: 1em;
    margin-right: 5px; /* Added margin between pagination links */
}

.pagination strong {
    color: white;
    float: left;
    padding: 8px 16px;
    text-decoration: none;
    transition: background-color .3s;
    border: 1px solid #4CAF50;
    font-size: 1em;
    background-color: #4CAF50;
    margin-right: 5px; /* Added margin between pagination links */
}

.pagination a:hover:not(.active) {
    background-color: #ddd;
}
















                    //     .pagination { display: inline-block;}

                    //     .pagination a { color: black; float: left; padding: 8px 16px; text-decoration: none; transition: background-color .3s; border: 1px solid #ddd; font-size: 1em;}

                    //     .pagination strong { color: black; float: left; padding: 8px 16px; text-decoration: none; transition: background-color .3s; border: 1px solid #ddd; font-size: 1em; }

                    //     .pagination strong { background-color: #4CAF50; color: white; border: 1px solid #4CAF50;}

                    //     .pagination a:hover:not(.active) {background-color: #ddd;}

                    </style>
                    
                
            </div>
            <!-- End of Main Content -->

          

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright & BizRegistro 2024</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->
        <script>
           function getLeadData(elmt) {
                $.ajax({
                    url: "<?=base_url()?>admin/getLeadsData?lead_id=" + elmt,
                    dataType: 'html',
                    timeout: 2000
                }).done(function (data, textStatus, jqXHR) {
                    // Handle the received data
                    // console.log("Data received:", data);
                        $('#leadinfo').html('');
                        $('#leadinfo').html(data);
                        // $("#lead-details").text(JSON.stringify(data));
                }).fail(function (jqXHR, textStatus, errorThrown) {
                    console.log("jqXHR:" + jqXHR);
                    console.log("TestStatus: " + textStatus);
                    console.log("ErrorThrown: " + errorThrown);
                });
            }
        </script>

        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content" id="leadinfo">
                </div>
            </div>
        </div>

        <div class="modal fade" id="exampleModal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content" id="leadinfo1">
                    hello
                </div>
            </div>
        </div>

       

        <script>
           function addLeadData() {
                $.ajax({
                    url: "<?=base_url()?>admin/addLead",
                    dataType: 'html',
                    timeout: 2000
                }).done(function (data, textStatus, jqXHR) {
                    // Handle the received data
                    // console.log("Data received:", data);
                        $('#leadinfo1').html('');
                        $('#leadinfo1').html(data);
                        // $("#lead-details").text(JSON.stringify(data));
                }).fail(function (jqXHR, textStatus, errorThrown) {
                    console.log("jqXHR:" + jqXHR);
                    console.log("TestStatus: " + textStatus);
                    console.log("ErrorThrown: " + errorThrown);
                });
            }
        </script>

         <div class="modal fade" id="exampleModal2" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content" id="leadinfo2">
                    hello
                </div>
            </div>
        </div>

        <script>
           function addLeadcsv() {
                $.ajax({
                    url: "<?=base_url()?>admin/uploadCSVPage",
                    dataType: 'html',
                    timeout: 2000
                }).done(function (data, textStatus, jqXHR) {
                    // Handle the received data
                    // console.log("Data received:", data);
                        $('#leadinfo2').html('');
                        $('#leadinfo2').html(data);
                        // $("#lead-details").text(JSON.stringify(data));
                }).fail(function (jqXHR, textStatus, errorThrown) {
                    console.log("jqXHR:" + jqXHR);
                    console.log("TestStatus: " + textStatus);
                    console.log("ErrorThrown: " + errorThrown);
                });
            }
        </script>

<?php $this->load->view('admin/footer'); ?>
