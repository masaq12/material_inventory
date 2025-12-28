<style>
   
</style>
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js">    </script>
<div class="containe-fluid">

	<div class="row">
		<div class="col-lg-12">
			
		</div>
	</div>

	<div class="row mt-3 ml-3 mr-3">
			<div class="col-lg-12">
			<div class="card">
				<div class="card-body">
				<?php echo "Welcome back ".$_SESSION['login_name']."!"  ?>
									
				</div>
				<hr>
				 <div class="row">
				<div class="alert alert-success col-md-4 ml-4">
					<p><b><large>Total Sales Today</large></b></p>
				<hr>
					<p class="text-right"><b><large><?php 
					include 'db_connect.php';
					$sales = $conn->query("SELECT SUM(total_amount) as amount FROM sales_list where date(date_updated)= '".date('Y-m-d')."'");
					echo $sales->num_rows > 0 ? number_format($sales->fetch_array()['amount'],2) : "0.00";

					 ?></large></b></p>
				</div>
				<div class="alert alert-success col-md-4 ml-4">
					<p><b><large>Total Profit Today</large></b></p>
				<hr>
					<p class="text-right"><b><large>
						<?php 
						include 'db_connect.php';
						$profit = 0;
						$inv = $conn->query("SELECT * FROM inventory WHERE DATE(date_updated) = (SELECT CURDATE() FROM DUAL) AND type = 2");
						while($row = $inv->fetch_assoc()): 
										foreach(json_decode($row['other_details']) as $k=>$v){
											$row[$k] = $v;
										}
						//stock in
										$q1 = "SELECT id, product_id, qty, type, form_id, other_details FROM inventory WHERE id = (SELECT MAX(id) FROM inventory WHERE type = 1 and product_id=".$row['product_id'].")";
						$inv1 = $conn->query("SELECT id, product_id, qty, type, form_id, other_details FROM inventory WHERE id = (SELECT MAX(id) FROM inventory WHERE type = 1 and product_id=".$row['product_id'].")");
						
						while($row1 = $inv1->fetch_assoc()): 
										foreach(json_decode($row1['other_details']) as $k=>$v){
											$row1[$k] = $v;
										}
							$profit += ($row['price'] - $row1['price'])*$row['qty'];
									
															
								// while($row=$product->fetch_assoc()):
								// $inn = $conn->query("SELECT sum(qty) as inn FROM inventory where type = 1 and product_id = ".$row['id']);
								// $inn = $inn && $inn->num_rows > 0 ? $inn->fetch_array()['inn'] : 0;
								// $out = $conn->query("SELECT sum(qty) as `out` FROM inventory where type = 2 and product_id = ".$row['id']);
								// $out = $out && $out->num_rows > 0 ? $out->fetch_array()['out'] : 0;
								// $available = $inn - $out;
							?>
							
						<?php endwhile; ?>
						<?php endwhile; ?>
					 	<?php echo "Profit:".$profit; ?>
					 </large></b></p>
				</div>
			</div>
			</div>
			
		</div>
		</div>
	</div>

	<div class="row mt-3 ml-3 mr-3">
			<div class="col-lg-12">
			<div class="card">
				<div class="card-body">
				Month Wise Sales Report		
				</div>
				<hr>
			<div class="row">
				<div class="alert alert-success ml-4">
					<?php

      $chkresults = mysqli_query($conn,"SELECT MONTH(date_created) AS sale_month, COUNT(*) AS sale_count FROM sales_list GROUP BY MONTH(date_created), YEAR(date_created)");

    

      ?>

    <script type="text/javascript">

      google.charts.load('current', {'packages':['Line']});

      google.charts.setOnLoadCallback(drawChart);

 

      function drawChart() {

        var data = google.visualization.arrayToDataTable([

           ['Month','Sales'],

         <?php

     

        while($row=mysqli_fetch_assoc($chkresults)){

            

           echo "['".$row["sale_month"]."',".$row["sale_count"]."],";

          }

         ?>

        ]);

        var options = {

          chart: {

            title: '',          

          },

          bars: 'vertical',

          vAxis: {format: 'decimal'},

          height: 300,

          colors: ['#d95f02']

        };

 

        var chart = new google.charts.Line(document.getElementById('line-chart-location'));

 

        chart.draw(data, google.charts.Line.convertOptions(options));

      }

    </script>

       

        <!--location where the line chart will be displayed-->

        <div style="width:50%" id="line-chart-location">

        </div>
					
				</div>
				
			</div>
			</div>
			
		</div>
		</div>

</div>
