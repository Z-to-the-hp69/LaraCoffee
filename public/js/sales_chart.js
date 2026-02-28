const renderSalesUnavailable = (message) => {
    const placeholder = document.getElementById("sales_chart_placeholder");
    if (placeholder) {
        placeholder.textContent = message;
    }
};

const renderSalesFallback = (labels, values) => {
    const placeholder = document.getElementById("sales_chart_placeholder");
    if (!placeholder) {
        return;
    }

    const max = Math.max(1, ...values);
    const rows = labels
        .map((label, i) => {
            const width = Math.max(4, Math.round((values[i] / max) * 100));
            return `<div style="margin:6px 0;">
                <div style="font-size:12px;">${label}: ${values[i]}</div>
                <div style="height:8px;background:#e8d9ca;border-radius:999px;overflow:hidden;">
                  <div style="height:100%;width:${width}%;background:#6f4e37;"></div>
                </div>
              </div>`;
        })
        .join("");

    placeholder.innerHTML = `<div class="small mb-1">Chart.js unavailable. Showing sales data:</div>${rows}`;
};

if (typeof window.Chart !== "undefined") {
    // Set new default font family and font color to mimic Bootstrap's default styling
    Chart.defaults.global.defaultFontFamily =
        '-apple-system,system-ui,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif';
    Chart.defaults.global.defaultFontColor = "#292b2c";
}

$(window).on("load", function () {
    $.ajax({
        url: "/chart/sales_chart",
        method: "get",
        dataType: "json",
        success: function (response) {
            // buat data
            var data = response["data"] || [];
            var response_length = data.length;

            var begin = new Date(response["one_week_ago"]);
            var end = new Date(response["now"]);

            var weekly_sale_date = []; //sales date
            var weekly_sale_data = []; // sales amount
            var day_iterate = new Date(begin);
            var is_get = false;

            while (day_iterate <= end) {
                is_get = false;
                let date = day_iterate.getDate();

                for (let i = 0; i < response_length; i++) {
                    if (date == data[i]["day"]) {
                        weekly_sale_data.push(
                            parseInt(data[i]["sales_total"] || 0)
                        );
                        is_get = true;
                    }
                }

                let month = day_iterate.toLocaleString("default", {
                    month: "short",
                });
                weekly_sale_date.push(`${month} ${date}`);

                if (!is_get) {
                    weekly_sale_data.push(0);
                }

                var newDate = day_iterate.setDate(day_iterate.getDate() + 1);
                day_iterate = new Date(newDate);
            }

            if (typeof window.Chart === "undefined") {
                renderSalesFallback(weekly_sale_date, weekly_sale_data);
                return;
            }

            var ctx = document.getElementById("sales_chart");
            if (!ctx) {
                renderSalesUnavailable("Sales chart canvas not found.");
                return;
            }

            new Chart(ctx, {
                type: "line",
                data: {
                    labels: weekly_sale_date,
                    datasets: [
                        {
                            label: "kuantitas",
                            lineTension: 0.3,
                            backgroundColor: "rgba(2,117,216,0.2)",
                            borderColor: "rgba(2,117,216,1)",
                            pointRadius: 5,
                            pointBackgroundColor: "rgba(2,117,216,1)",
                            pointBorderColor: "rgba(255,255,255,0.8)",
                            pointHoverRadius: 5,
                            pointHoverBackgroundColor: "rgba(2,117,216,1)",
                            pointHitRadius: 50,
                            pointBorderWidth: 2,
                            data: weekly_sale_data,
                        },
                    ],
                },
                options: {
                    scales: {
                        xAxes: [
                            {
                                time: {
                                    unit: "date",
                                },
                                gridLines: {
                                    display: false,
                                },
                                ticks: {
                                    maxTicksLimit: 7,
                                },
                            },
                        ],
                        yAxes: [
                            {
                                ticks: {
                                    min: 0,
                                    max: Math.max(5, Math.max.apply(Math, weekly_sale_data) * 1.2),
                                    maxTicksLimit: 8,
                                },
                                gridLines: {
                                    color: "rgba(0, 0, 0, .125)",
                                },
                            },
                        ],
                    },
                    legend: {
                        display: false,
                    },
                },
            });

            const placeholder = document.getElementById("sales_chart_placeholder");
            if (placeholder) {
                placeholder.style.display = "none";
            }
        },
        error: function () {
            renderSalesUnavailable("Sales chart unavailable right now.");
        },
    });
});
