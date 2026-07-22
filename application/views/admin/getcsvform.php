
    <div class="modal-header">
        <h5 class="modal-title text-dark" id="exampleModalLongTitle">Get Lead Data</h5>

        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">
        <form id="uploadForm" action="<?=base_url()?>Export/csv" method="post" enctype="multipart/form-data">
             <div class="form-group">
                <label for="fromDate">From Date</label>
                <input type="date" class="form-control" id="fromDate" name="fromDate" required>
            </div>
            <div class="form-group">
                <label for="toDate">To Date</label>
                <input type="date" class="form-control" id="toDate" name="toDate" required>
            </div>
            <div class="form-group">
                <label for="bde">BDE</label>
                <?php 
                    $data = $this->db->select('*')->from('admin')->where('admin_id!=',1)->get()->result_array(); 
                ?>

                <select class="form-control" id="bde" name="bde">
                    <option value="">Select BDE</option>
                    <?php foreach($data as $key => $bde){ ?>
                    <option value="<?=$bde['admin_id']?>"><?=$bde['name']?></option>
                    <?php } ?>
                    <!-- Add more options as needed -->
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
    </div>