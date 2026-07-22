
<div class="modal-header">
    <h5 class="modal-title" id="exampleModalLabel"><?=$user['name']?></h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
    <span aria-hidden="true">&times;</span>
    </button>
</div>
<div class="modal-body">
    <?php if($user['status'] != 6){ ?>
        <div class="form-group">
            <label for="description">Description: <span id="errdescription" style="display:none;color:red;">Description is Required.</span></label>
            <textarea type="text" class="form-control" id="description" name="description"></textarea>
        </div>
        <div class="form-group">
            <label for="status">Status:</label>
            <select class="form-control" id="status" name="status">
                    <option value="" >Select Status</option>
                    <?php foreach($statusList as $status){ ?>
                        <option <?=$user['status'] == $status['status_id'] ? 'selected':'' ?> value="<?=$status['status_id']?>"><?=$status['name']?></option>
                    <?php } ?>
            </select>
        </div>
        <div class="form-group">
            <label for="payment">Payment:</label>
            <select class="form-control" id="payment" name="payment">
                <option <?=$user['payment_status'] == 'Pending'?'selected':''?> value="Pending">Pending</option>
                <option <?=$user['payment_status'] == 'PAID'?'selected':''?> value="PAID">PAID</option>
            </select>
        </div>
        <div class="form-group d-flex item-align-end justify-content-end">
            <button class="btn btn-success" onclick="sendLeadDate()"> Save </button>
        </div>
    <?php }else{?>
        <h3 class="fw-bold text-primary">He Is Already Converted</h3>
    <?php } ?>
    <div class="table-responsive">
        <caption>List of Activity</caption>
        <table class="table table-hover table-sm table-responsive-sm">
            <thead>
                <tr>
                    <th scope="col">SN</th>
                    <th scope="col">Description</th>
                    <th scope="col">BD / Status</th>
                    <th scope="col">Activity Date</th>
                </tr>
            </thead>
            <tbody>
            <?php if($activity_count['count'] != 0 ){ foreach($activity_tbl as $row => $acti){ ?>
                <tr>
                    <th scope="row"><?=$row+1?></th>
                    <td><?=$acti['description']?></td>
                    <td> <?=$acti['handeled_by']?> <br> <?=$acti['leadName']?></td>
                    <td><?=$acti['added_on']?></td>
                </tr>
            <?php } }else{ ?>
                <tr>
                    <th class="text-center" scope="row" colspan="4" >No Activity Found</th>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
</div>

<script>
function sendLeadDate()
{
    let description = document.getElementById('description').value;
    let payment = document.getElementById('payment').value;
    let status = document.getElementById('status').value;
    let lead_id = <?=$lead_id?>;
    if(description && payment && status )
    {
        document.getElementById('errdescription').style.display = 'none';
        console.log(payment);
        console.log(status);
        console.log(description);
        console.log(lead_id);
           var formData = {lead_id: lead_id, description: description, status_id: status,payment:payment}; //Array 
        $.ajax({
            url: "<?=base_url()?>admin/addActivity",
            type: "POST", // data type (can be get, post, put, delete)
            data: formData, // data in json format
       	    timeout: 2000,	//Is useful ONLY if async=true. If async=false it is useless
            async: false, // enable or disable async (optional, but suggested as false if you need to populate data afterwards)
            success: function (data, textStatus, jqXHR) {
                //your code here
                let res = JSON.parse(data);
                console.log(res);
                location.reload();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                console.log("jqXHR:" + jqXHR);
                console.log("TestStatus: " + textStatus);
                console.log("ErrorThrown: " + errorThrown);
            }
        });

    }else{
        document.getElementById('errdescription').style.display = 'block';
    }

}
</script>