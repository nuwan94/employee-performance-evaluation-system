<script src="/assets/js/jquery.min.js"></script>
<script src="/assets/bootstrap/js/bootstrap.min.js"></script>
<script src="/assets/js/chart.min.js"></script>
<script src="/assets/js/aos.js"></script>
<script src="/assets/js/moment.min.js"></script>
<script src="/assets/js/lightpick.min.js"></script>
<script src="/assets/js/daterangepicker.min.js"></script>
<script src='/assets/js/fullcalendar.min.js'></script>
<script src="/assets/js/jquery.multi-select.min.js"></script>
<script src="/assets/js/script.js"></script>
<script>
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }
    $(function() {
        $('[data-toggle="tooltip"]').tooltip()
        Chart.plugins.register({
            beforeDraw: function(chartInstance) {
                var ctx = chartInstance.chart.ctx;
                ctx.fillStyle = "white";
                ctx.fillRect(0, 0, chartInstance.chart.width, chartInstance.chart.height);
            }
        });
    });
</script>