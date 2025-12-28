<?php include 'db_connect.php';
$check_val='';
$additional_disc_val = '';
$amount_pending = '';
if(isset($_GET['id'])){
	$qry = $conn->query("SELECT * FROM sales_list where id=".$_GET['id'])->fetch_array();
	foreach($qry as $k => $val){
		$$k = $val;
	}
	$inv = $conn->query("SELECT * FROM inventory where type=2 and form_id=".$_GET['id']);
	$q1 = $conn->query("SELECT cgst, additional_discount, amount_change FROM sales_list where id=".$_GET['id']);
	$r1 = $q1->fetch_assoc();
	$cgst_val = $r1['cgst'];
	$additional_disc_val = $r1['additional_discount'];
	$amount_pending = $r1['amount_change'];
	
	if ($cgst_val > 0) {
		$check_val= 'checked';
	}
}

?>
<div class="container-fluid">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-header">
				<h4>Sales</h4>
			</div>
			<div class="card-body">
				<form action="" id="manage-sales">
					<input type="hidden" name="id" value="<?php echo isset($_GET['id']) ? $_GET['id'] : '' ?>">
					<input type="hidden" name="ref_no" value="<?php echo isset($ref_no) ? $ref_no : '' ?>">
					<div class="col-md-12" >
						<div class="row">
							<div class="form-group" style="display: none;"><br>
								<input type="checkbox" name="add_gst" id="add_gst" <?php echo $check_val; ?>  /> &nbsp; 
							</div>
							<div class="form-group col-md-3"style="display: none;">
								<br>
								<button class="btn btn-primary btn-sm btn-block float-right " type="button" id="create_contact">Create New Customer</button>
							</div>
							<div class="form-group col-md-5"style="display: none;">
								<label class="control-label">Customer</label>
								<select name="customer_id" id="" class="custom-select browser-default select2">
									<option value="0" selected="">Guest</option>
								<?php 

								$customer = $conn->query("SELECT * FROM customer_list order by name asc");
								while($row=$customer->fetch_assoc()):
								?>
									<option value="<?php echo $row['id'] ?>"><?php echo $row['name'] ?></option>
								<?php endwhile; ?>

								</select>
							</div>
							
							
						</div>
						
						<div class="row mb-3" style="display: none;">
								<div class="col-md-4">
									<label class="control-label">Product</label>
									<select name="" id="product" onchange="add_to_list()" class="custom-select browser-default select2">
										<option value=""></option>
									<?php 
									$cat = $conn->query("SELECT * FROM category_list order by name asc");
										while($row=$cat->fetch_assoc()):
											$cat_arr[$row['id']] = $row['name'];
										endwhile;
									$product = $conn->query("SELECT * FROM product_list  order by name asc");
									while($row=$product->fetch_assoc()):
										$prod[$row['id']] = $row;
									?>
										<option value="<?php echo $row['id'] ?>" data-name="<?php echo $row['name'] ?>" data-description="<?php echo $row['description'] ?>"><?php echo $row['name'] . ' | ' . $row['sku'] ?></option>
									<?php endwhile; ?>
									</select>
								</div>
								<div class="col-md-2">
									<label class="control-label">Qty</label>
									<input type="number" class="form-control text-right" step="any" id="qty" >
								</div>
								<div class="col-md-3">
									<label class="control-label">&nbsp</label>
									<button class="btn btn-block btn-sm btn-primary" type="button" id="add_list"><i class="fa fa-plus"></i> Add to List</button>
								</div>


						</div>
						<div class="row">
							<table class="table table-bordered" id="list">
								<colgroup>
									<col width="30%">
									<col width="10%">
									<col width="25%">
									<col width="25%">
									<col width="10%">
								</colgroup>
								<thead>
									<tr>
										<th class="text-center">Product</th>
										<th class="text-center">Qty</th>
										<th class="text-center">Original Price</th>
										<th class="text-center">Discount %</th>
										<th class="text-center">Price</th>
										<th class="text-center">Amount</th>
										<th class="text-center" style="display: none;"></th>
									</tr>
								</thead>
								<tbody>
									<?php 
									if(isset($id)):
									while($row = $inv->fetch_assoc()): 
										foreach(json_decode($row['other_details']) as $k=>$v){
											$row[$k] = $v;
										}
									?>
										<tr class="item-row">
											<td>
												<input type="hidden" name="inv_id[]" value="<?php echo $row['id'] ?>">
												<input type="hidden" name="product_id[]" value="<?php echo $row['product_id'] ?>">
												<p class="pname">Name: <b><?php echo $prod[$row['product_id']]['name'] ?></b></p>
												<p class="pdesc"><small><i>Description: <b><?php echo $prod[$row['product_id']]['description'] ?></b></i></small></p>
											</td>
											<td>
												<input type="number" min="1" step="any" name="qty[]" readonly="true" value="<?php echo $row['qty'] ?>" class="text-right" onkeyup="calculate_total()">
											</td>
											<td>
												<input type="hidden" min="1" step="any" name="oprice[]" value="<?php echo $row['price'] ?>" class="text-right">
												<p class="text-right"><?php echo $row['original_price'] ?></p>
											</td>
											<td>
												<input type="hidden" min="1" step="any" name="discount[]" value="<?php echo $row['discount'] ?>" class="text-right">
												<p class="text-right"><?php echo $row['discount'] ?></p>
											</td>
											<td>
												<input type="hidden" min="1" step="any" name="price[]" value="<?php echo $row['price'] ?>" class="text-right">
												<p class="text-right"><?php echo $row['price'] ?></p>
											</td>
											<td>
												<p class="amount text-right"></p>
											</td>
											<td class="text-center" style="display: none;">
												<buttob class="btn btn-sm btn-danger" onclick = "rem_list($(this))"><i class="fa fa-trash"></i></buttob>
											</td>
										</tr>
									<?php endwhile; ?>
									<?php endif; ?>
								</tbody>
								<tfoot>
									<tr>
										<th class="text-right" colspan="5">Total</th>
										<th class="text-right ttotal">
											
										</th>
										<th><input type="hidden" name="ttotal_val" id="ttotal_val"></th>
									</tr>
									

									<tr style="display: none;" id="show_cgst">
										<th class="text-right" colspan="5">CGST</th>
										<th class="text-right tcgst">
											
										</th>
										<th>
											<input type="hidden" name="tcgst" id="tcgst" value="0" step="any">
											<input type="hidden" name="gst" id="gst" value="0" step="any">
											<input type="hidden" name="final_amount" id="final_amount"  step="any">
											<div id="final_amount_div" style="display: none;"></div>
										</th>
											
									</tr>
									<tr style="display: none;" id="show_sgst">
										<th class="text-right" colspan="5">SGST</th>
										<th class="text-right tsgst">
											
										</th>
										<th><input type="hidden" name="tsgst" id="tsgst" value="0"></th>
									</tr>

									<tr>
										<th class="text-right" colspan="5">Final Amount</th>
										<th class="text-right tamount"></th>
										<th></th>
									</tr>
									<tr>
										<th class="text-right" colspan="5"> Pending Amount</th>
										<th class="text-right tamount_pending"><?php echo $amount_pending; ?></th>
										<th></th>
									</tr>
									<tr>
										<th class="text-right" colspan="5">Additional Discount</th>
										<th class="text-right tdisc">
											<input type="number" id="tdiscount" name="tdiscount" readonly="true" min="0" onkeyup="calculate_total();" value="<?php echo $additional_disc_val; ?>">
										</th>
										<th></th>
									</tr>
								</tfoot>
							</table>
						</div>
						<div class="row">
							<button class="btn btn-primary btn-sm btn-block float-right " type="button" id="pay">Pay</button>
						</div>
					</div>
					<div class="modal fade" id="pay_modal" role='dialog'>
					    <div class="modal-dialog modal-md" role="document">
					      <div class="modal-content">
					        <div class="modal-header">
					        <h5 class="modal-title"></h5>
					      </div>
					      <div class="modal-body">
					      	<div class="container-fluid">
					      		<div class="form-group">
					      			<label for="" class="control-label">Total Amount Pending</label>

					      			<input type="text" name="tamount_pending_pop" id="tamount_pending_pop" value="<?php echo $amount_pending; ?>" class="form-control text-right" readonly="">
					      		</div>
					      		<div class="form-group">
					      			<label for="" class="control-label">Amount Tendered</label>
					      			<input type="number" step="0.01" name="amount_tendered" value="0.00"  min="0.00" id="amount_tendered"
					      			class="form-control text-right" >
					      		</div>
					      		<div class="form-group">
					      			<label for="" class="control-label">Balance</label>
					      			<input type="number" name="change" id="change" value="0" min="0" class="form-control text-right" readonly="">
					      		</div>
					      	</div>
					      </div>
					      <div class="modal-footer">
					        <button type="button" class="btn btn-primary" id='submit' onclick="$('#manage-sales').submit()">Pay</button>
					        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
					      </div>
					      </div>
					    </div>
					  </div>
				</form>
			</div>
			<form action="" id="manage-customer">
			<div class="modal fade" id="contact_modal" role='dialog'>
					    <div class="modal-dialog modal-md" role="document">
					      <div class="modal-content">
					        <div class="modal-header">
					        <h5 class="modal-title"></h5>
					      </div>
					      <div class="modal-body">
					      	<div class="container-fluid">
					      		<div class="form-group">
					      			<label for="" class="control-label">Customer Name</label>
					      			<input type="text" name="name" id="name" value="" class="form-control text-right" >
					      		</div>
					      		<div class="form-group">
					      			<label for="" class="control-label">Contact</label>
					      			<input type="text" class="form-control" name="contact">
					      		</div>
					      		<div class="form-group">
					      			<label class="control-label">Address</label>
								<textarea class="form-control" cols="30" rows="3" name="address"></textarea>
					      		</div>
					      	</div>
					      </div>
					      <div class="modal-footer">
					        <button type="button" class="btn btn-primary" id='submit' onclick="$('#manage-customer').submit()">Create</button>
					        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
					      </div>
					      </div>
					    </div>
					  </div>
					</form>
		</div>
	</div>
</div>
<div id="tr_clone">
	<table>
	<tr class="item-row">
		<td>
			<input type="hidden" name="inv_id[]" value="">
			<input type="hidden" name="product_id[]" value="">
			<p class="pname">Name: <b>product</b></p>
			<p class="pdesc"><small><i>Description: <b>Description</b></i></small></p>
		</td>
		<td>
			<input type="number" min="1" step="any" name="qty[]" value="" class="text-right" onkeyup="calculate_total();">
		</td>
		<td>
			<input type="hidden" min="1" step="any" name="oprice[]" value="" class="text-right" readonly="">
			<p class="oprice text-right">0</p>
		</td>
		<td>
			<input type="hidden" min="1" step="any" name="discount[]" value="" class="text-right" readonly="">
			<p class="discount text-right">0</p>
		</td>
		<td>
			<input type="hidden" min="1" step="any" name="price[]" value="" class="text-right" readonly="">
			<p class="price text-right">0</p>
		</td>
		<td>
			<p class="amount text-right"></p>
		</td>
		<td class="text-center">
			<buttob class="btn btn-sm btn-danger" onclick = "rem_list($(this))"><i class="fa fa-trash"></i></buttob>
		</td>
	</tr>
	</table>
</div>
<style type="text/css">
	#tr_clone{
		display: none;
	}
	td{
		vertical-align: middle;
	}
	td p {
		margin: unset;
	}
	td input[type='number']{
		height: calc(100%);
		width: calc(100%);

	}
	input[type=number]::-webkit-inner-spin-button, 
	input[type=number]::-webkit-outer-spin-button { 
	  -webkit-appearance: none; 
	  margin: 0; 
	}
</style>
<script>
	$('.select2').select2({
	 	placeholder:"Please select here",
	 	width:"100%"
	})
	$('#pay').click(function(){
		$('#amount_tendered').val('0.00');
		if($("#list .item-row").length <= 0){
			alert_toast("Please insert atleast 1 item first.",'danger');
			end_load();
			return false;
		}
		$('#pay_modal').modal('show')
	})
	$('#create_contact').click(function(){
		$('#contact_modal').modal('show')
	})
	$(document).ready(function(){
		if('<?php echo isset($id) ?>' == 1){
			$('[name="supplier_id"]').val('<?php echo isset($supplier_id) ? $supplier_id :'' ?>').select2({
				placeholder:"Please select here",
	 			width:"100%"
			})			
			calculate_total()
		}
		$('[name="qty[]"],[name="price[]"]').keyup(function(){
							calculate_total()
		})
		if (document.getElementById('add_gst').checked) {
				$('#gst').val('2.6');
        document.getElementById('show_cgst').style.display = 'table-row';
		document.getElementById('show_sgst').style.display = 'table-row';
    }else{
    	$('#gst').val('0');
    	document.getElementById('show_cgst').style.display = 'none';
		document.getElementById('show_sgst').style.display = 'none';
    }
    calculate_total();

	})
	function rem_list(_this){
		_this.closest('tr').remove();
		calculate_total();
	}
	$('#add_gst').click(function(){
		if (document.getElementById('add_gst').checked) {
				$('#gst').val('2.6');
        document.getElementById('show_cgst').style.display = 'table-row';
		document.getElementById('show_sgst').style.display = 'table-row';
    }else{
    	$('#gst').val('0');
    	document.getElementById('show_cgst').style.display = 'none';
		document.getElementById('show_sgst').style.display = 'none';
    }	
		calculate_total();
		
	})
	$('#add_list').click(function(){
		// alert("TEST");
		// return false;

		var tr = $('#tr_clone tr.item-row').clone();
		var product = $('#product').val(),
			qty = $('#qty').val(),
			price = $('#price').val();
			final_price = $('#final_price').val();
			if($('#list').find('tr[data-id="'+product+'"]').length > 0){
				alert_toast("Product already on the list",'danger')
				return false;
			}

			if(product == '' || qty == ''){
				alert_toast("Please complete the fields first",'danger')
				return false;
			}
			$.ajax({
				url:'ajax.php?action=chk_prod_availability',
				method:'POST',
				data:{id:product},
				success:function(resp){
					resp = JSON.parse(resp);
					// if(resp.available >= qty){
						tr.attr('data-id',product)
						tr.find('.pname b').html($("#product option[value='"+product+"']").attr('data-name'))
						tr.find('.pdesc b').html($("#product option[value='"+product+"']").attr('data-description'))
						tr.find('.price').html(resp.final_price)
						tr.find('.oprice').html(resp.price)
						tr.find('.discount').html(resp.discount)
						tr.find('[name="product_id[]"]').val(product)
						tr.find('[name="qty[]"]').val(qty)
						tr.find('[name="price[]"]').val(resp.final_price)
						tr.find('[name="discount[]"]').val(resp.discount)
						tr.find('[name="oprice[]"]').val(resp.price)
						var final_price = resp.final_price;
						var amount = parseFloat(final_price) * parseFloat(qty);
						tr.find('.amount').html(parseFloat(amount).toLocaleString('en-US',{style:'decimal',maximumFractionDigits:2,minimumFractionDigits:2}))
						$('#list tbody').append(tr)
						calculate_total()
						$('[name="qty[]"],[name="price[]"]').keyup(function(){
							calculate_total()
						})
						 $('#product').val('').select2({
						 	placeholder:"Please select here",
					 		width:"100%"
						 })
							$('#qty').val('')
							$('#price').val('')
					// }else{
					// 	alert_toast("Product quantity is greater than available stock.",'danger')
					// }
				}
			})
		
	})

	function add_to_list(){
		var tr = $('#tr_clone tr.item-row').clone();
		var product = $('#product').val(),
			qty = 1,
			price = $('#price').val();
			final_price = $('#final_price').val();
			if($('#list').find('tr[data-id="'+product+'"]').length > 0){
				alert_toast("Product already on the list",'danger')
				return false;
			}

			if(product == '' || qty == ''){
				alert_toast("Please complete the fields first",'danger')
				return false;
			}
			$.ajax({
				url:'ajax.php?action=chk_prod_availability',
				method:'POST',
				data:{id:product},
				success:function(resp){
					resp = JSON.parse(resp);
					// if(resp.available >= qty){
						tr.attr('data-id',product)
						tr.find('.pname b').html($("#product option[value='"+product+"']").attr('data-name'))
						tr.find('.pdesc b').html($("#product option[value='"+product+"']").attr('data-description'))
						tr.find('.price').html(resp.final_price)
						tr.find('.oprice').html(resp.price)
						tr.find('.discount').html(resp.discount)
						tr.find('[name="product_id[]"]').val(product)
						tr.find('[name="qty[]"]').val(qty)
						tr.find('[name="price[]"]').val(resp.final_price)
						tr.find('[name="discount[]"]').val(resp.discount)
						tr.find('[name="oprice[]"]').val(resp.price)
						var final_price = resp.final_price;
						var amount = parseFloat(final_price) * parseFloat(qty);
						tr.find('.amount').html(parseFloat(amount).toLocaleString('en-US',{style:'decimal',maximumFractionDigits:2,minimumFractionDigits:2}))
						$('#list tbody').append(tr)
						calculate_total()
						$('[name="qty[]"],[name="price[]"]').keyup(function(){
							calculate_total()
						})
						 $('#product').val('').select2({
						 	placeholder:"Please select here",
					 		width:"100%"
						 })
							$('#qty').val('')
							$('#price').val('')
					// }else{
					// 	alert_toast("Product quantity is greater than available stock.",'danger')
					// }
				}
			})
	}

	function calculate_total(){
		var total = 0;
		$('#list tbody').find('.item-row').each(function(){
			var _this = $(this).closest('tr')
		var amount = parseFloat(_this.find('[name="qty[]"]').val()) * parseFloat(_this.find('[name="price[]"]').val());
		amount = amount > 0 ? amount :0;
		_this.find('p.amount').html(parseFloat(amount).toLocaleString('en-US',{style:'decimal',maximumFractionDigits:2,minimumFractionDigits:2}))
		total+=parseFloat(amount);
		})
		$('[name="ttotal"]').val(total)
		$('[name="ttotal_val"]').val(total)
		$('#list .ttotal').html(parseFloat(total).toLocaleString('en-US',{style:'decimal',maximumFractionDigits:2,minimumFractionDigits:2}))
		$('#list .tamount').html(parseFloat(total).toLocaleString('en-US',{style:'decimal',maximumFractionDigits:2,minimumFractionDigits:2}))
		calculate_total_final()
	}
	$('[name="amount_tendered"]').keyup(function(){
		var tendered = $('#amount_tendered').val();
		var tamount = $('#tamount_pending_pop').val();
		tamount = (tamount.replace(',','')); 
		// tendered = parseFloat(tendered).toLocaleString('en-US',{style:'decimal',maximumFractionDigits:2,minimumFractionDigits:2});
		var fval = tamount - tendered ;
		// alert('tendered: '+tendered);
		// alert('tamount: '+tamount);
		// alert('fval: '+fval);
		// alert('fval1 : '+ ((tamount - tendered).toFixed(2)));
		// alert('fval2 : '+ (((tamount).toFixed(2)) - ((tendered).toFixed(2)));
		// $('[name="change"]').val(parseFloat(fval).toLocaleString('en-US',{style:'decimal',maximumFractionDigits:2,minimumFractionDigits:2}));
		$('#change').val(fval);

	})
	$('#manage-sales').submit(function(e){
		e.preventDefault()
		start_load()
		if($("#list .item-row").length <= 0){
			alert_toast("Please insert atleast 1 item first.",'danger');
			end_load();
			return false;
		}
		$.ajax({
			url:'ajax.php?action=save_sales',
		    method: 'POST',
		    data: $(this).serialize(),
			success:function(resp){
				if(resp > 0){
					end_load()
					alert_toast("Data successfully submitted",'success')
					uni_modal('Print',"print_sales.php?id="+resp)
					$('#uni_modal').modal({backdrop:'static',keyboard:false})

				}
				
			}
		})
	})

	$('#manage-customer').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_customer',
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

	function calculate_total_final(){
		var total = $('#ttotal_val').val();
		var discount = $('#tdiscount').val();
		var gst = $('#gst').val();
		var tamount = total - discount;

		if (gst != 0) {
			var gst_val = total*0.025;
			$('#tcgst').val(gst_val);
			$('#tsgst').val(gst_val);
			$('#list .tcgst').html(parseFloat(gst_val).toLocaleString('en-US',{style:'decimal',maximumFractionDigits:2,minimumFractionDigits:2}));
			$('#list .tsgst').html(parseFloat(gst_val).toLocaleString('en-US',{style:'decimal',maximumFractionDigits:2,minimumFractionDigits:2}));
		}else{
			$('#tcgst').val('0');
			$('#tsgst').val('0');
		}
		var cgst = $('#tcgst').val();
		var cgst = cgst * 2;
		tamount = +cgst + +tamount;
		$('#tamount_modal').val(parseFloat(tamount).toLocaleString('en-US',{style:'decimal',maximumFractionDigits:2,minimumFractionDigits:2}));
		$('#final_amount').val(tamount);
		$('#list .tamount').html(parseFloat(tamount).toLocaleString('en-US',{style:'decimal',maximumFractionDigits:2,minimumFractionDigits:2}))

	}
</script>