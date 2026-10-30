const monthFilter = document.getElementById("monthFilter");
const expendTable = document.getElementById("expendTable");

const monthNumbers = {
    january: "01",
    february: "02",
    march: "03",
    april: "04",
    may: "05",
    june: "06",
    july: "07",
    august: "08",
    september: "09",
    october: "10",
    november: "11",
    december: "12"
};

function expenditureFilter() {
    const selectedMonth = monthFilter.value.toLowerCase();
    const rows = expendTable.querySelectorAll("tbody tr");

    rows.forEach(row => {
        const date = row.cells[0].textContent.trim();
        const month = date.substring(5, 7);

        const showRow =
            selectedMonth === "" ||
            month === monthNumbers[selectedMonth];

        row.style.display = showRow ? "" : "none";
    });
}

monthFilter.addEventListener("change", expenditureFilter);
