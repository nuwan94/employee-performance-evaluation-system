<?php

require_once('../common/db_connection.php');
$title = "Department Performance";
require_once('../common/header.php');
$active_page = 'department-performance';

?>

<body>
    <div class="container-fluid">
        <?php
        require_once('./toolbar.php');
        ?>
        <div class="row">
            <?php
            require_once('./sidebar-left.php');
            ?>
            <div class="col" style="padding: 15px;">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Overall Department Performance</h5>
                    </div>
                    <div id="graphContainer" class="card-body">
                        <div class="btn btn-small btn-info float-right" id="btnPDF"><em class="fa fa-print"></em></div>

                        <div class="form-inline justify-content-center">
                            <label class="mr-2">From</label>
                            <?php
                            echo '<select class="form-control mr-3" id="start" required>' . PHP_EOL;
                            echo '<option></option>' . PHP_EOL;
                            for ($i = date("Y") - 4; $i < date("Y") + 1; $i++) {
                                echo '<option value="' . $i . '">' . $i . '</option>' . PHP_EOL;
                            }
                            echo '</select>';
                            ?>
                            <label class="mr-2">To</label>
                            <?php
                            echo '<select class="form-control mr-3" id="end" required>' . PHP_EOL;
                            echo '<option></option>' . PHP_EOL;
                            for ($i = date("Y") - 4; $i < date("Y") + 1; $i++) {
                                echo '<option value="' . $i . '">' . $i . '</option>' . PHP_EOL;
                            }
                            echo '</select>';
                            ?>
                        </div>
                        <hr>
                        <canvas class="mt-5 w-100" id="graphCanvas"></canvas>
                    </div>
                </div>
            </div>
            <?php
            require_once('./sidebar-right.php');
            ?>
        </div>
    </div>
    <?php
    require_once('../common/footer.php');
    ?>
    <script src="../assets/vendors/jspdf/jspdf.umd.js"></script>

    <script>
        $(function() {

            var start = 2020;
            var end = 2021;
            const graphTarget = $("#graphCanvas");
            var barGraph = new Chart(graphTarget);
            var chartOptions = {
                responsive: true,
                legend: {
                    position: "top"
                },
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true,
                            max: 100,
                        }
                    }]
                }
            }

            $("#start").val(start);
            $("#end").val(end);

            $('#start').on('change', function(e) {
                start = e.target.value;
                end = $('#end').val();
                if (end < start) {
                    $('#end').val([]);
                }
                $('#end option').each(function(i, o) {
                    $(o).toggleClass('d-none', (o.value < start));
                });
            });

            $('#graphContainer select').on('change', function(e) {
                start = $('#start').val();
                end = $('#end').val();

                if (start != undefined && end != undefined) {
                    updateData(start, end);
                } else {
                    $('#end').focus();
                }

            });

            function groupByKey(array, key) {
                return array
                    .reduce((hash, obj) => {
                        if (obj[key] === undefined) return hash;
                        return Object.assign(hash, {
                            [obj[key]]: (hash[obj[key]] || []).concat(obj)
                        })
                    }, {})
            }


            var i = 0;

            function getRandomColor() {
                let arr = ['#22B24C', '#002b7f', '#EB6864', '#6610f2']
                i = i % arr.length;
                return arr[i++];
            }

            function updateData(start, end) {
                $.ajax({
                    url: '../actions/evaluation.php?type=company&from=' + start + '&to=' + end,
                    success: function(result) {
                        let json_array = result;
                        let categorized = groupByKey(json_array, 'name');
                        console.log(categorized);
                        barGraph.destroy();
                        var i = 0;

                        barGraph = new Chart(graphTarget, {
                            type: 'bar',
                            data: {
                                labels: json_array.map(r => r.period),
                                datasets: Object.keys(categorized).map(function(d) {
                                    return {
                                        label: categorized[d][0].name,
                                        backgroundColor: getRandomColor(),
                                        data: categorized[d].map(r =>
                                            parseInt(r.final_score))
                                    }
                                })

                            },
                            options: chartOptions
                        });
                        console.log(barGraph.data.datasets);

                    }
                });

            }

            updateData(start, end);

            $('#btnPDF').on('click', function() {
                getDataUri('/assets/img/letterhead.jpg', function(dataUri) {
                    const doc = new jspdf.jsPDF();
                    const canvas = document.getElementById('graphCanvas');

                    const width = doc.internal.pageSize.getWidth() - 40;
                    const height = doc.internal.pageSize.getHeight() - 30;

                    const widthRatio = width / canvas.width;
                    const heightRatio = height / canvas.height;

                    const ratio = widthRatio > heightRatio ? heightRatio : widthRatio;

                    function setCenterText(str, size, top) {
                        doc.setFontSize(size);
                        doc.setTextColor(40);
                        doc.text(str, doc.internal.pageSize.getWidth() /
                            2, top, {
                                align: "center"
                            });
                    }

                    doc.addImage(dataUri, 'JPEG', 0, 0, doc.internal.pageSize.getWidth(), doc.internal.pageSize.getHeight());

                    setCenterText("Overall Department Performance", 12, 40);
                    setCenterText("From " + start + " To " + end, 10, 50);
                    doc.setLineWidth(.5);
                    doc.setDrawColor('#333');
                    doc.line(0, 62.5, doc.internal.pageSize.getWidth(), 62.5);

                    doc.addImage(canvas.toDataURL("image/jpeg"), 'JPEG', 20, 90, canvas.width * ratio, canvas.height * ratio);

                    let pageNo = '' + doc.internal.getNumberOfPages();
                    let fromBottom = doc.internal.pageSize.getHeight() - 10;
                    setCenterText(pageNo, 10, fromBottom);

                    doc.setProperties({
                        title: "<?= $title ?>" + ' from ' + start + ' to ' + end,
                    });

                    doc.output('dataurlnewwindow');

                });

            });
        });
    </script>
</body>

</html>