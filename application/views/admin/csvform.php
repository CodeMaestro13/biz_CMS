
    <div class="modal-header">
        <h5 class="modal-title text-dark" id="exampleModalLongTitle">Add Bulk Lead</h5>

        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">
        <form id="uploadForm" action="<?=base_url()?>admin/uploadCSVsubmit" method="post" enctype="multipart/form-data">
            <input id="csvFileInput" type="file" class="form-control" required name="csvfile" accept=".csv, text/csv">
            <span id="csverror" class="text-danger" style="display:none">Please upload file having extensions .csv only.</span>
            <br>
            <button class="btn btn-primary" type="submit">Submit</button> <a href="<?=base_url()?>uploads/excel/formate/democsvfile.csv" download><button class="btn btn-info" type="button">CSV Formate</button></a>
        </form>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
    </div>


<script>
    document.getElementById("uploadForm").addEventListener("submit", function(event) {
        var fileInput = document.getElementById('csvFileInput');
        var filePath = fileInput.value;
        var allowedExtensions = /(\.csv|\.CSV)$/i;
        
        if (!allowedExtensions.exec(filePath)) {
            // alert('Please upload file having extensions .csv only.');
            document.getElementById('csverror').style.display = 'block';
            event.preventDefault();
        }
    });
</script>