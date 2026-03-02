window.addEventListener("DOMContentLoaded", () => {
    const initialSearch = $("#username").val() || "";
    const customerTable = $("#datatablesSimple").dataTable({
        oSearch: { sSearch: initialSearch },
        order: [[7, "desc"]],
        columnDefs: [
            { className: "dt-center", targets: [3, 4, 7] },
            { className: "dt-body-left", targets: "_all" },
        ],
        lengthMenu: [
            [5, 10, 25, 50, 100, -1],
            [5, 10, 25, 50, 100, "All"],
        ],
        pageLength: 10,
    });

    const searchInput = document.getElementById("customersSearch");
    if (!searchInput) {
        return;
    }

    searchInput.value = initialSearch;
    searchInput.addEventListener("input", (event) => {
        customerTable.fnFilter(event.target.value);
    });
});
