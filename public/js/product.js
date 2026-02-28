import { previewImage } from "/js/image_preview.js";

$(document).on("click", "button.detail", function (event) {
    var id = $(this).attr("data-id");
    setVisible("#loading", true);

    $.ajax({
        url: "/product/data/" + id,
        method: "get",
        dataType: "json",
        success: function (res) {
            $("#modal-image").attr("src", "/storage/" + res["image"]);
            $(".product-detail-title").html(res["product_name"]);
            $(".orientation").html(
                "<i class='bi bi-compass'></i> Profile: " + res["orientation"]
            );
            $(".description").html(res["description"]);
            $("#modal-review-link").attr("href", "/review/product/" + res["id"]);
            $("#modal-order-link").attr("href", "/order/make_order/" + res["id"]);
            $(".stock").html(
                "<strong>Stock</strong><br><em>" + res["stock"] + " unit</em>"
            );
            if (res["discount"] == 0) {
                $(".price").html(
                    "<strong>Price</strong><br><strong>Ks " +
                        res["price"] +
                        "</strong>"
                );
                $(".discount").html(
                    "<strong>Discount</strong><br><em class='text-danger'>No discount available</em>"
                );
            } else {
                $(".price").html(
                    "<strong>Price</strong><br><strong class='me-2'>Ks " +
                        ((100 - res["discount"]) / 100) * res["price"] +
                        "</strong>" +
                        "<strong class='strikethrough'>Ks " +
                        res["price"] +
                        "</strong>"
                );
                $(".discount").html(
                    "<strong>Discount</strong><br><em class='text-danger'>" +
                        res["discount"] +
                        "%" +
                        "</em>"
                );
            }

            $("#ProductDetailModal").modal("show");
            setVisible("#loading", false);
        },
    });
});

const setVisible = (elementOrSelector, visible) =>
    ((typeof elementOrSelector === "string"
        ? document.querySelector(elementOrSelector)
        : elementOrSelector
    ).style.display = visible ? "block" : "none");

$("#image").on("change", function () {
    previewImage({
        image: "image",
        image_preview: "image-preview",
        image_preview_alt: "Product Image",
    });
});

// cancel order
$("#button_edit_product").click(function (e) {
    e.preventDefault();
    Swal.fire({
        title: "Are you sure?",
        text: "after this process, product data will be changed",
        icon: "warning",
        confirmButtonText: "Confirm",
        cancelButtonColor: "#d33",
        showCancelButton: true,
        confirmButtonColor: "#08a10b",
        timer: 10000,
    }).then((result) => {
        if (result.isConfirmed) {
            $("#form_edit_product").submit();
        } else if (result.isDismissed) {
            Swal.fire("Action canceled", "", "info");
        }
    });
});
