<?php include 'db_connect.php' ?>
<div class="container-fluid">
	<div class="col-lg-12">
		<div class="row">
			<div class="col-md-12">
				<div class="card">
					<div class="card-header">
						<h4><b>Pending Collections</b></h4>
					</div>
					<div class="card-body">
						<table class="table table-bordered" id="prd_tbl">
							<thead>
								<th class="text-center">#</th>
								<th class="text-center">Date</th>
								<th class="text-center">Reference</th>
								<th class="text-center">Customer</th>
								<!-- <th class="text-center">Contact</th> -->
								<th class="text-center">Total Purchase<br> Amount</th>
								<!-- <th class="text-center">Total Paid<br> Amount</th> -->
								<th class="text-center">Pending Amount</th>
								<th class="text-center noExport">Action</th>
							</thead>
							<tbody>
							<?php 
								$customer = $conn->query("SELECT * FROM customer_list order by name asc");
								while($row=$customer->fetch_assoc()):
									$cus_arr[$row['id']] = $row['name'];
									$cus_arr[$row['contact']] = $row['contact'];
									// echo $cus_arr[$row['contact']];
								endwhile;
									$cus_arr[0] = "GUEST";
									$cus_arr[1] = "GUEST";

								$i = 1;
								$sales = $conn->query("SELECT * FROM sales_list where amount_change > 0  order by date(date_updated) desc");
								while($row=$sales->fetch_assoc()):
							?>
								<tr>
									<td class="text-center"><?php echo $i++ ?></td>
									<td class=""><?php echo date("M d, Y",strtotime($row['date_updated'])) ?></td>
									<td class=""><?php echo $row['ref_no'] ?></td>
									<td class=""><?php echo isset($cus_arr[$row['customer_id']])? $cus_arr[$row['customer_id']] :'N/A' ?></td>
									<!-- <td class=""><?php echo isset($cus_arr[$row['contact']])? $cus_arr[$row['contact']] :'N/A' ?></td> -->
									<td class=""><?php echo $row['total_amount'] ?></td>
									<!-- <td class=""><?php echo $row['amount_tendered'] ?></td> -->
									<td class=""><?php echo $row['amount_change'] ?></td>
									<td class="text-center">
										<a class="btn btn-sm btn-primary" href="index.php?page=pos_pen&id=<?php echo $row['id'] ?>">Edit</a>
										
									</td>
								</tr>
							<?php endwhile; ?>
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
	$('.delete_receiving').click(function(){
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