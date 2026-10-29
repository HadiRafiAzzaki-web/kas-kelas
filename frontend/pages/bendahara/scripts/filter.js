const searchStudent = document.getElementById("searchStudent");
const statusFilter = document.getElementById("statusFilter");
const studentTable = document.getElementById("studentTable");

function filterStudent() {
    const search = searchStudent.value.toLowerCase();
    const status = statusFilter.value;
    const rows = studentTable.querySelectorAll("tbody tr");

    rows.forEach(row => {
        const name = row.cells[1].textContent.toLowerCase();
        const studentStatus = row.cells[2].dataset.status;

        const sameName = name.includes(search);
        const sameStatus = status === "" || studentStatus === status;

        row.style.display = sameName && sameStatus ? "" : "none"
    });
}

searchStudent.addEventListener("input", filterStudent);
statusFilter.addEventListener("change", filterStudent);