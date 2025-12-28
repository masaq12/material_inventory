<?php include 'db_connect.php' ?>
<?php
	$queryCondition = "";
	if (isset($_POST['from_date'])) {
		$from_date = (($_POST['from_date']) == ''|| ($_POST['from_date']) == null)? NULL:date('Y-m-d',strtotime($_POST['from_date']));
		$to_date = (($_POST['to_date']) == ''|| ($_POST['to_date']) == null)? NULL:date('Y-m-d',strtotime($_POST['to_date']));
		$gst_qry ='';
		
		if ($from_date != '') {
			$gst_qry .= " date(date_added) >= '$from_date' AND";	
		}else{
			$gst_qry .= " 1 =1 AND ";
		}
		if ($to_date != '') {
			$gst_qry .= " date(date_added) <= '$to_date' ";	
		}else{
			$gst_qry .= " 1 =1  ";
		}
		$queryCondition .= " WHERE ".$gst_qry;
	}
	$receiving = $conn->query("SELECT * FROM receiving_list $queryCondition order by date(date_added) desc");
	

 ?>
<div class="container-fluid">
	<div class="col-lg-12">
		<div class="row">
			<button class="col-md-2 float-right btn btn-primary btn-sm" id="new_receiving"><i class="fa fa-plus"></i> New Receiving</button>
		</div>
		<div class="row">
			<div class="col-md-12">
				<div class="card">
					<div class="card-body">
						<form method="post">
							From Date: <input type="date" name="from_date" id="from_date">
							&nbsp; To Date: <input type="date" name="to_date" id="to_date">
							<button type="submit" class="btn btn-sm btn-info">Search</button>		
						</form>
						<table class="table table-bordered" id="prd_tbl"> 
							<thead>
								<th class="text-center">#</th>
								<th class="text-center">Date</th>
								<th class="text-center">Reference #</th>
								<th class="text-center">Supplier</th>
								<th class="text-center noExport">Action</th>
							</thead>
							<tbody>
								
							<?php 
								$supplier = $conn->query("SELECT * FROM supplier_list order by supplier_name asc");
								while($row=$supplier->fetch_assoc()):
									$sup_arr[$row['id']] = $row['supplier_name'];
								endwhile;
								$i = 1;
								
								while($row=$receiving->fetch_assoc()):
							?>
								<tr>
									<td class="text-center"><?php echo $i++ ?></td>
									<td class=""><?php echo date("M d, Y",strtotime($row['date_added'])) ?></td>
									<td class=""><?php echo $row['ref_no'] ?></td>
									<td class=""><?php echo isset($sup_arr[$row['supplier_id']])? $sup_arr[$row['supplier_id']] :'N/A' ?></td>
									<td class="text-center">
										<a class="btn btn-sm btn-primary" href="index.php?page=manage_receiving&id=<?php echo $row['id'] ?>">Edit</a>
										<a class="btn btn-sm btn-danger delete_receiving" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Delete</a>
									</td>
								</tr>
							<?php endwhile; ?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>


<script>
	// $('table').dataTable()
	$(document).ready(function() {
    $('#prd_tbl').DataTable( {
        dom: 'Bfrtip',
        buttons: [
            {
          extend: 'pdf',
          exportOptions: {
             columns: ":not(.noExport)"
          }
          }
        ]
    } );
} );
	$('#new_receiving').click(function(){
		location.href = "index.php?page=manage_receiving"
	})
	 $("#prd_tbl").on("click", ".delete_receiving", function(){
	// $('.delete_receiving').click(function(){
		_conf("Are you sure to delete this data?","delete_receiving",[$(this).attr('data-id')])
	})
	function delete_receiving($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_receiving',
			method:'POST',
			data:{id:$id},
			success:function(resp){
				if(resp==1){
					alert_toast("Data successfully deleted",'success')
					setTimeout(function(){
						location.reload()
					},1500)

				}
			}
		})
	}
</script>