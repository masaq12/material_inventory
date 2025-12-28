<!DOCTYPE html>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link rel="icon" type="image/png" href="http://coderszine.com/wp-content/themes/v2/cz.png">

<title>coderszine.com : Demo to Build Barcode Generator with JavaScript</title>
<!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script> -->
<!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css"> -->
<script type="text/javascript" src="https://cdn.jsdelivr.net/jsbarcode/3.6.0/JsBarcode.all.min.js"></script>
<script type="text/javascript" src="customBarcodeGenerate.js"></script>
</head>
<body class="">

	
	<div class="container" style="min-height:500px;">
<div class="container">
	<h2>Example: Build Barcode Generator with JavaScript</h2>		
	<div class="row">	
		<div class="col-md-4">
			<form method="post">
				<div class="row">
					<div class="col-md-8">
						<div class="form-group">
							<label>Fill code</label>
							<input type="text" name="barcodeValue" id="barcodeValue" class="form-control" value="123456" >
						</div>
					</div>		
				</div>	
				<div class="row">
				   <div class="col-md-6">
						<div class="form-group">
							<label>Barcode Types</label>
							<select name="barcodeType" id="barcodeType" class="form-control">
								<option value="code128">Code 128</option>								
								<option value="codabar">Codabar</option>							
								<option value="code39">Code 39</option>															
								<option value="msi">MSI</option>	
								<option value="pharmacode">Pharmacode</option>								
							</select> 
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-4">
						 <div class="form-group">
							 <label>Show Text:</label>
							 <select name="showText" id="showText" class="form-control" required>
								<option value="true">Yes</option>
								<option value="false">No</option>								
							</select>
						 </div>
					</div>
				</div>	
				<div class="row">					
					<div class="col-md-4">										
						<input type="button" id="generateBarcode" name="generateBarcode" class="btn btn-success form-control" value="Generate">
					</div>
				</div>
			</form>
		</div>
		<div class="col-md-4">
		<br><br><br>
		<svg id="barcode"></svg>
		</div>
	</div>
	<br>	
	<div>
		<a class="btn btn-default read-more" style="background:#3399ff;color:white" href="http://www.coderszine.com/build-barcode-generator-with-javascript/" title="">Back to Tutorial</a>			
	</div>		
</div>
<div class="insert-post-ads1" style="margin-top:20px;">
</div>
</div>
</body></html>

<script type="text/javascript">
	$('document').ready(function() {
	$('#generateBarcode').on('click', function() {	
		var barcodeValue = $("#barcodeValue").val();
		var barcodeType = $("#barcodeType").val();	
		var showText = $("#showText").val();			
		JsBarcode("#barcode", barcodeValue, {
			format: barcodeType,
			displayValue: showText,
			lineColor: "#24292e",
			width:2,
			height:40,	
			fontSize: 20					
		});		
		
	});
});

</script>