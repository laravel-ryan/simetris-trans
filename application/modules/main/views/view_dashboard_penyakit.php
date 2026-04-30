<style type="text/css">
    .spacer {
        height: 30px;
        width: 100%;
    }
    .container-title {
        padding-top: 10px;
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
      display: block;
      height: auto;
      width: auto;
      text-align: center;
      margin: 1px !important;
      overflow:hidden
  }
  .cht{
      display: block;
      height: auto;
      width: auto;
      text-align: center;
      margin: 1px !important;
      overflow:hidden
  }
  .center{
    text-align: center;
    font-weight: bold;
    font-size: 1.1em;
    font-style: italic;
    }
</style>
    <div class="row-fluid" id="TopTen"></div>
<script type="text/javascript">
    $(document).ready(function() {
        loadBarMed();
    });

    function loadBarMed() {
        $.ajax({
            url: "<?php echo site_url('main/dashboard/load_chart_topTen') ?>",
            type: 'POST',
            dataType: 'json',
            data: {},
            cache: false,
        })
        .done(function(respon) {
                $cht = $('#TopTen');
                $cht.html('');
                $.each(respon, function (index, row) {
                    var div_id = index;
                    var newdiv = '<div class="span6 cht-container"><div id="'+div_id+'" class="cht"></div></div>';
                    $cht.append(newdiv);
                    settopTen(div_id, row.penyakit, row.hasil, row.title);
                });
        })
        .fail(function() {
        })
        .always(function() {
        });
    }


    function settopTen(index, categories, series_data, title) {
        var grapik = new Highcharts.Chart({
            chart: {
                type: 'column',
                renderTo: index
            },
            title: {
                text: title,
            },
            legend: {
                enabled: false,
            },
            xAxis: {
                categories: categories,
                // crosshair: true,
                labels: {
                    style: {
                        fontFamily: 'Verdana, sans-serif',
                        fontSize: '10px'
                    },
                    formatter: function(){
                        return this.value;
                    }
                }
            },
            yAxis: {
                min: 0,
                title: {
                    text: 'Jumlah Kasus',
                    offset: 50
                },
                labels: {
                    formatter: function() {
                        return (this.value);
                    }
                }
            },
            tooltip: {
                formatter: function() {
                    return this.key + ': ' + this.y + '';
                }
            },
            plotOptions: {
                column: {
                    colorByPoint: true,
                    pointPadding: 0,
                    borderWidth: 0,
                    dataLabels: {
                        enabled: true,
                        formatter: function() {
                            return (this.y);
                        }
                    }
                },
            },
            series: [{
                name: 'Penyakit ',
                data: series_data,
            }],
        });
    }
</script>
</body>
</html>