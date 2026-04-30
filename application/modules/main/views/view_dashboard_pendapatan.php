	<style>
		.spacer {
			height: 30px;
			width: 100%;
		}
		.container-title {
			padding-top: 15px;
			text-align: center;
			font-family: "Lucida Grande", "Lucida Sans Unicode", Verdana, Arial, Helvetica, sans-serif;
			font-size: 16px;
			color: #771480;
			font-weight: bold;
		}
		th{
			text-align: center !important;
		}
		td{
			height: 7px;
			padding: 5px !important;
		}
		.cht-container{
			height: 300px;
			margin: 0 !important;
		}
		.cht{
			height: 280px;
			margin: 0 !important;
		}
		.center{
			text-align: center;
			font-weight: bold;
			font-size: 1.1em;
			font-style: italic;
		}
        .canvasjs-chart-credit{
            display: none;
        }
        .table th, .table td {
            padding: 8px !important;
        }
	</style>
	<div class="row-fluid">
		<div class="span6 cht-container">
            <div id="chartContainer" style="height: 370px; width: 100%;"></div>
		</div>
		<div class="span6 cht-container">
            <div id="pieChartContainer" style="height: 470px; width: 100%;"></div>
		</div>
    </div>
    <div class="row-fluid" style="padding-top: 100px;">
		<div class="span6 cht-container">
            <div id="barChartContainer" style="height: 370px; width: 100%;"></div>
		</div>
		<div id="tabel-harian" class="span6 cht-container" style="padding-top: 100px;">
            <table class="table table-bordered table-striped text-center" style="font-size: 1.2rem;">
                <thead class="table-dark">
                    <tr>
                        <th>Kategori</th>
                        <th>Persentase</th>
                        <th>Nominal (Rp)</th>
                    </tr>
                </thead>
                <tbody id="dataTable"></tbody>
            </table>
		</div>
	</div>
    <script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
	<script>
        var xhr_get_data_perbulan;
        var xhr_get_data_perhari;
        var chart_bulanan;
        var chart_harian_bar;
        var chart_harian_pie;

        $(document).ready(function() {
            get_data_perbulan();
            get_data_perhari();

            setInterval(reload, 30000);
        });

        function reload(){
            get_data_perbulan();
            get_data_perhari();
        }

        function get_data_perbulan(){
            xhr_get_data_perbulan && xhr_get_data_perbulan.abort();
            xhr_get_data_perbulan = $.ajax({
                url: "<?php echo site_url('main/dashboard/pendapatan_perbulan') ?>",
                type: "GET",
                dataType: 'json'
            })
                .done(function (data){
                    render_chart(data);

                    console.log(data);
                })
                .fail(function(jqXHR, textStatus) {
                    console.log('Error:', jqXHR);
                });
        }

        function get_data_perhari(){
            xhr_get_data_perhari && xhr_get_data_perhari.abort();
            xhr_get_data_perhari = $.ajax({
                url: "<?php echo site_url('main/dashboard/pendapatan_perhari') ?>",
                type: "GET",
                dataType: 'json'
            })
                .done(function (data){
                    render_chart_bar(data.data_3hari);
                    render_chart_pie(data.data_1hari);
                    $('#dataTable').html('');
                    if(data.data_1hari){
                        var temp = '';
                        var total = data.data_1hari.reduce((sum, point) => sum + point.y, 0);
                        data.data_1hari.forEach(function(el){
                            temp += "<tr>";
                            temp += "<td>";
                            temp += el.label
                            temp += "</td>";
                            temp += `<td style="text-align: right;">`;
                            temp += `${((el.y / total) * 100).toFixed(2)}%`;
                            temp += "</td>";
                            temp += `<td style="text-align: right;">`;
                            temp += `Rp. ${el.y.toLocaleString("id-ID")}`;
                            temp += "</td>";
                            temp += "</tr>";
                        });
                        temp += "<tr>";
                        temp += "<td>";
                        temp += "<b>Total</b>"
                        temp += "</td>";
                        temp += `<td style="text-align: right;"><b>`;
                        temp += `${((total / total) * 100).toFixed(2)}%`;
                        temp += "</b></td>";
                        temp += `<td style="text-align: right;"><b>`;
                        temp += `Rp. ${total.toLocaleString("id-ID")}`;
                        temp += "</b></td>";
                        temp += "</tr>";
                        $('#dataTable').html(temp);
                    }

                    console.log(data);
                })
                .fail(function(jqXHR, textStatus) {
                    console.log('Error:', jqXHR);
                });
        }

        function render_chart(data){
            if (chart_bulanan) {
                chart_bulanan.destroy();
            }

            chart_bulanan = new CanvasJS.Chart("chartContainer", {
                animationEnabled: true,
                theme: "light2",
                title:{
                    text: "Pendapatan Rumah Sakit Dalam 3 Bulan"
                },
                axisY: {
                    title: "Pendapatan (Rp)"
                },
                toolTip: {
                    shared: true
                },
                legend: {
                    cursor:"pointer",
                    itemclick: toggleDataSeries
                },
                data: data
            });

            // chart_bulanan.options.data[0].dataPoints.forEach(function(point) {
            //     point.indexLabel = "Rp. " + point.y.toLocaleString("id-ID");
            // });

            chart_bulanan.render();
        }

        function toggleDataSeries(e) {
            if (typeof(e.dataSeries.visible) === "undefined" || e.dataSeries.visible) {
                e.dataSeries.visible = false;
            }
            else {
                e.dataSeries.visible = true;
            }
            chart_bulanan.render();
        }

        function toggleDataSeriesHari(e) {
            if (typeof(e.dataSeries.visible) === "undefined" || e.dataSeries.visible) {
                e.dataSeries.visible = false;
            }
            else {
                e.dataSeries.visible = true;
            }
            chart_harian_bar.render();
        }

        function render_chart_bar(data){
            var total = data.reduce((sum, point) => sum + point.y, 0);

            chart_harian_bar = new CanvasJS.Chart("barChartContainer", {
                animationEnabled: true,
                theme: "light2",
                title: {
                    text: "Pendapatan Rumah Sakit 3 Hari Terakhir"
                },
                axisY: {
                    title: "Pendapatan (Rp)"
                },
                legend: {
                    cursor:"pointer",
                    itemclick: toggleDataSeriesHari
                },
                data: data
            });

            chart_harian_bar.render();
        }

        function render_chart_pie(data){
            var total = data.reduce((sum, point) => sum + point.y, 0);

            chart_harian_pie = new CanvasJS.Chart("pieChartContainer", {
                animationEnabled: true,
                theme: "light2",
                title: {
                    text: "Pendapatan Rumah Sakit "+ "<?php echo $tgl_sekarang; ?>",
                    fontSize: 28
                },
                legend: {
                    verticalAlign: "bottom",
                    horizontalAlign: "center"
                },
                data: [{
                    type: "pie",
                    showInLegend: true,
                    legendText: "{label}",
                    dataPoints: data.map(point => ({
                        ...point,
                        color: getPieColor(point.label),
                        indexLabel: `{label}: Rp. ${point.y.toLocaleString("id-ID")} (${((point.y / total) * 100).toFixed(2)}%)`
                    }))
                }]
            });

            chart_harian_pie.render();
        }
        function getPieColor(label) {
            const colors = {
                "Fasilitas": "#FF5733",
                "Ikatan Kerjasama": "#3498DB",
                "Jaminan Masyarakat": "#2ECC71",
                "Lain - Lain": "#9B59B6",
                "Umum": "#F1C40F"
            };
            return colors[label] || "#CCCCCC"; // Default warna abu-abu jika label tidak cocok
        }
	</script>
</body>
</html>