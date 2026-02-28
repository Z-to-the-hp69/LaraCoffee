const renderProfitsUnavailable = (message) => {
    const placeholder = document.getElementById("profits_chart_placeholder");
    if (placeholder) {
        placeholder.textContent = message;
    }
};

const renderProfitsFallback = (labels, values) => {
    const placeholder = document.getElementById("profits_chart_placeholder");
    if (!placeholder) {
        return;
    }

    const absMax = Math.max(1, ...values.map((v) => Math.abs(v)));
    const rows = labels
        .map((label, i) => {
            const value = values[i];
            const width = Math.max(4, Math.round((Math.abs(value) / absMax) * 100));
            const color = value >= 0 ? "#2f855a" : "#c53030";
            return `<div style="margin:6px 0;">
                <div style="font-size:12px;">${label}: Ks ${value}</div>
                <div style="height:8px;background:#e8d9ca;border-radius:999px;overflow:hidden;">
                  <div style="height:100%;width:${width}%;background:${color};"></div>
                </div>
              </div>`;
        })
        .join("");

    placeholder.innerHTML = `<div class="small mb-1">Chart.js unavailable. Showing profits data:</div>${rows}`;
};

if (typeof window.Chart !== "undefined") {
    Chart.defaults.global.defaultFontFamily =
        '-apple-system,system-ui,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif';
    Chart.defaults.global.defaultFontColor = "#292b2c";
}

$(window).on("load", function () {
    $.ajax({
        url: "/chart/profits_chart",
        method: "get",
        dataType: "json",
        success: function (response) {
            var data = response["data"] || [];
            var response_length = data.length;
            var begin = new Date(response["six_month_ago"]);
            var end = new Date(response["now"]);

            var month_list = [];
            var montly_profit = [];

            var month_iterate = new Date(begin);
            var is_get = false;

            while (month_iterate <= end) {
                is_get = false;
                let month = month_iterate.getMonth();

                for (let i = 0; i < response_length; i++) {
                    let month_selected = new Date(data[i]["date"]).getMonth();
                    if (month == month_selected) {
                        montly_profit.push(
                            parseInt(data[i]["profits"] || 0)
                        );
                        is_get = true;
                    }
                }
                if (!is_get) {
                    montly_profit.push(0);
                }

                let m = month_iterate.toLocaleString("default", {
                    month: "long",
                });
                month_list.push(`${m}`);

                var newMonth = month_iterate.setMonth(
                    month_iterate.getMonth() + 1
                );
                newMonth = new Date(newMonth);
                month_iterate = newMonth;
            }

            if (typeof window.Chart === "undefined") {
                renderProfitsFallback(month_list, montly_profit);
                return;
            }

            var ctx = document.getElementById("profits_chart");
            if (!ctx) {
                renderProfitsUnavailable("Profits chart canvas not found.");
                return;
            }

            new Chart(ctx, {
                type: "bar",
                data: {
                    labels: month_list,
                    datasets: [
                        {
                            label: "Profit",
                            backgroundColor: "rgba(2,117,216,1)",
                            borderColor: "rgba(2,117,216,1)",
                            data: montly_profit,
                        },
                    ],
                },
                options: {
                    scales: {
                        xAxes: [
                            {
                                time: {
                                    unit: "month",
                                },
                                gridLines: {
                                    display: false,
                                },
                                ticks: {
                                    maxTicksLimit: 6,
                                },
                            },
                        ],
                        yAxes: [
                            {
                                ticks: {
                                    min:
                                        Math.min.apply(Math, montly_profit) < 0
                                            ? Math.min.apply(
                                                  Math,
                                                  montly_profit
                                              ) * 1.3
                                            : 0,
                                    max: Math.max(5, Math.max.apply(Math, montly_profit) * 1.3),
                                    maxTicksLimit: 8,
                                },
                                gridLines: {
                                    display: true,
                                },
                            },
                        ],
                    },
                    legend: {
                        display: false,
                    },
                },
            });

            const placeholder = document.getElementById("profits_chart_placeholder");
            if (placeholder) {
                placeholder.style.display = "none";
            }
        },
        error: function () {
            renderProfitsUnavailable("Profits chart unavailable right now.");
        },
    });
});
