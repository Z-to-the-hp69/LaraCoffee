window.addEventListener("DOMContentLoaded", () => {
    const initialSearch = $("#username").val() || "";
    const customerTable = $("#datatablesSimple").dataTable({
        oSearch: { sSearch: initialSearch },
        columnDefs: [{ className: "dt-center", targets: "_all" }],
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
