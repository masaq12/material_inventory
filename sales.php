<?php include 'db_connect.php' ?>

<?php
	$queryCondition = "";
	if (isset($_POST['from_date'])) {
		$from_date = (($_POST['from_date']) == ''|| ($_POST['from_date']) == null)? NULL:date('Y-m-d',strtotime($_POST['from_date']));
		$to_date = (($_POST['to_date']) == ''|| ($_POST['to_date']) == null)? NULL:date('Y-m-d',strtotime($_POST['to_date']));
		$gst_type = $_POST['gst_type'];
		$gst_qry ='';
		if ($gst_type == 1) {
			$gst_qry = " cgst = '0' AND  ";
		}else if ($gst_type == 2) {
			$gst_qry = " cgst != '0' AND ";
		}else{
			$gst_qry = " 1 =1 AND ";
		}
		if ($from_date != '') {
			$gst_qry .= " date(date_updated) >= '$from_date' AND";	
		}else{
			$gst_qry .= " 1 =1 AND ";
		}
		if ($to_date != '') {
			$gst_qry .= " date(date_updated) <= '$to_date' ";	
		}else{
			$gst_qry .= " 1 =1  ";
		}
		$queryCondition .= " WHERE ".$gst_qry;
	}
	$sales = $conn->query("SELECT * FROM sales_list $queryCondition  order by date(date_updated) desc");

 ?>
<div class="container-fluid">
	<div class="col-lg-12">
		<div class="row">
			<button class="col-md-2 float-right btn btn-primary btn-sm" id="new_sales"><i class="fa fa-plus"></i> New Sales</button>
		</div>
		<div class="row">
			<div class="col-md-12">
				<div class="card">
					<div class="card-body">
						<form method="post">
							From Date: <input type="date" name="from_date" id="from_date">
							&nbsp; To Date: <input type="date" name="to_date" id="to_date">
							
							&nbsp; Type: <select name="gst_type" id="gst_type" class="custom-select browser-default select2 col-md-2">
									<option value="0" >All</option>
									<option value="1" >GST</option>
									<option value="2" >Non GST</option>
									</select>
							<button type="submit" class="btn btn-sm btn-info">Search</button>		
						</form><br>
						<table class="table table-bordered" id="prd_tbl">
							<thead>
								<th class="text-center">#</th>
								<th class="text-center">Date</th>
								<th class="text-center">Reference #</th>
								<th class="text-center">Customer</th>
								<th class="text-center">Sale Amount</th>
								<th class="text-center noExport">Action</th>
							</thead>
							<tbody>
								
							<?php 
								$customer = $conn->query("SELECT * FROM customer_list order by name asc");
								while($row=$customer->fetch_assoc()):
									$cus_arr[$row['id']] = $row['name'];
								endwhile;
									$cus_arr[0] = "GUEST";

								$i = 1;
								
								while($row=$sales->fetch_assoc()):
							?>
								<tr>
									<td class="text-center"><?php echo $i++ ?></td>
									<td class=""><?php echo date("M d, Y",strtotime($row['date_updated'])) ?></td>
									<td class=""><?php echo $row['ref_no'] ?></td>
									<td class=""><?php echo isset($cus_arr[$row['customer_id']])? $cus_arr[$row['customer_id']] :'N/A' ?></td>
									<td class=""><?php echo $row['total_amount'] ?></td>
									<td class="text-center">
										<a class="btn btn-sm btn-primary" href="index.php?page=pos&id=<?php echo $row['id'] ?>">Edit</a>
										<a class="btn btn-sm btn-danger delete_sales" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Delete</a>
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
	$('#new_sales').click(function(){
		location.href = "index.php?page=pos"
	})
	// $('.delete_sales').click(function(){
	$("#prd_tbl").on("click", ".delete_sales", function(){
		_conf("Are you sure to delete this data?","delete_sales",[$(this).attr('data-id')])
	})
	function delete_sales($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_sales',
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