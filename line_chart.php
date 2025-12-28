<?php include 'db_connect.php' ?>

<html>

    <head>

        <!--chart js -->

        <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>

    </head>

    <body>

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

    </body>

</html>