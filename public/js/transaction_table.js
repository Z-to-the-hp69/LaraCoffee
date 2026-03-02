window.addEventListener("DOMContentLoaded", () => {
    const transactionTable = $("#transaction_table").dataTable({
        order: [[5, "desc"]],
        columnDefs: [
            { orderable: false, targets: 7 },
            { className: "dt-center", targets: [0, 3, 4, 5, 6, 7] },
            { className: "dt-body-left", targets: [1, 2] },
        ],
        lengthMenu: [
            [5, 10, 25, 50, 100, -1],
            [5, 10, 25, 50, 100, "All"],
        ],
        pageLength: 10,
    });

    const searchInput = document.getElementById("transactionSearch");
    if (!searchInput) {
        return;
    }

    searchInput.addEventListener("input", (event) => {
        transactionTable.fnFilter(event.target.value);
    });
});
