<?php include('db_connect.php');
	
		$chk = $conn->query("SELECT max(sku)+1 as sku FROM product_list ");
		if ($chk) {
	       $row = $chk->fetch_assoc();
	       $sku = $row['sku'];
	       if ($sku == null || $sku =='') {
	         $sku = '1';
	       }
	     }else{
	        $sku = '1';
	     }
		
	
?>
<script type="text/javascript" src="https://cdn.jsdelivr.net/jsbarcode/3.6.0/JsBarcode.all.min.js"></script>
<script type="text/javascript" src="customBarcodeGenerate.js"></script>

<div class="container-fluid">
	
	<div class="col-lg-12">
		<div class="row">
			<!-- FORM Panel -->
			<div class="col-md-4">
			<form action="" id="manage-product">
				<div class="card">
					<div class="card-header">
						    Product Form
				  	</div>
					<div class="card-body">
							<input type="hidden" name="id">
							<div class="form-group">
								<label class="control-label">Barcode</label>
								<input type="text" readonly="true" class="form-control" name="sku" value="<?php echo $sku ?>">
							</div>
							<div class="form-group">
								<label class="control-label">Product code</label>
								<input type="text" class="form-control" name="product_code" >
							</div>
					
							<div class="form-group">
								<label class="control-label">Category</label>
								<select name="category_id" id="" class="custom-select browser-default">
								<?php 

								$cat = $conn->query("SELECT * FROM category_list order by name asc");
								while($row=$cat->fetch_assoc()):
									$cat_arr[$row['id']] = $row['name'];
								?>
									<option value="<?php echo $row['id'] ?>"><?php echo $row['name'] ?></option>
								<?php endwhile; ?>
								</select>
							</div>
						<div class="form-group">
							<label class="control-label">Product Name</label>
							<input type="text" class="form-control" name="name" >
						</div>
						<div class="form-group">
							<label class="control-label">Description</label>
							<textarea class="form-control" cols="30" rows="3" name="description"></textarea>
						</div>
						<div class="form-group">
							<label class="control-label">Product Price</label>
							<input type="number" step="any" min="1" class="form-control text-right" name="price" >
						</div>		
						<div class="form-group">
							<label class="control-label">Discount %</label>
							<input type="number" step="any" min="0" max="100" class="form-control text-right" name="discount" >
						</div>
					</div>
					<div class="card-footer">
						<div class="row">
							<div class="col-md-12">
								<button class="btn btn-sm btn-primary col-sm-3 offset-md-3"> Save</button>
								<button class="btn btn-sm btn-default col-sm-3" type="button" onclick="$('#manage-product').get(0).reset()"> Cancel</button>
							</div>
						</div>
					</div>
				</div>
			</form>
			</div>
			<!-- FORM Panel -->

			<!-- Table Panel -->
			<div class="col-md-8">
				<div class="card">
					<div class="card-body">

						<table class="table table-bordered table-hover" id="prd_tbl">
							<thead>
								<tr>
									<th class="text-center">#</th>
									<th class="text-center">Product Info</th>
									<th class="text-center noExport">Action</th>
								</tr>
							</thead>
							<tbody>
								<?php 
								$i = 1;
								$prod = $conn->query("SELECT * FROM product_list order by id asc");
								while($row=$prod->fetch_assoc()):
								?>
								<tr>
									<td class="text-center"><?php echo $i++ ?></td>
									<td class="">
										<p>Barcode : <b><?php echo $row['sku'] ?></b></p>
										<p>Product code : <b><?php echo $row['product_code'] ?></b></p>
										<p><small>Category : <b><?php echo $cat_arr[$row['category_id']] ?></b></small></p>
										<p><small>Name : <b><?php echo $row['name'] ?></b></small></p>
										<p><small>Description : <b><?php echo $row['description'] ?></b></small></p>
										<p><small>Price : <b><?php echo number_format($row['price'],2) ?></b></small></p>
										<p><small>Discount % : <b><?php echo number_format($row['discount'],2) ?></b></small></p>
										<p><small>Final Price : <b><?php echo number_format($row['final_price'],2) ?></b></small></p>
									</td>
									<td class="text-center">
										<button class="btn btn-sm btn-info print_product" type="button" data-id="<?php echo $row['id'] ?>" data-name="<?php echo $row['name'] ?>" data-sku="<?php echo $row['sku'] ?>" data-product_code="<?php echo $row['product_code'] ?>" data-price="<?php echo $row['price'] ?>" data-discount="<?php echo $row['discount'] ?>" 

										 >Print</button><br><br>
										<button class="btn btn-sm btn-primary edit_product" type="button" data-id="<?php echo $row['id'] ?>" data-name="<?php echo $row['name'] ?>" data-sku="<?php echo $row['sku'] ?>" data-product_code="<?php echo $row['product_code'] ?>" data-category_id="<?php echo $row['category_id'] ?>" data-description="<?php echo $row['description'] ?>" data-price="<?php echo $row['price'] ?>" data-discount="<?php echo $row['discount'] ?>" >Edit</button><br><br>
										<button class="btn btn-sm btn-danger delete_product" type="button" data-id="<?php echo $row['id'] ?>">Delete</button>
									</td>
								</tr>
								<?php endwhile; ?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
			<!-- Table Panel -->
			<img id="barcode" style="display: none; text-align: left;" />
			<!-- <canvas id="barcode"></canvas> -->
		</div>
	</div>	

</div>
<style>
	
	td{
		vertical-align: middle !important;
	}
	td p{
		margin:unset;
	}
</style>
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
	$('#manage-product').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_product',
			data: new FormData($(this)[0]),
		    cache: false,
		    contentType: false,
		    processData: false,
		    method: 'POST',
		    type: 'POST',
			success:function(resp){
				if(resp==1){
					alert_toast("Data successfully added",'success')
					setTimeout(function(){
						location.reload()
					},1500)

				}
				else if(resp==2){
					alert_toast("Data successfully updated",'success')
					setTimeout(function(){
						location.reload()
					},1500)

				}
			}
		})
	})
	$("#prd_tbl").on("click", ".print_product", function(){
		// start_load()
		var barcode = $(this).attr('data-sku');
		var product_code = $(this).attr('data-product_code');
		var price = $(this).attr('data-price');
		var showText = '<div style="text-align: left;"><strong>Rs:'+price+'/-</strong> '+product_code+'</div>';
		var barcode_gen = '';
		JsBarcode("#barcode", barcode, {
			format: "code128",
			displayValue: false,
			lineColor: "#24292e",
			width:1.5,
			height:40,	
			fontSize: 15					
		});
		var printContents = $("img#barcode").attr("src");
	 // var printContents = $('#barcode').val();
     // var originalContents = document.body.innerHTML;

     // document.body.innerHTML = printContents;
     	var win = window.open('');
	  win.document.write('<img src="' + printContents + '" style="margin-right:-10px;" onload="window.print();window.close()" />');
	  win.document.write(showText);

	  // window.print();
	  win.focus();
     // window.print();

     // document.body.innerHTML = originalContents;
     // end_load();
	})
	// $('.edit_product').click(function(){
		 $("#prd_tbl").on("click", ".edit_product", function(){
		start_load()
		var cat = $('#manage-product')
		cat.get(0).reset()
		cat.find("[name='id']").val($(this).attr('data-id'))
		cat.find("[name='name']").val($(this).attr('data-name'))
		cat.find("[name='sku']").val($(this).attr('data-sku'))
		cat.find("[name='product_code']").val($(this).attr('data-product_code'))
		cat.find("[name='category_id']").val($(this).attr('data-category_id'))
		cat.find("[name='description']").val($(this).attr('data-description'))
		cat.find("[name='price']").val($(this).attr('data-price'))
		cat.find("[name='discount']").val($(this).attr('data-discount'))
		end_load()
	})
		  $("#prd_tbl").on("click", ".delete_product", function(){
	// $('.delete_product').click(function(){
		_conf("Are you sure to delete this product?","delete_product",[$(this).attr('data-id')])
	})
	function delete_product($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_product',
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