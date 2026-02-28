const setVisible = (elementOrSelector, visible) =>
    ((typeof elementOrSelector === "string"
        ? document.querySelector(elementOrSelector)
        : elementOrSelector
    ).style.display = visible ? "block" : "none");

// convert point
$("#button_convert_point").click(function (e) {
    e.preventDefault();
    const isValid = $(this).attr("data-isCanConvert");
    const couponValue = parseInt($(this).attr("data-coupon-value") || "0");
    const convertableCoupons = parseInt(
        $(this).attr("data-convertable-coupons") || "0"
    );

    if (isValid == "true") {
        Swal.fire({
            title: "Are you sure?",
            text:
                "You can convert " +
                convertableCoupons +
                " coupon(s) worth Ks " +
                (convertableCoupons * couponValue).toLocaleString(),
            icon: "question",
            confirmButtonText: "Confirm",
            cancelButtonColor: "#d33",
            showCancelButton: true,
            confirmButtonColor: "#08a10b",
            timer: 5000,
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    position: "center",
                    icon: "success",
                    title: "Action is in progress",
                    showConfirmButton: false,
                    timer: 2000,
                }).then((_) => {
                    setVisible("#loading", true);
                    $("#form_convert_point").submit();
                });
            } else if (result.isDismissed) {
                Swal.fire("Action canceled", "", "info");
            }
        });
    } else {
        Swal.fire({
            position: "center",
            icon: "error",
            title: "Your points are not enough",
            text:
                "Collect 50 points to get 1 coupon worth Ks " +
                couponValue.toLocaleString(),
            showConfirmButton: false,
            timer: 2000,
        });
    }
});
