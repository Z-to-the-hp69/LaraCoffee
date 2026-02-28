const setVisible = (elementOrSelector, visible) =>
    ((typeof elementOrSelector === "string"
        ? document.querySelector(elementOrSelector)
        : elementOrSelector
    ).style.display = visible ? "block" : "none");

function hideMessage(payment_method) {
    if (
        $("#" + payment_method + "_alert").html() != null &&
        $("#" + payment_method + "_alert").css("display") != "none"
    ) {
        $("#" + payment_method + "_alert").css("display", "none");
    } else if (payment_method == "cod") {
        $("#bank_alert").css("display", "block");
    } else {
        $("#cod_alert").css("display", "block");
    }
}

function hideBankMessage() {
    $("#bank_id_alert").css("display") != "none";
}

var isUseCoupon = false;
var baseCouponTotal = 0;
var couponTotal;
var couponValue = 0;
var currentNum = 0;
var couponUsed = 0;

window.onload = function () {
    baseCouponTotal = parseInt($("#coupon").attr("data-valueCoupon")) || 0;
    couponValue = parseInt($("#coupon").attr("data-couponValue")) || 0;
    couponTotal = baseCouponTotal;
    couponUsed = 0;
    $("#coupon").html(`${couponTotal} coupon`);
    $("#couponUsed").val(couponUsed);
    if ($("#couponUsedShow").length) {
        $("#couponUsedShow").html(`${couponUsed} coupon`);
    }
    updatePaymentCardState();
    myCounter();
};

function updatePaymentCardState() {
    $(".payment-card").removeClass("payment-card-active");
    const selectedPaymentId = $('input[name="payment_method"]:checked').attr(
        "id"
    );
    if (selectedPaymentId) {
        $(`[data-payment-card="${selectedPaymentId}"]`).addClass(
            "payment-card-active"
        );
    }
}

$('input[name="payment_method"]').on("change", function () {
    updatePaymentCardState();
});

$("#quantity").on("input", function () {
    myCounter();
});

$('form[action^="/order/make_order/"]').on("submit", function () {
    myCounter();
});

function changeStatesCoupon() {
    isUseCoupon = !isUseCoupon;
    myCounter();
}

function recalculateCoupon(num) {
    const price = parseInt(
        document.getElementById("price").getAttribute("data-truePrice")
    );
    const itemSubtotal = Math.max((price || 0) * num, 0);
    const maxCouponBySubtotal =
        couponValue > 0 ? Math.floor(itemSubtotal / couponValue) : 0;
    const maxCouponCanUse = Math.min(baseCouponTotal, maxCouponBySubtotal);

    if (isUseCoupon) {
        couponUsed = maxCouponCanUse;
    } else {
        couponUsed = 0;
    }
    couponTotal = baseCouponTotal - couponUsed;
}

// ================ order summary ==================
var sub_total;
var total;
var shipping;
// ===============================================

// counter order summary [buat ]
function myCounter() {
    var num = parseInt(document.getElementById("quantity").value) || 0;
    var price = parseInt(
        document.getElementById("price").getAttribute("data-truePrice")
    );
    shipping = parseInt(
        document.getElementById("shipping").getAttribute("data-shippingCost")
    );

    if (quantity != null && product_id != null && destinasi != null) {
        setOngkir({ destination: destinasi, quantity: num });
    }

    recalculateCoupon(num);
    const itemSubtotal = (price || 0) * num;
    const couponDiscount = couponUsed * couponValue;
    sub_total = Math.max(itemSubtotal - couponDiscount, 0);
    total = sub_total + shipping;

    $("#coupon").html(`${couponTotal} coupon`);
    $("#couponUsed").val(couponUsed);
    if ($("#couponUsedShow").length) {
        $("#couponUsedShow").html(`${couponUsed} coupon`);
    }

    refresh_data({ sub_total: sub_total, total: total });
    currentNum = num;
}

function refresh_data({ sub_total = 0, shipping = 0, total = 0 }) {
    if (total >= 0) {
        $("#total_price").val(total);
        $("#total").html(total);
    }
    if (sub_total >= 0) {
        $("#sub-total").html(sub_total);
    }
    if (shipping >= 0) {
        $("#shipping").attr("data-shippingCost", shipping);
        $("#shipping").html(shipping);
    }
}

// ===================================  Ongkir  =======================================
// ==== DATA ====
var product_id;
var destinasi;
var quantity;

// ==============

function getLokasi() {
    $op = $("#province");

    $.getJSON("/shipping/province", function (data) {
        $.each(data, function (i, field) {
            $op.append(
                '<option value="' +
                    field.province_id +
                    '">' +
                    field.province +
                    "</option>"
            );
        });
    });
}

getLokasi();

$("#province").on("change", function (e) {
    e.preventDefault();
    var option = $("option:selected", this).val();
    $("#city option:gt(0)").remove();

    if (option === "0") {
        $("#city").prop("disabled", true);
        $("#shipping_address").val("");
        refresh_data({ shipping: 0, total: sub_total || 0 });
    } else {
        $("#city").prop("disabled", false);
        getCity(option);
    }
});

var currentCity = "0";
$("#city").on("change", function (e) {
    if ($(this).val() != currentCity) {
        currentCity = $(this).val();
        setCity();
    }
});

function setCity() {
    product_id = $("#quantity").attr("data-productId");
    destinasi = $("#city").val();
    quantity = $("#quantity").val();

    if (destinasi === "0") {
        $("#shipping_address").val("");
        refresh_data({ shipping: 0, total: sub_total || 0 });
        return;
    }

    setOngkir({
        destination: destinasi,
        quantity: quantity,
        product_id: product_id,
    });
}

function getCity(province_id) {
    var op = $("#city");

    $.getJSON("/shipping/city/" + province_id, function (data) {
        $.each(data, function (i, field) {
            const zoneSuffix = field.zone ? ` (Zone ${field.zone})` : "";
            op.append(
                '<option value="' +
                    field.city_id +
                    '" data-city-name="' +
                    field.city_name +
                    '">' +
                    field.type +
                    " " +
                    field.city_name +
                    zoneSuffix +
                    "</option>"
            );
        });
    });
}

function setOngkir({
    origin = 0,
    destination,
    quantity,
    courier = "local",
}) {
    if (quantity == 0) {
        refresh_data({
            shipping: 0,
            sub_total: 0,
            total: 0,
        });

        return;
    }
    destination = parseInt(destination);
    quantity = parseInt(quantity);

    setVisible("#loading_transaction", true);
    setVisible("#transaction", false);

    $.ajax({
        url: `/shipping/cost/${origin}/${destination}/${quantity}/${courier}`,
        method: "get",
        dataType: "json",
        success: function (data) {
            var city = $("#city option:selected");
            var province = $("#province option:selected");
            var cityName = city.attr("data-city-name") || city.text();
            $("#shipping_address").val(cityName + ", " + province.text());
            shipping = parseInt(data.shipping_cost || 0);
            total = sub_total + shipping;
            refresh_data({
                shipping: shipping,
                sub_total: sub_total,
                total: total,
            });

            setVisible("#transaction", true);
            setVisible("#loading_transaction", false);
        },
        error: function () {
            setVisible("#transaction", true);
            setVisible("#loading_transaction", false);
            refresh_data({ shipping: 0, total: sub_total || 0 });
        },
    });
}
