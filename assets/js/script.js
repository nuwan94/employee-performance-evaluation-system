$(document).ready(function () {
  AOS.init(),
    $("[data-bs-chart]").each(function (t, e) {
      this.chart = new Chart($(e), $(e).data("bs-chart"));
    });
}),
  $(function () {
    let t = document.getElementById("datePicker");
    if (t) {
      e =
        (new Lightpick({
          field: t,
          onSelect: function (e) {
            t.value = e.format("Do MMMM YYYY");
          },
        }),
        document.getElementById("dateRangePicker"));
      new Lightpick({
        field: e,
        singleDate: !1,
        onSelect: function (t, a) {
          let n = "";
          (n += t ? t.format("Do MMMM YYYY") + " to " : ""),
            (n += a ? a.format("Do MMMM YYYY") : "..."),
            (e.value = n);
        },
      });
    }
  }),
  $(function () {
    var t = moment().add(1, "day").endOf("day"),
      e = moment().add(1, "day").endOf("day");

    function a(t, e) {
      $("#reportRange span").html(
        t.format("MMM D") + " - " + e.format("MMM D")
      );
    }

    $("#reportRange").daterangepicker(
      {
        startDate: t,
        endDate: e,
      },
      a
    );
    a(t, e);
  });

window.setTimeout(function () {
  $(".alert-close")
    .fadeTo(500, 0)
    .slideUp(500, function () {
      $(this).remove();
    });
}, 4000);

function getDataUri(url, cb) {
  let image = new Image();

  image.onload = function() {
      let imgCanvas = document.createElement('canvas');
      imgCanvas.width = this.naturalWidth;
      imgCanvas.height = this.naturalHeight;

      //next three lines for white background in case png has a transparent background
      let ctx = imgCanvas.getContext('2d');
      ctx.fillStyle = '#fff';
      ctx.fillRect(0, 0, imgCanvas.width, imgCanvas.height);

      imgCanvas.getContext('2d').drawImage(this, 0, 0);

      cb(imgCanvas.toDataURL('image/jpeg'));
  };
  image.src = url;
}


